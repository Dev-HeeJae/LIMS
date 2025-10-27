<?php

/***************************
	# $_site['lang'] 
***************************/

if( !(isset($_site['lang']) && $_site['lang']) ) $_site['lang'] = 'ko';
	
?>	

<!DOCTYPE html>
<html lang="<?=$_site['lang']?>"<?php if(isset($_site['layout']) && $_site['layout']){ echo ' data-layout="'.htmlspecialchars($_site['layout']).'"'; } ?>>