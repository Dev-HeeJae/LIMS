<?php
// 메뉴 목록 조회 (AJAX)
// 오류 출력 방지
error_reporting(0);
ini_set('display_errors', 0);

// 출력 버퍼링 시작 (오류 메시지 캐치)
ob_start();

try {
    require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
    require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

    // 테이블 존재 여부 확인
    $has_menu_items = tableExists('MENU_ITEMS');
    $has_menu_categories = tableExists('MENU_CATEGORIES');

    if ($has_menu_items === 0 || $has_menu_categories === 0) {
        sendAjaxResponse(true, 'setup_needed', ['items' => [], 'setup_needed' => true]);
    }

    // 검색 및 필터 파라미터 처리
    $searchTerm = $input['q'] ?? '';
    $categoryId = $input['category_id'] ?? '';
    $isCommon = $input['is_common'] ?? '';
    
    // 기본 쿼리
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
    ";
    
    $params = [];
    
    // 검색어 필터
    if (!empty($searchTerm)) {
        $query .= " AND (mi.MENU_NAME LIKE %ss OR mi.MENU_URL LIKE %ss)";
        $searchPattern = '%' . $searchTerm . '%';
        $params[] = $searchPattern;
        $params[] = $searchPattern;
    }
    
    // 카테고리 필터
    if (!empty($categoryId)) {
        $query .= " AND mi.CATEGORY_ID = %i";
        $params[] = (int)$categoryId;
    }
    
    // 공통 여부 필터
    if ($isCommon !== '') {
        $query .= " AND mi.IS_COMMON = %i";
        $params[] = (int)$isCommon;
    }
    
    // 정렬 추가
    $query .= " ORDER BY mc.SORT_ORDER, mi.SORT_ORDER, mi.MENU_ID";

    // 파라미터가 있으면 바인딩, 없으면 직접 실행
    if (!empty($params)) {
        $rows = DB::query($query, ...$params);
    } else {
        $rows = DB::query($query);
    }
    
    // 결과를 배열로 변환
    $menuList = [];
    if ($rows) {
        foreach ($rows as $row) {
            $menuList[] = $row;
        }
    }
    
    // 디버깅 정보 추가
    $debug_info = [
        'searchTerm' => $searchTerm,
        'categoryId' => $categoryId,
        'isCommon' => $isCommon,
        'paramCount' => count($params),
        'resultCount' => count($menuList)
    ];
    
    sendAjaxResponse(true, 'ok', ['items' => $menuList, 'debug' => $debug_info]);
    
} catch (Exception $e) {
    // 출력 버퍼 정리
    ob_clean();
    sendAjaxResponse(false, '목록 조회 오류: ' . $e->getMessage());
} catch (Error $e) {
    // 출력 버퍼 정리
    ob_clean();
    sendAjaxResponse(false, 'PHP 오류: ' . $e->getMessage());
}
?>


