<?php
/**
 * 메뉴 관리 테이블 초기화 스크립트
 * MENU_ITEMS와 MENU_CATEGORIES 테이블을 생성하고 기본 데이터를 삽입합니다.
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

try {
    // DB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    echo "<h2>메뉴 관리 테이블 초기화</h2>";
    
    // 1. MENU_CATEGORIES 테이블 생성
    echo "<h3>1. 메뉴 카테고리 테이블 생성</h3>";
    
    $createCategoriesTable = "
        CREATE TABLE IF NOT EXISTS MENU_CATEGORIES (
            CATEGORY_ID INT AUTO_INCREMENT PRIMARY KEY,
            CATEGORY_NAME VARCHAR(100) NOT NULL,
            CATEGORY_DESC TEXT,
            SORT_ORDER INT DEFAULT 0,
            IS_ACTIVE TINYINT(1) DEFAULT 1,
            CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UPDATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    DB::query($createCategoriesTable);
    echo "✓ MENU_CATEGORIES 테이블 생성 완료<br>";
    
    // 2. MENU_ITEMS 테이블 생성
    echo "<h3>2. 메뉴 아이템 테이블 생성</h3>";
    
    $createItemsTable = "
        CREATE TABLE IF NOT EXISTS MENU_ITEMS (
            MENU_ID INT AUTO_INCREMENT PRIMARY KEY,
            CATEGORY_ID INT NOT NULL,
            MENU_NAME VARCHAR(100) NOT NULL,
            MENU_URL VARCHAR(255),
            MENU_ICON VARCHAR(50),
            PARENT_MENU_ID INT NULL,
            MENU_LEVEL INT DEFAULT 1,
            SORT_ORDER INT DEFAULT 0,
            IS_ACTIVE TINYINT(1) DEFAULT 1,
            IS_COMMON TINYINT(1) DEFAULT 0,
            CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UPDATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (CATEGORY_ID) REFERENCES MENU_CATEGORIES(CATEGORY_ID) ON DELETE CASCADE,
            FOREIGN KEY (PARENT_MENU_ID) REFERENCES MENU_ITEMS(MENU_ID) ON DELETE CASCADE,
            INDEX idx_category (CATEGORY_ID),
            INDEX idx_parent (PARENT_MENU_ID),
            INDEX idx_active (IS_ACTIVE)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    DB::query($createItemsTable);
    echo "✓ MENU_ITEMS 테이블 생성 완료<br>";
    
    // 3. 기본 카테고리 데이터 삽입
    echo "<h3>3. 기본 카테고리 데이터 삽입</h3>";
    
    $categories = [
        ['name' => '관리자', 'desc' => '관리자 전용 메뉴', 'sort' => 1],
        ['name' => '케이지관리자', 'desc' => '케이지 관리자 메뉴', 'sort' => 2],
        ['name' => '윤리관리', 'desc' => '윤리 관리 메뉴', 'sort' => 3],
        ['name' => '일반사용자', 'desc' => '일반 사용자 메뉴', 'sort' => 4],
        ['name' => '공통', 'desc' => '공통 메뉴', 'sort' => 5]
    ];
    
    foreach ($categories as $cat) {
        // 중복 확인
        $exists = DB::queryFirstField("SELECT COUNT(*) FROM MENU_CATEGORIES WHERE CATEGORY_NAME = %s", $cat['name']);
        if ($exists == 0) {
            DB::query("INSERT INTO MENU_CATEGORIES (CATEGORY_NAME, CATEGORY_DESC, SORT_ORDER) VALUES (%s, %s, %i)",
                $cat['name'], $cat['desc'], $cat['sort']);
            echo "✓ 카테고리 '{$cat['name']}' 추가 완료<br>";
        } else {
            echo "- 카테고리 '{$cat['name']}' 이미 존재<br>";
        }
    }
    
    // 4. 기본 메뉴 데이터 삽입
    echo "<h3>4. 기본 메뉴 데이터 삽입</h3>";
    
    // 카테고리 ID 조회
    $categoryIds = [];
    $categoryList = DB::query("SELECT CATEGORY_ID, CATEGORY_NAME FROM MENU_CATEGORIES");
    foreach ($categoryList as $cat) {
        $categoryIds[$cat['CATEGORY_NAME']] = $cat['CATEGORY_ID'];
    }
    
    $menuItems = [
        // 관리자 메뉴
        ['category' => '관리자', 'name' => '대시보드', 'url' => 'admin/admin-dashboard.php', 'icon' => 'fas fa-tachometer-alt', 'sort' => 1],
        ['category' => '관리자', 'name' => '사용자 관리', 'url' => 'admin/user-management.php', 'icon' => 'fas fa-users', 'sort' => 2],
        ['category' => '관리자', 'name' => '메뉴 관리', 'url' => 'admin/menu-manager.php', 'icon' => 'fas fa-list', 'sort' => 3],
        ['category' => '관리자', 'name' => '건물 관리', 'url' => 'admin/building-management.php', 'icon' => 'fas fa-building', 'sort' => 4],
        ['category' => '관리자', 'name' => '룸 관리', 'url' => 'admin/room-management.php', 'icon' => 'fas fa-door-open', 'sort' => 5],
        
        // 케이지관리자 메뉴
        ['category' => '케이지관리자', 'name' => '케이지 대시보드', 'url' => 'cage/cage-dashboard.php', 'icon' => 'fas fa-home', 'sort' => 1],
        ['category' => '케이지관리자', 'name' => '케이지 관리', 'url' => 'cage/cage-management.php', 'icon' => 'fas fa-th', 'sort' => 2],
        ['category' => '케이지관리자', 'name' => '랙 관리', 'url' => 'cage/rack-management.php', 'icon' => 'fas fa-layer-group', 'sort' => 3],
        ['category' => '케이지관리자', 'name' => '동물실험승인번호 관리', 'url' => 'cage/lacuc-management.php', 'icon' => 'fas fa-clipboard-list', 'sort' => 4],
        
        // 윤리관리 메뉴
        ['category' => '윤리관리', 'name' => '윤리 대시보드', 'url' => 'ethics/ethics-dashboard.php', 'icon' => 'fas fa-balance-scale', 'sort' => 1],
        ['category' => '윤리관리', 'name' => '시스템 로그', 'url' => 'ethics/system-logs.php', 'icon' => 'fas fa-file-alt', 'sort' => 2],
        
        // 일반사용자 메뉴
        ['category' => '일반사용자', 'name' => '일반 대시보드', 'url' => 'general/general-dashboard.php', 'icon' => 'fas fa-chart-line', 'sort' => 1],
        ['category' => '일반사용자', 'name' => '내 케이지', 'url' => 'general/my-cages.php', 'icon' => 'fas fa-home', 'sort' => 2],
        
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
            echo "✓ 메뉴 '{$item['name']}' 추가 완료<br>";
        } else {
            echo "- 메뉴 '{$item['name']}' 이미 존재<br>";
        }
    }
    
    echo "<br><h3>초기화 완료!</h3>";
    echo "<p>메뉴 관리 테이블이 성공적으로 초기화되었습니다.</p>";
    echo "<a href='menu-manager.php' class='btn btn-primary'>메뉴 관리자로 이동</a>";
    
    // 현재 메뉴 목록 출력
    echo "<br><h3>현재 메뉴 목록:</h3>";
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
    
    if (empty($menus)) {
        echo "메뉴가 없습니다.";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>카테고리</th><th>메뉴명</th><th>URL</th><th>아이콘</th><th>정렬</th><th>상태</th><th>공통</th></tr>";
        foreach ($menus as $menu) {
            $status = $menu['IS_ACTIVE'] == 1 ? '활성' : '비활성';
            $common = $menu['IS_COMMON'] == 1 ? '예' : '아니오';
            echo "<tr>";
            echo "<td>{$menu['CATEGORY_NAME']}</td>";
            echo "<td>{$menu['MENU_NAME']}</td>";
            echo "<td>{$menu['MENU_URL']}</td>";
            echo "<td>{$menu['MENU_ICON']}</td>";
            echo "<td>{$menu['SORT_ORDER']}</td>";
            echo "<td>{$status}</td>";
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
