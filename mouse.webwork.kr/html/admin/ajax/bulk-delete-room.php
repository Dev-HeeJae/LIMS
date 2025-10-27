<?php
/**
 * 룸 일괄 삭제 AJAX 처리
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
    validateRequiredFields($input, ['room_ids']);
    
    $roomIds = $input['room_ids'];
    
    if (!is_array($roomIds) || empty($roomIds)) {
        sendAjaxResponse(false, '삭제할 룸을 선택해주세요.');
    }
    
    // 룸 ID 유효성 검증
    $validRoomIds = [];
    foreach ($roomIds as $roomId) {
        $roomId = (int)$roomId;
        if ($roomId > 0) {
            $validRoomIds[] = $roomId;
        }
    }
    
    if (empty($validRoomIds)) {
        sendAjaxResponse(false, '유효하지 않은 룸 ID입니다.');
    }
    
    // 삭제할 룸 정보 조회 (로깅용)
    $rooms = DB::query("SELECT CR_UID, CR_NAME FROM CATE_ROOM WHERE CR_UID IN %li", $validRoomIds);
    
    if (empty($rooms)) {
        sendAjaxResponse(false, '삭제할 룸이 존재하지 않습니다.');
    }
    
    // 룸 일괄 삭제
    $deletedCount = DB::query("DELETE FROM CATE_ROOM WHERE CR_UID IN %li", $validRoomIds);
    
    // 삭제된 룸명 목록 생성
    $deletedRoomNames = array_column($rooms, 'CR_NAME');
    
    logActivity('ROOM_BULK_DELETE', "룸 일괄 삭제: " . implode(', ', $deletedRoomNames));
    sendAjaxResponse(true, '선택한 ' . count($validRoomIds) . '개의 룸이 성공적으로 삭제되었습니다.', [
        'deleted_count' => count($validRoomIds),
        'deleted_rooms' => $deletedRoomNames
    ]);
    
} catch (Exception $e) {
    logActivity('ROOM_BULK_DELETE_ERROR', '룸 일괄 삭제 오류: ' . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
