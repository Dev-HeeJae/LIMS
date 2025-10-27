<?php

	include "../../lib/init_global.inc.php";

	if($__HOST == 'sj'){
		include "./sj_login.php";
		exit;
	}
	// 선행처리부분 검
	//if( !function_exists('IncludeCheckFunction') ) die( '<b>VetServer Ver. 2.0<br><br><span style="color:red">Info:</span></b> Err. code ( -1 ), ' . $_SERVER['REMOTE_ADDR'].', '. date("l jS \of F Y h:i:s A") );
	
	$url = str_replace("https", "http", SetSelfBase64($_GET['url']));
	//session_name('LOGIN_AUTH');
	//$_SESSION["LOGIN_AUTH"]= $data['User_bcd'];
	
?>	

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="author" content="CBNU Vetserver system">
<meta http-equiv="Content-Security-Policy" content="default-src * ; 
	style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; 
	script-src 'self' https://fonts.googleapis.com 'unsafe-inline' 'unsafe-eval' http://www.google.com;
	img-src 'self';
	">

<title>벳서버 - 충북대학교 동물병원</title>
<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!-- JS Global -->
<script src="../../asset/js/jquery/jquery1.11.2.min.js"></script>
<style>
body {
    background: url('img/ver_bg_2020.jpg') no-repeat fixed center center;
    background-size: cover;
	  margin: 0;
}
.top_margin{margin-top:0px;}
.logo {
    width: 280px;
    height: 54px;
    background: url('img/ver_logo_2020.png') no-repeat;
    font-size: 24px;
    color:#fff;
    text-align: center;
    margin: 30px auto;
}

.login-block {
		width: 280px;
    padding: 20px;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 5px;
    border-top: 5px solid #557c82;
    margin: 0 auto;
}

.login-block h1 {
    text-align: center;
    color: #000;
    font-size: 18px;
    text-transform: uppercase;
    margin-top: 0;
    margin-bottom: 20px;
}

.login-block input {
    width: 100%;
    height: 42px;
    box-sizing: border-box;
    border-radius: 5px;
    border: 1px solid #ccc;
    margin-bottom: 20px;
    font-size: 14px;
    font-family: Montserrat;
    padding: 0 20px 0 50px;
    outline: none;
}
.login-block div {
    width: 100%;
    height: 42px;
    margin-bottom: 20px;
    font-size: 14px;
    font-family: Montserrat;
    padding: 0 20px 0 50px;
    outline: none;
}
.login-block input#username {
    background: #fff url('img/u0XmBmv.png') 20px top no-repeat;
    background-size: 16px 80px;
}

.login-block input#username:focus {
    background: #fff url('img/u0XmBmv.png') 20px bottom no-repeat;
    background-size: 16px 80px;
}

.login-block input#password {
    background: #fff url('img/Qf83FTt.png') 20px top no-repeat;
    background-size: 16px 80px;
}

.login-block input#password:focus {
    background: #fff url('img/Qf83FTt.png') 20px bottom no-repeat;
    background-size: 16px 80px;
}

.login-block input:active, .login-block input:focus {
    border: 1px solid #557c82;
}



.login-block button {
    width: 100%;
    height: 40px;
    background: #557c82;
    box-sizing: border-box;
    border-radius: 5px;
    border: 1px solid #557c82;
    color: #fff;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 14px;
    outline: none;
    cursor: pointer;
}

.login-block button:hover {
    background: #79A3A8;
}

@media (min-width: 768px) {
  .login-block {
    width: 280px;
	}
	.top_margin{margin-top:0px;}
}
@media (min-width: 992px) {
  .login-block {
    width: 320px;
	}
	.top_margin{margin-top:80px;}
}
@media (min-width: 1200px) {
  .login-block {
    width: 360px;
	}
	.top_margin{margin-top:100px;}
}

</style>


</head>

<body>

<div class="top_margin"></div>
<div style="clear:both"></div>
<div class="logo"></div>
<div class="login-block">
    <h1>Login</h1>
    <input type="text" value="" placeholder="UserID" id="username" />
    <input type="password" value="" placeholder="Password" id="password" />
    <button type="button" class="btn-login">로그인</button>
</div>
<script>
$(document).ready(function(){
	$('#username').on('keyup', function(e){
		if(e.keyCode == 13){
			$('#password').focus();
		}
	});
	$('#password').on('keyup', function(e){
		if(e.keyCode == 13){
			console.log('enter key on..');
			$('.btn-login').click();
		}
	});

	$('.btn-login').on('click', function(){
					console.log('*');
					if(!$('#username').val()){
						alert("로그인사용자의 ID를 입력하세요");
						$('#username').focus();
						return false;
					}
					if(!$('#password').val()){
						alert("비밀번호가 입력되지 않았습니다");
						$('#password').focus();
						return false;
					}
					//var nm = btoa('dm<?=rand(11111,99999)?>'.$('#username').val());
					//var pw = btob($('#password').val());
					var nm = $('#username').val();
					var pw = $('#password').val();
					
					$.ajax({
						type: 'POST'
						, async: true
						, url:'../api/auth/auth.php'
						, data: 'mod=auth&id='+nm+'&pw='+pw+'&remember='+$('#remember').val()+'&url=<?=$url?>&auth_key=<?=md5(base64_encode('dam'.date("md").'soft'))?>'
						, dataType: 'json'
						, beforeSend: function() {
						
						  }
						, success: $.proxy(function(data) {
							
							if(!data.err){
								
								//if(data.notice !='') alert(data.notice);
								
								if( data.user_type =='1') {
									//alert(data.pcheck);
									
									if(data.notice!='')alert(data.notice);
									if(data.pcheck!=1)location.href="/app/index.php?mod=mypage&inc=index";
									else location.href="<?=($url ? $url : '/app/index.php')?>";
								}
								else if(data.user_type =='2') {
									if(data.notice!='')alert(data.notice);
									if(data.pcheck!=1)location.href="/app/vsw/index.php?mod=mypage&inc=index";
									else location.href="/app/vsw/index.php";
									
								}	
								else {
									alert('권한이 부족합니다');
									location.href="/app/logout.php";
								}
							}else{
								alert(data.msg);
							}
							
						  }, this)
						, error: function(data, status, err) {
							//console.log("error forward : "+data);
							alert('ERR');
						  }
						, complete: function() { 
							
						  }
					});
					
	});

	
});	

</script>
</body>

</html>
