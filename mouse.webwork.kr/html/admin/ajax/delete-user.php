<?php
// 전역 초기화 포함
require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';

// AJAX 공통 환경 설정 포함
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

try {
    // ids 배열 또는 단일 id 처리
    $affected = 0;

    if (!empty($input['ids']) && is_array($input['ids'])) {
        // 다중 삭제
        $stmt = DB::$connection->prepare("DELETE FROM MOUSE_USERS WHERE MU_UID = ?");
        if (!$stmt) {
            throw new Exception('Prepare failed: ' . DB::$connection->error);
        }
        foreach ($input['ids'] as $rawId) {
            $id = (int)$rawId;
            $stmt->bind_param('i', $id);
            if (!$stmt->execute()) {
                $stmt->close();
                throw new Exception('Execute failed: ' . $stmt->error);
            }
            $affected += $stmt->affected_rows;
        }
        $stmt->close();

        logActivity('USER_DELETE', '사용자 다중 삭제: ' . json_encode($input['ids']));
        sendAjaxResponse(true, '선택한 사용자가 삭제되었습니다.', ['affected' => $affected]);
        
    } else {
        // 단일 삭제
        if (empty($input['id'])) {
            sendAjaxResponse(false, '사용자 ID가 필요합니다.');
        }
        $id = (int)$input['id'];

        $stmt = DB::$connection->prepare("DELETE FROM MOUSE_USERS WHERE MU_UID = ?");
        if (!$stmt) {
            throw new Exception('Prepare failed: ' . DB::$connection->error);
        }
        $stmt->bind_param('i', $id);
        if (!$stmt->execute()) {
            $err = $stmt->error;
            $stmt->close();
            throw new Exception('Execute failed: ' . $err);
        }
        $affected = $stmt->affected_rows;
        $stmt->close();

        if ($affected > 0) {
            logActivity('USER_DELETE', "사용자 삭제: UID {$id}");
            sendAjaxResponse(true, '사용자가 성공적으로 삭제되었습니다.', ['affected' => $affected, 'uid' => $id]);
        } else {
            sendAjaxResponse(false, '삭제할 사용자를 찾지 못했습니다.', ['uid' => $id]);
        }
    }

} catch (Exception $e) {
    logActivity('USER_DELETE_ERROR', '사용자 삭제 오류: ' . $e->getMessage());
    sendAjaxResponse(false, '오류가 발생했습니다: ' . $e->getMessage());
}
?>
