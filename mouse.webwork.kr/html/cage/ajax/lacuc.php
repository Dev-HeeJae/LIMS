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

// 권한 확인
if (!isAdmin() && !isCageManager()) {
    sendAjaxResponse(false, '관리자 또는 케이지관리자 권한이 필요합니다.');
}

$action = $_POST['action'] ?? '';

try {
    if ($action === 'add') {
        // 프로젝트 추가
        $approvalNumber = trim($_POST['approval_number'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $expectedAnimalCount = $_POST['expected_animal_count'] ?? null;
        $status = $_POST['status'] ?? 'pending';
        $description = trim($_POST['description'] ?? '');
        
        // 새로운 필드들
        $animalName = trim($_POST['animal_name'] ?? '');
        $requiredCages = intval($_POST['required_cages'] ?? 0);
        $principalInvestigator = trim($_POST['principal_investigator'] ?? '');
        $experimentManager = trim($_POST['experiment_manager'] ?? '');
        $experimentParticipants = json_encode($_POST['experiment_participants'] ?? []);
        $buildingId = intval($_POST['building_id'] ?? 0) ?: null;
        $roomId = intval($_POST['room_id'] ?? 0) ?: null;
        $rackId = intval($_POST['rack_id'] ?? 0) ?: null;
        $cagePosition = trim($_POST['cage_position'] ?? '');
        $experimentContent = trim($_POST['experiment_content'] ?? '');
        $cageChanges = trim($_POST['cage_changes'] ?? '');
        $animalChanges = trim($_POST['animal_changes'] ?? '');
        $experimentNotes = trim($_POST['experiment_notes'] ?? '');
        
        // 필수 필드 검증
        if (empty($approvalNumber)) {
            sendAjaxResponse(false, '승인번호는 필수 입력 항목입니다.');
        }
        
        if (empty($title)) {
            sendAjaxResponse(false, '과제명은 필수 입력 항목입니다.');
        }
        
        if (empty($description)) {
            sendAjaxResponse(false, '실험명은 필수 입력 항목입니다.');
        }
        
        if (empty($startDate)) {
            sendAjaxResponse(false, '시작일은 필수 입력 항목입니다.');
        }
        
        if (empty($endDate)) {
            sendAjaxResponse(false, '종료일은 필수 입력 항목입니다.');
        }
        
        if (empty($animalName)) {
            sendAjaxResponse(false, '동물명은 필수 입력 항목입니다.');
        }
        
        if (empty($principalInvestigator)) {
            sendAjaxResponse(false, '연구책임자는 필수 입력 항목입니다.');
        }
        
        if (empty($experimentManager)) {
            sendAjaxResponse(false, '실험책임자는 필수 입력 항목입니다.');
        }
        
        // 날짜 유효성 검증
        if (strtotime($startDate) > strtotime($endDate)) {
            sendAjaxResponse(false, '시작일은 종료일보다 이전이어야 합니다.');
        }
        
        // 승인번호 중복 확인
        $existingLacuc = DB::queryFirstRow(
            "SELECT IM_UID FROM IACUC_MASTER WHERE IM_OK_SERIAL = %s",
            $approvalNumber
        );
        
        if ($existingLacuc) {
            sendAjaxResponse(false, '이미 존재하는 승인번호입니다.');
        }
        
        // 날짜 포맷 변환 (YYYY-MM-DD -> YYYYMMDD)
        $startDateFormatted = str_replace('-', '', $startDate);
        $endDateFormatted = str_replace('-', '', $endDate);
        $currentDateTime = date('YmdHis');
        
        // 프로젝트 추가
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_error) {
            throw new Exception("Connection failed: " . $mysqli->connect_error);
        }
        
        $stmt = $mysqli->prepare("
            INSERT INTO IACUC_MASTER (
                IM_OK_SERIAL, IM_TITLE, IM_TEST_TITLETITLE_ENG, IM_START_DT, IM_END_DT, 
                IM_ANIMAL, IM_CAGE, IM_BUILDING_ID, IM_ROOM_ID, IM_RACK_ID, IM_CAGE_POSITION,
                IM_ANIMAL_NAME, IM_PRINCIPAL_INVESTIGATOR, IM_EXPERIMENT_MANAGER, 
                IM_EXPERIMENT_PARTICIPANTS, IM_EXPERIMENT_CONTENT, IM_CAGE_CHANGES, 
                IM_ANIMAL_CHANGES, IM_EXPERIMENT_NOTES, IM_REG_DT, IM_EDT_DT
            ) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $mysqli->error);
        }
        
        $stmt->bind_param("sssssiiiiisssssssssss", 
            $approvalNumber, 
            $title, 
            $description, 
            $startDateFormatted, 
            $endDateFormatted, 
            $expectedAnimalCount,
            $requiredCages,
            $buildingId,
            $roomId,
            $rackId,
            $cagePosition,
            $animalName,
            $principalInvestigator,
            $experimentManager,
            $experimentParticipants,
            $experimentContent,
            $cageChanges,
            $animalChanges,
            $experimentNotes,
            $currentDateTime,
            $currentDateTime
        );
        
        $result = $stmt->execute();
        
        if ($result) {
            $lacucId = $mysqli->insert_id;
            $stmt->close();
            $mysqli->close();
            
            // 활동 로그 기록
            logActivity('LACUC_ADD', "프로젝트 추가: {$title} ({$approvalNumber})");
            
            sendAjaxResponse(true, '프로젝트가 성공적으로 추가되었습니다.');
        } else {
            $error = $stmt->error;
            $stmt->close();
            $mysqli->close();
            sendAjaxResponse(false, '프로젝트 추가에 실패했습니다: ' . $error);
        }
        
    } elseif ($action === 'update') {
        // 프로젝트 수정
        $lacucId = (int)($_POST['id'] ?? 0);
        $approvalNumber = trim($_POST['approval_number'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $expectedAnimalCount = $_POST['expected_animal_count'] ?? null;
        $status = $_POST['status'] ?? 'pending';
        $description = trim($_POST['description'] ?? '');
        
        // 새로운 필드들
        $animalName = trim($_POST['animal_name'] ?? '');
        $requiredCages = intval($_POST['required_cages'] ?? 0);
        $principalInvestigator = trim($_POST['principal_investigator'] ?? '');
        $experimentManager = trim($_POST['experiment_manager'] ?? '');
        $experimentParticipants = json_encode($_POST['experiment_participants'] ?? []);
        $buildingId = intval($_POST['building_id'] ?? 0) ?: null;
        $roomId = intval($_POST['room_id'] ?? 0) ?: null;
        $rackId = intval($_POST['rack_id'] ?? 0) ?: null;
        $cagePosition = trim($_POST['cage_position'] ?? '');
        $experimentContent = trim($_POST['experiment_content'] ?? '');
        $cageChanges = trim($_POST['cage_changes'] ?? '');
        $animalChanges = trim($_POST['animal_changes'] ?? '');
        $experimentNotes = trim($_POST['experiment_notes'] ?? '');
        
        if ($lacucId <= 0) {
            sendAjaxResponse(false, '유효하지 않은 프로젝트 ID입니다.');
        }
        
        // 필수 필드 검증
        if (empty($approvalNumber)) {
            sendAjaxResponse(false, '승인번호는 필수 입력 항목입니다.');
        }
        
        if (empty($title)) {
            sendAjaxResponse(false, '과제명은 필수 입력 항목입니다.');
        }
        
        if (empty($description)) {
            sendAjaxResponse(false, '실험명은 필수 입력 항목입니다.');
        }
        
        if (empty($animalName)) {
            sendAjaxResponse(false, '동물명은 필수 입력 항목입니다.');
        }
        
        if (empty($principalInvestigator)) {
            sendAjaxResponse(false, '연구책임자는 필수 입력 항목입니다.');
        }
        
        if (empty($experimentManager)) {
            sendAjaxResponse(false, '실험책임자는 필수 입력 항목입니다.');
        }
        
        if (empty($startDate)) {
            sendAjaxResponse(false, '시작일은 필수 입력 항목입니다.');
        }
        
        if (empty($endDate)) {
            sendAjaxResponse(false, '종료일은 필수 입력 항목입니다.');
        }
        
        // 날짜 유효성 검증
        if (strtotime($startDate) > strtotime($endDate)) {
            sendAjaxResponse(false, '시작일은 종료일보다 이전이어야 합니다.');
        }
        
        // 기존 프로젝트 확인
        $existingLacuc = DB::queryFirstRow(
            "SELECT IM_UID, IM_OK_SERIAL, IM_TITLE FROM IACUC_MASTER WHERE IM_UID = %i",
            $lacucId
        );
        
        if (!$existingLacuc) {
            sendAjaxResponse(false, '프로젝트를 찾을 수 없습니다.');
        }
        
        // 승인번호 중복 확인 (자신 제외)
        if ($existingLacuc['IM_OK_SERIAL'] !== $approvalNumber) {
            $duplicateLacuc = DB::queryFirstRow(
                "SELECT IM_UID FROM IACUC_MASTER WHERE IM_OK_SERIAL = %s AND IM_UID != %i",
                $approvalNumber,
                $lacucId
            );
            
            if ($duplicateLacuc) {
                sendAjaxResponse(false, '이미 존재하는 승인번호입니다.');
            }
        }
        
        // 날짜 포맷 변환 (YYYY-MM-DD -> YYYYMMDD)
        $startDateFormatted = str_replace('-', '', $startDate);
        $endDateFormatted = str_replace('-', '', $endDate);
        $currentDateTime = date('YmdHis');
        
        // 프로젝트 수정
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_error) {
            throw new Exception("Connection failed: " . $mysqli->connect_error);
        }
        
        $stmt = $mysqli->prepare("
            UPDATE IACUC_MASTER 
            SET IM_OK_SERIAL = ?, IM_TITLE = ?, IM_TEST_TITLETITLE_ENG = ?, IM_START_DT = ?, IM_END_DT = ?, 
                IM_ANIMAL = ?, IM_CAGE = ?, IM_BUILDING_ID = ?, IM_ROOM_ID = ?, IM_RACK_ID = ?, 
                IM_CAGE_POSITION = ?, IM_ANIMAL_NAME = ?, IM_PRINCIPAL_INVESTIGATOR = ?, 
                IM_EXPERIMENT_MANAGER = ?, IM_EXPERIMENT_PARTICIPANTS = ?, IM_EXPERIMENT_CONTENT = ?, 
                IM_CAGE_CHANGES = ?, IM_ANIMAL_CHANGES = ?, IM_EXPERIMENT_NOTES = ?, IM_EDT_DT = ?
            WHERE IM_UID = ?
        ");
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $mysqli->error);
        }
        
        $stmt->bind_param("sssssiiiiissssssssssi", 
            $approvalNumber, 
            $title, 
            $description, 
            $startDateFormatted, 
            $endDateFormatted, 
            $expectedAnimalCount,
            $requiredCages,
            $buildingId,
            $roomId,
            $rackId,
            $cagePosition,
            $animalName,
            $principalInvestigator,
            $experimentManager,
            $experimentParticipants,
            $experimentContent,
            $cageChanges,
            $animalChanges,
            $experimentNotes,
            $currentDateTime,
            $lacucId
        );
        
        $result = $stmt->execute();
        $affectedRows = $stmt->affected_rows;
        
        if ($result && $affectedRows > 0) {
            $stmt->close();
            $mysqli->close();
            
            // 활동 로그 기록
            logActivity('LACUC_UPDATE', "프로젝트 수정: {$title} ({$approvalNumber})");
            
            sendAjaxResponse(true, '프로젝트가 성공적으로 수정되었습니다.');
        } else {
            $error = $stmt->error;
            $stmt->close();
            $mysqli->close();
            sendAjaxResponse(false, '프로젝트 수정에 실패했습니다: ' . $error);
        }
        
    } elseif ($action === 'get') {
        // 프로젝트 조회
        $lacucId = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        $approvalNumber = trim($_POST['approval_number'] ?? $_GET['approval_number'] ?? '');
        
        if ($lacucId <= 0) {
            sendAjaxResponse(false, '유효하지 않은 프로젝트 ID입니다.');
        }
        
        // 공통 SELECT 절 (필요 컬럼 모두 포함)
        $selectBase = "SELECT 
                IM_UID as id,
                IM_OK_SERIAL as approval_number,
                IM_TITLE as title,
                IM_TEST_TITLETITLE_ENG as description,
                IM_ANIMAL_NAME as animal_name,
                IM_EXPERIMENT_MANAGER as experiment_manager,
                IM_PRINCIPAL_INVESTIGATOR as principal_investigator,
                COALESCE(IM_EXPERIMENT_PARTICIPANTS, '') as experiment_participants,
                IM_CAGE as required_cages,
                COALESCE(IM_CAGE_POSITION, '') as cage_position,
                COALESCE(IM_EXPERIMENT_CONTENT, '') as experiment_content,
                COALESCE(IM_CAGE_CHANGES, '') as cage_changes,
                COALESCE(IM_ANIMAL_CHANGES, '') as animal_changes,
                COALESCE(IM_EXPERIMENT_NOTES, '') as experiment_notes,
                COALESCE(IM_BUILDING_ID, '') as building_id,
                COALESCE(IM_ROOM_ID, '') as room_id,
                COALESCE(IM_RACK_ID, '') as rack_id,
                CASE 
                    WHEN IM_END_DT < DATE_FORMAT(NOW(), '%Y%m%d') THEN 'completed'
                    WHEN IM_START_DT <= DATE_FORMAT(NOW(), '%Y%m%d') THEN 'active'
                    ELSE 'pending'
                END as status,
                CONCAT(SUBSTRING(IM_START_DT, 1, 4), '-', SUBSTRING(IM_START_DT, 5, 2), '-', SUBSTRING(IM_START_DT, 7, 2)) as start_date,
                CONCAT(SUBSTRING(IM_END_DT, 1, 4), '-', SUBSTRING(IM_END_DT, 5, 2), '-', SUBSTRING(IM_END_DT, 7, 2)) as end_date,
                IM_ANIMAL as expected_animal_count
            FROM IACUC_MASTER WHERE ";

        $lacuc = null;
        // mysqli 직접 조회 (환경 일치 목적)
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_error) {
            throw new Exception('Connection failed: ' . $mysqli->connect_error);
        }
        if ($lacucId > 0) {
            $sql = $selectBase . "IM_UID = ? LIMIT 1";
            $stmt = $mysqli->prepare($sql);
            if ($stmt) {
                $stmt->bind_param('i', $lacucId);
                $stmt->execute();
                $result = $stmt->get_result();
                $lacuc = $result ? $result->fetch_assoc() : null;
                $stmt->close();
            }
        }
        if (!$lacuc && $approvalNumber !== '') {
            $sql = $selectBase . "IM_OK_SERIAL = ? LIMIT 1";
            $stmt = $mysqli->prepare($sql);
            if ($stmt) {
                $stmt->bind_param('s', $approvalNumber);
                $stmt->execute();
                $result = $stmt->get_result();
                $lacuc = $result ? $result->fetch_assoc() : null;
                $stmt->close();
            }
        }
        $mysqli->close();
        
        if (!$lacuc) {
            sendAjaxResponse(false, '프로젝트를 찾을 수 없습니다. (ID: ' . $lacucId . ')');
        }
        
        sendAjaxResponse(true, '프로젝트 정보를 성공적으로 불러왔습니다.', $lacuc);
        
    } else {
        sendAjaxResponse(false, '유효하지 않은 액션입니다.');
    }
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
