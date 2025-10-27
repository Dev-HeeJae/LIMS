<?php
/**
 * 시스템 로그 페이지
 */


// 공통 함수 포함
require_once '../config/functions.php';

// 로그인 확인
requireLogin('../auth/login.php');

// 윤리 관리자 권한 확인
if (!isEthicsManager()) {
    header('Location: ' . getDashboardUrl());
    exit;
}

include_once('../partials/inc/html.php'); 
?>

<head>
    <?php include_once('../partials/inc/title-meta.php'); ?>
    <?php include_once('../partials/inc/head-css.php'); ?>
</head>

<body>
    <?php include_once('../partials/inc/preloader.php'); ?>
    
    <!-- Begin page -->
    <div class="wrapper">
        <?php include_once('../partials/inc/menu.php'); ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    <?php 
                        $page_tit_data = array("subtitle"=>"윤리 관리자", "title"=>"시스템 로그");
                        include_once('../partials/inc/page-title.php'); 
                    ?>
                    
                    <!-- 시스템 로그 내용 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title mb-4">시스템 로그</h4>
                                    <div class="table-responsive">
                                        <table class="table table-centered table-nowrap mb-0">
                                            <thead>
                                                <tr>
                                                    <th>시간</th>
                                                    <th>사용자</th>
                                                    <th>작업</th>
                                                    <th>상태</th>
                                                    <th>IP</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">
                                                        로그 데이터를 불러오는 중...
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- container -->
            </div> <!-- content -->
            <?php include_once('../partials/inc/footer.php'); ?>
        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->

    <?php 
        include_once('../partials/inc/right-sidebar.php'); 
        include_once('../partials/inc/footer-scripts.php'); 
    ?>
</body>
</html>
