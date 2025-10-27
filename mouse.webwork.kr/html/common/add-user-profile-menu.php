<?php
require_once dirname(__DIR__) . '/config/init_global.inc.php';
require_once dirname(__DIR__) . '/config/database_meekro.php';
if (function_exists('initDB')) { initDB(); }

echo "<h3>회원정보 수정 메뉴 추가</h3>";

try {
    // 공통 카테고리가 있는지 확인
    $commonCategory = DB::queryFirstRow("SELECT * FROM MENU_CATEGORY WHERE CATEGORY_NAME = '공통'");
    
    if (!$commonCategory) {
        // 공통 카테고리 생성
        DB::query("INSERT INTO MENU_CATEGORY (CATEGORY_NAME, CATEGORY_ICON, CATEGORY_ORDER) VALUES ('공통', 'fas fa-cog', 100)");
        $commonCategory = DB::queryFirstRow("SELECT * FROM MENU_CATEGORY WHERE CATEGORY_NAME = '공통'");
        echo "공통 카테고리를 생성했습니다.<br>";
    }
    
    // 회원정보 수정 메뉴가 이미 있는지 확인
    $existingMenu = DB::queryFirstRow("SELECT * FROM MENU_MASTER WHERE MENU_NAME = '회원정보 수정'");
    
    if ($existingMenu) {
        echo "회원정보 수정 메뉴가 이미 존재합니다.<br>";
    } else {
        // 회원정보 수정 메뉴 추가
        $menuData = [
            'MENU_NAME' => '회원정보 수정',
            'MENU_URL' => 'common/user-profile.php',
            'MENU_ICON' => 'ri-user-settings-line',
            'MENU_ORDER' => 1,
            'MENU_USE' => 'Y',
            'MENU_CATEGORY_ID' => $commonCategory['CATEGORY_ID'],
            'MENU_DESC' => '개인 회원정보 수정',
            'MENU_REG_DT' => date('YmdHis'),
            'MENU_EDT_DT' => date('YmdHis')
        ];
        
        $result = DB::query("
            INSERT INTO MENU_MASTER (
                MENU_NAME, MENU_URL, MENU_ICON, MENU_ORDER, MENU_USE, 
                MENU_CATEGORY_ID, MENU_DESC, MENU_REG_DT, MENU_EDT_DT
            ) VALUES (%s, %s, %s, %d, %s, %d, %s, %s, %s)
        ", 
            $menuData['MENU_NAME'],
            $menuData['MENU_URL'],
            $menuData['MENU_ICON'],
            $menuData['MENU_ORDER'],
            $menuData['MENU_USE'],
            $menuData['MENU_CATEGORY_ID'],
            $menuData['MENU_DESC'],
            $menuData['MENU_REG_DT'],
            $menuData['MENU_EDT_DT']
        );
        
        if ($result) {
            $menuId = DB::insertId();
            echo "회원정보 수정 메뉴가 성공적으로 추가되었습니다. (메뉴 ID: {$menuId})<br>";
            
            // 모든 사용자에게 메뉴 권한 부여
            $users = DB::queryAllRows("SELECT MU_UID FROM MOUSE_USERS WHERE MU_USE = 'Y'");
            $grantedCount = 0;
            
            foreach ($users as $user) {
                $existingPermission = DB::queryFirstRow(
                    "SELECT * FROM MENU_PERMISSION WHERE MENU_ID = %d AND USER_ID = %d", 
                    $menuId, 
                    $user['MU_UID']
                );
                
                if (!$existingPermission) {
                    DB::query("
                        INSERT INTO MENU_PERMISSION (MENU_ID, USER_ID, PERM_READ, PERM_WRITE, PERM_DELETE, PERM_REG_DT) 
                        VALUES (%d, %d, 'Y', 'Y', 'N', %s)
                    ", $menuId, $user['MU_UID'], date('YmdHis'));
                    $grantedCount++;
                }
            }
            
            echo "{$grantedCount}명의 사용자에게 메뉴 권한을 부여했습니다.<br>";
            
        } else {
            echo "메뉴 추가에 실패했습니다.<br>";
        }
    }
    
    // 현재 메뉴 상태 확인
    echo "<h4>현재 공통 메뉴 목록:</h4>";
    $commonMenus = DB::queryAllRows("
        SELECT m.MENU_ID, m.MENU_NAME, m.MENU_URL, m.MENU_ICON, m.MENU_ORDER, m.MENU_USE
        FROM MENU_MASTER m
        JOIN MENU_CATEGORY c ON m.MENU_CATEGORY_ID = c.CATEGORY_ID
        WHERE c.CATEGORY_NAME = '공통'
        ORDER BY m.MENU_ORDER ASC
    ");
    
    if (empty($commonMenus)) {
        echo "공통 메뉴가 없습니다.<br>";
    } else {
        foreach ($commonMenus as $menu) {
            echo "ID: {$menu['MENU_ID']}, 이름: {$menu['MENU_NAME']}, URL: {$menu['MENU_URL']}, 사용: {$menu['MENU_USE']}<br>";
        }
    }
    
    echo "<br><strong>메뉴 추가 완료! 이제 왼쪽 사이드바에서 '회원정보 수정' 메뉴를 확인할 수 있습니다.</strong>";
    
} catch (Exception $e) {
    echo "오류 발생: " . $e->getMessage();
}
?>
