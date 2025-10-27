<?php
// 직접 데이터베이스 확인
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

echo "<h2>데이터베이스 직접 확인</h2>";

try {
    // 최신 사용자 3명 조회
    echo "<h3>최신 사용자 3명</h3>";
    $users = DB::queryAllRows("
        SELECT 
            mu.MU_UID, mu.MU_ID, mu.MU_NAME, mu.MU_EMAIl, mu.MU_MP, mu.MU_TEL, 
            mu.MU_STTS, mu.MU_REG_DT, mu.MU_EDT_DT,
            mlc.ML_TITLE AS ROLE_NAME
        FROM MOUSE_USERS mu
        LEFT JOIN MOUSE_LEVEL_CATE mlc ON mu.ML_UID = mlc.ML_UID
        ORDER BY mu.MU_UID DESC 
        LIMIT 3
    ");
    
    if (empty($users)) {
        echo "사용자가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>UID</th><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Role</th><th>등록일</th>";
        echo "</tr>";
        
        foreach ($users as $user) {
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
    
} catch (Exception $e) {
    echo "<h3>오류 발생</h3>";
    echo "오류 메시지: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "DB 오류: " . DB::getError() . "<br>";
}
?>
