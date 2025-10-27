<?php
/**
 * 로그아웃 처리
 */

// 전역 초기화(세션 이름 통일)
require_once dirname(__DIR__) . '/config/init_global.inc.php';

// 세션 무효화
$_SESSION = [];

// 세션 쿠키 제거
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, '/');
}

// 세션 종료
session_destroy();

// 로그인 페이지로 리다이렉트
header('Location: /auth/login.php');
exit;
?>
