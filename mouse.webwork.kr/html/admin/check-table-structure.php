<?php
/**
 * 테이블 구조 확인 스크립트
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

echo "<h2>테이블 구조 확인</h2>";

try {
    // DB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    echo "<h3>1. MENU_CATEGORIES 테이블 구조</h3>";
    $columns = DB::queryAllRows("DESCRIBE MENU_CATEGORIES");
    if (!empty($columns)) {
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
    } else {
        echo "테이블이 존재하지 않습니다.";
    }
    
    echo "<h3>2. MENU_ITEMS 테이블 구조</h3>";
    $columns = DB::queryAllRows("DESCRIBE MENU_ITEMS");
    if (!empty($columns)) {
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
    } else {
        echo "테이블이 존재하지 않습니다.";
    }
    
    echo "<h3>3. 현재 데이터 확인</h3>";
    
    // 카테고리 데이터 확인
    $categories = DB::queryAllRows("SELECT * FROM MENU_CATEGORIES LIMIT 5");
    echo "<h4>MENU_CATEGORIES 데이터 (최대 5개):</h4>";
    if (!empty($categories)) {
        echo "<pre>" . print_r($categories, true) . "</pre>";
    } else {
        echo "데이터가 없습니다.";
    }
    
    // 메뉴 아이템 데이터 확인
    $menus = DB::queryAllRows("SELECT * FROM MENU_ITEMS LIMIT 5");
    echo "<h4>MENU_ITEMS 데이터 (최대 5개):</h4>";
    if (!empty($menus)) {
        echo "<pre>" . print_r($menus, true) . "</pre>";
    } else {
        echo "데이터가 없습니다.";
    }
    
} catch (Exception $e) {
    echo "<div style='color: red;'>오류: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<div>파일: " . htmlspecialchars($e->getFile()) . "</div>";
    echo "<div>라인: " . $e->getLine() . "</div>";
}
?>
