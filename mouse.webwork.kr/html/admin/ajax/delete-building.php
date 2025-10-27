<?php
/**
 * 건물 삭제 AJAX 처리
 */

// 에러 리포팅 활성화 (디버깅용)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// 기본 헤더 설정
header('Content-Type: application/json');

// 세션 시작 및 공통 include
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// POST 요청만 허용
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendAjaxResponse(false, '잘못된 요청 방법입니다.');
}

// 로그인 확인
if (!isLoggedIn()) {
    sendAjaxResponse(false, '로그인이 필요합니다.');
}

// 관리자 권한 확인
if (!isAdmin()) {
    sendAjaxResponse(false, '관리자 권한이 필요합니다.');
}

try {
    // 입력 데이터 받기
    $input = $_POST;
    
    // 필수 필드 검증
    validateRequiredFields($input, ['building_id']);
    
    $buildingId = (int)$input['building_id'];
    
    if ($buildingId <= 0) {
        sendAjaxResponse(false, '유효하지 않은 건물 ID입니다.');
    }
    
    // 건물 존재 확인
    $building = DB::queryFirstRow(
        "SELECT CB_UID, CB_NAME FROM CATE_BUILDING WHERE CB_UID = %i", 
        $buildingId
    );
    
    if (!$building) {
        sendAjaxResponse(false, '존재하지 않는 건물입니다.');
    }
    
    // 건물 삭제
    DB::query("DELETE FROM CATE_BUILDING WHERE CB_UID = %i", $buildingId);
    
    logActivity('BUILDING_DELETE', "건물 삭제: {$building['CB_NAME']}");
    sendAjaxResponse(true, '건물이 성공적으로 삭제되었습니다.', [
        'building_id' => $buildingId,
        'building_name' => $building['CB_NAME']
    ]);
    
} catch (Exception $e) {
    logActivity('BUILDING_DELETE_ERROR', '건물 삭제 오류: ' . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
