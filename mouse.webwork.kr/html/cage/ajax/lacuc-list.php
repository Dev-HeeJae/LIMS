<?php
// 에러 리포팅 활성화 (디버깅용)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// 기본 헤더 설정
header('Content-Type: application/json');

// 세션 시작 및 공통 include
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
define('SKIP_METHOD_CHECK', true); // GET 허용
define('ALLOW_NON_ADMIN', true);   // 비관리자 허용(권한은 아래에서 체크)
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// 권한 확인
if (!isAdmin() && !isCageManager()) {
    sendAjaxResponse(false, '관리자 또는 케이지관리자 권한이 필요합니다.');
}

try {
    // 검색 조건
    $searchTerm = $_GET['search_term'] ?? '';
    $status = $_GET['status'] ?? '';
    $startDate = $_GET['start_date'] ?? '';
    $endDate = $_GET['end_date'] ?? '';
    
    // 기본 쿼리
    $whereConditions = [];
    $params = [];
    
    // 통합 검색 (승인번호, 과제명, 동물명)
    if (!empty($searchTerm)) {
        $whereConditions[] = "(IM.IM_OK_SERIAL LIKE %s OR IM.IM_TITLE LIKE %s OR IM.IM_ANIMAL_NAME LIKE %s)";
        $params[] = "%{$searchTerm}%";
        $params[] = "%{$searchTerm}%";
        $params[] = "%{$searchTerm}%";
    }
    
    
    if (!empty($status)) {
        if ($status === 'completed') {
            $whereConditions[] = "IM.IM_END_DT < DATE_FORMAT(NOW(), '%Y%m%d')";
        } elseif ($status === 'active') {
            $whereConditions[] = "IM.IM_START_DT <= DATE_FORMAT(NOW(), '%Y%m%d') AND IM.IM_END_DT >= DATE_FORMAT(NOW(), '%Y%m%d')";
        } elseif ($status === 'pending') {
            $whereConditions[] = "IM.IM_START_DT > DATE_FORMAT(NOW(), '%Y%m%d')";
        }
    }
    
    // 날짜 필터링
    if (!empty($startDate)) {
        $startDateFormatted = str_replace('-', '', $startDate);
        $whereConditions[] = "IM.IM_START_DT >= %s";
        $params[] = $startDateFormatted;
    }
    
    if (!empty($endDate)) {
        $endDateFormatted = str_replace('-', '', $endDate);
        $whereConditions[] = "IM.IM_END_DT <= %s";
        $params[] = $endDateFormatted;
    }
    
    $whereClause = '';
    if (!empty($whereConditions)) {
        $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
    }
    
// 프로젝트 목록 조회
    $query = "
        SELECT 
            IM.IM_UID as id,
            IM.IM_OK_SERIAL as approval_number,
            IM.IM_TITLE as title,
            IM.IM_TEST_TITLETITLE_ENG as description,
            COALESCE(IM.IM_ANIMAL_NAME, '') as animal_name,
            COALESCE(IM.IM_EXPERIMENT_MANAGER, '') as experiment_manager,
            COALESCE(IM.IM_PRINCIPAL_INVESTIGATOR, '') as research_manager,
            COALESCE(IM.IM_EXPERIMENT_PARTICIPANTS, '') as experiment_participants,
            IM.IM_CAGE as required_cages,
            COALESCE(IM.IM_CAGE_POSITION, '') as cage_position,
            COALESCE(IM.IM_EXPERIMENT_CONTENT, '') as experiment_content,
            COALESCE(IM.IM_CAGE_CHANGES, '') as cage_changes,
            COALESCE(IM.IM_ANIMAL_CHANGES, '') as animal_changes,
            COALESCE(IM.IM_EXPERIMENT_NOTES, '') as experiment_notes,
            COALESCE(CB.CB_NAME, '') as building_name,
            COALESCE(CR.CR_NAME, '') as room_name,
            COALESCE(CRK.CRK_NAME, '') as rack_name,
            CASE 
                WHEN IM.IM_END_DT < DATE_FORMAT(NOW(), '%Y%m%d') THEN 'completed'
                WHEN IM.IM_START_DT <= DATE_FORMAT(NOW(), '%Y%m%d') THEN 'active'
                ELSE 'pending'
            END as status,
            CONCAT(SUBSTRING(IM.IM_START_DT, 1, 4), '-', SUBSTRING(IM.IM_START_DT, 5, 2), '-', SUBSTRING(IM.IM_START_DT, 7, 2)) as start_date,
            CONCAT(SUBSTRING(IM.IM_END_DT, 1, 4), '-', SUBSTRING(IM.IM_END_DT, 5, 2), '-', SUBSTRING(IM.IM_END_DT, 7, 2)) as end_date,
            IM.IM_ANIMAL as expected_animal_count,
            CONCAT(SUBSTRING(IM.IM_REG_DT, 1, 4), '-', SUBSTRING(IM.IM_REG_DT, 5, 2), '-', SUBSTRING(IM.IM_REG_DT, 7, 2), ' ', SUBSTRING(IM.IM_REG_DT, 9, 2), ':', SUBSTRING(IM.IM_REG_DT, 11, 2), ':', SUBSTRING(IM.IM_REG_DT, 13, 2)) as created_at,
            CONCAT(SUBSTRING(IM.IM_EDT_DT, 1, 4), '-', SUBSTRING(IM.IM_EDT_DT, 5, 2), '-', SUBSTRING(IM.IM_EDT_DT, 7, 2), ' ', SUBSTRING(IM.IM_EDT_DT, 9, 2), ':', SUBSTRING(IM.IM_EDT_DT, 11, 2), ':', SUBSTRING(IM.IM_EDT_DT, 13, 2)) as updated_at,
            COALESCE(assigned_cages.assigned_count, 0) as assigned_cages,
            IM.IM_ROOM_ID as room_id
        FROM IACUC_MASTER IM
        LEFT JOIN CATE_BUILDING CB ON IM.IM_BUILDING_ID = CB.CB_UID
        LEFT JOIN CATE_ROOM CR ON IM.IM_ROOM_ID = CR.CR_UID
        LEFT JOIN CATE_RACK CRK ON IM.IM_RACK_ID = CRK.CRK_UID
        LEFT JOIN (
            SELECT 
                IC.IM_UID,
                COUNT(*) as assigned_count
            FROM IACUC_CAGE IC
            WHERE IC.IC_STTS = 1
            GROUP BY IC.IM_UID
        ) assigned_cages ON IM.IM_UID = assigned_cages.IM_UID
    {$whereClause}
    ORDER BY IM.IM_REG_DT DESC
";
    
    $lacucs = DB::queryAllRows($query, ...$params);
    
    // 결과 반환
    sendAjaxResponse(true, '프로젝트 목록을 성공적으로 불러왔습니다.', $lacucs);
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
