<?php
/**
 * AJAX 응답 직접 테스트
 * 브라우저에서 실제 응답을 확인할 수 있는 간단한 테스트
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

echo "<h2>AJAX 응답 직접 테스트</h2>";

// 직접 menu-list.php 실행
echo "<h3>1. menu-list.php 직접 실행 결과</h3>";
echo "<pre>";

// 출력 버퍼링 시작
ob_start();

try {
    // 직접 실행을 위한 상수 정의
    define('SKIP_METHOD_CHECK', true);
    
    // menu-list.php의 로직을 직접 실행
    // ajax_common.php는 이미 database_meekro.php를 포함하므로 중복 포함 방지
    if (!function_exists('sendAjaxResponse')) {
        require_once dirname(__DIR__) . '/config/ajax_common.php';
    }
    
    echo "✓ ajax_common.php 로드 성공\n";
    
    // 테이블 존재 여부 확인
    $has_menu_items = tableExists('MENU_ITEMS');
    $has_menu_categories = tableExists('MENU_CATEGORIES');
    
    echo "MENU_ITEMS 테이블: " . ($has_menu_items ? "존재" : "없음") . "\n";
    echo "MENU_CATEGORIES 테이블: " . ($has_menu_categories ? "존재" : "없음") . "\n";
    
    if ($has_menu_items === 0 || $has_menu_categories === 0) {
        echo "테이블이 없어서 setup_needed 응답을 보냅니다.\n";
        $response = [
            'success' => true,
            'message' => 'setup_needed',
            'data' => ['items' => [], 'setup_needed' => true]
        ];
        echo "응답: " . json_encode($response, JSON_UNESCAPED_UNICODE) . "\n";
    } else {
        echo "테이블이 존재하므로 메뉴 데이터를 조회합니다.\n";
        
        $query = "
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
                COALESCE(mc.CATEGORY_NAME, '미지정') as CATEGORY_NAME
            FROM MENU_ITEMS mi
            LEFT JOIN MENU_CATEGORIES mc ON mi.CATEGORY_ID = mc.CATEGORY_ID
            WHERE mi.IS_ACTIVE = 1
            ORDER BY mc.SORT_ORDER, mi.SORT_ORDER, mi.MENU_ID
        ";
        
        echo "실행할 쿼리: " . $query . "\n";
        
        $rows = getAll($query);
        echo "조회된 행 수: " . count($rows) . "\n";
        
        $response = [
            'success' => true,
            'message' => 'ok',
            'data' => ['items' => $rows]
        ];
        echo "응답: " . json_encode($response, JSON_UNESCAPED_UNICODE) . "\n";
    }
    
} catch (Exception $e) {
    echo "Exception 발생: " . $e->getMessage() . "\n";
    echo "파일: " . $e->getFile() . "\n";
    echo "라인: " . $e->getLine() . "\n";
} catch (Error $e) {
    echo "Error 발생: " . $e->getMessage() . "\n";
    echo "파일: " . $e->getFile() . "\n";
    echo "라인: " . $e->getLine() . "\n";
}

$output = ob_get_clean();
echo $output;
echo "</pre>";

echo "<h3>2. 실제 AJAX 요청 테스트</h3>";
echo "<button onclick='testAjax()'>AJAX 요청 테스트</button>";
echo "<div id='result'></div>";

echo "<script>";
echo "function testAjax() {";
echo "  const resultDiv = document.getElementById('result');";
echo "  resultDiv.innerHTML = '요청 중...';";
echo "  ";
echo "  fetch('ajax/menu-list.php', {";
echo "    method: 'POST',";
echo "    headers: { 'Content-Type': 'application/json' },";
echo "    body: JSON.stringify({})";
echo "  })";
echo "  .then(response => {";
echo "    console.log('Response status:', response.status);";
echo "    console.log('Response ok:', response.ok);";
echo "    console.log('Response headers:', [...response.headers.entries()]);";
echo "    return response.text();";
echo "  })";
echo "  .then(text => {";
echo "    console.log('Raw response text:', text);";
echo "    resultDiv.innerHTML = '<h4>Raw Response:</h4><pre>' + text + '</pre>';";
echo "    ";
echo "    try {";
echo "      const json = JSON.parse(text);";
echo "      console.log('Parsed JSON:', json);";
echo "      resultDiv.innerHTML += '<h4>Parsed JSON:</h4><pre>' + JSON.stringify(json, null, 2) + '</pre>';";
echo "    } catch (e) {";
echo "      console.error('JSON parse error:', e);";
echo "      resultDiv.innerHTML += '<h4 style=\"color: red;\">JSON Parse Error:</h4><pre>' + e.message + '</pre>';";
echo "    }";
echo "  })";
echo "  .catch(error => {";
echo "    console.error('Fetch error:', error);";
echo "    resultDiv.innerHTML = '<div style=\"color: red;\">Fetch Error: ' + error.message + '</div>';";
echo "  });";
echo "}";
echo "</script>";

echo "<h3>3. 브라우저 콘솔 확인</h3>";
echo "<p>F12를 눌러 개발자 도구를 열고 Console 탭에서 자세한 로그를 확인하세요.</p>";
?>
