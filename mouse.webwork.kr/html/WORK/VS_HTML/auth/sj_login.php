<?php

	//include "../../lib/init_global.inc.php";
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
<meta name="author" content="세종충북대학교 동물병원 ERM Chart">
<meta http-equiv="Content-Security-Policy" content="default-src * ; 
	style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; 
	script-src 'self' https://fonts.googleapis.com 'unsafe-inline' 'unsafe-eval' http://www.google.com;
	img-src 'self';
	">

<title>VETSERVER - 충북대학교 세종동물병원 ERM Chart</title>
<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!-- JS Global -->
<script src="../../asset/js/jquery/jquery1.11.2.min.js"></script>
<style>
   #screensaver {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: black;
      color: white;
      display: none;
      justify-content: center;
      align-items: center;
      font-size: 1em;
      z-index: 9999;
    }

.body_area{height:100%;width:100%;background-color:#000;}
.login_box {position:absolute;top:0;left:0;width:100%;height:100%;}
.inner {position: relative;height: 100%;width:100%;}
.inner {background: url(./img/sj_sbg.jpg) no-repeat center top;background-size: cover; opacity: 0.5;}
.cycle {position: absolute;top: 50%;left: 0;width: 100%;transform:translateY(-50%);text-align: center;}
.effect {animation: 3000s ease 0s infinite normal none running;animation-name:cycle;width: 23.5em;}

.cycle .img {position: absolute;top: 50%;left: 0;width: 100%;transform:translateY(-50%);text-align: center;}
.cycle .img img {width: 4.6875em;}
.cycle .img .belong {font-size: 1.45em;line-height: 0.5;font-weight: 700;color: #020f63;}
.cycle .img .tit {font-size: 1.95em;line-height: 0.5;font-weight: 700;color: #020f63;}

@keyframes cycle {0% {transform:rotate(-36000deg)} 100% {transform:rotate(0deg)}}


#screenloginfrm{
	position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
	background: url(./img/sj_sbg.jpg) no-repeat center top;background-size: cover; opacity: 1;
}

.top_margin{margin-top:0px;}
.logo {
    width: 100%;
    height: 54px;
    /*background: url('img/ver_logo_2020.png') no-repeat;*/
    font-size: 1.6em;
    font-weight: 600;color: #020f63;
    text-align: center;
    margin: 30px auto;
}

.login-block {
	width: 100%;
    padding: 20px;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 5px;
    border-top: 5px solid #020f63;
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
    border: 1px solid #020f63;
}



.login-block button {
    width: 100%;
	padding:0.5em 1em;
    background: #020f63;
    box-sizing: border-box;
    border-radius: 5px;
    border: 1px solid #020f63;
    color: #fff;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 1.25em;
    outline: none;
    cursor: pointer;
}

.login-block button:hover {
    background: #1c2563;
}

.top_margin{margin-top:15%;}
.login-block {max-width:400px;}
.br{display:in-line;}
@media (max-width: 768px) {
  .br{display:block;max-width:360px;}
  .login-block {max-width:280px;}
  .logo {
    height:75px
	}  
  .top_margin{margin-top:25%;}
}

</style>



</head>

<body>

<div id="screensaver" class="body_area">
				<div class="login_area">
					<div class="login_box">
						<div class="inner current">
							<div class="cycle">
								<img src="./img/sj_dots.png" alt="" class="effect">
								<div class="img">
									<img src="./img/sj_logo.png" alt="">
									<p class="belong">충북대학교 </p>
									<p class="tit">세종동물병원 </p>
								</div>
							</div>
							<span>화면보호중 - 클릭 또는 마우스를 움직이세요</span>
						</div>
					</div>
					
				</div>
</div>

<div id="screenloginfrm">
<div class="top_margin"></div>
<div style="clear:both"></div>
<div class="logo">충북대학교 <span class='br'></span>세종동물병원</div>
<div class="login-block">
    <h1>Login</h1>
    <input type="text" value="" placeholder="UserID" id="username" />
    <input type="password" value="" placeholder="Password" id="password" />
    <button type="button" class="btn-login">로그인</button>
</div>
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
<script>
  let idleTime = 0;
  const idleLimit = 1 * 60 * 1000; // 5분 (단위: ms)
  let idleTimer;
  const screensaver = document.getElementById("screensaver");
  const screenloginfrm = document.getElementById("screenloginfrm");

  function resetIdleTimer() {
    clearTimeout(idleTimer);
    screensaver.style.display = "none";
	screenloginfrm.style.display = "block";
    idleTimer = setTimeout(showScreensaver, idleLimit);
  }

  function showScreensaver() {
    screensaver.style.display = "flex";
	screenloginfrm.style.display = "none";
  }

  // 사용자 입력 이벤트 리스너 등록
  ["mousemove", "keydown", "click", "scroll", "touchstart"].forEach(evt =>
    document.addEventListener(evt, resetIdleTimer)
  );

  // 초기 타이머 설정
  resetIdleTimer();
</script>

</body>

</html>
