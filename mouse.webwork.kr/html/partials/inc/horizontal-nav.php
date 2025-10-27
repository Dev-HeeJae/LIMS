<!-- ========== Horizontal Menu Start ========== -->
<div class="topnav">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg">
            <div class="collapse navbar-collapse" id="topnav-menu-content">
                <?php
                // 메뉴 함수 포함
                require_once __DIR__ . '/../../config/menu_functions.php';
                
                // 현재 사용자 역할에 따른 메뉴 생성
                $user_role = $_SESSION['role_name'] ?? 'ADMIN';
                
                // 메뉴 생성 시도
                try {
                    echo generateHorizontalMenu($user_role);
                } catch (Exception $e) {
                    // 메뉴 생성 실패 시 기본 메뉴 표시
                    echo '<ul class="navbar-nav">';
                    echo '<li class="nav-item dropdown">';
                    echo '<a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-admin" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">';
                    echo '<i class="uil-home-alt"></i>관리자 <div class="arrow-down"></div>';
                    echo '</a>';
                    echo '<div class="dropdown-menu" aria-labelledby="topnav-admin">';
                    echo '<a href="../admin/admin-dashboard.php" class="dropdown-item">대시보드</a>';
                    echo '<a href="../admin/user-management.php" class="dropdown-item">사용자 관리</a>';
                    echo '<a href="../admin/menu-manager.php" class="dropdown-item">메뉴 관리</a>';
                    echo '</div>';
                    echo '</li>';
                    echo '</ul>';
                }
                ?>
            </div>
        </nav>
    </div>
</div>
<!-- ========== Horizontal Menu End ========== -->