<?php
/**
 * 메뉴 리스트 디버깅 스크립트
 * 브라우저에서 직접 확인할 수 있는 디버깅 정보 제공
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

echo "<h2>메뉴 리스트 디버깅</h2>";

try {
    // 직접 실행을 위한 상수 정의
    define('SKIP_METHOD_CHECK', true);
    
    // DB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    // 함수 중복 선언 방지
    if (!function_exists('sendAjaxResponse')) {
        require_once dirname(__DIR__) . '/config/ajax_common.php';
    }
    
    echo "<h3>1. 데이터베이스 연결 상태</h3>";
    echo "✓ 데이터베이스 연결 성공<br>";
    
    // 테이블 존재 여부 확인
    echo "<h3>2. 테이블 존재 여부</h3>";
    $has_menu_items = tableExists('MENU_ITEMS');
    $has_menu_categories = tableExists('MENU_CATEGORIES');
    
    echo "MENU_ITEMS 테이블: " . ($has_menu_items ? "존재" : "없음") . "<br>";
    echo "MENU_CATEGORIES 테이블: " . ($has_menu_categories ? "존재" : "없음") . "<br>";
    
    if (!$has_menu_items || !$has_menu_categories) {
        echo "<div style='color: red;'>테이블이 없습니다. <a href='setup_menu_tables.php'>테이블 초기화</a>를 실행하세요.</div>";
        exit;
    }
    
    // 카테고리 목록 확인
    echo "<h3>3. 카테고리 목록</h3>";
    $categories = DB::queryAllRows("SELECT * FROM MENU_CATEGORIES ORDER BY SORT_ORDER");
    if (empty($categories)) {
        echo "카테고리가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>이름</th><th>설명</th><th>정렬</th><th>활성</th></tr>";
        foreach ($categories as $cat) {
            echo "<tr>";
            echo "<td>{$cat['CATEGORY_ID']}</td>";
            echo "<td>{$cat['CATEGORY_NAME']}</td>";
            echo "<td>{$cat['CATEGORY_DESC']}</td>";
            echo "<td>{$cat['SORT_ORDER']}</td>";
            echo "<td>" . ($cat['IS_ACTIVE'] ? '활성' : '비활성') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 메뉴 아이템 목록 확인
    echo "<h3>4. 메뉴 아이템 목록</h3>";
    $menus = DB::queryAllRows("
        SELECT 
            mi.MENU_ID,
            mi.CATEGORY_ID,
            mi.MENU_NAME,
            mi.MENU_URL,
            mi.MENU_ICON,
            mi.PARENT_MENU_ID,
            mi.MENU_LEVEL,
            mi.SORT_ORDER,
            mi.IS_ACTIVE,
            mi.IS_COMMON,
            mc.CATEGORY_NAME
        FROM MENU_ITEMS mi
        LEFT JOIN MENU_CATEGORIES mc ON mi.CATEGORY_ID = mc.CATEGORY_ID
        ORDER BY mc.SORT_ORDER, mi.SORT_ORDER, mi.MENU_ID
    ");
    
    if (empty($menus)) {
        echo "메뉴 아이템이 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>카테고리</th><th>메뉴명</th><th>URL</th><th>아이콘</th><th>정렬</th><th>활성</th><th>공통</th></tr>";
        foreach ($menus as $menu) {
            echo "<tr>";
            echo "<td>{$menu['MENU_ID']}</td>";
            echo "<td>{$menu['CATEGORY_NAME']}</td>";
            echo "<td>{$menu['MENU_NAME']}</td>";
            echo "<td>{$menu['MENU_URL']}</td>";
            echo "<td>{$menu['MENU_ICON']}</td>";
            echo "<td>{$menu['SORT_ORDER']}</td>";
            echo "<td>" . ($menu['IS_ACTIVE'] ? '활성' : '비활성') . "</td>";
            echo "<td>" . ($menu['IS_COMMON'] ? '예' : '아니오') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // AJAX 응답 테스트
    echo "<h3>5. AJAX 응답 테스트</h3>";
    echo "<button onclick='testAjax()'>AJAX 테스트</button>";
    echo "<div id='ajax-result'></div>";
    
    echo "<script>";
    echo "function testAjax() {";
    echo "  fetch('ajax/menu-list.php', {";
    echo "    method: 'POST',";
    echo "    headers: { 'Content-Type': 'application/json' },";
    echo "    body: JSON.stringify({})";
    echo "  })";
    echo "  .then(response => {";
    echo "    console.log('Response status:', response.status);";
    echo "    console.log('Response headers:', response.headers);";
    echo "    return response.text();";
    echo "  })";
    echo "  .then(text => {";
    echo "    console.log('Raw response:', text);";
    echo "    document.getElementById('ajax-result').innerHTML = '<pre>' + text + '</pre>';";
    echo "    try {";
    echo "      const json = JSON.parse(text);";
    echo "      console.log('Parsed JSON:', json);";
    echo "    } catch (e) {";
    echo "      console.error('JSON parse error:', e);";
    echo "    }";
    echo "  })";
    echo "  .catch(error => {";
    echo "    console.error('Fetch error:', error);";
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
