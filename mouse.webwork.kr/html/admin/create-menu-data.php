<?php
/**
 * 메뉴 데이터 직접 생성 스크립트
 */

// 전역 초기화
require_once dirname(__DIR__) . '/config/init_global.inc.php';
require_once dirname(__DIR__) . '/config/database_meekro.php';

// 관리자 권한 확인
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    die('로그인이 필요합니다.');
}

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    die('관리자 권한이 필요합니다.');
}

echo "<h2>메뉴 데이터 직접 생성</h2>";

try {
    // DB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    echo "<h3>1. 카테고리 생성</h3>";
    
    // 카테고리 데이터 삽입 (CATEGORY_DESC 컬럼 제외)
    $categories = [
        ['name' => '관리자', 'sort' => 1],
        ['name' => '케이지관리', 'sort' => 2],
        ['name' => '윤리관리', 'sort' => 3],
        ['name' => '일반사용자', 'sort' => 4],
        ['name' => '공통', 'sort' => 5]
    ];
    
    $categoryIds = [];
    foreach ($categories as $cat) {
        // 중복 확인
        $exists = DB::queryFirstField("SELECT COUNT(*) FROM MENU_CATEGORIES WHERE CATEGORY_NAME = %s", $cat['name']);
        if ($exists == 0) {
            DB::query("INSERT INTO MENU_CATEGORIES (CATEGORY_NAME, SORT_ORDER) VALUES (%s, %i)",
                $cat['name'], $cat['sort']);
            $categoryId = DB::insertId();
            $categoryIds[$cat['name']] = $categoryId;
            echo "✓ 카테고리 '{$cat['name']}' 생성 완료 (ID: $categoryId)<br>";
        } else {
            $categoryId = DB::queryFirstField("SELECT CATEGORY_ID FROM MENU_CATEGORIES WHERE CATEGORY_NAME = %s", $cat['name']);
            $categoryIds[$cat['name']] = $categoryId;
            echo "- 카테고리 '{$cat['name']}' 이미 존재 (ID: $categoryId)<br>";
        }
    }
    
    echo "<h3>2. 메뉴 아이템 생성</h3>";
    
    // 메뉴 아이템 데이터 삽입
    $menuItems = [
        // 관리자 메뉴
        ['category' => '관리자', 'name' => '대시보드', 'url' => 'admin/admin-dashboard.php', 'icon' => 'fas fa-tachometer-alt', 'sort' => 1],
        ['category' => '관리자', 'name' => '사용자 관리', 'url' => 'admin/user-management.php', 'icon' => 'fas fa-users', 'sort' => 2],
        ['category' => '관리자', 'name' => '메뉴 관리', 'url' => 'admin/menu-manager.php', 'icon' => 'fas fa-list', 'sort' => 3],
        
        // 케이지관리 메뉴
        ['category' => '케이지관리', 'name' => '케이지 대시보드', 'url' => 'cage/cage-dashboard.php', 'icon' => 'fas fa-home', 'sort' => 1],
        ['category' => '케이지관리', 'name' => '케이지 관리', 'url' => 'cage/cage-management.php', 'icon' => 'fas fa-th', 'sort' => 2],
        
        // 윤리관리 메뉴
        ['category' => '윤리관리', 'name' => '윤리 대시보드', 'url' => 'ethics/ethics-dashboard.php', 'icon' => 'fas fa-balance-scale', 'sort' => 1],
        
        // 일반사용자 메뉴
        ['category' => '일반사용자', 'name' => '일반 대시보드', 'url' => 'general/general-dashboard.php', 'icon' => 'fas fa-chart-line', 'sort' => 1],
        
        // 공통 메뉴
        ['category' => '공통', 'name' => '로그아웃', 'url' => 'auth/logout.php', 'icon' => 'fas fa-sign-out-alt', 'sort' => 1, 'common' => 1]
    ];
    
    foreach ($menuItems as $item) {
        // 중복 확인
        $exists = DB::queryFirstField("SELECT COUNT(*) FROM MENU_ITEMS WHERE MENU_NAME = %s AND CATEGORY_ID = %i", 
            $item['name'], $categoryIds[$item['category']]);
        
        if ($exists == 0) {
            $isCommon = isset($item['common']) ? 1 : 0;
            DB::query("INSERT INTO MENU_ITEMS (CATEGORY_ID, MENU_NAME, MENU_URL, MENU_ICON, SORT_ORDER, IS_COMMON) VALUES (%i, %s, %s, %s, %i, %i)",
                $categoryIds[$item['category']], $item['name'], $item['url'], $item['icon'], $item['sort'], $isCommon);
            $menuId = DB::insertId();
            echo "✓ 메뉴 '{$item['name']}' 생성 완료 (ID: $menuId)<br>";
        } else {
            echo "- 메뉴 '{$item['name']}' 이미 존재<br>";
        }
    }
    
    echo "<br><h3>3. 생성 완료!</h3>";
    echo "<p>메뉴 데이터가 성공적으로 생성되었습니다.</p>";
    echo "<a href='menu-manager.php' class='btn btn-primary'>메뉴 관리자로 이동</a>";
    echo "<br><br>";
    echo "<a href='debug-menu.php' class='btn btn-secondary'>디버깅 페이지로 돌아가기</a>";
    
    // 현재 메뉴 목록 출력
    echo "<br><h3>4. 생성된 메뉴 목록</h3>";
    $menus = DB::queryAllRows("
        SELECT 
            mi.MENU_ID,
            mi.MENU_NAME,
            mi.MENU_URL,
            mi.MENU_ICON,
            mi.SORT_ORDER,
            mi.IS_ACTIVE,
            mi.IS_COMMON,
            mc.CATEGORY_NAME
        FROM MENU_ITEMS mi
        LEFT JOIN MENU_CATEGORIES mc ON mi.CATEGORY_ID = mc.CATEGORY_ID
        ORDER BY mc.SORT_ORDER, mi.SORT_ORDER, mi.MENU_ID
    ");
    
    if (!empty($menus)) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>카테고리</th><th>메뉴명</th><th>URL</th><th>아이콘</th><th>정렬</th><th>활성</th><th>공통</th></tr>";
        foreach ($menus as $menu) {
            $active = $menu['IS_ACTIVE'] ? '활성' : '비활성';
            $common = $menu['IS_COMMON'] ? '예' : '아니오';
            echo "<tr>";
            echo "<td>{$menu['MENU_ID']}</td>";
            echo "<td>{$menu['CATEGORY_NAME']}</td>";
            echo "<td>{$menu['MENU_NAME']}</td>";
            echo "<td>{$menu['MENU_URL']}</td>";
            echo "<td>{$menu['MENU_ICON']}</td>";
            echo "<td>{$menu['SORT_ORDER']}</td>";
            echo "<td>{$active}</td>";
            echo "<td>{$common}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<div style='color: red;'>오류: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<div>파일: " . htmlspecialchars($e->getFile()) . "</div>";
    echo "<div>라인: " . $e->getLine() . "</div>";
}
?>
