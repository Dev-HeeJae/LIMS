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

try {
    $ids = $_POST['ids'] ?? [];
    
    if (empty($ids) || !is_array($ids)) {
        sendAjaxResponse(false, '삭제할 프로젝트를 선택하세요.');
    }
    
    // ID 유효성 검증
    $validIds = array_filter(array_map('intval', $ids), function($id) {
        return $id > 0;
    });
    
    if (empty($validIds)) {
        sendAjaxResponse(false, '유효하지 않은 프로젝트 ID입니다.');
    }
    
    $deletedCount = 0;
    $deletedNames = [];
    
    foreach ($validIds as $id) {
        // 프로젝트 정보 조회
        $lacuc = DB::queryFirstRow(
            "SELECT IM_UID, IM_OK_SERIAL, IM_TITLE FROM IACUC_MASTER WHERE IM_UID = %i",
            $id
        );
        
        if ($lacuc) {
            // 프로젝트 삭제
            $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if (!$mysqli->connect_error) {
                $stmt = $mysqli->prepare("DELETE FROM IACUC_MASTER WHERE IM_UID = ?");
                if ($stmt) {
                    $stmt->bind_param("i", $id);
                    $result = $stmt->execute();
                    $affectedRows = $stmt->affected_rows;
                    if ($result && $affectedRows > 0) {
                        $deletedCount++;
                        $deletedNames[] = $lacuc['IM_TITLE'] . ' (' . $lacuc['IM_OK_SERIAL'] . ')';
                    }
                    $stmt->close();
                }
                $mysqli->close();
            }
        }
    }
    
    if ($deletedCount > 0) {
        // 활동 로그 기록
        logActivity('LACUC_BULK_DELETE', "프로젝트 일괄 삭제: " . implode(', ', $deletedNames));
        
        sendAjaxResponse(true, "{$deletedCount}개의 프로젝트가 성공적으로 삭제되었습니다.");
    } else {
        sendAjaxResponse(false, '삭제된 프로젝트가 없습니다.');
    }
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
