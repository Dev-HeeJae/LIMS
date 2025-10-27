<?php
/**
 * 역할 테이블 확인 및 데이터 생성 스크립트
 */

// 전역 초기화
require_once dirname(__DIR__) . '/config/init_global.inc.php';
require_once dirname(__DIR__) . '/config/database_meekro.php';

// 관리자 권한 확인
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    die('로그인이 필요합니다.');
}

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    die('관리자 권한이 필요합니다.');
}

echo "<h2>역할 테이블 확인 및 데이터 생성</h2>";

try {
    // DB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    echo "<h3>1. MOUSE_LEVEL_CATE 테이블 확인</h3>";
    
    // 테이블 존재 여부 확인
    $tableExists = DB::queryFirstField("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'MOUSE_LEVEL_CATE'");
    
    if (!$tableExists) {
        echo "❌ MOUSE_LEVEL_CATE 테이블이 존재하지 않습니다.<br>";
        echo "<button onclick='createTable()'>테이블 생성</button>";
        echo "<div id='create-result'></div>";
        exit;
    }
    
    echo "✓ MOUSE_LEVEL_CATE 테이블 존재<br>";
    
    // 현재 역할 데이터 확인
    $roles = DB::queryAllRows("SELECT * FROM MOUSE_LEVEL_CATE ORDER BY ML_UID");
    
    echo "<h3>2. 현재 역할 데이터</h3>";
    if (empty($roles)) {
        echo "❌ 역할 데이터가 없습니다.<br>";
        echo "<button onclick='createRoles()'>기본 역할 생성</button>";
        echo "<div id='role-result'></div>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ML_UID</th><th>ML_TITLE</th><th>ML_DESC</th><th>SORT_ORDER</th><th>IS_ACTIVE</th></tr>";
        foreach ($roles as $role) {
            echo "<tr>";
            echo "<td>{$role['ML_UID']}</td>";
            echo "<td>{$role['ML_TITLE']}</td>";
            echo "<td>" . ($role['ML_DESC'] ?? 'NULL') . "</td>";
            echo "<td>" . ($role['SORT_ORDER'] ?? 'NULL') . "</td>";
            echo "<td>" . (isset($role['IS_ACTIVE']) && $role['IS_ACTIVE'] ? '활성' : '비활성') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<h3>3. 사용자 추가 테스트</h3>";
    echo "<button onclick='testUserAdd()'>사용자 추가 테스트</button>";
    echo "<div id='user-test-result'></div>";
    
    echo "<script>";
    echo "function createTable() {";
    echo "  const resultDiv = document.getElementById('create-result');";
    echo "  resultDiv.innerHTML = '테이블 생성 중...';";
    echo "  ";
    echo "  fetch('create-role-table.php', {";
    echo "    method: 'POST'";
    echo "  })";
    echo "  .then(response => response.text())";
    echo "  .then(data => {";
    echo "    resultDiv.innerHTML = data;";
    echo "  })";
    echo "  .catch(error => {";
    echo "    resultDiv.innerHTML = '<div style=\"color: red;\">오류: ' + error.message + '</div>';";
    echo "  });";
    echo "}";
    echo "";
    echo "function createRoles() {";
    echo "  const resultDiv = document.getElementById('role-result');";
    echo "  resultDiv.innerHTML = '역할 생성 중...';";
    echo "  ";
    echo "  fetch('create-role-data.php', {";
    echo "    method: 'POST'";
    echo "  })";
    echo "  .then(response => response.text())";
    echo "  .then(data => {";
    echo "    resultDiv.innerHTML = data;";
    echo "  })";
    echo "  .catch(error => {";
    echo "    resultDiv.innerHTML = '<div style=\"color: red;\">오류: ' + error.message + '</div>';";
    echo "  });";
    echo "}";
    echo "";
    echo "function testUserAdd() {";
    echo "  const resultDiv = document.getElementById('user-test-result');";
    echo "  resultDiv.innerHTML = '사용자 추가 테스트 중...';";
    echo "  ";
    echo "  const testData = {";
    echo "    login_id: 'test_' + Date.now(),";
    echo "    name: '테스트 사용자',";
    echo "    email: 'test@example.com',";
    echo "    phone: '010-1234-5678',";
    echo "    role: '일반사용자',";
    echo "    status: 'active'";
    echo "  };";
    echo "  ";
    echo "  fetch('ajax/add-user.php', {";
    echo "    method: 'POST',";
    echo "    headers: { 'Content-Type': 'application/json' },";
    echo "    body: JSON.stringify(testData)";
    echo "  })";
    echo "  .then(response => response.json())";
    echo "  .then(data => {";
    echo "    resultDiv.innerHTML = '<pre>' + JSON.stringify(data, null, 2) + '</pre>';";
    echo "  })";
    echo "  .catch(error => {";
    echo "    resultDiv.innerHTML = '<div style=\"color: red;\">오류: ' + error.message + '</div>';";
    echo "  });";
    echo "}";
    echo "</script>";
    
} catch (Exception $e) {
    echo "<div style='color: red;'>오류: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<div>파일: " . htmlspecialchars($e->getFile()) . "</div>";
    echo "<div>라인: " . $e->getLine() . "</div>";
}
?>
