<?php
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

    // 관리자 또는 케이지 관리자 권한 확인
    if (!isAdmin() && !isCageManager()) {
        sendAjaxResponse(false, '관리자 또는 케이지 관리자 권한이 필요합니다.');
    }
}

try {
    // 입력 데이터 받기
    $input = $_POST;
    if (empty($input)) {
        $input = $_GET;
    }
    
    $action = $input['action'] ?? '';
    
    if ($action === 'get') {
        // 랙 정보 조회
        $rackId = $input['rack_id'] ?? '';
        
        if (empty($rackId)) {
            sendAjaxResponse(false, '랙 ID가 필요합니다.');
        }
        
        $rack = DB::queryFirstRow(
            "SELECT 
                R.CRK_UID,
                R.CRK_NAME,
                R.CRK_SIZE,
                R.SRK_SQNC,
                R.CRK_USE,
                R.CR_UID,
                RM.CB_UID
            FROM CATE_RACK R
            LEFT JOIN CATE_ROOM RM ON R.CR_UID = RM.CR_UID
            WHERE R.CRK_UID = %i",
            $rackId
        );
        
        if (!$rack) {
            sendAjaxResponse(false, '랙을 찾을 수 없습니다.');
        }
        
        sendAjaxResponse(true, 'ok', $rack);
    
    } elseif ($action === 'update') {
        // 랙 정보 수정
        $rackId = $input['rack_id'] ?? '';
        $rackName = trim($input['rack_name'] ?? '');
        $rackSize = trim($input['rack_size'] ?? '');
        $roomId = $input['room_id'] ?? null;
        $rackStatus = $input['rack_status'] ?? '0';
        
        // 필수 필드 검증
        if (empty($rackId) || empty($rackName) || empty($rackSize) || empty($roomId)) {
            sendAjaxResponse(false, '필수 입력값이 누락되었습니다.');
        }
        
        // 기존 랙 정보 조회
        $existingRack = DB::queryFirstRow(
            "SELECT * FROM CATE_RACK WHERE CRK_UID = %i",
            $rackId
        );
        
        if (!$existingRack) {
            sendAjaxResponse(false, '랙을 찾을 수 없습니다.');
        }
        
        // 랙명이 변경된 경우에만 중복 확인
        if ($existingRack['CRK_NAME'] !== $rackName) {
            $duplicateRack = DB::queryFirstRow(
                "SELECT CRK_UID FROM CATE_RACK WHERE CRK_NAME = %s AND CRK_UID != %i",
                $rackName,
                $rackId
            );
            
            if ($duplicateRack) {
                sendAjaxResponse(false, '이미 존재하는 랙 이름입니다.');
            }
        }
        
        // 상태 처리
        $status = '0';
        if ($rackStatus === '1' || $rackStatus === 1 || $rackStatus === true || $rackStatus === 'true') {
            $status = '1';
        }
        
        // 변경사항 확인
        $hasChanges = false;
        $changes = [];
        
        if ($existingRack['CRK_NAME'] !== $rackName) {
            $hasChanges = true;
            $changes[] = "랙 이름: {$existingRack['CRK_NAME']} → {$rackName}";
        }
        if ($existingRack['CRK_SIZE'] !== $rackSize) {
            $hasChanges = true;
            $changes[] = "크기: " . ($existingRack['CRK_SIZE'] ?: '없음') . " → " . ($rackSize ?: '없음');
        }
        if ($existingRack['CR_UID'] != $roomId) {
            $hasChanges = true;
            $changes[] = "룸: " . ($existingRack['CR_UID'] ?: '없음') . " → " . ($roomId ?: '없음');
        }
        if ($existingRack['CRK_USE'] !== $status) {
            $hasChanges = true;
            $changes[] = "상태: " . ($existingRack['CRK_USE'] == '1' ? '활성' : '비활성') . " → " . ($status == '1' ? '활성' : '비활성');
        }
        
        if (!$hasChanges) {
            sendAjaxResponse(false, '변경사항이 없습니다.');
        }
        
        // 랙 정보 수정 - 직접 mysqli 사용
        try {
            // 데이터베이스 연결
            $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if ($mysqli->connect_error) {
                throw new Exception("Connection failed: " . $mysqli->connect_error);
            }
            
            // SQL 쿼리 준비
            $stmt = $mysqli->prepare("UPDATE CATE_RACK SET CRK_NAME = ?, CRK_SIZE = ?, CR_UID = ?, CRK_USE = ? WHERE CRK_UID = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $mysqli->error);
            }
            
            // 파라미터 바인딩
            $stmt->bind_param("ssisi", $rackName, $rackSize, $roomId, $status, $rackId);
            
            // 쿼리 실행
            $result = $stmt->execute();
            $affectedRows = $stmt->affected_rows;
            
            if ($result && $affectedRows > 0) {
                $cageCount = 0;
                
                // 크기가 변경되었고, 새로운 크기가 유효한 경우 케이지 생성
                if ($existingRack['CRK_SIZE'] !== $rackSize && !empty($rackSize)) {
                    // 랙 크기에서 케이지 개수 계산 (예: "3x5" -> 15개)
                    if (preg_match('/(\d+)x(\d+)/i', $rackSize, $matches)) {
                        $rows = (int)$matches[1];
                        $cols = (int)$matches[2];
                        $cageCount = $rows * $cols;
                        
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
                    }
                }
                
                // 활동 로그 기록
                $logMessage = "랙 수정: {$rackName} (" . implode(', ', $changes) . ")";
                if ($cageCount > 0) {
                    $logMessage .= " (케이지 {$cageCount}개 생성)";
                }
                logActivity('RACK_UPDATE', $logMessage);
                
                $stmt->close();
                $mysqli->close();
                
                $responseMessage = '랙이 성공적으로 수정되었습니다.';
                if ($cageCount > 0) {
                    $responseMessage .= " 케이지 {$cageCount}개가 자동으로 생성되었습니다.";
                }
                
                sendAjaxResponse(true, $responseMessage, [
                    'cage_count' => $cageCount
                ]);
            } else {
                $stmt->close();
                $mysqli->close();
                sendAjaxResponse(false, '랙 수정에 실패했습니다: ' . $stmt->error);
            }
        } catch (Exception $e) {
            if (isset($mysqli)) {
                $mysqli->close();
            }
            sendAjaxResponse(false, '데이터베이스 오류: ' . $e->getMessage());
        }
        
    } elseif ($action === 'list') {
        // 랙 목록 조회
        $roomId = $_POST['room_id'] ?? '';
        
        // 랙 관리 페이지에서는 활성화된 랙만 표시
        $whereConditions = [];
        $params = [];
        
        if (!empty($roomId)) {
            $whereConditions[] = 'CRK.CR_UID = %i';
            $params[] = $roomId;
        }
        $whereConditions[] = "CRK.CRK_USE = '1'";
        
        $whereClause = '';
        if (!empty($whereConditions)) {
            $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
        }
        
        $racks = DB::queryAllRows(
            "SELECT 
                CRK.CRK_UID as id,
                CRK.CRK_NAME as name,
                CRK.CRK_SIZE as size,
                CR.CR_NAME as room_name,
                CB.CB_NAME as building_name,
                CASE WHEN CRK.CRK_USE = '1' THEN 1 ELSE 0 END as status,
                COALESCE(cage_stats.total_cages, 0) as total_cages,
                COALESCE(cage_stats.used_cages, 0) as used_cages,
                COALESCE(cage_stats.available_cages, 0) as available_cages,
                COALESCE(cage_stats.animal_count, 0) as animal_count,
                COALESCE(cage_stats.animal_name, '') as animal_name
             FROM CATE_RACK CRK
             LEFT JOIN CATE_ROOM CR ON CRK.CR_UID = CR.CR_UID
             LEFT JOIN CATE_BUILDING CB ON CR.CB_UID = CB.CB_UID
             LEFT JOIN (
                 SELECT 
                     MC.CRK_UID,
                     COUNT(*) as total_cages,
                     SUM(CASE WHEN IC.IC_STTS = 1 THEN 1 ELSE 0 END) as used_cages,
                     SUM(CASE WHEN IC.IC_STTS IS NULL OR IC.IC_STTS = 0 THEN 1 ELSE 0 END) as available_cages,
                     SUM(CASE WHEN IC.IC_STTS = 1 THEN COALESCE(IM.IM_ANIMAL, 0) ELSE 0 END) as animal_count,
                     GROUP_CONCAT(DISTINCT CASE WHEN IC.IC_STTS = 1 THEN IM.IM_ANIMAL_NAME ELSE NULL END SEPARATOR ', ') as animal_name
                 FROM MOUSE_CAGE MC
                 LEFT JOIN IACUC_CAGE IC ON MC.MC_UID = IC.MC_UID AND IC.IC_STTS = 1
                 LEFT JOIN IACUC_MASTER IM ON IC.IM_UID = IM.IM_UID
                 WHERE MC.MC_USE = 'Y'
                 GROUP BY MC.CRK_UID
             ) cage_stats ON CRK.CRK_UID = cage_stats.CRK_UID
             {$whereClause}
             ORDER BY CRK.SRK_SQNC ASC, CRK.CRK_UID ASC",
            ...$params
        );
        
        sendAjaxResponse(true, '랙 목록을 성공적으로 불러왔습니다.', $racks);
        
    } elseif ($action === 'list_all') {
        // 동물실험승인번호 관리용 - 모든 랙 조회 (활성화 상태 무관)
        $roomId = $_POST['room_id'] ?? '';
        
        $whereConditions = [];
        $params = [];
        
        if (!empty($roomId)) {
            $whereConditions[] = 'CRK.CR_UID = %i';
            $params[] = $roomId;
        }
        
        $whereClause = '';
        if (!empty($whereConditions)) {
            $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
        }
        
        $racks = DB::queryAllRows(
            "SELECT 
                CRK.CRK_UID as id,
                CRK.CRK_NAME as name,
                CRK.CRK_SIZE as size,
                CR.CR_NAME as room_name,
                CB.CB_NAME as building_name,
                CASE WHEN CRK.CRK_USE = '1' THEN 1 ELSE 0 END as status
             FROM CATE_RACK CRK
             LEFT JOIN CATE_ROOM CR ON CRK.CR_UID = CR.CR_UID
             LEFT JOIN CATE_BUILDING CB ON CR.CB_UID = CB.CB_UID
             {$whereClause}
             ORDER BY CRK.SRK_SQNC ASC, CRK.CRK_UID ASC",
            ...$params
        );
        
        sendAjaxResponse(true, '랙 목록을 성공적으로 불러왔습니다.', $racks);
        
    } else {
        sendAjaxResponse(false, '유효하지 않은 액션입니다.');
    }
    
} catch (Exception $e) {
    error_log("Rack processing error: " . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
