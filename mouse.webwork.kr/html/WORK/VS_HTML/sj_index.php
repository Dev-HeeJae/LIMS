<?php include_once('./partials/inc/html.php'); ?>

<head>
	<?php include_once('./partials/inc/title-meta.php'); ?>
	<?php include_once('./partials/inc/head-css.php'); ?>
</head>

<body>
	<?php include_once('./partials/inc/preloader.php'); ?>
	
    <!-- Begin page -->
    <div class="wrapper">

		<?php include_once('./partials/inc/menu.php'); ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">

					<?php 
						$page_tit_data = array("subtitle"=>"Pages","title"=>"Starter");
						include_once('./partials/inc/page-title.php'); 
					?>
                    
                </div> <!-- container -->

            </div> <!-- content -->
			<?php 
				
				include_once('./partials/inc/footer.php'); 
			?>
            
        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <?php 

		include_once('./partials/inc/right-sidebar.php'); 
		include_once('./partials/inc/footer-scripts.php'); 

	?>


</body>

</html>