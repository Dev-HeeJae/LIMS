<?php
/**
 * 관리자 대시보드
 */

// 전역 초기화(세션 시작 포함)
require_once dirname(__DIR__) . '/config/init_global.inc.php';

// 공통 함수 포함
require_once dirname(__DIR__) . '/config/functions.php';

// 데이터베이스 초기화
try {
    require_once dirname(__DIR__) . '/config/database_meekro.php';
    initDB();
} catch (Exception $e) {
    die("데이터베이스 연결 오류: " . $e->getMessage());
}

// 로그인 확인
requireLogin('../auth/login.php');

// 관리자 권한 확인
if (!isAdmin()) {
    // 디버그: 권한 확인 실패 시 세션 정보 출력
    echo "<h1>권한 확인 실패</h1>";
    echo "<p>isAdmin(): " . (isAdmin() ? 'true' : 'false') . "</p>";
    echo "<p>hasPermission('admin'): " . (hasPermission('admin') ? 'true' : 'false') . "</p>";
    echo "<p>role_name: " . ($_SESSION['role_name'] ?? 'null') . "</p>";
    echo "<p>is_admin: " . ($_SESSION['is_admin'] ?? 'null') . "</p>";
    echo "<p>authenticated: " . ($_SESSION['authenticated'] ?? 'null') . "</p>";
    echo "<pre>" . print_r($_SESSION, true) . "</pre>";
    exit;
}

include_once(dirname(__DIR__) . '/partials/inc/html.php');
?>

<head>
    <?php include_once(dirname(__DIR__) . '/partials/inc/title-meta.php'); ?>
    <?php include_once(dirname(__DIR__) . '/partials/inc/head-css.php'); ?>
</head>

<body>
    <?php include_once(dirname(__DIR__) . '/partials/inc/preloader.php'); ?>
    
    <!-- Begin page -->
    <div class="wrapper">
        <?php include_once(dirname(__DIR__) . '/partials/inc/menu.php'); ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    <?php 
                        $page_tit_data = array("subtitle"=>"관리자", "title"=>"대시보드");
                        include_once(dirname(__DIR__) . '/partials/inc/page-title.php'); 
                    ?>
                    
                    <!-- 관리자 대시보드 내용 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h4 class="card-title mb-4">관리자 대시보드</h4>
                                    <p class="text-muted">시스템 관리 및 모니터링을 위한 대시보드입니다.</p>
                                    <div class="mt-4">
                                        <a href="user-management.php" class="btn btn-primary me-2">사용자 관리</a>
                                        <a href="building-management.php" class="btn btn-success me-2">건물 관리</a>
                                        <a href="room-management.php" class="btn btn-info me-2">룸 관리</a>
                                        <a href="admin-statistics.php" class="btn btn-warning">리포트</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div> <!-- container -->
            </div> <!-- content -->
            <?php include_once(dirname(__DIR__) . '/partials/inc/footer.php'); ?>
        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->

    <?php 
        include_once(dirname(__DIR__) . '/partials/inc/right-sidebar.php'); 
        include_once(dirname(__DIR__) . '/partials/inc/footer-scripts.php'); 
    ?>
</body>
</html>
