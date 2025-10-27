<?php
/**
 * 사용자 목록 조회 AJAX
 */

// 기본 헤더 설정
header('Content-Type: application/json');

// 공통 include
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';

// GET 요청 허용 및 로그인 체크 우회
define('SKIP_METHOD_CHECK', true);
define('ALLOW_NON_ADMIN', true);

require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// GET/POST 요청 모두 허용

try {
    // 일반사용자 목록 조회
    $users = DB::queryAllRows(
        "SELECT 
            MU_UID as id,
            MU_NAME as name,
            MU_ID as user_id,
            MU_EMAIL as email,
            MU_TEL as phone
         FROM MOUSE_USERS 
         WHERE MU_STTS = 1
         ORDER BY MU_NAME ASC"
    );
    
    sendAjaxResponse(true, '사용자 목록을 성공적으로 불러왔습니다.', $users);
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
