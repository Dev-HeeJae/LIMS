<?php
// 사용자 테이블 리셋 및 UID 2번부터 시작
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

echo "<h2>사용자 테이블 리셋</h2>";

try {
    // 1. 기존 사용자 데이터 삭제
    echo "<h3>1. 기존 사용자 데이터 삭제</h3>";
    $deleteResult = DB::query("DELETE FROM MOUSE_USERS");
    echo "삭제된 행 수: " . DB::affectedRows() . "<br>";
    
    // 2. AUTO_INCREMENT를 2로 리셋
    echo "<h3>2. AUTO_INCREMENT 리셋</h3>";
    DB::query("ALTER TABLE MOUSE_USERS AUTO_INCREMENT = 2");
    echo "AUTO_INCREMENT가 2로 설정되었습니다.<br>";
    
    // 3. 기본 관리자 사용자 생성 (UID 1)
    echo "<h3>3. 기본 관리자 사용자 생성</h3>";
    
    // ADMIN 역할의 ML_UID 조회
    $admin_ml_uid = DB::queryFirstField("SELECT ML_UID FROM MOUSE_LEVEL_CATE WHERE ML_TITLE = 'ADMIN' LIMIT 1");
    if (!$admin_ml_uid) {
        throw new Exception("ADMIN 역할을 찾을 수 없습니다.");
    }
    
    // 기본 관리자 사용자 삽입
    $admin_sql = "INSERT INTO MOUSE_USERS (
        ML_UID, MU_ID, MU_NAME, MU_EMAIl, MU_MP, MU_TEL, MU_PW, MU_STTS, 
        MU_REG_DT, MU_EDT_DT, MU_LAST_LOGIN, MU_IP, MU_ADMIN, MU_CAGE, MU_ETHICS, MU_GENERAL
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), NULL, ?, ?, ?, ?, ?)";
    
    $stmt = DB::$connection->prepare($admin_sql);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . DB::$connection->error);
    }
    
    $admin_id = 'admin';
    $admin_name = '관리자';
    $admin_email = 'admin@example.com';
    $admin_phone = '010-0000-0000';
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $admin_status = 1;
    $admin_ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $admin_admin = 1;
    $admin_cage = 1;
    $admin_ethics = 1;
    $admin_general = 1;
    
    $stmt->bind_param("issssssisiiii", 
        $admin_ml_uid, $admin_id, $admin_name, $admin_email, $admin_phone, $admin_phone, $admin_password, $admin_status,
        $admin_ip, $admin_admin, $admin_cage, $admin_ethics, $admin_general
    );
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $admin_uid = $stmt->insert_id;
    $stmt->close();
    
    echo "기본 관리자 사용자 생성 완료 (UID: $admin_uid)<br>";
    
    // 4. 현재 상태 확인
    echo "<h3>4. 현재 상태 확인</h3>";
    $users = DB::queryAllRows("SELECT MU_UID, MU_ID, MU_NAME, MU_EMAIl FROM MOUSE_USERS ORDER BY MU_UID");
    
    if (empty($users)) {
        echo "사용자가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>UID</th><th>ID</th><th>Name</th><th>Email</th>";
        echo "</tr>";
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_EMAIl'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<h3>완료!</h3>";
    echo "이제 새로운 사용자를 추가하면 UID 2번부터 시작됩니다.<br>";
    
} catch (Exception $e) {
    echo "<h3>오류 발생</h3>";
    echo "오류 메시지: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "DB 오류: " . DB::getError() . "<br>";
}
?>
