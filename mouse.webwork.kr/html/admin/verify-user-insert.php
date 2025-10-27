<?php
// 사용자 삽입 검증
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

echo "<h2>사용자 삽입 검증</h2>";

try {
    // 1. 데이터베이스 연결 확인
    echo "<h3>1. 데이터베이스 연결 상태</h3>";
    if (DB::$connection) {
        echo "✓ 데이터베이스 연결 성공<br>";
    } else {
        echo "✗ 데이터베이스 연결 실패<br>";
        exit;
    }
    
    // 2. 최근 추가된 사용자 확인 (testuser001)
    echo "<h3>2. testuser001 사용자 확인</h3>";
    $testUser = DB::queryFirstRow("SELECT * FROM MOUSE_USERS WHERE MU_ID = %s", 'testuser001');
    if ($testUser) {
        echo "✓ testuser001 사용자 발견<br>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>필드</th><th>값</th></tr>";
        echo "<tr><td>MU_UID</td><td>" . htmlspecialchars($testUser['MU_UID'] ?? 'NULL') . "</td></tr>";
        echo "<tr><td>MU_ID</td><td>" . htmlspecialchars($testUser['MU_ID'] ?? 'NULL') . "</td></tr>";
        echo "<tr><td>MU_NAME</td><td>" . htmlspecialchars($testUser['MU_NAME'] ?? 'NULL') . "</td></tr>";
        echo "<tr><td>MU_EMAIl</td><td>" . htmlspecialchars($testUser['MU_EMAIl'] ?? 'NULL') . "</td></tr>";
        echo "<tr><td>MU_MP</td><td>" . htmlspecialchars($testUser['MU_MP'] ?? 'NULL') . "</td></tr>";
        echo "<tr><td>MU_TEL</td><td>" . htmlspecialchars($testUser['MU_TEL'] ?? 'NULL') . "</td></tr>";
        echo "<tr><td>MU_STTS</td><td>" . htmlspecialchars($testUser['MU_STTS'] ?? 'NULL') . "</td></tr>";
        echo "<tr><td>ML_UID</td><td>" . htmlspecialchars($testUser['ML_UID'] ?? 'NULL') . "</td></tr>";
        echo "<tr><td>MU_REG_DT</td><td>" . htmlspecialchars($testUser['MU_REG_DT'] ?? 'NULL') . "</td></tr>";
        echo "</table>";
    } else {
        echo "✗ testuser001 사용자를 찾을 수 없습니다<br>";
    }
    
    // 3. 최근 5명의 사용자 확인
    echo "<h3>3. 최근 5명의 사용자</h3>";
    $recentUsers = DB::queryAllRows("SELECT * FROM MOUSE_USERS ORDER BY MU_UID DESC LIMIT 5");
    if (empty($recentUsers)) {
        echo "사용자 데이터가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>UID</th><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Role</th><th>등록일</th></tr>";
        foreach ($recentUsers as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_EMAIl'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_MP'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_STTS'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['ML_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_REG_DT'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 4. 역할 테이블 확인
    echo "<h3>4. 역할 테이블 확인</h3>";
    $roles = DB::queryAllRows("SELECT * FROM MOUSE_LEVEL_CATE ORDER BY ML_UID");
    if (empty($roles)) {
        echo "역할 데이터가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>UID</th><th>Title</th><th>Description</th></tr>";
        foreach ($roles as $role) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($role['ML_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($role['ML_TITLE'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($role['ML_DESC'] ?? 'NULL') . "</td>";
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
