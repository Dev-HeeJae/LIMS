<?php
/**
 * 건물 추가 AJAX 처리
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
$required_fields = ['building_name'];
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
    
    // 건물명 중복 확인
    $existingBuilding = DB::queryFirstField(
        "SELECT COUNT(*) FROM CATE_BUILDING WHERE CB_NAME = %s", 
        $input['building_name']
    );
    
    if ($existingBuilding > 0) {
        sendAjaxResponse(false, '이미 존재하는 건물명입니다.');
    }
    
    // 다음 순서 번호 조회
    $nextSequence = DB::queryFirstField("SELECT COALESCE(MAX(CB_SQNC), 0) + 1 FROM CATE_BUILDING");
    
    // 입력값 정규화
    $building_name = sanitizeInput($input['building_name']);
    $building_location = sanitizeInput($input['building_location'] ?? '');
    $building_height = isset($input['building_height']) ? (int)$input['building_height'] : null;
    // 상태 처리 개선
    $building_status = 'N'; // 기본값
    if (isset($input['building_status'])) {
        $statusValue = $input['building_status'];
        if ($statusValue === '1' || $statusValue === 1 || $statusValue === true || $statusValue === 'true') {
            $building_status = 'Y';
        }
    }
    
    
    // 건물 추가 (prepared statement 사용)
    $sql = "INSERT INTO CATE_BUILDING (CB_NAME, CB_LOCATION, CB_LAYER, CB_USE, CB_REG_DT, CB_SQNC) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = DB::$connection->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . DB::$connection->error);
    }
    
    $stmt->bind_param("ssiisi", 
        $building_name, 
        $building_location, 
        $building_height, 
        $building_status, 
        date('YmdHis'), 
        $nextSequence
    );
    
    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        throw new Exception('Execute failed: ' . $err);
    }
    
    $buildingId = $stmt->insert_id;
    $stmt->close();
    
    if (!$buildingId) {
        throw new Exception('Insert ID를 가져오지 못했습니다.');
    }
    
    logActivity('BUILDING_ADD', "건물 추가: {$building_name}");
    sendAjaxResponse(true, '건물이 성공적으로 추가되었습니다.', [
        'building_id' => $buildingId,
        'building_name' => $building_name
    ]);
    
} catch (Exception $e) {
    logActivity('BUILDING_ADD_ERROR', '건물 추가 오류: ' . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
