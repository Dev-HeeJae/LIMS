<?php 
// 전역 초기화(세션 시작 포함)
require_once __DIR__ . '/config/init_global.inc.php';

// 공통 함수 포함
require_once __DIR__ . '/config/functions.php';

// 로그인 확인
requireLogin('auth/login.php');

include_once('./partials/inc/html.php'); 
?>

<head>
    <?php include_once(__DIR__ . '/partials/inc/title-meta.php'); ?>
    <?php include_once(__DIR__ . '/partials/inc/head-css.php'); ?>
</head>

<body>
    <?php include_once(__DIR__ . '/partials/inc/preloader.php'); ?>
	
    <!-- Begin page -->
    <div class="wrapper">

		<?php include_once(__DIR__ . '/partials/inc/menu.php'); ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">

						<?php 
							$page_tit_data = array("subtitle"=>"Pages","title"=>"Starter");
							include_once(__DIR__ . '/partials/inc/page-title.php'); 
						?>
                    
                </div> <!-- container -->

            </div> <!-- content -->
			<?php 
				
				include_once(__DIR__ . '/partials/inc/footer.php'); 
			?>
            
        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

	<?php 
		include_once(__DIR__ . '/partials/inc/right-sidebar.php'); 
		include_once(__DIR__ . '/partials/inc/footer-scripts.php'); 
	?>


</body>

</html>