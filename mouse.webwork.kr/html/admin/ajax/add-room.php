<?php
/**
 * 룸 추가 AJAX 처리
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

// 입력 데이터 받기
$input = $_POST;

// 필수 입력값 검증
$required_fields = ['room_name', 'room_building'];
$missing_fields = [];
foreach ($required_fields as $field) {
    if (!isset($input[$field]) || trim((string)$input[$field]) === '') {
        $missing_fields[] = $field;
    }
}
if (!empty($missing_fields)) {
    $errorMessage = '필수 입력값이 누락되었습니다: ' . implode(', ', $missing_fields);
    sendAjaxResponse(false, $errorMessage);
}

try {
    
    // 건물 존재 확인
    $buildingExists = DB::queryFirstField(
        "SELECT COUNT(*) FROM CATE_BUILDING WHERE CB_UID = %i AND CB_USE = 'Y'", 
        $input['room_building']
    );
    
    if (!$buildingExists) {
        sendAjaxResponse(false, '선택한 건물이 존재하지 않거나 비활성 상태입니다.');
    }
    
    // 룸명 중복 확인 (같은 건물 내에서)
    $existingRoom = DB::queryFirstField(
        "SELECT COUNT(*) FROM CATE_ROOM WHERE CR_NAME = %s AND CB_UID = %i", 
        $input['room_name'],
        $input['room_building']
    );
    
    if ($existingRoom > 0) {
        sendAjaxResponse(false, '같은 건물 내에 이미 존재하는 룸명입니다.');
    }
    
    // 다음 순서 번호 조회
    $nextSequence = DB::queryFirstField("SELECT COALESCE(MAX(CR_SQNC), 0) + 1 FROM CATE_ROOM WHERE CB_UID = %i", $input['room_building']);
    
    // 입력값 정규화
    $room_name = sanitizeInput($input['room_name']);
    $room_building = (int)$input['room_building'];
    $room_layer = isset($input['room_layer']) && $input['room_layer'] !== '' ? (int)$input['room_layer'] : null;
    $room_purpose = sanitizeInput($input['room_purpose'] ?? '');
    $room_description = sanitizeInput($input['room_description'] ?? '');
    
    // 상태 처리
    $room_status = 'N'; // 기본값
    if (isset($input['room_status'])) {
        $statusValue = $input['room_status'];
        if ($statusValue === '1' || $statusValue === 1 || $statusValue === true || $statusValue === 'true') {
            $room_status = 'Y';
        }
    }
    
    // 룸 추가 (prepared statement 사용)
    $sql = "INSERT INTO CATE_ROOM (CR_NAME, CB_UID, CR_LAYER, CR_GROP, CR_USE, CR_REG_DT, CR_SQNC) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = DB::$connection->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . DB::$connection->error);
    }
    
    $stmt->bind_param("sissssi", 
        $room_name, 
        $room_building,
        $room_layer, 
        $room_purpose,
        $room_status, 
        date('YmdHis'), 
        $nextSequence
    );
    
    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        throw new Exception('Execute failed: ' . $err);
    }
    
    $roomId = $stmt->insert_id;
    $stmt->close();
    
    if (!$roomId) {
        throw new Exception('Insert ID를 가져오지 못했습니다.');
    }
    
    logActivity('ROOM_ADD', "룸 추가: {$room_name}");
    sendAjaxResponse(true, '룸이 성공적으로 추가되었습니다.', [
        'room_id' => $roomId,
        'room_name' => $room_name
    ]);
    
} catch (Exception $e) {
    logActivity('ROOM_ADD_ERROR', '룸 추가 오류: ' . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
