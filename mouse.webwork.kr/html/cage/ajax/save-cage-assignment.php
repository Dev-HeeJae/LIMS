<?php
// 에러 리포팅 활성화 (디버깅용)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// 기본 헤더 설정
header('Content-Type: application/json');

// 세션 시작 및 공통 include
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
define('SKIP_METHOD_CHECK', true); // POST 허용
define('ALLOW_NON_ADMIN', true);   // 비관리자 허용(권한은 아래에서 체크)
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

// 권한 확인
if (!isAdmin() && !isCageManager()) {
    sendAjaxResponse(false, '관리자 또는 케이지관리자 권한이 필요합니다.');
}

try {
    $approvalId = $_POST['approval_id'] ?? null;
    $cages = $_POST['cages'] ?? [];
    
    if (!$approvalId) {
        sendAjaxResponse(false, '승인번호 ID가 필요합니다.');
    }
    
    if (empty($cages)) {
        sendAjaxResponse(false, '선택된 케이지가 없습니다.');
    }
    
    // JSON 문자열인 경우 파싱
    if (is_string($cages)) {
        $cages = json_decode($cages, true);
    }
    
    // 트랜잭션 시작
    DB::startTransaction();
    
    try {
        // 기존 할당 삭제 (해당 승인번호의 모든 케이지 할당)
        $deleteQuery = "DELETE FROM IACUC_CAGE WHERE IM_UID = %d";
        DB::query($deleteQuery, $approvalId);
        
        // 새로운 케이지 할당 추가
        $currentUserId = $_SESSION['user_id'] ?? 1; // 기본값 1 (관리자)
        $currentDate = date('YmdHis');
        
        foreach ($cages as $cage) {
            // 동물 수량 정보 (나중에 사용 가능하도록 로그에 기록)
            $animalCount = isset($cage['animalCount']) ? $cage['animalCount'] : 0;
            
            // 로그에 동물 수량 기록
            error_log("Cage Assignment - Cage ID: {$cage['id']}, Animal Count: {$animalCount}");
            
            $insertQuery = "
                INSERT INTO IACUC_CAGE (
                    MC_UID, 
                    IM_UID, 
                    IC_REG_UID, 
                    IC_STTS, 
                    IC_REG_DT, 
                    IC_LAST_DT
                ) VALUES (
                    %d, %d, %d, 1, %s, %s
                )
            ";
            
            DB::query(
                $insertQuery, 
                $cage['id'], 
                $approvalId, 
                $currentUserId, 
                $currentDate, 
                $currentDate
            );

            // 새로 생성된 IACUC_CAGE IC_UID 확인 후, 동물 수량 기록(IACUC_CAGE_ANIMAL)
            $newIcUid = DB::insertId();

            // insertId가 0/NULL이면 MC_UID+IM_UID 기준으로 최근 레코드 조회하여 보강
            if (!$newIcUid) {
                $newIcUid = DB::queryFirstField(
                    "SELECT IC_UID FROM IACUC_CAGE WHERE MC_UID = %d AND IM_UID = %d AND IC_STTS = 1 ORDER BY IC_REG_DT DESC, IC_LAST_DT DESC LIMIT 1",
                    $cage['id'],
                    $approvalId
                );
            }

            if ($newIcUid && $animalCount > 0) {
                $animalInsertDt = date('YmdHis');

                // IA_UID 생성 (스키마에 AUTO_INCREMENT 없을 수 있어 수동 생성)
                $nextIaUid = DB::queryFirstField("SELECT COALESCE(MAX(IA_UID), 0) + 1 FROM IACUC_CAGE_ANIMAL");
                if (!$nextIaUid) { $nextIaUid = 1; }

                DB::query(
                    "INSERT INTO IACUC_CAGE_ANIMAL (IC_UID, IA_UID, IA_TOT, IA_REG_DT) VALUES (%d, %d, %d, %s)",
                    $newIcUid,
                    $nextIaUid,
                    $animalCount,
                    $animalInsertDt
                );
            }
        }
        
        // 트랜잭션 커밋
        DB::commit();
        
        sendAjaxResponse(true, '케이지 할당이 성공적으로 저장되었습니다.');
        
    } catch (Exception $e) {
        // 트랜잭션 롤백
        DB::rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
