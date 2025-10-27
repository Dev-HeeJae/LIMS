<?php
/**
 * 윤리 관리자 대시보드
 */


// 공통 함수 포함
require_once dirname(__DIR__) . '/config/functions.php';

// 로그인 확인
requireLogin('../auth/login.php');

// 윤리 관리자 권한 확인
if (!isEthicsManager()) {
    header('Location: ' . getDashboardUrl());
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
                        $page_tit_data = array("subtitle"=>"윤리 관리자", "title"=>"대시보드");
                        include_once(dirname(__DIR__) . '/partials/inc/page-title.php'); 
                    ?>
                    
                    <!-- 윤리 관리자 대시보드 내용 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h4 class="card-title mb-4">윤리 관리자 대시보드</h4>
                                    <p class="text-muted">시스템 로그 및 보안 모니터링을 위한 대시보드입니다.</p>
                                    <div class="mt-4">
                                        <a href="system-logs.php" class="btn btn-primary me-2">시스템 로그</a>
                                        <a href="user-activity.php" class="btn btn-success me-2">사용자 활동</a>
                                        <a href="message-management.php" class="btn btn-info me-2">메시지 관리</a>
                                        <a href="security-alerts.php" class="btn btn-warning">보안 알림</a>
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
