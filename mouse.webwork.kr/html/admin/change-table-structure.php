<?php
/**
 * 테이블 구조 수정 스크립트
 * CREATED_AT을 UPDATED_AT으로 변경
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

echo "<h2>테이블 구조 수정 - CREATED_AT을 UPDATED_AT으로 변경</h2>";

try {
    // DB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    echo "<h3>1. 현재 테이블 구조 확인</h3>";
    
    // 현재 컬럼 확인
    $columns = DB::queryAllRows("SHOW COLUMNS FROM MENU_ITEMS");
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "<td>{$col['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>2. CREATED_AT 컬럼을 UPDATED_AT으로 변경</h3>";
    
    // CREATED_AT 컬럼을 UPDATED_AT으로 변경
    DB::query("ALTER TABLE MENU_ITEMS CHANGE COLUMN CREATED_AT UPDATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    echo "✓ CREATED_AT 컬럼을 UPDATED_AT으로 변경 완료<br>";
    echo "✓ 기본값: CURRENT_TIMESTAMP<br>";
    echo "✓ 업데이트 시 자동 갱신: ON UPDATE CURRENT_TIMESTAMP<br>";
    
    echo "<h3>3. 변경된 테이블 구조 확인</h3>";
    
    // 변경된 컬럼 확인
    $columns = DB::queryAllRows("SHOW COLUMNS FROM MENU_ITEMS");
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "<td>{$col['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<br><h3>4. 수정 완료!</h3>";
    echo "<p>CREATED_AT 컬럼이 UPDATED_AT으로 성공적으로 변경되었습니다.</p>";
    echo "<p>이제 레코드가 업데이트될 때마다 UPDATED_AT이 자동으로 현재 시간으로 갱신됩니다.</p>";
    
    echo "<br><a href='recreate-menu-data.php' class='btn btn-primary'>메뉴 데이터 재생성</a>";
    echo "<br><br>";
    echo "<a href='debug-menu.php' class='btn btn-secondary'>디버깅 페이지로 돌아가기</a>";
    
} catch (Exception $e) {
    echo "<div style='color: red;'>오류: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<div>파일: " . htmlspecialchars($e->getFile()) . "</div>";
    echo "<div>라인: " . $e->getLine() . "</div>";
}
?>
