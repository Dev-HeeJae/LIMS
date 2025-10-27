<?php
/**
 * 메뉴 관리 함수들
 * 데이터베이스에서 메뉴를 관리하는 함수들
 */

// 데이터베이스 파일이 존재하는 경우에만 포함
if (file_exists(__DIR__ . '/database_meekro.php')) {
    require_once __DIR__ . '/database_meekro.php';
} else {
    // 데이터베이스 파일이 없는 경우 기본 함수들만 정의
    function initDB() { return false; }
    function getAll($query, ...$params) { return []; }
    function getOne($query, ...$params) { return null; }
    function getVal($query, ...$params) { return null; }
    function indb($target, $data, $where = null, $placeholder = null, $mode = null, $debugMode = null) { return false; }
    function runQuery($query, ...$params) { return false; }
}

/**
 * 동적 사이드바 메뉴 생성
 * @return string HTML 사이드바 메뉴
 */
function generateSidebarMenu() {
    try {
        initDB();
        
        // 사용자 역할 확인
        $isAdmin = !empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
        $isCage = !empty($_SESSION['is_cage']) && $_SESSION['is_cage'] == 1;
        $isEthics = !empty($_SESSION['is_ethics']) && $_SESSION['is_ethics'] == 1;
        $isGeneral = !empty($_SESSION['is_general']) && $_SESSION['is_general'] == 1;
        
        // 메뉴 조회 (카테고리별로 그룹화)
        $menus = DB::query("
            SELECT 
                mi.MENU_ID,
                mi.MENU_NAME,
                mi.MENU_URL,
                mi.MENU_ICON,
                mi.CATEGORY_ID,
                mi.SORT_ORDER,
                mi.IS_COMMON,
                mc.CATEGORY_NAME,
                mc.CATEGORY_ICON
            FROM MENU_ITEMS mi
            LEFT JOIN MENU_CATEGORIES mc ON mi.CATEGORY_ID = mc.CATEGORY_ID
            WHERE mi.IS_ACTIVE = 1
            ORDER BY mc.SORT_ORDER, mi.SORT_ORDER, mi.MENU_ID
        ");
        
        $html = '';
        $currentCategory = '';
        
        foreach ($menus as $menu) {
            $menuId = $menu['MENU_ID'];
            $menuName = htmlspecialchars($menu['MENU_NAME'] ?? '');
            $menuUrl = htmlspecialchars($menu['MENU_URL'] ?? '');
            $menuIcon = htmlspecialchars($menu['MENU_ICON'] ?? 'uil-circle');
            $categoryName = $menu['CATEGORY_NAME'] ?? '';
            $isCommon = $menu['IS_COMMON'];
            
            // 권한 확인
            $canView = false;
            if ($isAdmin) {
                $canView = true;
            } elseif ($isCommon) {
                $canView = true;
            } else {
                // URL 경로로 권한 확인
                if (strpos($menuUrl, 'admin/') === 0) {
                    $canView = $isAdmin;
                } elseif (strpos($menuUrl, 'cage/') === 0) {
                    $canView = $isCage;
                } elseif (strpos($menuUrl, 'ethics/') === 0) {
                    $canView = $isEthics;
                } elseif (strpos($menuUrl, 'general/') === 0) {
                    $canView = $isGeneral;
                } else {
                    $canView = true; // 기본 페이지는 허용
                }
            }
            
            if (!$canView) continue;
            
            // 카테고리 제목 출력
            if ($currentCategory !== $categoryName) {
                if ($currentCategory !== '') {
                    $html .= '</ul></li>'; // 이전 카테고리 닫기
                }
                $html .= '<li class="side-nav-title">' . htmlspecialchars($categoryName) . '</li>';
                $currentCategory = $categoryName;
            }
            
            // 메뉴 아이템 출력
            $html .= '<li class="side-nav-item">';
            $html .= '<a href="master.php?src=' . $menuId . '" class="side-nav-link">';
            $html .= '<i class="' . $menuIcon . '"></i>';
            $html .= '<span>' . $menuName . '</span>';
            $html .= '</a>';
            $html .= '</li>';
        }
        
        if ($currentCategory !== '') {
            $html .= '</ul></li>'; // 마지막 카테고리 닫기
        }
        
        return $html;
        
    } catch (Exception $e) {
        error_log("사이드바 메뉴 생성 오류: " . $e->getMessage());
        return '';
    }
}

/**
 * 사용자 역할에 따른 메뉴 조회
 * @param string $role_name 사용자 역할명
 * @return array 메뉴 배열
 */
function getMenusByRole($role_name) {
    try {
        initDB();
        
        $menus = getAll("
            SELECT DISTINCT
                mi.MENU_ID,
                mi.MENU_NAME,
                mi.MENU_URL,
                mi.MENU_ICON,
                mi.PARENT_MENU_ID,
                mi.MENU_LEVEL,
                mi.SORT_ORDER,
                mi.IS_COMMON,
                mc.CATEGORY_NAME,
                mc.CATEGORY_ICON,
                rmp.CAN_VIEW,
                rmp.CAN_CREATE,
                rmp.CAN_UPDATE,
                rmp.CAN_DELETE
            FROM MENU_ITEMS mi
            LEFT JOIN MENU_CATEGORIES mc ON mi.CATEGORY_ID = mc.CATEGORY_ID
            LEFT JOIN ROLE_MENU_PERMISSIONS rmp ON mi.MENU_ID = rmp.MENU_ID
            WHERE (rmp.ROLE_NAME = %s OR mi.IS_COMMON = 1)
            AND mi.IS_ACTIVE = 1
            AND mc.IS_ACTIVE = 1
            ORDER BY mc.SORT_ORDER, mi.SORT_ORDER
        ", $role_name);
        
        return $menus;
        
    } catch (Exception $e) {
        return [];
    }
}

/**
 * 모든 메뉴 카테고리 조회
 * @return array 카테고리 배열
 */
function getMenuCategories() {
    try {
        initDB();
        
        $categories = getAll("
            SELECT * FROM MENU_CATEGORIES 
            WHERE IS_ACTIVE = 1 
            ORDER BY SORT_ORDER
        ");
        
        return $categories;
        
    } catch (Exception $e) {
        return [];
    }
}

/**
 * 카테고리별 메뉴 조회
 * @param int $category_id 카테고리 ID
 * @return array 메뉴 배열
 */
function getMenusByCategory($category_id) {
    try {
        initDB();
        
        $menus = getAll("
            SELECT * FROM MENU_ITEMS 
            WHERE CATEGORY_ID = %i 
            AND IS_ACTIVE = 1 
            ORDER BY SORT_ORDER
        ", $category_id);
        
        return $menus;
        
    } catch (Exception $e) {
        return [];
    }
}

/**
 * 메뉴 추가
 * @param array $menu_data 메뉴 데이터
 * @return int|false 새 메뉴 ID 또는 false
 */
function addMenu($menu_data) {
    try {
        initDB();
        // INSERT 실행 후 insertId 반환
        $menuId = indb('MENU_ITEMS', [
            'CATEGORY_ID' => $menu_data['category_id'],
            'MENU_NAME' => $menu_data['menu_name'],
            'MENU_URL' => $menu_data['menu_url'],
            'MENU_ICON' => $menu_data['menu_icon'],
            'PARENT_MENU_ID' => $menu_data['parent_menu_id'] ?? null,
            'MENU_LEVEL' => $menu_data['menu_level'] ?? 1,
            'SORT_ORDER' => $menu_data['sort_order'] ?? 0,
            'IS_ACTIVE' => $menu_data['is_active'] ?? 1,
            'IS_COMMON' => $menu_data['is_common'] ?? 0,
        ]);
        return $menuId;
        
    } catch (Exception $e) {
        return false;
    }
}

/**
 * 메뉴 수정
 * @param int $menu_id 메뉴 ID
 * @param array $menu_data 수정할 데이터
 * @return bool 성공 여부
 */
function updateMenu($menu_id, $menu_data) {
    try {
        initDB();
        
        $updateData = [];
        foreach ($menu_data as $key => $value) {
            $updateData[$key] = $value;
        }
        
        indb('MENU_ITEMS', $updateData, 'MENU_ID = %i', $menu_id);
        return true;
        
    } catch (Exception $e) {
        return false;
    }
}

/**
 * 메뉴 삭제
 * @param int $menu_id 메뉴 ID
 * @return bool 성공 여부
 */
function deleteMenu($menu_id) {
    try {
        initDB();
        
        // 하위 메뉴가 있는지 확인
        $sub_menus = getVal("
            SELECT COUNT(*) FROM MENU_ITEMS 
            WHERE PARENT_MENU_ID = %i AND IS_ACTIVE = 1
        ", $menu_id);
        
        if ($sub_menus > 0) {
            return false; // 하위 메뉴가 있으면 삭제 불가
        }
        
        // 메뉴 비활성화 (실제 삭제 대신)
        indb('MENU_ITEMS', ['IS_ACTIVE' => 0], 'MENU_ID = %i', $menu_id);
        
        return true;
        
    } catch (Exception $e) {
        return false;
    }
}

/**
 * 역할별 메뉴 권한 설정
 * @param string $role_name 역할명
 * @param int $menu_id 메뉴 ID
 * @param array $permissions 권한 배열
 * @return bool 성공 여부
 */
function setMenuPermissions($role_name, $menu_id, $permissions) {
    try {
        initDB();
        
        runQuery("
            INSERT INTO ROLE_MENU_PERMISSIONS (ROLE_NAME, MENU_ID, CAN_VIEW, CAN_CREATE, CAN_UPDATE, CAN_DELETE) 
            VALUES (%s, %i, %i, %i, %i, %i)
            ON DUPLICATE KEY UPDATE 
            CAN_VIEW = VALUES(CAN_VIEW),
            CAN_CREATE = VALUES(CAN_CREATE),
            CAN_UPDATE = VALUES(CAN_UPDATE),
            CAN_DELETE = VALUES(CAN_DELETE)
        ", 
            $role_name,
            $menu_id,
            $permissions['can_view'] ?? 0,
            $permissions['can_create'] ?? 0,
            $permissions['can_update'] ?? 0,
            $permissions['can_delete'] ?? 0
        );
        
        return true;
        
    } catch (Exception $e) {
        return false;
    }
}

/**
 * 계층적 메뉴 구조 생성
 * @param array $menus 메뉴 배열
 * @return array 계층적 메뉴 구조
 */
function buildMenuHierarchy($menus) {
    $menu_tree = [];
    $menu_map = [];
    
    // 메뉴를 ID로 매핑
    foreach ($menus as $menu) {
        $menu_map[$menu['menu_id']] = $menu;
        $menu_map[$menu['menu_id']]['children'] = [];
    }
    
    // 계층 구조 생성
    foreach ($menus as $menu) {
        if ($menu['parent_menu_id'] && isset($menu_map[$menu['parent_menu_id']])) {
            $menu_map[$menu['parent_menu_id']]['children'][] = &$menu_map[$menu['menu_id']];
        } else {
            $menu_tree[] = &$menu_map[$menu['menu_id']];
        }
    }
    
    return $menu_tree;
}

/**
 * 메뉴 HTML 생성 (세로 레이아웃)
 * @param string $role_name 사용자 역할명
 * @return string 메뉴 HTML
 */
function generateVerticalMenu($role_name) {
    $menus = getMenusByRole($role_name);
    $menu_tree = buildMenuHierarchy($menus);
    
    $html = '<ul class="side-nav">';
    
    // 카테고리별 메뉴 그룹화
    $categories = [];
    foreach ($menus as $menu) {
        $category = $menu['CATEGORY_NAME'];
        if (!isset($categories[$category])) {
            $categories[$category] = [];
        }
        $categories[$category][] = $menu;
    }
    
    foreach ($categories as $category_name => $category_menus) {
        if ($category_name === '공통') continue;
        
        // 각 카테고리별 대시보드 추가
        $dashboard_url = getDashboardUrlByRole($role_name);
        $html .= '
            <li class="side-nav-item" data-role="' . strtolower(str_replace(' ', '_', $category_name)) . '">
                <a href="' . $dashboard_url . '" class="side-nav-link">
                    <i class="uil-home-alt"></i>
                    <span>' . $category_name . ' 대시보드</span>
                </a>
            </li>
        ';
        
        $html .= '<li class="side-nav-title" data-role="' . strtolower(str_replace(' ', '_', $category_name)) . '">' . $category_name . '</li>';
        
        $parent_menus = [];
        $child_menus = [];
        
        foreach ($category_menus as $menu) {
            if ($menu['parent_menu_id']) {
                $child_menus[$menu['parent_menu_id']][] = $menu;
            } else {
                $parent_menus[] = $menu;
            }
        }
        
        foreach ($parent_menus as $menu) {
            $menu_id = 'menu_' . $menu['MENU_ID'];
            $has_children = isset($child_menus[$menu['MENU_ID']]);
            
            if ($has_children) {
                $html .= '
                    <li class="side-nav-item" data-role="' . strtolower(str_replace(' ', '_', $category_name)) . '">
                        <a data-bs-toggle="collapse" href="#' . $menu_id . '" aria-expanded="false" aria-controls="' . $menu_id . '" class="side-nav-link">
                            <i class="' . $menu['MENU_ICON'] . '"></i>
                            <span>' . $menu['MENU_NAME'] . '</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="' . $menu_id . '">
                            <ul class="side-nav-second-level">
                ';
                
                foreach ($child_menus[$menu['MENU_ID']] as $child_menu) {
                    $html .= '
                        <li>
                            <a href="' . $child_menu['MENU_URL'] . '">' . $child_menu['MENU_NAME'] . '</a>
                        </li>
                    ';
                }
                
                $html .= '
                            </ul>
                        </div>
                    </li>
                ';
            } else {
                $html .= '
                    <li class="side-nav-item" data-role="' . strtolower(str_replace(' ', '_', $category_name)) . '">
                        <a href="' . $menu['MENU_URL'] . '" class="side-nav-link">
                            <i class="' . $menu['MENU_ICON'] . '"></i>
                            <span>' . $menu['MENU_NAME'] . '</span>
                        </a>
                    </li>
                ';
            }
        }
    }
    
    if (isset($categories['공통'])) {
        $html .= '<li class="side-nav-title" data-role="common">공통</li>';
        
        foreach ($categories['공통'] as $menu) {
            $html .= '
                <li class="side-nav-item" data-role="common">
                    <a href="' . $menu['MENU_URL'] . '" class="side-nav-link">
                        <i class="' . $menu['MENU_ICON'] . '"></i>
                        <span>' . $menu['MENU_NAME'] . '</span>
                    </a>
                </li>
            ';
        }
    }
    
    $html .= '</ul>';
    
    return $html;
}

/**
 * 메뉴 HTML 생성 (가로 레이아웃)
 * @param string $role_name 사용자 역할명
 * @return string 메뉴 HTML
 */
function generateHorizontalMenu($role_name) {
    $menus = getMenusByRole($role_name);
    
    $html = '<ul class="navbar-nav">';
    
    $categories = [];
    foreach ($menus as $menu) {
        $category = $menu['CATEGORY_NAME'];
        if (!isset($categories[$category])) {
            $categories[$category] = [];
        }
        $categories[$category][] = $menu;
    }
    
    foreach ($categories as $category_name => $category_menus) {
        if ($category_name === '공통') continue;
        
        $role_class = strtolower(str_replace(' ', '_', $category_name));
        $html .= '
            <li class="nav-item dropdown" data-role="' . $role_class . '">
                <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-' . $role_class . '" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="' . $category_menus[0]['CATEGORY_ICON'] . '"></i>' . $category_name . ' <div class="arrow-down"></div>
                </a>
                <div class="dropdown-menu" aria-labelledby="topnav-' . $role_class . '">
        ';
        
        foreach ($category_menus as $menu) {
            if ($menu['PARENT_MENU_ID']) continue;
            
            $html .= '<a href="' . $menu['MENU_URL'] . '" class="dropdown-item">' . $menu['MENU_NAME'] . '</a>';
        }
        
        $html .= '
                </div>
            </li>
        ';
    }
    
    if (isset($categories['공통'])) {
        $html .= '
            <li class="nav-item dropdown" data-role="common">
                <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-common" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="uil-envelope"></i>공통 <div class="arrow-down"></div>
                </a>
                <div class="dropdown-menu" aria-labelledby="topnav-common">
        ';
        
        foreach ($categories['공통'] as $menu) {
            $html .= '<a href="' . $menu['MENU_URL'] . '" class="dropdown-item">' . $menu['MENU_NAME'] . '</a>';
        }
        
        $html .= '
                </div>
            </li>
        ';
    }
    
    $html .= '</ul>';
    
    return $html;
}

/**
 * 역할별 대시보드 URL 반환
 * @param string $role_name 사용자 역할명
 * @return string 대시보드 URL
 */
function getDashboardUrlByRole($role_name) {
    switch ($role_name) {
        case 'ADMIN':
            return 'admin/';
        case '케이지관리자':
            return 'cage/';
        case '윤리관리자':
            return 'ethics/';
        case '일반사용자':
            return 'general/';
        default:
            return 'index.php';
    }
}

/**
 * 현재 사용자의 메뉴 표시 여부 확인
 * @param string $menu_name 메뉴명
 * @return bool 표시 여부
 */
function canViewMenu($menu_name) {
    if (!isset($_SESSION['role_name'])) {
        return false;
    }
    
    $menus = getMenusByRole($_SESSION['role_name']);
    
    foreach ($menus as $menu) {
        if ($menu['MENU_NAME'] === $menu_name && $menu['CAN_VIEW']) {
            return true;
        }
    }
    
    return false;
}

/**
 * 메뉴 권한 확인
 * @param string $menu_name 메뉴명
 * @param string $permission 권한 타입 (view, create, update, delete)
 * @return bool 권한 여부
 */
function hasMenuPermission($menu_name, $permission) {
    if (!isset($_SESSION['role_name'])) {
        return false;
    }
    
    $menus = getMenusByRole($_SESSION['role_name']);
    
    foreach ($menus as $menu) {
        if ($menu['MENU_NAME'] === $menu_name) {
            switch ($permission) {
                case 'view':
                    return $menu['CAN_VIEW'];
                case 'create':
                    return $menu['CAN_CREATE'];
                case 'update':
                    return $menu['CAN_UPDATE'];
                case 'delete':
                    return $menu['CAN_DELETE'];
                default:
                    return false;
            }
        }
    }
    
    return false;
}
?>
