<?php
// 에러 리포팅 활성화 (디버깅용)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// 기본 헤더 설정
header('Content-Type: application/json');

// 세션 시작 및 공통 include
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// 필수 입력값 검증
$required_fields = ['login_id', 'name', 'email', 'role', 'status'];
$missing_fields = [];
foreach ($required_fields as $field) {
    if (!isset($input[$field]) || trim((string)$input[$field]) === '') {
        $missing_fields[] = $field;
    }
}
if (!empty($missing_fields)) {
    $errorMessage = '필수 입력값이 누락되었습니다: ' . implode(', ', $missing_fields);
    sendAjaxResponse(false, $errorMessage);
}

try {
    // 입력값 정규화
    $raw_role = trim($input['role']);
    $role_key = mb_strtolower($raw_role, 'UTF-8');
    if ($role_key === 'admin') $raw_role = 'ADMIN';
    if (in_array($role_key, ['cage','케이지','케이지관리자'])) $raw_role = '케이지관리자';
    if (in_array($role_key, ['ethics','윤리','윤리관리자'])) $raw_role = '윤리관리자';
    if (in_array($role_key, ['general','일반','일반사용자'])) $raw_role = '일반사용자';

    $permissions = getRolePermissions($raw_role);

    $status_map = [
        'active' => defined('STATUS_ACTIVE') ? STATUS_ACTIVE : 1,
        'pending' => defined('STATUS_PENDING') ? STATUS_PENDING : 2,
    ];
    $status = $status_map[$input['status']] ?? (defined('STATUS_INACTIVE') ? STATUS_INACTIVE : 0);

    $user_id = sanitizeInput($input['login_id']);
    $original_id = $user_id;
    $suffix = 1;
    while (DB::queryFirstField("SELECT COUNT(*) FROM MOUSE_USERS WHERE MU_ID = %s", $user_id) > 0) {
        $user_id = $original_id . '_' . $suffix++;
        if ($suffix > 50) {
            sendAjaxResponse(false, '사용자 ID 생성 실패: 중복이 너무 많습니다.');
        }
    }

    $name = sanitizeInput($input['name']);
    $email = sanitizeInput($input['email']);
    $mobile_phone = preg_replace('/[^0-9]/', '', sanitizeInput($input['phone'] ?? ''));
    $tel = $mobile_phone;

    // 비밀번호 처리
    $raw_password = $input['password'] ?? '123456';
    $password = hashPassword($raw_password);

    // 역할 ML_UID 조회
    $ml_uid = DB::queryFirstField("SELECT ML_UID FROM MOUSE_LEVEL_CATE WHERE ML_TITLE = %s LIMIT 1", $raw_role);
    if (!$ml_uid) {
        sendAjaxResponse(false, "역할을 찾을 수 없습니다: {$raw_role}");
    }

    // prepared statement 삽입
    $sql = "INSERT INTO MOUSE_USERS (
        ML_UID, MU_ID, MU_NAME, MU_EMAIl, MU_MP, MU_TEL, MU_PW, MU_STTS,
        MU_REG_DT, MU_EDT_DT, MU_LAST_LOGIN, MU_IP, MU_ADMIN, MU_CAGE, MU_ETHICS, MU_GENERAL
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), NULL, ?, ?, ?, ?, ?)";

    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
    $admin_flag = (int)$permissions['is_admin'];
    $cage_flag = (int)$permissions['is_cage'];
    $ethics_flag = (int)$permissions['is_ethics'];
    $general_flag = (int)$permissions['is_general'];

    $stmt = DB::$connection->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed');
    }
    $stmt->bind_param(
        "issssssisiiii",
        $ml_uid, $user_id, $name, $email, $mobile_phone, $tel, $password, $status,
        $ip_address, $admin_flag, $cage_flag, $ethics_flag, $general_flag
    );
    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        throw new Exception('Execute failed: ' . $err);
    }
    $insertedId = $stmt->insert_id;
    $stmt->close();

    if (!$insertedId) {
        throw new Exception('Insert ID를 가져오지 못했습니다.');
    }

    logActivity('USER_ADD', "사용자 추가: {$name} ({$user_id})");
    sendAjaxResponse(true, '사용자가 추가되었습니다.', [ 'user_id' => $user_id, 'id' => $insertedId ]);

} catch (Exception $e) {
    logActivity('USER_ADD_ERROR', '사용자 추가 오류: ' . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>

