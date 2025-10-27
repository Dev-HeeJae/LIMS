<?php
/**
 * 사용자 추가 테스트 스크립트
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

echo "<h2>사용자 추가 테스트</h2>";

try {
    // DB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    echo "<h3>1. 테스트 데이터로 사용자 추가</h3>";
    
    // 테스트 사용자 데이터
    $testUser = [
        'login_id' => 'test_user_' . time(),
        'name' => '테스트 사용자',
        'email' => 'test@example.com',
        'phone' => '010-1234-5678',
        'role' => '일반사용자',
        'status' => 'active'
    ];
    
    echo "테스트 데이터: " . json_encode($testUser, JSON_UNESCAPED_UNICODE) . "<br><br>";
    
    // 역할 테이블에서 ML_UID 조회
    $ml_uid = DB::queryFirstField("SELECT ML_UID FROM MOUSE_LEVEL_CATE WHERE ML_TITLE = %s LIMIT 1", $testUser['role']);
    
    if (!$ml_uid) {
        echo "❌ 역할 '{$testUser['role']}'을 찾을 수 없습니다.<br>";
        
        // 사용 가능한 역할 목록 표시
        $all_roles = DB::queryAllRows("SELECT ML_UID, ML_TITLE FROM MOUSE_LEVEL_CATE");
        echo "사용 가능한 역할:<br>";
        foreach ($all_roles as $role) {
            echo "- {$role['ML_TITLE']} (ID: {$role['ML_UID']})<br>";
        }
        exit;
    }
    
    echo "✓ 역할 '{$testUser['role']}' 찾음 (ML_UID: $ml_uid)<br>";
    
    // 권한 설정
    $permissions = [
        'is_admin' => 0,
        'is_cage' => 0,
        'is_ethics' => 0,
        'is_general' => 1
    ];
    
    // 비밀번호 해시화
    $password = password_hash('123456', PASSWORD_DEFAULT);
    
    // 사용자 추가
    $insertQuery = "INSERT INTO MOUSE_USERS (
        ML_UID, MU_ID, MU_NAME, MU_EMAIl, MU_MP, MU_TEL, MU_PW, MU_STTS, 
        MU_REG_DT, MU_EDT_DT, MU_LAST_LOGIN, MU_IP, MU_ADMIN, MU_CAGE, MU_ETHICS, MU_GENERAL
    ) VALUES (
        %i, %s, %s, %s, %s, %s, %s, %i, NOW(), NOW(), NULL, %s, %i, %i, %i, %i
    )";
    
    DB::query(
        $insertQuery,
        $ml_uid,
        $testUser['login_id'],
        $testUser['name'],
        $testUser['email'],
        $testUser['phone'],
        $testUser['phone'],
        $password,
        1, // 활성 상태
        ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'),
        $permissions['is_admin'],
        $permissions['is_cage'],
        $permissions['is_ethics'],
        $permissions['is_general']
    );
    
    $newUserId = DB::insertId();
    echo "✓ 사용자 추가 성공! 새 사용자 ID: $newUserId<br>";
    
    echo "<h3>2. 추가된 사용자 확인</h3>";
    
    // 추가된 사용자 조회
    $user = DB::queryFirstRow("
        SELECT 
            mu.MU_UID,
            mu.MU_ID,
            mu.MU_NAME,
            mu.MU_EMAIl,
            mu.MU_MP,
            mu.MU_STTS,
            ml.ML_TITLE as ROLE_NAME
        FROM MOUSE_USERS mu
        LEFT JOIN MOUSE_LEVEL_CATE ml ON mu.ML_UID = ml.ML_UID
        WHERE mu.MU_UID = %i
    ", $newUserId);
    
    if ($user) {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>필드</th><th>값</th></tr>";
        echo "<tr><td>ID</td><td>{$user['MU_UID']}</td></tr>";
        echo "<tr><td>로그인 ID</td><td>{$user['MU_ID']}</td></tr>";
        echo "<tr><td>이름</td><td>{$user['MU_NAME']}</td></tr>";
        echo "<tr><td>이메일</td><td>{$user['MU_EMAIl']}</td></tr>";
        echo "<tr><td>전화번호</td><td>{$user['MU_MP']}</td></tr>";
        echo "<tr><td>상태</td><td>" . ($user['MU_STTS'] ? '활성' : '비활성') . "</td></tr>";
        echo "<tr><td>역할</td><td>{$user['ROLE_NAME']}</td></tr>";
        echo "</table>";
    } else {
        echo "❌ 추가된 사용자를 찾을 수 없습니다.";
    }
    
    echo "<br><h3>3. AJAX 테스트</h3>";
    echo "<button onclick='testAjax()'>AJAX 사용자 추가 테스트</button>";
    echo "<div id='ajax-result'></div>";
    
    echo "<script>";
    echo "function testAjax() {";
    echo "  const testData = {";
    echo "    login_id: 'ajax_test_' + Date.now(),";
    echo "    name: 'AJAX 테스트 사용자',";
    echo "    email: 'ajax@example.com',";
    echo "    phone: '010-9999-8888',";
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
    echo "    document.getElementById('ajax-result').innerHTML = '<pre>' + JSON.stringify(data, null, 2) + '</pre>';";
    echo "  })";
    echo "  .catch(error => {";
    echo "    document.getElementById('ajax-result').innerHTML = '<div style=\"color: red;\">오류: ' + error.message + '</div>';";
    echo "  });";
    echo "}";
    echo "</script>";
    
} catch (Exception $e) {
    echo "<div style='color: red;'>오류: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<div>파일: " . htmlspecialchars($e->getFile()) . "</div>";
    echo "<div>라인: " . $e->getLine() . "</div>";
}
?>
