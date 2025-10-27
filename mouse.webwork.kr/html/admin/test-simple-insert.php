<?php
// 간단한 사용자 삽입 테스트
define('SKIP_METHOD_CHECK', true);

// 에러 리포팅 활성화
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 기본 헤더 설정
header('Content-Type: text/html; charset=utf-8');

// 세션 시작
require_once dirname(__DIR__) . '/config/init_global.inc.php';

echo "<h2>간단한 사용자 삽입 테스트</h2>";

try {
    // 1. 데이터베이스 연결 확인
    echo "<h3>1. 데이터베이스 연결 상태</h3>";
    if (DB::$connection) {
        echo "✓ 데이터베이스 연결 성공<br>";
    } else {
        echo "✗ 데이터베이스 연결 실패<br>";
        exit;
    }
    
    // 2. 현재 사용자 수 확인
    echo "<h3>2. 삽입 전 사용자 수</h3>";
    $beforeCount = DB::queryFirstField("SELECT COUNT(*) FROM MOUSE_USERS");
    echo "현재 사용자 수: $beforeCount<br>";
    
    // 3. 간단한 사용자 삽입 테스트
    echo "<h3>3. 사용자 삽입 테스트</h3>";
    
    $testUserId = 'test_' . time();
    $testName = '테스트사용자';
    $testEmail = 'test@example.com';
    
    echo "삽입할 사용자 ID: $testUserId<br>";
    
    // 직접 SQL로 삽입
    $sql = "INSERT INTO MOUSE_USERS (
        ML_UID, MU_ID, MU_NAME, MU_EMAIl, MU_MP, MU_TEL, MU_PW, MU_STTS, 
        MU_REG_DT, MU_EDT_DT, MU_IP, MU_ADMIN, MU_CAGE, MU_ETHICS, MU_GENERAL
    ) VALUES (1, %s, %s, %s, %s, %s, %s, 1, NOW(), NOW(), %s, 0, 0, 0, 1)";
    
    echo "실행할 SQL: " . htmlspecialchars($sql) . "<br>";
    
    DB::query($sql, 
        $testUserId, $testName, $testEmail, '01012345678', '01012345678', 
        password_hash('123456', PASSWORD_DEFAULT), '127.0.0.1'
    );
    
    $insertedId = DB::insertId();
    $affectedRows = DB::affectedRows();
    
    echo "삽입된 ID: $insertedId<br>";
    echo "영향받은 행 수: $affectedRows<br>";
    
    // 4. 삽입 후 사용자 수 확인
    echo "<h3>4. 삽입 후 사용자 수</h3>";
    $afterCount = DB::queryFirstField("SELECT COUNT(*) FROM MOUSE_USERS");
    echo "삽입 후 사용자 수: $afterCount<br>";
    
    if ($afterCount > $beforeCount) {
        echo "✓ 사용자 삽입 성공!<br>";
        
        // 5. 삽입된 사용자 확인
        echo "<h3>5. 삽입된 사용자 확인</h3>";
        $insertedUser = DB::queryFirstRow("SELECT * FROM MOUSE_USERS WHERE MU_ID = %s", $testUserId);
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
    
    // 6. 최근 사용자 목록
    echo "<h3>6. 최근 사용자 목록 (최근 5명)</h3>";
    $recentUsers = DB::query("SELECT MU_UID, MU_ID, MU_NAME, MU_EMAIl, MU_REG_DT FROM MOUSE_USERS ORDER BY MU_UID DESC LIMIT 5");
    if (empty($recentUsers)) {
        echo "사용자 데이터가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>UID</th><th>ID</th><th>Name</th><th>Email</th><th>등록일</th></tr>";
        foreach ($recentUsers as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_EMAIl'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_REG_DT'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<h3>오류 발생</h3>";
    echo "오류 메시지: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "파일: " . htmlspecialchars($e->getFile()) . "<br>";
    echo "라인: " . $e->getLine() . "<br>";
    echo "DB 오류: " . DB::getError() . "<br>";
}
?>
