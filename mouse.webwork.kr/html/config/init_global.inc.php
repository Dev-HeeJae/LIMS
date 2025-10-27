<?php
// 전역 초기화 파일
if (count(get_included_files()) == 1) die('---');

define('INCLUDE_ALLOWED', true);

// 메인 설정 파일
$mainConfigurationFile = dirname(__FILE__) . '/main.conf.php';

if (file_exists($mainConfigurationFile)) {
    require_once $mainConfigurationFile;
    
    // default.conf.php 파일이 존재하는 경우에만 포함
    $defaultConfigFile = dirname(__FILE__) . '/default.conf.php';
    if (file_exists($defaultConfigFile)) {
        require_once $defaultConfigFile;
    }
    
    // functions.php 파일이 존재하는 경우에만 포함
    $functionsFile = dirname(__FILE__) . '/functions.php';
    if (file_exists($functionsFile)) {
        require_once $functionsFile;
    }
    
    // database_meekro.php 파일이 존재하는 경우에만 포함
    $databaseFile = dirname(__FILE__) . '/database_meekro.php';
    if (file_exists($databaseFile)) {
        require_once $databaseFile;
        // 데이터베이스 초기화
        if (function_exists('initDB')) {
            initDB();
        }
    }
} else {
    // 설정 파일이 없어도 기본 기능은 동작하도록 수정
    // 기본 상수 정의
    if (!defined('SESSION_NAME')) {
        define('SESSION_NAME', 'larrc_lims');
    }
    if (!defined('DEBUG_MODE')) {
        define('DEBUG_MODE', true);
    }
    if (!defined('LOG_PATH')) {
        define('LOG_PATH', dirname(__DIR__) . '/logs/');
    }
    if (!defined('MSG_LOGIN_REQUIRED')) {
        define('MSG_LOGIN_REQUIRED', '로그인이 필요합니다.');
    }
    if (!defined('MSG_UNAUTHORIZED')) {
        define('MSG_UNAUTHORIZED', '권한이 없습니다.');
    }
    
    // 기본 함수들만 포함 (파일 존재 확인)
    $functionsFile = dirname(__FILE__) . '/functions.php';
    if (file_exists($functionsFile)) {
        require_once $functionsFile;
    }
    
    $databaseFile = dirname(__FILE__) . '/database_meekro.php';
    if (file_exists($databaseFile)) {
        require_once $databaseFile;
    }
}

// 세션 설정 (더 안전한 방식)
if (session_status() == PHP_SESSION_NONE) {
    $session_name = defined('SESSION_NAME') ? SESSION_NAME : 'larrc_lims';
    session_name($session_name);
    
    // 세션 시작 전에 쿠키 설정
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    
    session_start();
}

// 시간대 설정
date_default_timezone_set('Asia/Seoul');

// XSS 방지
if (isset($_SERVER['REQUEST_URI'])) {
    $tmp = $_SERVER['REQUEST_URI'];
    $tmp = str_replace("+", "", $tmp);
    if (
        (strpos($tmp, "location") !== false) ||
        (strpos($tmp, "alert") !== false) ||
        (strpos($tmp, "script") !== false)
    ) {
        header('Location: /');
        exit;
    }
}
?>
