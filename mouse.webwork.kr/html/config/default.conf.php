<?php
// 기본 설정 파일

/* 기본 상수 정의 */
if (!defined('DEBUG')) {
    define('DEBUG', false);
}

if (!defined('PRODUCTION')) {
    define('PRODUCTION', false);
}

if (!defined('AUTO_INIT_DB')) {
    define('AUTO_INIT_DB', true);
}

/* 기본 메시지 */
if (!defined('MSG_SUCCESS')) {
    define('MSG_SUCCESS', '성공적으로 처리되었습니다.');
}

if (!defined('MSG_ERROR')) {
    define('MSG_ERROR', '오류가 발생했습니다.');
}

if (!defined('MSG_UNAUTHORIZED')) {
    define('MSG_UNAUTHORIZED', '권한이 없습니다.');
}

if (!defined('MSG_LOGIN_REQUIRED')) {
    define('MSG_LOGIN_REQUIRED', '로그인이 필요합니다.');
}

/* 기본 페이지 설정 */
if (!defined('DEFAULT_PAGE_SIZE')) {
    define('DEFAULT_PAGE_SIZE', 10);
}

if (!defined('MAX_PAGE_SIZE')) {
    define('MAX_PAGE_SIZE', 100);
}

/* 기본 상태 값 */
if (!defined('STATUS_ACTIVE')) {
    define('STATUS_ACTIVE', 1);
}

if (!defined('STATUS_INACTIVE')) {
    define('STATUS_INACTIVE', 0);
}

if (!defined('STATUS_PENDING')) {
    define('STATUS_PENDING', 2);
}

/* 기본 역할 상수 */
if (!defined('ROLE_ADMIN')) {
    define('ROLE_ADMIN', 'ADMIN');
}

if (!defined('ROLE_CAGE_MANAGER')) {
    define('ROLE_CAGE_MANAGER', '케이지관리자');
}

if (!defined('ROLE_ETHICS_MANAGER')) {
    define('ROLE_ETHICS_MANAGER', '윤리관리자');
}

if (!defined('ROLE_GENERAL_USER')) {
    define('ROLE_GENERAL_USER', '일반사용자');
}

/* 기본 보안 설정 */
if (!defined('CSRF_TOKEN_NAME')) {
    define('CSRF_TOKEN_NAME', 'csrf_token');
}

if (!defined('PASSWORD_MIN_LENGTH')) {
    define('PASSWORD_MIN_LENGTH', 8);
}

/* 기본 파일 업로드 설정 */
if (!defined('UPLOAD_PATH')) {
    define('UPLOAD_PATH', dirname(__DIR__) . '/uploads/');
}

if (!defined('MAX_FILE_SIZE')) {
    define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
}

/* 기본 로그 설정 */
if (!defined('LOG_PATH')) {
    define('LOG_PATH', dirname(__DIR__) . '/logs/');
}

if (!defined('LOG_LEVEL')) {
    define('LOG_LEVEL', 'INFO');
}

/* 기본 이메일 설정 */
if (!defined('SMTP_HOST')) {
    define('SMTP_HOST', 'smtp.gmail.com');
}

if (!defined('SMTP_PORT')) {
    define('SMTP_PORT', 587);
}

if (!defined('SMTP_USERNAME')) {
    define('SMTP_USERNAME', '');
}

if (!defined('SMTP_PASSWORD')) {
    define('SMTP_PASSWORD', '');
}

if (!defined('SMTP_FROM_EMAIL')) {
    define('SMTP_FROM_EMAIL', 'noreply@larrc.com');
}

if (!defined('SMTP_FROM_NAME')) {
    define('SMTP_FROM_NAME', 'LARRC LIMS');
}

/* 기본 API 설정 */
if (!defined('API_VERSION')) {
    define('API_VERSION', 'v1');
}

if (!defined('API_RATE_LIMIT')) {
    define('API_RATE_LIMIT', 1000); // 시간당 요청 수
}

/* 기본 환경 설정 */
if (!defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'development'); // development, production
}

/* 기본 암호화 키 */
if (!defined('KeyExponent')) {
    define('KeyExponent', '1234567811111111abcdefabcd123123');
}

if (!defined('KeyExponentIV')) {
    define('KeyExponentIV', 'abcd1231231234567811111111abcdef');
}
?>