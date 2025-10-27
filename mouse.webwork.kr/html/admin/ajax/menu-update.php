<?php
// 메뉴 수정 (AJAX)
// 오류 출력 방지
error_reporting(0);
ini_set('display_errors', 0);

// 출력 버퍼링 시작
ob_start();

try {
    require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
    require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

    validateRequiredFields($input, ['menu_id']);
    $menu_id = (int)$input['menu_id'];

    // 수정 가능한 필드 목록
    $updatable = ['CATEGORY_ID', 'MENU_NAME', 'MENU_URL', 'MENU_ICON', 'PARENT_MENU_ID', 'MENU_LEVEL', 'SORT_ORDER', 'IS_COMMON', 'IS_ACTIVE'];

    $updateData = [];
    foreach ($updatable as $field) {
        // 소문자 필드명을 대문자로 변환하여 확인
        $lowerField = strtolower($field);
        if (array_key_exists($lowerField, $input)) {
            if ($field === 'SORT_ORDER' || $field === 'IS_COMMON' || $field === 'IS_ACTIVE' || $field === 'CATEGORY_ID' || $field === 'PARENT_MENU_ID' || $field === 'MENU_LEVEL') {
                // 정수 필드
                $value = ($input[$lowerField] === '' || $input[$lowerField] === null) ? null : (int)$input[$lowerField];
            } else {
                // 문자열 필드
                $value = sanitizeInput((string)$input[$lowerField]);
            }
            $updateData[$field] = $value;
        }
    }

    if (empty($updateData)) {
        sendAjaxResponse(false, '수정할 항목이 없습니다.');
    }

    // 직접 SQL로 업데이트
    $setClauses = [];
    $params = [];
    $paramTypes = '';
    
    foreach ($updateData as $field => $value) {
        $setClauses[] = "`$field` = ?";
        $params[] = $value;
        if (is_int($value)) {
            $paramTypes .= 'i';
        } else {
            $paramTypes .= 's';
        }
    }
    
    $params[] = $menu_id;
    $paramTypes .= 'i';
    
    $sql = "UPDATE MENU_ITEMS SET " . implode(', ', $setClauses) . " WHERE MENU_ID = ?";
    
    $stmt = DB::$connection->prepare($sql);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . DB::$connection->error);
    }
    
    $stmt->bind_param($paramTypes, ...$params);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $stmt->close();

    sendAjaxResponse(true, '수정되었습니다.');
    
} catch (Exception $e) {
    ob_clean();
    sendAjaxResponse(false, '수정 오류: ' . $e->getMessage());
} catch (Error $e) {
    ob_clean();
    sendAjaxResponse(false, 'PHP 오류: ' . $e->getMessage());
}
?>


