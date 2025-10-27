<?php
// 현재 사용자 목록 확인
define('SKIP_METHOD_CHECK', true);

// 에러 리포팅 활성화
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 기본 헤더 설정
header('Content-Type: text/html; charset=utf-8');

// 세션 시작
require_once dirname(__DIR__) . '/config/init_global.inc.php';

// 데이터베이스 연결 강제 초기화
if (!DB::$connection) {
    initDB();
    if (!DB::$connection) {
        echo "<h2>데이터베이스 연결 실패</h2>";
        echo "데이터베이스 연결에 실패했습니다. initDB() 함수를 확인해주세요.";
        exit;
    }
}

echo "<h2>현재 사용자 목록 확인</h2>";

try {
    // 1. 데이터베이스 연결 확인
    echo "<h3>1. 데이터베이스 연결 상태</h3>";
    if (DB::$connection) {
        echo "✓ 데이터베이스 연결 성공<br>";
    } else {
        echo "✗ 데이터베이스 연결 실패<br>";
        exit;
    }
    
    // 2. 현재 사용자 목록
    echo "<h3>2. 현재 사용자 목록</h3>";
    $users = DB::queryAllRows("SELECT * FROM MOUSE_USERS ORDER BY MU_UID DESC");
    if (empty($users)) {
        echo "사용자 데이터가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>UID</th><th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>등록일</th><th>역할</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_EMAIl'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_STTS'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_REG_DT'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['ML_UID'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 3. 역할 목록 확인
    echo "<h3>3. 역할 목록</h3>";
    $roles = DB::queryAllRows("SELECT * FROM MOUSE_LEVEL_CATE ORDER BY ML_UID");
    if (empty($roles)) {
        echo "역할 데이터가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>UID</th><th>Title</th><th>Description</th><th>Sort</th><th>Active</th></tr>";
        foreach ($roles as $role) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($role['ML_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($role['ML_TITLE'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($role['ML_DESC'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($role['SORT_ORDER'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($role['IS_ACTIVE'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 4. 간단한 사용자 추가 테스트
    echo "<h3>4. 간단한 사용자 추가 테스트</h3>";
    
    $testUserId = 'test_' . time();
    $testName = '테스트사용자';
    $testEmail = 'test@example.com';
    
    echo "삽입할 사용자 ID: $testUserId<br>";
    
    // 직접 SQL로 삽입
    $sql = "INSERT INTO MOUSE_USERS (
        ML_UID, MU_ID, MU_NAME, MU_EMAIl, MU_MP, MU_TEL, MU_PW, MU_STTS, 
        MU_REG_DT, MU_EDT_DT, MU_IP, MU_ADMIN, MU_CAGE, MU_ETHICS, MU_GENERAL
    ) VALUES (1, %s, %s, %s, %s, %s, %s, 1, NOW(), NOW(), %s, 0, 0, 0, 1)";
    
    DB::query($sql, 
        $testUserId, $testName, $testEmail, '01012345678', '01012345678', 
        password_hash('123456', PASSWORD_DEFAULT), '127.0.0.1'
    );
    
    $insertedId = DB::insertId();
    $affectedRows = DB::affectedRows();
    
    echo "삽입된 ID: $insertedId<br>";
    echo "영향받은 행 수: $affectedRows<br>";
    
    if ($insertedId) {
        echo "✓ 사용자 삽입 성공!<br>";
        
        // 삽입된 사용자 확인
        $insertedUser = DB::queryFirstRow("SELECT * FROM MOUSE_USERS WHERE MU_UID = %i", $insertedId);
        if ($insertedUser) {
            echo "✓ 삽입된 사용자 확인 성공<br>";
            echo "<pre>" . print_r($insertedUser, true) . "</pre>";
        } else {
            echo "✗ 삽입된 사용자 확인 실패<br>";
        }
    } else {
        echo "✗ 사용자 삽입 실패<br>";
        echo "DB 오류: " . DB::getError() . "<br>";
    }
    
} catch (Exception $e) {
    echo "<h3>오류 발생</h3>";
    echo "오류 메시지: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "파일: " . htmlspecialchars($e->getFile()) . "<br>";
    echo "라인: " . $e->getLine() . "<br>";
    echo "DB 오류: " . DB::getError() . "<br>";
}
?>
