<?php
// 메뉴 추가 (AJAX)
// 오류 출력 방지
error_reporting(0);
ini_set('display_errors', 0);

// 출력 버퍼링 시작
ob_start();

try {
    require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
    require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

    validateRequiredFields($input, ['category_id', 'menu_name']);

    // CATEGORY_ID가 비어있거나 0인 경우 오류 처리
    if (empty($input['category_id']) || (int)$input['category_id'] <= 0) {
        sendAjaxResponse(false, '유효한 카테고리를 선택해주세요.');
    }

    // PARENT_MENU_ID 처리 및 검증
    $parent_menu_id = null;
    if (isset($input['parent_menu_id']) && $input['parent_menu_id'] !== '' && $input['parent_menu_id'] !== null && $input['parent_menu_id'] !== '0') {
        $parent_id = (int)$input['parent_menu_id'];
        if ($parent_id > 0) {
            $parentExists = DB::queryFirstField("SELECT COUNT(*) FROM MENU_ITEMS WHERE MENU_ID = %i", $parent_id);
            if (!$parentExists) {
                sendAjaxResponse(false, "부모 메뉴 ID {$parent_id}가 존재하지 않습니다.");
            }
            $parent_menu_id = $parent_id;
        }
    }

    $data = [
        'CATEGORY_ID' => (int)$input['category_id'],
        'MENU_NAME' => sanitizeInput($input['menu_name']),
        'MENU_URL' => sanitizeInput($input['menu_url'] ?? ''),
        'MENU_ICON' => sanitizeInput($input['menu_icon'] ?? ''),
        'PARENT_MENU_ID' => $parent_menu_id,
        'MENU_LEVEL' => isset($input['menu_level']) ? (int)$input['menu_level'] : 1,
        'SORT_ORDER' => isset($input['sort_order']) ? (int)$input['sort_order'] : 0,
        'IS_ACTIVE' => 1,
        'IS_COMMON' => isset($input['is_common']) ? (int)$input['is_common'] : 0
    ];

    // ID가 지정된 경우 처리
    if (isset($input['menu_id']) && $input['menu_id'] !== '' && $input['menu_id'] !== null) {
        $menu_id = (int)$input['menu_id'];
        
        // ID 중복 확인
        $existing = DB::queryFirstField("SELECT MENU_ID FROM MENU_ITEMS WHERE MENU_ID = %i", $menu_id);
        if ($existing) {
            sendAjaxResponse(false, "메뉴 ID {$menu_id}는 이미 사용 중입니다.");
        }
        
        $data['MENU_ID'] = $menu_id;
    }

    // 디버깅: 데이터 확인 (화면 출력)
    $debug_info = [
        'input_data' => $input,
        'processed_data' => $data,
        'parent_menu_id' => $data['PARENT_MENU_ID'] ?? 'NULL'
    ];
    
    // 직접 SQL 쿼리 사용 (안전한 방식)
    if (isset($data['MENU_ID'])) {
        // 사용자가 지정한 ID가 있는 경우
        $sql = "INSERT INTO MENU_ITEMS (MENU_ID, CATEGORY_ID, MENU_NAME, MENU_URL, MENU_ICON, PARENT_MENU_ID, MENU_LEVEL, SORT_ORDER, IS_ACTIVE, IS_COMMON) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = DB::$connection->prepare($sql);
        if (!$stmt) {
            throw new Exception('Prepare failed: ' . DB::$connection->error);
        }
        
        $stmt->bind_param(
            "iisssiiiii",
            $data['MENU_ID'],
            $data['CATEGORY_ID'],
            $data['MENU_NAME'],
            $data['MENU_URL'],
            $data['MENU_ICON'],
            $data['PARENT_MENU_ID'],
            $data['MENU_LEVEL'],
            $data['SORT_ORDER'],
            $data['IS_ACTIVE'],
            $data['IS_COMMON']
        );
    } else {
        // 자동 생성 ID 사용
        $sql = "INSERT INTO MENU_ITEMS (CATEGORY_ID, MENU_NAME, MENU_URL, MENU_ICON, PARENT_MENU_ID, MENU_LEVEL, SORT_ORDER, IS_ACTIVE, IS_COMMON) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = DB::$connection->prepare($sql);
        if (!$stmt) {
            throw new Exception('Prepare failed: ' . DB::$connection->error);
        }
        
        $stmt->bind_param(
            "isssiiiii",
            $data['CATEGORY_ID'],
            $data['MENU_NAME'],
            $data['MENU_URL'],
            $data['MENU_ICON'],
            $data['PARENT_MENU_ID'],
            $data['MENU_LEVEL'],
            $data['SORT_ORDER'],
            $data['IS_ACTIVE'],
            $data['IS_COMMON']
        );
    }
    
    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        throw new Exception('Execute failed: ' . $err);
    }
    
    $id = $stmt->insert_id;
    $stmt->close();

    sendAjaxResponse(true, '메뉴가 추가되었습니다.', [
        'menu_id' => $id,
        'debug_info' => $debug_info
    ]);
    
} catch (Exception $e) {
    ob_clean();
    sendAjaxResponse(false, '추가 오류: ' . $e->getMessage(), [
        'debug_info' => isset($debug_info) ? $debug_info : null,
        'error_details' => $e->getTraceAsString()
    ]);
} catch (Error $e) {
    ob_clean();
    sendAjaxResponse(false, 'PHP 오류: ' . $e->getMessage(), [
        'debug_info' => isset($debug_info) ? $debug_info : null,
        'error_details' => $e->getTraceAsString()
    ]);
}
?>


