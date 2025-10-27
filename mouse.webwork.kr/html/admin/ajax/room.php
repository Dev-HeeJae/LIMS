<?php
/**
 * 룸 관리 AJAX 처리 (조회, 수정)
 */

// 에러 리포팅 활성화 (디버깅용)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// 기본 헤더 설정
header('Content-Type: application/json');

// 세션 시작 및 공통 include
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// GET/POST 요청 허용

// 로그인 확인 (list 액션은 제외)
$action = $_POST['action'] ?? $_GET['action'] ?? '';
if ($action !== 'list') {
    if (!isLoggedIn()) {
        sendAjaxResponse(false, '로그인이 필요합니다.');
    }

    // 관리자 권한 확인
    if (!isAdmin()) {
        sendAjaxResponse(false, '관리자 권한이 필요합니다.');
    }
}

try {
    // 입력 데이터 받기
    $input = $_POST;
    if (empty($input)) {
        $input = $_GET;
    }
    
    // 액션 타입 확인
    $action = $input['action'] ?? '';
    
    if ($action === 'get') {
        // 룸 정보 조회
        validateRequiredFields($input, ['room_id']);
        
        $roomId = (int)$input['room_id'];
        
        if ($roomId <= 0) {
            sendAjaxResponse(false, '유효하지 않은 룸 ID입니다.');
        }
        
        // 룸 정보 조회
        $room = DB::queryFirstRow(
            "SELECT 
                CR.CR_UID as room_id,
                CR.CR_NAME as room_name,
                CR.CB_UID as room_building,
                CR.CR_LAYER as room_layer,
                CR.CR_GROP as room_purpose,
                '' as room_description,
                CASE WHEN CR.CR_USE = 'Y' THEN 1 ELSE 0 END as room_status,
                CR.CR_REG_DT as created_at
             FROM CATE_ROOM CR
             WHERE CR.CR_UID = %i", 
            $roomId
        );
        
        if (!$room) {
            sendAjaxResponse(false, '존재하지 않는 룸입니다.');
        }
        
        sendAjaxResponse(true, '룸 정보를 성공적으로 조회했습니다.', $room);
        
    } elseif ($action === 'update') {
        // 룸 정보 수정
        validateRequiredFields($input, ['room_id', 'room_name', 'room_building']);
        
        $roomId = (int)$input['room_id'];
        $roomName = trim($input['room_name']);
        $roomBuilding = (int)$input['room_building'];
        $roomLayer = !empty($input['room_layer']) ? (int)$input['room_layer'] : null;
        $roomPurpose = trim($input['room_purpose'] ?? '');
        $roomDescription = trim($input['room_description'] ?? '');
        $roomStatus = (int)($input['room_status'] ?? 1);
        
        if ($roomId <= 0) {
            sendAjaxResponse(false, '유효하지 않은 룸 ID입니다.');
        }
        
        if (empty($roomName)) {
            sendAjaxResponse(false, '룸명을 입력해주세요.');
        }
        
        if ($roomBuilding <= 0) {
            sendAjaxResponse(false, '건물을 선택해주세요.');
        }
        
        // 룸 존재 확인
        $room = DB::queryFirstRow(
            "SELECT CR_UID, CR_NAME, CB_UID FROM CATE_ROOM WHERE CR_UID = %i", 
            $roomId
        );
        
        if (!$room) {
            sendAjaxResponse(false, '존재하지 않는 룸입니다.');
        }
        
        // 건물 존재 확인
        $buildingExists = DB::queryFirstField(
            "SELECT COUNT(*) FROM CATE_BUILDING WHERE CB_UID = %i AND CB_USE = 'Y'", 
            $roomBuilding
        );
        
        if (!$buildingExists) {
            sendAjaxResponse(false, '선택한 건물이 존재하지 않거나 비활성 상태입니다.');
        }
        
        // 룸명 중복 확인 (같은 건물 내에서, 자기 자신 제외)
        if ($room['CR_NAME'] !== $roomName || $room['CB_UID'] != $roomBuilding) {
            $existingRoom = DB::queryFirstRow(
                "SELECT CR_UID FROM CATE_ROOM WHERE CR_NAME = %s AND CB_UID = %i AND CR_UID != %i", 
                $roomName, 
                $roomBuilding,
                $roomId
            );
            
            if ($existingRoom) {
                sendAjaxResponse(false, '같은 건물 내에 이미 존재하는 룸명입니다.');
            }
        }
        
        // 룸 정보 업데이트 - Prepared Statement 사용
        $affectedRows = 0;
        
        try {
            // 수정할 필드들 준비
            $updateData = [];
            
            if ($room['CR_NAME'] !== $roomName) {
                $updateData['CR_NAME'] = $roomName;
            }
            if ($room['CB_UID'] != $roomBuilding) {
                $updateData['CB_UID'] = $roomBuilding;
            }
            if ($room['CR_LAYER'] !== (string)$roomLayer) {
                $updateData['CR_LAYER'] = $roomLayer;
            }
            if ($room['CR_GROP'] !== $roomPurpose) {
                $updateData['CR_GROP'] = $roomPurpose;
            }
            if (($room['CR_USE'] === 'Y' ? 1 : 0) != $roomStatus) {
                $updateData['CR_USE'] = $roomStatus ? 'Y' : 'N';
            }
            
            // 수정일은 항상 추가
            $updateData['CR_EDT_DT'] = date('YmdHis');
            
            if (empty($updateData)) {
                $affectedRows = 0;
            } else {
                // Prepared Statement로 업데이트
                $setClauses = [];
                $params = [];
                $paramTypes = '';
                
                foreach ($updateData as $field => $value) {
                    $setClauses[] = "`$field` = ?";
                    $params[] = $value;
                    // CR_UID만 정수형, 나머지는 모두 문자열
                    if ($field === 'CR_UID') {
                        $paramTypes .= 'i';
                    } else {
                        $paramTypes .= 's';
                    }
                }
                
                $params[] = $roomId;
                $paramTypes .= 'i';
                
                $sql = "UPDATE CATE_ROOM SET " . implode(', ', $setClauses) . " WHERE CR_UID = ?";
                
                $stmt = DB::$connection->prepare($sql);
                if (!$stmt) {
                    throw new Exception("Prepare failed: " . DB::$connection->error);
                }
                
                $stmt->bind_param($paramTypes, ...$params);
                
                if (!$stmt->execute()) {
                    throw new Exception("Execute failed: " . $stmt->error);
                }
                
                $affectedRows = $stmt->affected_rows;
                $stmt->close();
            }
            
        } catch (Exception $e) {
            $affectedRows = 0;
        }
        
        // 업데이트 후 실제 데이터 확인
        $updatedRoom = DB::queryFirstRow(
            "SELECT CR_NAME, CB_UID, CR_LAYER, CR_GROP, CR_USE FROM CATE_ROOM WHERE CR_UID = %i", 
            $roomId
        );
        
        logActivity('ROOM_UPDATE', "룸 수정: {$room['CR_NAME']} → {$roomName}");
        sendAjaxResponse(true, '룸이 성공적으로 수정되었습니다.', [
            'room_id' => $roomId,
            'room_name' => $roomName,
            'room_building' => $roomBuilding,
            'room_layer' => $roomLayer,
            'room_purpose' => $roomPurpose,
            'room_description' => $roomDescription,
            'room_status' => $roomStatus
        ]);
        
    } elseif ($action === 'list') {
        // 방 목록 조회
        $buildingId = $_POST['building_id'] ?? '';
        
        $whereClause = '';
        $params = [];
        
        if (!empty($buildingId)) {
            $whereClause = 'WHERE CR.CB_UID = %i';
            $params[] = $buildingId;
        }
        
        $rooms = DB::queryAllRows(
            "SELECT 
                CR.CR_UID as id,
                CR.CR_NAME as name,
                CR.CR_LAYER as layer,
                CR.CR_GROP as group_name,
                CB.CB_NAME as building_name,
                CASE WHEN CR.CR_USE = 'Y' THEN 1 ELSE 0 END as status
             FROM CATE_ROOM CR
             LEFT JOIN CATE_BUILDING CB ON CR.CB_UID = CB.CB_UID
             {$whereClause}
             AND CR.CR_USE = 'Y'
             ORDER BY CR.CR_SQNC ASC, CR.CR_UID ASC",
            ...$params
        );
        
        sendAjaxResponse(true, '방 목록을 성공적으로 불러왔습니다.', $rooms);
        
    } else {
        sendAjaxResponse(false, '유효하지 않은 액션입니다.');
    }
    
} catch (Exception $e) {
    $logAction = ($action === 'get') ? 'ROOM_GET_ERROR' : 'ROOM_UPDATE_ERROR';
    logActivity($logAction, '룸 처리 오류: ' . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
