<?php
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

// 관리자 또는 케이지 관리자 권한 확인
if (!isAdmin() && !isCageManager()) {
    sendAjaxResponse(false, '관리자 또는 케이지 관리자 권한이 필요합니다.');
}

try {
    // 입력 데이터 받기
    $input = $_POST;
    
    
    $rackName = trim($input['rack_name'] ?? '');
    $rackSize = trim($input['rack_size'] ?? '');
    $roomId = $input['room_id'] ?? null;
    $rackStatus = $input['rack_status'] ?? '0';
    
    // 필수 필드 검증
    if (empty($rackName)) {
        sendAjaxResponse(false, '랙 이름은 필수 입력 항목입니다.');
    }
    
    if (empty($rackSize)) {
        sendAjaxResponse(false, '총 케이지 공간은 필수 입력 항목입니다.');
    }
    
    if (empty($roomId)) {
        sendAjaxResponse(false, '룸 선택은 필수입니다.');
    }
    
    // 랙명 중복 확인
    $existingRack = DB::queryFirstRow(
        "SELECT CRK_UID FROM CATE_RACK WHERE CRK_NAME = %s",
        $rackName
    );
    
    if ($existingRack) {
        sendAjaxResponse(false, '이미 존재하는 랙 이름입니다.');
    }

    // 상태 처리
    $status = '0';
    if ($rackStatus === '1' || $rackStatus === 1 || $rackStatus === true || $rackStatus === 'true') {
        $status = '1';
    }
    
    // 룸 ID 처리
    $room = (int)$roomId;
    
    
    // 랙 추가 - 직접 mysqli 사용
    try {
        // 데이터베이스 연결
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_error) {
            throw new Exception("Connection failed: " . $mysqli->connect_error);
        }
        
        // SQL 쿼리 준비
        $stmt = $mysqli->prepare("INSERT INTO CATE_RACK (CRK_NAME, CRK_SIZE, SRK_SQNC, CR_UID, CRK_USE) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $mysqli->error);
        }
        
        // 파라미터 바인딩
        $stmt->bind_param("sssis", $rackName, $rackSize, $null, $room, $status);
        $null = null; // SRK_SQNC는 NULL
        
        // 쿼리 실행
        $result = $stmt->execute();
        
        if ($result) {
            $rackId = $mysqli->insert_id;
            $stmt->close();
            
            // 랙 크기에서 케이지 개수 계산 (예: "3x5" -> 15개)
            $cageCount = 0;
            if (preg_match('/(\d+)x(\d+)/i', $rackSize, $matches)) {
                $rows = (int)$matches[1];
                $cols = (int)$matches[2];
                $cageCount = $rows * $cols;
            }
            
            // 케이지 생성
            if ($cageCount > 0) {
                $cageStmt = $mysqli->prepare("INSERT INTO MOUSE_CAGE (CRK_UID, MC_ID, MC_NAME, MC_MAX, MC_USE, MC_REG_DT, MC_EDT_DT) VALUES (?, ?, ?, ?, ?, ?, ?)");
                
                for ($i = 1; $i <= $cageCount; $i++) {
                    $cageId = "CAGE-{$rackId}-{$i}";
                    $cageName = "{$rackName}-케이지{$i}";
                    $maxCapacity = '10'; // 기본 최대 수용 마우스 수
                    $useStatus = 'Y';
                    $currentTime = date('YmdHis');
                    
                    $cageStmt->bind_param("issssss", $rackId, $cageId, $cageName, $maxCapacity, $useStatus, $currentTime, $currentTime);
                    $cageStmt->execute();
                }
                $cageStmt->close();
            }
            
            $mysqli->close();
        } else {
            $stmt->close();
            $mysqli->close();
            sendAjaxResponse(false, '랙 추가에 실패했습니다: ' . $stmt->error);
        }
    } catch (Exception $e) {
        if (isset($mysqli)) {
            $mysqli->close();
        }
        sendAjaxResponse(false, '데이터베이스 오류: ' . $e->getMessage());
    }
    
    if ($rackId) {
        // 활동 로그 기록
        $logMessage = "랙 추가: {$rackName}";
        if (isset($cageCount) && $cageCount > 0) {
            $logMessage .= " (케이지 {$cageCount}개 생성)";
        }
        logActivity('RACK_ADD', $logMessage);
        
        $responseMessage = '랙이 성공적으로 추가되었습니다.';
        if (isset($cageCount) && $cageCount > 0) {
            $responseMessage .= " 케이지 {$cageCount}개가 자동으로 생성되었습니다.";
        }
        
        sendAjaxResponse(true, $responseMessage, [
            'rack_id' => $rackId,
            'cage_count' => $cageCount ?? 0
        ]);
    } else {
        sendAjaxResponse(false, '랙 추가에 실패했습니다.');
    }
    
} catch (Exception $e) {
    error_log("Rack add error: " . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
