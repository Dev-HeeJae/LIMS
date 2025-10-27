<?php

/***************************
	# $_site['site_name'] 
	# $_site['menu_name'] 
	# $_site['description'] 
	# $_site['author']
	# $_site['favicon']
***************************/


	if( !(isset($_site['menu_name']) && $_site['menu_name']) ) $_site['menu_name'] = 'LARRC';
	if( !(isset($_site['site_name']) && $_site['site_name']) ) $_site['site_name'] = '실험동물 관리 시스템';

	if( !(isset($_site['description']) && $_site['description']) ) $_site['description'] = 'LARRC 실험동물 관리 시스템, 동물실험 관리 및 모니터링';
	if( !(isset($_site['author']) && $_site['author']) ) $_site['author'] = 'Damsoft.co';
	if( !(isset($_site['favicon']) && $_site['favicon']) ) $_site['favicon'] = ((strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : '') . 'assets/images/favicon.ico';

?>	

    <meta charset="utf-8" />
    <title><?=$_site['menu_name']?> | <?=$_site['site_name']?></title></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="<?=$_site['description']?>" name="description" />
    <meta content="<?=$_site['author']?>" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="<?=$_site['favicon']?>?v=<?=time()?>">
    <link rel="icon" type="image/x-icon" href="<?=$_site['favicon']?>?v=<?=time()?>">
    <link rel="apple-touch-icon" href="<?=$_site['favicon']?>?v=<?=time()?>">
