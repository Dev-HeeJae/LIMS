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

// 로그인 확인
if (!isLoggedIn()) {
    sendAjaxResponse(false, '로그인이 필요합니다.');
}

// 관리자 또는 케이지 관리자 권한 확인
if (!isAdmin() && !isCageManager()) {
    sendAjaxResponse(false, '관리자 또는 케이지 관리자 권한이 필요합니다.');
}

try {
    // 입력 데이터 받기
    $input = $_POST;
    
    $action = $input['action'] ?? 'delete';
    $rackId = $input['rack_id'] ?? '';
    $rackIds = $input['rack_ids'] ?? [];
    
    if ($action === 'bulk_delete') {
        // 일괄 삭제
        if (empty($rackIds) || !is_array($rackIds)) {
            sendAjaxResponse(false, '삭제할 랙을 선택해주세요.');
        }
        
        $deletedCount = 0;
        $deletedNames = [];
        
        foreach ($rackIds as $id) {
            $rack = DB::queryFirstRow(
                "SELECT CRK_NAME FROM CATE_RACK WHERE CRK_UID = %i",
                $id
            );
            
            if ($rack) {
                // 직접 mysqli 사용
                $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
                if (!$mysqli->connect_error) {
                    $stmt = $mysqli->prepare("DELETE FROM CATE_RACK WHERE CRK_UID = ?");
                    if ($stmt) {
                        $stmt->bind_param("i", $id);
                        $result = $stmt->execute();
                        $affectedRows = $stmt->affected_rows;
                        if ($result && $affectedRows > 0) {
                            $deletedCount++;
                            $deletedNames[] = $rack['CRK_NAME'];
                        }
                        $stmt->close();
                    }
                    $mysqli->close();
                }
            }
        }
        
        if ($deletedCount > 0) {
            logActivity('RACK_BULK_DELETE', "랙 일괄 삭제: " . implode(', ', $deletedNames));
            sendAjaxResponse(true, "{$deletedCount}개의 랙이 성공적으로 삭제되었습니다.");
        } else {
            sendAjaxResponse(false, '삭제된 랙이 없습니다.');
        }
        
    } else {
        // 단일 삭제
        if (empty($rackId)) {
            sendAjaxResponse(false, '랙 ID가 필요합니다.');
        }
        
        // 랙 정보 조회
        $rack = DB::queryFirstRow(
            "SELECT CRK_NAME FROM CATE_RACK WHERE CRK_UID = %i",
            $rackId
        );
        
        if (!$rack) {
            sendAjaxResponse(false, '랙을 찾을 수 없습니다.');
        }
        
        // 랙 삭제 - 직접 mysqli 사용
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_error) {
            sendAjaxResponse(false, '데이터베이스 연결 오류: ' . $mysqli->connect_error);
        }
        
        $stmt = $mysqli->prepare("DELETE FROM CATE_RACK WHERE CRK_UID = ?");
        if (!$stmt) {
            $mysqli->close();
            sendAjaxResponse(false, '쿼리 준비 오류: ' . $mysqli->error);
        }
        
        $stmt->bind_param("i", $rackId);
        $result = $stmt->execute();
        $affectedRows = $stmt->affected_rows;
        
        if ($result && $affectedRows > 0) {
            logActivity('RACK_DELETE', "랙 삭제: {$rack['CRK_NAME']}");
            $stmt->close();
            $mysqli->close();
            sendAjaxResponse(true, '랙이 성공적으로 삭제되었습니다.');
        } else {
            $error = $stmt->error;
            $stmt->close();
            $mysqli->close();
            sendAjaxResponse(false, '랙 삭제에 실패했습니다: ' . $error);
        }
    }
    
} catch (Exception $e) {
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
