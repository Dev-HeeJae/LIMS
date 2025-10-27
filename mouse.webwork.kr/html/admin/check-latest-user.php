<?php
// 최신 사용자 확인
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
        exit;
    }
}

echo "<h2>최신 사용자 확인</h2>";

try {
    // 최신 사용자 5명 조회
    echo "<h3>최신 사용자 5명</h3>";
    $latestUsers = DB::queryAllRows("
        SELECT 
            mu.MU_UID, mu.MU_ID, mu.MU_NAME, mu.MU_EMAIl, mu.MU_MP, mu.MU_TEL, 
            mu.MU_STTS, mu.MU_REG_DT, mu.MU_EDT_DT, mu.MU_IP,
            mu.MU_ADMIN, mu.MU_CAGE, mu.MU_ETHICS, mu.MU_GENERAL,
            mlc.ML_TITLE AS ROLE_NAME
        FROM MOUSE_USERS mu
        LEFT JOIN MOUSE_LEVEL_CATE mlc ON mu.ML_UID = mlc.ML_UID
        ORDER BY mu.MU_UID DESC 
        LIMIT 5
    ");
    
    if (empty($latestUsers)) {
        echo "사용자가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>UID</th><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Role</th><th>등록일</th>";
        echo "</tr>";
        
        foreach ($latestUsers as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_EMAIl'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_MP'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_STTS'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['ROLE_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_REG_DT'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 특정 사용자 ID로 검색
    echo "<h3>newuser001 사용자 검색</h3>";
    $specificUser = DB::queryFirstRow("
        SELECT 
            mu.MU_UID, mu.MU_ID, mu.MU_NAME, mu.MU_EMAIl, mu.MU_MP, mu.MU_TEL, 
            mu.MU_STTS, mu.MU_REG_DT, mu.MU_EDT_DT, mu.MU_IP,
            mu.MU_ADMIN, mu.MU_CAGE, mu.MU_ETHICS, mu.MU_GENERAL,
            mlc.ML_TITLE AS ROLE_NAME
        FROM MOUSE_USERS mu
        LEFT JOIN MOUSE_LEVEL_CATE mlc ON mu.ML_UID = mlc.ML_UID
        WHERE mu.MU_ID = %s
    ", 'newuser001');
    
    if ($specificUser) {
        echo "<h4>newuser001 사용자 정보</h4>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        foreach ($specificUser as $key => $value) {
            echo "<tr><td>" . htmlspecialchars($key) . "</td><td>" . htmlspecialchars($value ?? 'NULL') . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: red;'>newuser001 사용자를 찾을 수 없습니다.</p>";
    }
    
} catch (Exception $e) {
    echo "<h3>오류 발생</h3>";
    echo "오류 메시지: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "파일: " . htmlspecialchars($e->getFile()) . "<br>";
    echo "라인: " . $e->getLine() . "<br>";
    echo "DB 오류: " . DB::getError() . "<br>";
}
?>
