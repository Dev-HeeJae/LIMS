<?php
// 에러 리포팅 활성화 (디버깅용)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// 기본 헤더 설정
header('Content-Type: application/json');

// 세션 시작 및 공통 include
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
define('SKIP_METHOD_CHECK', true); // GET 허용
define('ALLOW_NON_ADMIN', true);   // 비관리자 허용(권한은 아래에서 체크)
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// 권한 확인
if (!isAdmin() && !isCageManager()) {
    sendAjaxResponse(false, '관리자 또는 케이지관리자 권한이 필요합니다.');
}

try {
    // 룸 목록 조회
    $query = "
        SELECT 
            CR_UID as id,
            CR_NAME as name,
            CB.CB_NAME as building_name
        FROM CATE_ROOM CR
        LEFT JOIN CATE_BUILDING CB ON CR.CB_UID = CB.CB_UID
        ORDER BY CB.CB_NAME, CR.CR_NAME
    ";
    
    $rooms = DB::queryAllRows($query);
    
    // 결과 반환
    sendAjaxResponse(true, '룸 목록을 성공적으로 불러왔습니다.', $rooms);
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
