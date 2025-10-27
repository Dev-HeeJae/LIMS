<?php
// 에러 리포팅 비활성화
error_reporting(0);
ini_set('display_errors', 0);

// 기본 헤더 설정
header('Content-Type: application/json');

// 세션 시작 및 공통 include
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
define('SKIP_METHOD_CHECK', true); // POST 허용
define('ALLOW_NON_ADMIN', true);   // 비관리자 허용(권한은 아래에서 체크)
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// 권한 확인
if (!isAdmin() && !isCageManager()) {
    sendAjaxResponse(false, '관리자 또는 케이지관리자 권한이 필요합니다.');
}

try {
    $approvalId = $_POST['approval_id'] ?? null;
    
    if (!$approvalId) {
        sendAjaxResponse(false, '승인번호 ID가 필요합니다.');
    }
    
    // 트랜잭션 시작
    DB::startTransaction();
    
    try {
        // 해당 승인번호의 모든 케이지 할당 삭제
        $deleteQuery = "DELETE FROM IACUC_CAGE WHERE IM_UID = %d";
        $affectedRows = DB::query($deleteQuery, $approvalId);
        
        // 트랜잭션 커밋
        DB::commit();
        
        sendAjaxResponse(true, '케이지 할당이 성공적으로 취소되었습니다.', [
            'affected_rows' => $affectedRows
        ]);
        
    } catch (Exception $e) {
        // 트랜잭션 롤백
        DB::rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
