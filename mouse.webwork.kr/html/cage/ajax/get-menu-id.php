<?php
// 에러 리포팅 비활성화 (운영 기본)
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
define('SKIP_METHOD_CHECK', true); // GET 허용
define('ALLOW_NON_ADMIN', true);   // 비관리자 허용(권한은 아래에서 체크)
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// 권한 확인: 케이지 관리자 또는 관리자 허용
if (!isAdmin() && !isCageManager()) {
    sendAjaxResponse(false, '권한이 없습니다.');
}

try {
    $url = $_GET['url'] ?? '/cage/cage-assignment.php';
    // 상위경로 방지 및 정규화 (두 형태 모두 매칭: '/cage/...' 와 'cage/...')
    $url = trim((string)$url);
    $url = str_replace('..', '', $url);
    $url_with = '/' . ltrim($url, '/');
    $url_without = ltrim($url, '/');

    // MENU_ITEMS에서 URL 매칭 (슬래시 유무 모두 지원), 활성 메뉴만
    $row = DB::queryFirstRow(
        "SELECT MENU_ID FROM MENU_ITEMS 
         WHERE IS_ACTIVE = 1 
           AND (MENU_URL = %s OR MENU_URL = %s)
         ORDER BY MENU_ID LIMIT 1",
        $url_with, $url_without
    );

    if ($row && !empty($row['MENU_ID'])) {
        sendAjaxResponse(true, 'ok', [ 'menu_id' => (int)$row['MENU_ID'] ]);
    } else {
        sendAjaxResponse(false, '메뉴가 없습니다.');
    }
} catch (Exception $e) {
    sendAjaxResponse(false, '오류: ' . $e->getMessage());
}
