<?php
/**
 * 건물 관리 AJAX 처리 (조회, 수정)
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
        // 건물 정보 조회
        validateRequiredFields($input, ['building_id']);
        
        $buildingId = (int)$input['building_id'];
        
        if ($buildingId <= 0) {
            sendAjaxResponse(false, '유효하지 않은 건물 ID입니다.');
        }
        
        // 건물 정보 조회
        $building = DB::queryFirstRow(
            "SELECT 
                CB_UID as building_id,
                CB_NAME as building_name,
                CB_LOCATION as building_location,
                CB_LAYER as building_height,
                '' as building_description,
                CASE WHEN CB_USE = 'Y' THEN 1 ELSE 0 END as building_status,
                CB_REG_DT as created_at
             FROM CATE_BUILDING 
             WHERE CB_UID = %i", 
            $buildingId
        );
        
        if (!$building) {
            sendAjaxResponse(false, '존재하지 않는 건물입니다.');
        }
        
        sendAjaxResponse(true, '건물 정보를 성공적으로 조회했습니다.', $building);
        
    } elseif ($action === 'update') {
        // 건물 정보 수정
        validateRequiredFields($input, ['building_id', 'building_name']);
        
        $buildingId = (int)$input['building_id'];
        $buildingName = trim($input['building_name']);
        $buildingLocation = trim($input['building_location'] ?? '');
        $buildingHeight = !empty($input['building_height']) ? (int)$input['building_height'] : null;
        $buildingDescription = trim($input['building_description'] ?? '');
        $buildingStatus = (int)($input['building_status'] ?? 1);
        
        
        if ($buildingId <= 0) {
            sendAjaxResponse(false, '유효하지 않은 건물 ID입니다.');
        }
        
        if (empty($buildingName)) {
            sendAjaxResponse(false, '건물명을 입력해주세요.');
        }
        
        // 건물 존재 확인
        $building = DB::queryFirstRow(
            "SELECT CB_UID, CB_NAME, CB_LOCATION, CB_LAYER, CB_USE FROM CATE_BUILDING WHERE CB_UID = %i", 
            $buildingId
        );
        
        if (!$building) {
            sendAjaxResponse(false, '존재하지 않는 건물입니다.');
        }
        
        
        // 건물명이 변경된 경우에만 중복 확인
        if ($building['CB_NAME'] !== $buildingName) {
            $existingBuilding = DB::queryFirstRow(
                "SELECT CB_UID FROM CATE_BUILDING WHERE CB_NAME = %s AND CB_UID != %i", 
                $buildingName, 
                $buildingId
            );
            
            
            if ($existingBuilding) {
                sendAjaxResponse(false, '이미 존재하는 건물명입니다.');
            }
        }
        
        // 건물 정보 업데이트 - 강제로 모든 필드 업데이트
        $affectedRows = 0;
        
        // 메뉴 수정과 같은 방식으로 Prepared Statement 사용
        $affectedRows = 0;
        
        try {
            // 수정할 필드들 준비
            $updateData = [];
            
            if ($building['CB_NAME'] !== $buildingName) {
                $updateData['CB_NAME'] = $buildingName;
            }
            if ($building['CB_LOCATION'] !== $buildingLocation) {
                $updateData['CB_LOCATION'] = $buildingLocation;
            }
            if ($building['CB_LAYER'] != $buildingHeight) {
                $updateData['CB_LAYER'] = $buildingHeight;
            }
            if (($building['CB_USE'] === 'Y' ? 1 : 0) != $buildingStatus) {
                $updateData['CB_USE'] = $buildingStatus ? 'Y' : 'N';
            }
            
            // 수정일은 항상 추가
            $updateData['CB_EDT_DT'] = date('YmdHis');
            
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
                    if (is_int($value)) {
                        $paramTypes .= 'i';
                    } else {
                        $paramTypes .= 's';
                    }
                }
                
                $params[] = $buildingId;
                $paramTypes .= 'i';
                
                $sql = "UPDATE CATE_BUILDING SET " . implode(', ', $setClauses) . " WHERE CB_UID = ?";
                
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
        $updatedBuilding = DB::queryFirstRow(
            "SELECT CB_NAME, CB_LOCATION, CB_LAYER, CB_USE FROM CATE_BUILDING WHERE CB_UID = %i", 
            $buildingId
        );
        
        // 업데이트 전 데이터와 비교
        $hasChanges = false;
        if ($building['CB_NAME'] !== $buildingName) $hasChanges = true;
        if ($building['CB_LOCATION'] !== $buildingLocation) $hasChanges = true;
        if ($building['CB_LAYER'] != $buildingHeight) $hasChanges = true;
        if (($building['CB_USE'] === 'Y' ? 1 : 0) != $buildingStatus) $hasChanges = true;
        
        logActivity('BUILDING_UPDATE', "건물 수정: {$building['CB_NAME']} → {$buildingName}");
        sendAjaxResponse(true, '건물이 성공적으로 수정되었습니다.', [
            'building_id' => $buildingId,
            'building_name' => $buildingName,
            'building_location' => $buildingLocation,
            'building_height' => $buildingHeight,
            'building_status' => $buildingStatus
        ]);
        
    } elseif ($action === 'list') {
        // 건물 목록 조회
        $buildings = DB::queryAllRows(
            "SELECT 
                CB_UID as id,
                CB_NAME as name,
                CB_LOCATION as location,
                CB_LAYER as height,
                CASE WHEN CB_USE = 'Y' THEN 1 ELSE 0 END as status
             FROM CATE_BUILDING 
             WHERE CB_USE = 'Y'
             ORDER BY CB_SQNC ASC, CB_UID ASC"
        );
        
        sendAjaxResponse(true, '건물 목록을 성공적으로 불러왔습니다.', $buildings);
        
    } else {
        sendAjaxResponse(false, '유효하지 않은 액션입니다.');
    }
    
} catch (Exception $e) {
    $logAction = ($action === 'get') ? 'BUILDING_GET_ERROR' : 'BUILDING_UPDATE_ERROR';
    logActivity($logAction, '건물 처리 오류: ' . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
