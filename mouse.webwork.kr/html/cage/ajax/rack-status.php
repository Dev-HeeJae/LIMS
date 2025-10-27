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
    $roomId = $_GET['room_id'] ?? null;
    
    if (!$roomId) {
        sendAjaxResponse(false, '룸 ID가 필요합니다.');
    }
    
    // 랙 상태 조회
    $query = "
        SELECT 
            CRK.CRK_UID as rack_id,
            CRK.CRK_NAME as rack_name,
            COALESCE(CB.CB_NAME, '미지정') as building_name,
            CR.CR_NAME as room_name,
            CRK.CRK_SIZE as total_cages,
            COUNT(DISTINCT MC.MC_UID) as total_cage_count,
            COUNT(DISTINCT IC.IC_UID) as used_cages,
            (COUNT(DISTINCT MC.MC_UID) - COUNT(DISTINCT IC.IC_UID)) as available_cages,
            COALESCE(SUM(COALESCE(ICA.IA_TOT, 0)), 0) as animal_count,
            COALESCE(GROUP_CONCAT(DISTINCT CASE WHEN IM.IM_ANIMAL_NAME IS NOT NULL AND IM.IM_ANIMAL_NAME != '' THEN IM.IM_ANIMAL_NAME END SEPARATOR ', '), '') as animal_names
        FROM CATE_RACK CRK
        LEFT JOIN CATE_ROOM CR ON CRK.CR_UID = CR.CR_UID
        LEFT JOIN CATE_BUILDING CB ON CR.CB_UID = CB.CB_UID
        LEFT JOIN MOUSE_CAGE MC ON CRK.CRK_UID = MC.CRK_UID
        LEFT JOIN IACUC_CAGE IC ON MC.MC_UID = IC.MC_UID AND IC.IC_STTS = 1
        LEFT JOIN IACUC_CAGE_ANIMAL ICA ON IC.IC_UID = ICA.IC_UID
        LEFT JOIN IACUC_MASTER IM ON IC.IM_UID = IM.IM_UID
        WHERE CR.CR_UID = %d
        GROUP BY CRK.CRK_UID, CRK.CRK_NAME, CB.CB_NAME, CR.CR_NAME, CRK.CRK_SIZE
        ORDER BY CRK.CRK_NAME
    ";
    
    $racks = DB::queryAllRows($query, $roomId);
    
    // 결과 반환
    sendAjaxResponse(true, '랙 상태를 성공적으로 불러왔습니다.', $racks);
    
} catch (Exception $e) {
    // 디버깅을 위한 상세 오류 정보
    error_log("Rack Status Error: " . $e->getMessage());
    error_log("Room ID: " . ($roomId ?? 'null'));
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage() . ' (Room ID: ' . ($roomId ?? 'null') . ')');
}
?>
