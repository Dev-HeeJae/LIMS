<?php
// 빈 사용자 정리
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

echo "<h2>빈 사용자 정리</h2>";

try {
    // 1. 빈 사용자 찾기
    echo "<h3>1. 빈 사용자 찾기</h3>";
    $emptyUsers = DB::queryAllRows("SELECT * FROM MOUSE_USERS WHERE MU_ID = '' OR MU_ID IS NULL OR MU_NAME = '' OR MU_NAME IS NULL");
    
    if (empty($emptyUsers)) {
        echo "빈 사용자가 없습니다.<br>";
    } else {
        echo "빈 사용자 " . count($emptyUsers) . "명 발견:<br>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>UID</th><th>ID</th><th>Name</th><th>Email</th><th>Status</th></tr>";
        foreach ($emptyUsers as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_EMAIl'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_STTS'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // 2. 빈 사용자 삭제
        echo "<h3>2. 빈 사용자 삭제</h3>";
        $deletedCount = 0;
        foreach ($emptyUsers as $user) {
            $uid = $user['MU_UID'];
            DB::query("DELETE FROM MOUSE_USERS WHERE MU_UID = %i", $uid);
            $deletedCount++;
            echo "UID $uid 삭제 완료<br>";
        }
        echo "총 $deletedCount 명의 빈 사용자를 삭제했습니다.<br>";
    }
    
    // 3. 정리 후 사용자 목록
    echo "<h3>3. 정리 후 사용자 목록</h3>";
    $remainingUsers = DB::queryAllRows("SELECT * FROM MOUSE_USERS ORDER BY MU_UID DESC LIMIT 10");
    if (empty($remainingUsers)) {
        echo "사용자 데이터가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>UID</th><th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>등록일</th></tr>";
        foreach ($remainingUsers as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_EMAIl'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_STTS'] ?? 'NULL') . "</td>";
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
