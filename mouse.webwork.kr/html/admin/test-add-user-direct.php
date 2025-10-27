<?php
// add-user.php 직접 테스트
define('SKIP_METHOD_CHECK', true);

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/html; charset=utf-8');

require_once dirname(__DIR__) . '/config/init_global.inc.php';

if (!DB::$connection) {
    initDB();
    if (!DB::$connection) {
        echo "<h2>데이터베이스 연결 실패</h2>";
        exit;
    }
}

// 필요한 함수들 정의 (functions.php에서 가져옴)
if (!function_exists('getRolePermissions')) {
    function getRolePermissions($role) {
        switch ($role) {
            case 'ADMIN':
                return ['is_admin' => true, 'is_cage' => true, 'is_ethics' => true, 'is_general' => true];
            case '케이지관리자':
                return ['is_admin' => false, 'is_cage' => true, 'is_ethics' => false, 'is_general' => false];
            case '윤리관리자':
                return ['is_admin' => false, 'is_cage' => false, 'is_ethics' => true, 'is_general' => false];
            case '일반사용자':
                return ['is_admin' => false, 'is_cage' => false, 'is_ethics' => false, 'is_general' => true];
            default:
                return ['is_admin' => false, 'is_cage' => false, 'is_ethics' => false, 'is_general' => true];
        }
    }
}

if (!function_exists('sanitizeInput')) {
    function sanitizeInput($input) {
        return trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8'));
    }
}

if (!function_exists('hashPassword')) {
    function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
}

echo "<h2>add-user.php 직접 테스트</h2>";

// 테스트 데이터
$testInput = [
    'login_id' => 'testuser999',
    'name' => '테스트사용자999',
    'email' => 'test999@example.com',
    'phone' => '010-9999-9999',
    'role' => '일반사용자',
    'status' => 'active'
];

echo "<h3>테스트 데이터</h3>";
echo "<pre>" . json_encode($testInput, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";

// add-user.php의 로직을 직접 실행
try {
    // 입력값 정규화
    $raw_role = trim($testInput['role']);
    $role_key = mb_strtolower($raw_role, 'UTF-8');
    if ($role_key === 'admin') $raw_role = 'ADMIN';
    if (in_array($role_key, ['cage','케이지','케이지관리자'])) $raw_role = '케이지관리자';
    if (in_array($role_key, ['ethics','윤리','윤리관리자'])) $raw_role = '윤리관리자';
    if (in_array($role_key, ['general','일반','일반사용자'])) $raw_role = '일반사용자';

    echo "<h3>역할 변환 결과</h3>";
    echo "원본: {$testInput['role']} → 변환: $raw_role<br>";

    // 역할에 따른 권한 설정
    $permissions = getRolePermissions($raw_role);
    
    // 상태 값 변환
    $status_map = [
        'active' => defined('STATUS_ACTIVE') ? STATUS_ACTIVE : 1,
        'pending' => defined('STATUS_PENDING') ? STATUS_PENDING : 2,
    ];
    $status = $status_map[$testInput['status']] ?? (defined('STATUS_INACTIVE') ? STATUS_INACTIVE : 0);
    
    // 사용자 로그인 ID 수집 및 중복 처리
    $user_id = sanitizeInput($testInput['login_id']);
    $original_id = $user_id;
    $suffix = 1;
    while (DB::queryFirstField("SELECT COUNT(*) FROM MOUSE_USERS WHERE MU_ID = %s", $user_id) > 0) {
        $user_id = $original_id . '_' . $suffix++;
        if ($suffix > 50) {
            throw new Exception('사용자 ID를 생성하는 데 실패했습니다.');
        }
    }
    
    // 텍스트 필드 정규화
    $name = sanitizeInput($testInput['name']);
    $email = sanitizeInput($testInput['email']);
    
    $mobile_phone = preg_replace('/[^0-9]/', '', sanitizeInput($testInput['phone'] ?? ''));
    $tel = preg_replace('/[^0-9]/', '', sanitizeInput($testInput['phone'] ?? ''));
    
    echo "<h3>처리된 데이터</h3>";
    echo "<pre>";
    echo "user_id: '$user_id'\n";
    echo "name: '$name'\n";
    echo "email: '$email'\n";
    echo "mobile_phone: '$mobile_phone'\n";
    echo "tel: '$tel'\n";
    echo "status: $status\n";
    echo "permissions: " . json_encode($permissions) . "\n";
    echo "</pre>";

    // 역할 테이블에서 ML_UID 조회
    $ml_uid = DB::queryFirstField("SELECT ML_UID FROM MOUSE_LEVEL_CATE WHERE ML_TITLE = %s LIMIT 1", $raw_role);
    echo "<h3>역할 조회 결과</h3>";
    echo "raw_role: $raw_role<br>";
    echo "ml_uid: $ml_uid<br>";

    if (!$ml_uid) {
        throw new Exception("역할을 찾을 수 없습니다: $raw_role");
    }

    // 비밀번호 해시화
    $password = hashPassword('123456');
    
    echo "<h3>삽입 시도</h3>";
    
    // 직접 SQL 쿼리 사용
    $sql = "INSERT INTO MOUSE_USERS (
        ML_UID, MU_ID, MU_NAME, MU_EMAIl, MU_MP, MU_TEL, MU_PW, MU_STTS, 
        MU_REG_DT, MU_EDT_DT, MU_IP, MU_ADMIN, MU_CAGE, MU_ETHICS, MU_GENERAL
    ) VALUES (%i, %s, %s, %s, %s, %s, %s, %i, NOW(), NOW(), %s, %i, %i, %i, %i)";
    
    echo "SQL: $sql<br>";
    echo "매개변수: ml_uid=$ml_uid, user_id=$user_id, name=$name, email=$email, mobile_phone=$mobile_phone, tel=$tel, password=..., status=$status<br>";
    
    // 쿼리 실행
    DB::query($sql, 
        $ml_uid, $user_id, $name, $email, $mobile_phone, $tel, $password, $status,
        $_SERVER['REMOTE_ADDR'] ?? '', 
        (int)$permissions['is_admin'], (int)$permissions['is_cage'], 
        (int)$permissions['is_ethics'], (int)$permissions['is_general']
    );
    
    $insertedId = DB::insertId();
    $affectedRows = DB::affectedRows();
    
    echo "<h3>삽입 결과</h3>";
    echo "Inserted ID: $insertedId<br>";
    echo "Affected rows: $affectedRows<br>";
    echo "DB Error: " . DB::getError() . "<br>";
    
    if ($insertedId) {
        // 삽입된 사용자 확인
        $checkUser = DB::queryFirstRow("SELECT * FROM MOUSE_USERS WHERE MU_UID = %i", $insertedId);
        if ($checkUser) {
            echo "<h3>삽입된 사용자 데이터</h3>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            foreach ($checkUser as $key => $value) {
                echo "<tr><td>$key</td><td>" . htmlspecialchars($value ?? 'NULL') . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: red;'>삽입된 사용자를 찾을 수 없습니다.</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<h3>오류 발생</h3>";
    echo "오류 메시지: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "DB 오류: " . DB::getError() . "<br>";
}
?>
