<?php
/**
 * IACUC_CAGE 케이지 분배 관리 AJAX 처리
 */

// 에러 리포팅 활성화 (디버깅용)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// 기본 헤더 설정
header('Content-Type: application/json');

// 세션 시작 및 공통 include
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
define('SKIP_METHOD_CHECK', true); // GET/POST 허용
define('ALLOW_NON_ADMIN', true);   // 비관리자 허용(권한은 아래에서 체크)
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// 권한 확인
if (!isAdmin() && !isCageManager()) {
    sendAjaxResponse(false, '관리자 또는 케이지관리자 권한이 필요합니다.');
}

try {
    $action = $_REQUEST['action'] ?? 'list';
    
    switch ($action) {
        case 'list':
            // 케이지 목록 조회
            $searchTerm = $_GET['search_term'] ?? '';
            $status = $_GET['status'] ?? '';
            $approvalNumber = $_GET['approval_number'] ?? '';
            
            $whereConditions = [];
            $params = [];
            
            // 검색 조건
            if (!empty($searchTerm)) {
                $whereConditions[] = "(IC.IC_UID LIKE %s OR IC.IC_UID LIKE %s)";
                $params[] = "%{$searchTerm}%";
                $params[] = "%{$searchTerm}%";
            }
            
            if (!empty($status)) {
                $whereConditions[] = "IC.IC_STTS = %i";
                $params[] = (int)$status;
            }
            
            if (!empty($approvalNumber)) {
                $whereConditions[] = "IC.IM_UID = %i";
                $params[] = (int)$approvalNumber;
            }
            
            $whereClause = '';
            if (!empty($whereConditions)) {
                $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
            }
            
            $query = "
                SELECT 
                    IC.MC_UID as id,
                    IC.IM_UID as approval_id,
                    IC.IC_UID as uid,
                    IC.IC_REG_UID as assigned_user_id,
                    IC.IC_STTS as status,
                    IC.IC_REG_DT as assign_date,
                    IC.IC_END_DT as end_date,
                    IC.IC_LAST_DT as last_date,
                    IM.IM_OK_SERIAL as approval_number,
                    IM.IM_TITLE as title,
                    MU.MU_NAME as assigned_user,
                    IC.IC_UID as cage_number
                FROM IACUC_CAGE IC
                LEFT JOIN IACUC_MASTER IM ON IC.IM_UID = IM.IM_UID
                LEFT JOIN MOUSE_USERS MU ON IC.IC_REG_UID = MU.MU_UID
                {$whereClause}
                ORDER BY IC.MC_UID DESC
            ";
            
            $cages = DB::queryAllRows($query, ...$params);
            sendAjaxResponse(true, '케이지 목록을 성공적으로 불러왔습니다.', $cages);
            break;
            
        case 'get':
            // 특정 케이지 조회
            $cageId = (int)($_GET['id'] ?? 0);
            if ($cageId <= 0) {
                sendAjaxResponse(false, '유효하지 않은 케이지 ID입니다.');
            }
            
            $query = "
                SELECT 
                    IC.MC_UID as id,
                    IC.IM_UID as approval_id,
                    IC.IC_UID as uid,
                    IC.IC_REG_UID as assigned_user_id,
                    IC.IC_STTS as status,
                    IC.IC_REG_DT as assign_date,
                    IC.IC_END_DT as end_date,
                    IC.IC_LAST_DT as last_date,
                    IM.IM_OK_SERIAL as approval_number,
                    IM.IM_TITLE as title,
                    MU.MU_NAME as assigned_user,
                    IC.IC_UID as cage_number
                FROM IACUC_CAGE IC
                LEFT JOIN IACUC_MASTER IM ON IC.IM_UID = IM.IM_UID
                LEFT JOIN MOUSE_USERS MU ON IC.IC_REG_UID = MU.MU_UID
                WHERE IC.MC_UID = %d
            ";
            
            $cage = DB::queryFirstRow($query, $cageId);
            if ($cage) {
                sendAjaxResponse(true, '케이지 정보를 성공적으로 불러왔습니다.', $cage);
            } else {
                sendAjaxResponse(false, '케이지 정보를 찾을 수 없습니다.');
            }
            break;
            
        case 'create':
            // 케이지 분배 생성
            $approvalId = (int)($_POST['approval_id'] ?? 0);
            $cageNumber = trim($_POST['cage_number'] ?? '');
            $assignedUserId = (int)($_POST['assigned_user_id'] ?? 0);
            $status = (int)($_POST['status'] ?? 1);
            $assignDate = $_POST['assign_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $notes = trim($_POST['notes'] ?? '');
            
            if ($approvalId <= 0) {
                sendAjaxResponse(false, '승인번호를 선택하세요.');
            }
            
            if (empty($cageNumber)) {
                sendAjaxResponse(false, '실사용 케이지 번호를 입력하세요.');
            }
            
            // 배정일 포맷 변환 (YYYY-MM-DD -> YYYYMMDD)
            $assignDateFormatted = '';
            if (!empty($assignDate)) {
                $assignDateFormatted = str_replace('-', '', $assignDate);
            }
            
            $endDateFormatted = '';
            if (!empty($endDate)) {
                $endDateFormatted = str_replace('-', '', $endDate);
            }
            
            $currentDate = date('Ymd');
            
            $query = "
                INSERT INTO IACUC_CAGE (
                    IM_UID, IC_UID, IC_REG_UID, IC_STTS, 
                    IC_REG_DT, IC_END_DT, IC_LAST_DT
                ) VALUES (
                    %d, %s, %i, %i, %s, %s, %s
                )
            ";
            
            $result = DB::query($query, 
                $approvalId, 
                $cageNumber, 
                $assignedUserId > 0 ? $assignedUserId : null,
                $status,
                $assignDateFormatted ?: $currentDate,
                $endDateFormatted ?: null,
                $currentDate
            );
            
            if ($result) {
                sendAjaxResponse(true, '케이지 분배가 성공적으로 생성되었습니다.');
            } else {
                sendAjaxResponse(false, '케이지 분배 생성에 실패했습니다.');
            }
            break;
            
        case 'update':
            // 케이지 분배 수정
            $cageId = (int)($_POST['cage_id'] ?? 0);
            $approvalId = (int)($_POST['approval_id'] ?? 0);
            $cageNumber = trim($_POST['cage_number'] ?? '');
            $assignedUserId = (int)($_POST['assigned_user_id'] ?? 0);
            $status = (int)($_POST['status'] ?? 1);
            $assignDate = $_POST['assign_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $notes = trim($_POST['notes'] ?? '');
            
            if ($cageId <= 0) {
                sendAjaxResponse(false, '유효하지 않은 케이지 ID입니다.');
            }
            
            if ($approvalId <= 0) {
                sendAjaxResponse(false, '승인번호를 선택하세요.');
            }
            
            if (empty($cageNumber)) {
                sendAjaxResponse(false, '실사용 케이지 번호를 입력하세요.');
            }
            
            // 배정일 포맷 변환
            $assignDateFormatted = '';
            if (!empty($assignDate)) {
                $assignDateFormatted = str_replace('-', '', $assignDate);
            }
            
            $endDateFormatted = '';
            if (!empty($endDate)) {
                $endDateFormatted = str_replace('-', '', $endDate);
            }
            
            $currentDate = date('Ymd');
            
            $query = "
                UPDATE IACUC_CAGE SET
                    IM_UID = %d,
                    IC_UID = %s,
                    IC_REG_UID = %i,
                    IC_STTS = %i,
                    IC_REG_DT = %s,
                    IC_END_DT = %s,
                    IC_LAST_DT = %s
                WHERE MC_UID = %d
            ";
            
            $result = DB::query($query, 
                $approvalId, 
                $cageNumber, 
                $assignedUserId > 0 ? $assignedUserId : null,
                $status,
                $assignDateFormatted ?: null,
                $endDateFormatted ?: null,
                $currentDate,
                $cageId
            );
            
            if ($result) {
                sendAjaxResponse(true, '케이지 분배가 성공적으로 수정되었습니다.');
            } else {
                sendAjaxResponse(false, '케이지 분배 수정에 실패했습니다.');
            }
            break;
            
        case 'delete':
            // 케이지 분배 삭제
            $cageId = (int)($_POST['id'] ?? 0);
            if ($cageId <= 0) {
                sendAjaxResponse(false, '유효하지 않은 케이지 ID입니다.');
            }
            
            $result = DB::query("DELETE FROM IACUC_CAGE WHERE MC_UID = %d", $cageId);
            
            if ($result) {
                sendAjaxResponse(true, '케이지 분배가 삭제되었습니다.');
            } else {
                sendAjaxResponse(false, '케이지 분배 삭제에 실패했습니다.');
            }
            break;
            
        default:
            sendAjaxResponse(false, '지원하지 않는 작업입니다.');
    }
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
