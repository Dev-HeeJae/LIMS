<?php
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// 보조 함수들 (없을 경우에만 정의)
if (!function_exists('sanitizeInput')) {
    function sanitizeInput($value) {
        return trim((string)$value);
    }
}

if (!function_exists('getRolePermissions')) {
    function getRolePermissions($role) {
        $role = trim((string)$role);
        switch ($role) {
            case 'ADMIN':
            case '관리자':
                return ['is_admin' => 1, 'is_cage' => 1, 'is_ethics' => 1, 'is_general' => 1];
            case '케이지관리자':
                return ['is_admin' => 0, 'is_cage' => 1, 'is_ethics' => 0, 'is_general' => 0];
            case '윤리관리자':
                return ['is_admin' => 0, 'is_cage' => 0, 'is_ethics' => 1, 'is_general' => 0];
            case '일반사용자':
            default:
                return ['is_admin' => 0, 'is_cage' => 0, 'is_ethics' => 0, 'is_general' => 1];
        }
    }
}

// 필수 필드 검증
$required = ['id', 'login_id', 'name', 'email', 'role', 'status'];
$missing = [];
foreach ($required as $f) {
    if (!isset($input[$f]) || sanitizeInput($input[$f]) === '') $missing[] = $f;
}
if ($missing) {
    sendAjaxResponse(false, '필수 입력이 누락되었습니다: ' . implode(', ', $missing), ['missing' => $missing, 'input' => $input]);
}

try {
    // 정규화
    $userUid = (int)$input['id'];
    $loginId = sanitizeInput($input['login_id']);
    $name = sanitizeInput($input['name']);
    $email = sanitizeInput($input['email']);
    $phoneRaw = sanitizeInput($input['phone'] ?? '');
    $mobilePhone = preg_replace('/[^0-9]/', '', $phoneRaw);
    $tel = $mobilePhone; // 동일 필드로 저장

    // 상태값 매핑
    $statusMap = [
        'active' => defined('STATUS_ACTIVE') ? STATUS_ACTIVE : 1,
        'inactive' => defined('STATUS_INACTIVE') ? STATUS_INACTIVE : 0,
        'pending' => defined('STATUS_PENDING') ? STATUS_PENDING : 2,
    ];
    $status = $statusMap[$input['status']] ?? (defined('STATUS_INACTIVE') ? STATUS_INACTIVE : 0);

    // 역할 플래그 및 ML_UID 조회
    $rawRole = sanitizeInput($input['role']);
    $roleKey = mb_strtolower($rawRole, 'UTF-8');
    if ($roleKey === 'admin' || $rawRole === '관리자') $rawRole = 'ADMIN';
    if (in_array($roleKey, ['cage','케이지','케이지관리자'])) $rawRole = '케이지관리자';
    if (in_array($roleKey, ['ethics','윤리','윤리관리자'])) $rawRole = '윤리관리자';
    if (in_array($roleKey, ['general','일반','일반사용자'])) $rawRole = '일반사용자';

    $permissions = getRolePermissions($rawRole);
    $ml_uid = DB::queryFirstField("SELECT ML_UID FROM MOUSE_LEVEL_CATE WHERE ML_TITLE = %s LIMIT 1", $rawRole);
    if (!$ml_uid) {
        sendAjaxResponse(false, "역할을 찾을 수 없습니다: {$rawRole}");
    }

    $updatePassword = isset($input['password']) && trim((string)$input['password']) !== '';

    if ($updatePassword) {
        // 비밀번호 변경 포함
        $newHash = hashPassword($input['password']);
        $sql = "UPDATE MOUSE_USERS SET 
            MU_ID = ?,
            MU_NAME = ?,
            MU_EMAIl = ?,
            MU_MP = ?,
            MU_TEL = ?,
            MU_STTS = ?,
            MU_PW = ?,
            MU_EDT_DT = NOW(),
            MU_ADMIN = ?,
            MU_CAGE = ?,
            MU_ETHICS = ?,
            MU_GENERAL = ?,
            ML_UID = ?
            WHERE MU_UID = ?";

        $stmt = DB::$connection->prepare($sql);
        if (!$stmt) throw new Exception('Prepare failed: ' . DB::$connection->error);
        $stmt->bind_param(
            "sssssisiiiiii",
            $loginId, $name, $email, $mobilePhone, $tel,
            $status, $newHash,
            $permissions['is_admin'], $permissions['is_cage'], $permissions['is_ethics'], $permissions['is_general'],
            $ml_uid, $userUid
        );
    } else {
        // 비밀번호 변경 없이
        $sql = "UPDATE MOUSE_USERS SET 
            MU_ID = ?,
            MU_NAME = ?,
            MU_EMAIl = ?,
            MU_MP = ?,
            MU_TEL = ?,
            MU_STTS = ?,
            MU_EDT_DT = NOW(),
            MU_ADMIN = ?,
            MU_CAGE = ?,
            MU_ETHICS = ?,
            MU_GENERAL = ?,
            ML_UID = ?
            WHERE MU_UID = ?";

        $stmt = DB::$connection->prepare($sql);
        if (!$stmt) throw new Exception('Prepare failed: ' . DB::$connection->error);
        $stmt->bind_param(
            "sssssiiiiiii",
            $loginId, $name, $email, $mobilePhone, $tel,
            $status,
            $permissions['is_admin'], $permissions['is_cage'], $permissions['is_ethics'], $permissions['is_general'],
            $ml_uid, $userUid
        );
    }

    if (!$stmt->execute()) {
        $err = $stmt->error; $stmt->close();
        throw new Exception('Execute failed: ' . $err);
    }
    $affected = $stmt->affected_rows; $stmt->close();

    logActivity('USER_UPDATE', "사용자 수정: {$name} (UID: {$userUid})");
    sendAjaxResponse(true, '사용자 정보가 성공적으로 수정되었습니다.', [ 'affected' => $affected ]);

} catch (Exception $e) {
    logActivity('USER_UPDATE_ERROR', '사용자 수정 오류: ' . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
