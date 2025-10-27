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
    // 총 프로젝트 수
    $totalLacucs = DB::queryFirstField("SELECT COUNT(*) FROM IACUC_MASTER");
    
    // 진행중인 프로젝트 수
    $activeLacucs = DB::queryFirstField("SELECT COUNT(*) FROM IACUC_MASTER WHERE IM_START_DT <= DATE_FORMAT(NOW(), '%Y%m%d') AND IM_END_DT >= DATE_FORMAT(NOW(), '%Y%m%d')");
    
    // 대기중인 프로젝트 수
    $pendingLacucs = DB::queryFirstField("SELECT COUNT(*) FROM IACUC_MASTER WHERE IM_START_DT > DATE_FORMAT(NOW(), '%Y%m%d')");
    
    // 총 예상 동물수
    $totalAnimals = DB::queryFirstField("SELECT COALESCE(SUM(IM_ANIMAL), 0) FROM IACUC_MASTER WHERE IM_ANIMAL IS NOT NULL");
    
    $stats = [
        'total_lacucs' => (int)$totalLacucs,
        'active_lacucs' => (int)$activeLacucs,
        'pending_lacucs' => (int)$pendingLacucs,
        'total_animals' => (int)$totalAnimals
    ];
    
    sendAjaxResponse(true, '통계를 성공적으로 불러왔습니다.', $stats);
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
