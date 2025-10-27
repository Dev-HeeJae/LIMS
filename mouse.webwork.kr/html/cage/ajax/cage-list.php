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
    $imUid = isset($_GET['im_uid']) ? (int)$_GET['im_uid'] : 0;
    
    if (!$roomId) {
        sendAjaxResponse(false, '룸 ID가 필요합니다.');
    }
    
    // 케이지 목록 조회
    $query = "
        SELECT 
            MC.MC_UID as id,
            MC.MC_NAME as name,
            MC.MC_ID as cage_id,
            CR.CR_NAME as room_name,
            CRK.CRK_NAME as rack_name,
            CB.CB_NAME as building_name,
            MC.MC_MAX as max_capacity,
            MC.MC_USE as status,
            CASE 
                WHEN IC.IC_UID IS NOT NULL AND IC.IC_STTS = 1 THEN 1 
                ELSE 0 
            END as occupied,
            COALESCE(IC.IM_UID, '') as assigned_approval_id,
            COALESCE(IM.IM_OK_SERIAL, '') as assigned_approval_number,
            COALESCE(IM.IM_ANIMAL_NAME, '') as animal_name,
            COALESCE(IM.IM_ANIMAL, 0) as animal_count,
            COALESCE(IM.IM_TITLE, '') as approval_title
        FROM MOUSE_CAGE MC
        LEFT JOIN CATE_RACK CRK ON MC.CRK_UID = CRK.CRK_UID
        LEFT JOIN CATE_ROOM CR ON CRK.CR_UID = CR.CR_UID
        LEFT JOIN CATE_BUILDING CB ON CR.CB_UID = CB.CB_UID
        LEFT JOIN IACUC_CAGE IC ON MC.MC_UID = IC.MC_UID AND IC.IC_STTS = 1
        LEFT JOIN IACUC_MASTER IM ON IC.IM_UID = IM.IM_UID
        WHERE CR.CR_UID = %d
        ORDER BY CRK.CRK_NAME, MC.MC_ID
    ";
    
    $cages = DB::queryAllRows($query, $roomId);
    
    // 동물 정보 포맷팅
    foreach ($cages as &$cage) {
        // 기본 점유 상태는 쿼리 값 사용, 이후 보정
        $occupiedFlag = !empty($cage['occupied']);

        // 현재 승인 한정 여부
        $imUid = isset($_GET['im_uid']) ? (int)$_GET['im_uid'] : 0;

        // 현재 승인/타 승인 점유 수 계산
        $occupiedCurrent = 0;
        $occupiedOther = 0;
        try {
            if ($imUid > 0) {
                $occupiedCurrent = (int)DB::queryFirstField(
                    "SELECT COUNT(*) FROM IACUC_CAGE WHERE MC_UID = %d AND IC_STTS = 1 AND IM_UID = %d",
                    $cage['id'],
                    $imUid
                );
                $occupiedOther = (int)DB::queryFirstField(
                    "SELECT COUNT(*) FROM IACUC_CAGE WHERE MC_UID = %d AND IC_STTS = 1 AND IM_UID != %d",
                    $cage['id'],
                    $imUid
                );
            } else {
                $occupiedOther = (int)DB::queryFirstField(
                    "SELECT COUNT(*) FROM IACUC_CAGE WHERE MC_UID = %d AND IC_STTS = 1",
                    $cage['id']
                );
            }
        } catch (Exception $e) {
            // 무시하고 기존 플래그 사용
        }

        // occupied 보정: 현재/타 승인 중 하나라도 있으면 사용중
        $occupiedFlag = ($occupiedCurrent + $occupiedOther) > 0 ? 1 : 0;
        $cage['occupied'] = $occupiedFlag;

        if ($occupiedCurrent > 0) {
            // 현재 승인으로 점유된 경우만 수량/정보 표시
            try {
                $cageAnimalCount = DB::queryFirstField(
                    "SELECT COALESCE(SUM(CASE WHEN ICA.IA_TOT IS NULL THEN 1 ELSE ICA.IA_TOT END), 0)
                     FROM IACUC_CAGE IC
                     LEFT JOIN IACUC_CAGE_ANIMAL ICA ON ICA.IC_UID = IC.IC_UID
                     WHERE IC.MC_UID = %d AND IC.IC_STTS = 1 AND IC.IM_UID = %d",
                    $cage['id'],
                    $imUid
                );
            } catch (Exception $e) {
                $cageAnimalCount = 0;
            }

            // IM_ANIMAL(예상수) 폴백
            $animalCount = $cageAnimalCount > 0 ? $cageAnimalCount : ($cage['animal_count'] ?: 0);

            // 최종 폴백: 데이터가 전혀 없으면 1마리로 보정 표시
            if (!$animalCount || $animalCount <= 0) {
                $animalCount = 1;
            }

            if (!empty($cage['animal_name'])) {
                $cage['animal_info'] = $cage['animal_name'] . ($animalCount ? ' (' . $animalCount . '마리)' : '');
            } else if (!empty($cage['approval_title'])) {
                $cage['animal_info'] = $cage['approval_title'] . ($animalCount ? ' (' . $animalCount . '마리)' : '');
            } else if ($animalCount && $animalCount > 0) {
                $cage['animal_info'] = '할당됨 (' . $animalCount . '마리)';
            } else {
                $cage['animal_info'] = '할당됨';
            }
        } else if ($occupiedOther > 0) {
            // 다른 승인에 의해 점유됨
            $cage['animal_info'] = '다른 승인에 할당됨';
        } else {
            // 비어있음
            $cage['animal_info'] = '비어있음';
        }
    }
    
    // 결과 반환
    sendAjaxResponse(true, '케이지 목록을 성공적으로 불러왔습니다.', $cages);
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
