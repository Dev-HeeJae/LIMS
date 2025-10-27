        <!-- ========== Left Sidebar Start ========== -->
        <div class="leftside-menu">



            <!-- Brand Logo Dark -->
            <a href="#index.php" class="logo logo-dark d-flex align-items-center">
                <span class="logo-lg">
                    <img src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/new_main_ir.jpg" alt="LARRC Logo" class="me-2" style="height: 28px;">
                    <span class="brand-text">LARRC 실험동물 관리 시스템</span>
                </span>
            </a>

            <!-- Sidebar Hover Menu Toggle Button -->
            <div class="button-sm-hover" data-bs-toggle="tooltip" data-bs-placement="right" title="Show Full Sidebar">
                <i class="ri-checkbox-blank-circle-line align-middle"></i>
            </div>

            <!-- Full Sidebar Menu Close Button -->
            <div class="button-close-fullsidebar">
                <i class="ri-close-fill align-middle"></i>
            </div>

            <!-- Sidebar -->
            <div class="h-100" id="leftside-menu-container" data-simplebar>
                <!-- Leftbar User -->
                <div class="leftbar-user">
                    <a href="#pages-profile.php">
                        <span class="leftbar-user-name mt-2">양희재</span>
                    </a>
                </div>

                <!--- Sidemenu -->
                <ul class="side-nav">

                    <!-- 메인 섹션 -->
                    <li class="side-nav-item">
                        <a href="master.php?src=10" class="side-nav-link">
                            <i class="uil-home-alt"></i>
                            <span> 대시보드 </span>
                        </a>
                    </li>
     
<?php
    // 세션 역할 플래그 및 표시 여부 계산 (서버 사이드 렌더링)
    $isAdmin   = !empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
    $isCage    = !empty($_SESSION['is_cage']) && $_SESSION['is_cage'] == 1;
    $isEthics  = !empty($_SESSION['is_ethics']) && $_SESSION['is_ethics'] == 1;
    $isGeneral = !empty($_SESSION['is_general']) && $_SESSION['is_general'] == 1;
    $showAdmin = $isAdmin;
    $showCage = $isAdmin || $isCage;
    $showEthics = $isAdmin || $isEthics;
    $showGeneral = $isAdmin || $isGeneral;
    $base = (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : '';
    
    // 메뉴 캐싱 - 한 번만 로드
    static $menuCache = null;
    if ($menuCache === null) {
        try {
            if (class_exists('DB') && DB::$connection) {
                $menuCache = DB::query("
                    SELECT 
                        mi.MENU_ID, 
                        mi.MENU_NAME, 
                        mi.MENU_URL, 
                        mi.MENU_ICON, 
                        mi.SORT_ORDER,
                        mc.CATEGORY_NAME
                    FROM MENU_ITEMS mi
                    LEFT JOIN MENU_CATEGORIES mc ON mi.CATEGORY_ID = mc.CATEGORY_ID
                    WHERE mi.IS_ACTIVE = 1
                    ORDER BY mc.SORT_ORDER, mi.SORT_ORDER, mi.MENU_ID
                ");
            } else {
                $menuCache = [];
            }
        } catch (Exception $e) {
            $menuCache = [];
        }
    }
    
    // 카테고리별 메뉴 그룹화
    $menusByCategory = [];
    foreach ($menuCache as $menu) {
        $category = $menu['CATEGORY_NAME'] ?: '기타';
        if (!isset($menusByCategory[$category])) {
            $menusByCategory[$category] = [];
        }
        $menusByCategory[$category][] = $menu;
    }
    
?>
                    <!-- ADMIN 메뉴 -->
                    <?php if ($showAdmin && isset($menusByCategory['관리자'])): ?>
                    <li class="side-nav-title" data-role="admin">ADMIN</li>
                    <?php foreach ($menusByCategory['관리자'] as $menu): ?>
                    <?php if (($menu['MENU_URL'] ?? '') === 'cage/cage-assignment.php') continue; ?>
                    <li class="side-nav-item" data-role="admin">
                        <a href="<?php echo $base . 'master.php?src=' . $menu['MENU_ID']; ?>" class="side-nav-link">
                            <i class="<?php echo $menu['MENU_ICON'] ?: 'fas fa-circle'; ?>"></i>
                            <span><?= htmlspecialchars($menu['MENU_NAME']) ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- 케이지 관리자 메뉴 -->
                    <?php if ($showCage && isset($menusByCategory['케이지관리자'])): ?>
                    <li class="side-nav-title" data-role="cage_manager">케이지 관리자</li>
                    <?php foreach ($menusByCategory['케이지관리자'] as $menu): ?>
                    <?php if (($menu['MENU_URL'] ?? '') === 'cage/cage-assignment.php') continue; ?>
                    <li class="side-nav-item" data-role="cage_manager">
                        <a href="<?php echo $base . 'master.php?src=' . $menu['MENU_ID']; ?>" class="side-nav-link">
                            <i class="<?php echo $menu['MENU_ICON'] ?: 'fas fa-circle'; ?>"></i>
                            <span><?= htmlspecialchars($menu['MENU_NAME']) ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- 윤리 관리자 메뉴 -->
                    <?php if ($showEthics && isset($menusByCategory['윤리관리'])): ?>
                    <li class="side-nav-title" data-role="ethics_manager">윤리 관리자</li>
                    <?php foreach ($menusByCategory['윤리관리'] as $menu): ?>
                    <li class="side-nav-item" data-role="ethics_manager">
                        <a href="<?php echo $base . 'master.php?src=' . $menu['MENU_ID']; ?>" class="side-nav-link">
                            <i class="<?php echo $menu['MENU_ICON'] ?: 'fas fa-circle'; ?>"></i>
                            <span><?= htmlspecialchars($menu['MENU_NAME']) ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- 일반 사용자 메뉴 -->
                    <?php if ($showGeneral && isset($menusByCategory['일반사용자'])): ?>
                    <li class="side-nav-title" data-role="general_user">일반 사용자</li>
                    <?php foreach ($menusByCategory['일반사용자'] as $menu): ?>
                    <li class="side-nav-item" data-role="general_user">
                        <a href="<?php echo $base . 'master.php?src=' . $menu['MENU_ID']; ?>" class="side-nav-link">
                            <i class="<?php echo $menu['MENU_ICON'] ?: 'fas fa-circle'; ?>"></i>
                            <span><?= htmlspecialchars($menu['MENU_NAME']) ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- 공통 메뉴 -->
                    <?php if (isset($menusByCategory['공통'])): ?>
                    <li class="side-nav-title" data-role="common">공통</li>
                    <?php foreach ($menusByCategory['공통'] as $menu): ?>
                    <li class="side-nav-item" data-role="common">
                        <?php if (trim($menu['MENU_URL']) === 'common/user-profile.php'): ?>
                            <a href="#" class="side-nav-link" onclick="openProfileModal(); return false;">
                                <i class="<?php echo $menu['MENU_ICON'] ?: 'fas fa-user'; ?>"></i>
                                <span><?= htmlspecialchars($menu['MENU_NAME']) ?></span>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo $base . 'master.php?src=' . $menu['MENU_ID']; ?>" class="side-nav-link">
                                <i class="<?php echo $menu['MENU_ICON'] ?: 'fas fa-circle'; ?>"></i>
                                <span><?= htmlspecialchars($menu['MENU_NAME']) ?></span>
                            </a>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                    <?php endif; ?>

                </ul>
                <!--- End Sidemenu -->

                <div class="clearfix"></div>
            </div>
        </div>
        <!-- ========== Left Sidebar End ========== -->