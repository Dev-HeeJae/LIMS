<?php
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
require_once dirname(dirname(__DIR__)) . '/config/database_meekro.php';
if (function_exists('initDB')) { initDB(); }

// AJAX 응답 함수
function sendAjaxResponse($success, $message, $data = null) {
    header('Content-Type: application/json');
    $response = ['success' => $success, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response);
    exit;
}

// 활동 로그 함수
function logActivity($action, $message) {
    try {
        DB::query("
            INSERT INTO ACTIVITY_LOG (AL_ACTION, AL_MESSAGE, AL_USER_ID, AL_IP, AL_USER_AGENT, AL_REG_DT) 
            VALUES (%s, %s, %d, %s, %s, %s)
        ", 
            $action, 
            $message, 
            (int)($_SESSION['user_uid'] ?? 0), 
            $_SERVER['REMOTE_ADDR'] ?? '', 
            $_SERVER['HTTP_USER_AGENT'] ?? '', 
            date('YmdHis')
        );
    } catch (Exception $e) {
        // 로그 기록 실패해도 메인 기능에는 영향 없음
        error_log("Activity Log Error: " . $e->getMessage());
    }
}

// 로그인 체크 및 UID 보강
if (!function_exists('isLoggedIn') || !isLoggedIn()) {
    sendAjaxResponse(false, '로그인이 필요합니다.');
}
if (empty($_SESSION['user_uid'])) {
    $sessionUserId = $_SESSION['user_id'] ?? '';
    if ($sessionUserId !== '') {
        try {
            $uidRow = DB::queryFirstRow("SELECT MU_UID FROM MOUSE_USERS WHERE MU_ID = %s", $sessionUserId);
            if ($uidRow && !empty($uidRow['MU_UID'])) {
                $_SESSION['user_uid'] = (int)$uidRow['MU_UID'];
            }
        } catch (Exception $e) {
            // 보강 실패는 무시
        }
    }
}
if (empty($_SESSION['user_uid'])) {
    sendAjaxResponse(false, '로그인 세션이 유효하지 않습니다. 다시 로그인 해주세요.');
}

// POST 요청 확인
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendAjaxResponse(false, '잘못된 요청 방법입니다.');
}

$current_user_id = (int)($_SESSION['user_uid'] ?? 0);

try {
    // 입력 데이터 검증
    $user_name = trim($_POST['user_name'] ?? '');
    $user_email = trim($_POST['user_email'] ?? '');
    $user_phone = trim($_POST['user_phone'] ?? '');
    $user_dept = trim($_POST['user_dept'] ?? '');
    $user_position = trim($_POST['user_position'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // 필수 필드 검증
    if (empty($user_name)) {
        sendAjaxResponse(false, '이름은 필수 입력 항목입니다.');
    }
    
    // 이메일 형식 검증
    if (!empty($user_email) && !filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        sendAjaxResponse(false, '올바른 이메일 형식이 아닙니다.');
    }
    
    // 전화번호 형식 검증 (한국 전화번호)
    if (!empty($user_phone) && !preg_match('/^[0-9-+\s()]{10,15}$/', $user_phone)) {
        sendAjaxResponse(false, '올바른 전화번호 형식이 아닙니다.');
    }
    
    // 비밀번호 변경 검증
    if (!empty($new_password)) {
        if (empty($current_password)) {
            sendAjaxResponse(false, '비밀번호를 변경하려면 현재 비밀번호를 입력해주세요.');
        }
        
        if ($new_password !== $confirm_password) {
            sendAjaxResponse(false, '새 비밀번호가 일치하지 않습니다.');
        }
        
        if (strlen($new_password) < 6) {
            sendAjaxResponse(false, '비밀번호는 최소 6자 이상이어야 합니다.');
        }
        
        // 현재 비밀번호 확인 (MD5 기반 MU_PW)
        $current_user = DB::queryFirstRow("SELECT MU_PW FROM MOUSE_USERS WHERE MU_UID = %d", $current_user_id);
        if (!$current_user || (string)$current_user['MU_PW'] !== md5($current_password)) {
            sendAjaxResponse(false, '현재 비밀번호가 올바르지 않습니다.');
        }
    }
    
    DB::startTransaction();
    
    // 기본 정보 업데이트
    $updateFields = [
        'MU_NAME' => $user_name,
        'MU_EMAIl' => $user_email,
        'MU_MP' => $user_phone,
        'MU_DEPT' => $user_dept,
        'MU_POSITION' => $user_position,
        'MU_EDT_DT' => date('YmdHis')
    ];
    
    // 비밀번호 변경이 있는 경우
    if (!empty($new_password)) {
        $updateFields['MU_PW'] = md5($new_password);
    }
    
    // 업데이트 쿼리 생성
    $setClause = [];
    $params = [];
    $paramTypes = '';
    
    foreach ($updateFields as $field => $value) {
        $setClause[] = "{$field} = %s";
        $params[] = $value;
        $paramTypes .= 's';
    }
    
    $params[] = $current_user_id;
    $paramTypes .= 'd';
    
    $updateQuery = "UPDATE MOUSE_USERS SET " . implode(', ', $setClause) . " WHERE MU_UID = %d";
    
    $result = DB::query($updateQuery, ...$params);
    
    if ($result) {
        // 활동 로그 기록
        $logMessage = "회원정보 수정: " . $user_name;
        if (!empty($new_password)) {
            $logMessage .= " (비밀번호 변경)";
        }
        logActivity('USER_PROFILE_UPDATE', $logMessage);
        
        DB::commit();
        sendAjaxResponse(true, '회원정보가 성공적으로 수정되었습니다.');
    } else {
        DB::rollback();
        sendAjaxResponse(false, '회원정보 수정에 실패했습니다.');
    }
    
} catch (Exception $e) {
    DB::rollback();
    error_log("Profile Update Error: " . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
