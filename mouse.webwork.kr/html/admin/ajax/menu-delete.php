<?php
// 메뉴 삭제 (AJAX)
// 오류 출력 방지
error_reporting(0);
ini_set('display_errors', 0);

// 출력 버퍼링 시작
ob_start();

try {
    require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
    require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

    validateRequiredFields($input, ['MENU_ID']);
    $menu_id = (int)$input['menu_id'];

    // 하위 메뉴 존재 여부 확인
    $child = getVal("SELECT COUNT(*) FROM MENU_ITEMS WHERE PARENT_MENU_ID = %i", $menu_id);
    if ((int)$child > 0) {
        sendAjaxResponse(false, '하위 메뉴가 있어 삭제할 수 없습니다.');
    }

    indb('MENU_ITEMS', null, 'MENU_ID = %i', $menu_id, 'delete');
    sendAjaxResponse(true, '삭제되었습니다.');
    
} catch (Exception $e) {
    ob_clean();
    sendAjaxResponse(false, '삭제 오류: ' . $e->getMessage());
} catch (Error $e) {
    ob_clean();
    sendAjaxResponse(false, 'PHP 오류: ' . $e->getMessage());
}
?>


