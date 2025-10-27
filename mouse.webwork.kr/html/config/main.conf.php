<?php
// 메인 설정 파일

/* 사이트 정보 */
define("SiteName", "LARRC 실험동물 관리 시스템");
define("SiteTitle", "LARRC LIMS");
define("ESiteName", "LARRC Laboratory Animal Management System");
define("ESiteTitle", "LARRC LIMS");

/* 버전 */
define("SiteVersion", "1.0.0");

/* 세션 설정 */
define("SESSION_NAME", "larrc_lims");

/* 암호화 키 */
define("KeyExponent", "1234567811111111abcdefabcd123123");
define("KeyExponentIV", "abcd1231231234567811111111abcdef");

/* 데이터베이스 설정은 database_meekro.php에서 관리 */

/* 파일 업로드 설정 */
define("UPLOAD_PATH", dirname(__DIR__) . "/uploads/");
define("MAX_FILE_SIZE", 10 * 1024 * 1024); // 10MB

/* 로그 설정 */
define("LOG_PATH", dirname(__DIR__) . "/logs/");
define("LOG_LEVEL", "INFO");

/* 보안 설정 */
define("CSRF_TOKEN_NAME", "csrf_token");
define("PASSWORD_MIN_LENGTH", 8);

/* 페이지네이션 설정 */
define("DEFAULT_PAGE_SIZE", 10);
define("MAX_PAGE_SIZE", 100);

/* 이메일 설정 */
define("SMTP_HOST", "smtp.gmail.com");
define("SMTP_PORT", 587);
define("SMTP_USERNAME", "");
define("SMTP_PASSWORD", "");
define("SMTP_FROM_EMAIL", "noreply@larrc.com");
define("SMTP_FROM_NAME", "LARRC LIMS");

/* API 설정 */
define("API_VERSION", "v1");
define("API_RATE_LIMIT", 1000); // 시간당 요청 수

/* 개발/운영 모드 */
define("DEBUG_MODE", true);
define("ENVIRONMENT", "development"); // development, production

/* 사용자 역할 상수 */
define("ROLE_ADMIN", "ADMIN");
define("ROLE_CAGE_MANAGER", "케이지관리자");
define("ROLE_ETHICS_MANAGER", "윤리관리자");
define("ROLE_GENERAL_USER", "일반사용자");

/* 상태 상수 */
define("STATUS_ACTIVE", 1);
define("STATUS_INACTIVE", 0);
define("STATUS_PENDING", 2);

/* 메시지 상수 */
define("MSG_SUCCESS", "성공적으로 처리되었습니다.");
define("MSG_ERROR", "오류가 발생했습니다.");
define("MSG_UNAUTHORIZED", "권한이 없습니다.");
define("MSG_LOGIN_REQUIRED", "로그인이 필요합니다.");
?>
