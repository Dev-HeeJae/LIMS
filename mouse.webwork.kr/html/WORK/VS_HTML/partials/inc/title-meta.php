<?php

/***************************
	# $_site['site_name'] 
	# $_site['menu_name'] 
	# $_site['description'] 
	# $_site['author']
	# $_site['favicon']
***************************/


	if( !(isset($_site['menu_name']) && $_site['menu_name']) ) $_site['menu_name'] = '벳서버';
	if( !(isset($_site['site_name']) && $_site['site_name']) ) $_site['site_name'] = '충북대학교 세종동물병원';

	if( !(isset($_site['description']) && $_site['description']) ) $_site['description'] = '충북대학교 세종동물병원 ERM Chart, 동물진료전자챠트';
	if( !(isset($_site['author']) && $_site['author']) ) $_site['author'] = 'Damsoft.co';
	if( !(isset($_site['favicon']) && $_site['favicon']) ) $_site['favicon'] = 'assets/images/favicon.ico';

?>	

    <meta charset="utf-8" />
    <title><?=$_site['menu_name']?> | <?=$_site['site_name']?></title></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="<?=$_site['description']?>" name="description" />
    <meta content="<?=$_site['author']?>" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="<?=$_site['favicon']?>">
