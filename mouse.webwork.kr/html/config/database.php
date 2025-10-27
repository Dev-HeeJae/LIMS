<?php
/**
 * 데이터베이스 연결 설정 파일
 * 원격 MySQL 데이터베이스 연결
 */

// 데이터베이스 연결 정보
if (!defined('DB_HOST')) define('DB_HOST', 'damfjdb.webwork.kr');
if (!defined('DB_NAME')) define('DB_NAME', 'mouselims');
if (!defined('DB_USER')) define('DB_USER', 'mouselims');
if (!defined('DB_PASS')) define('DB_PASS', ')IoFvUPDbPOvUkAF');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');
if (!defined('DB_PORT')) define('DB_PORT', 3306);

// PDO 연결 옵션
$pdo_options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
];

/**
 * 데이터베이스 연결 함수
 * @return PDO 객체
 */
function getDBConnection() {
    global $pdo_options;
    
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $pdo_options);
        
        // 연결 성공 로그 (개발 환경에서만)
        if (defined('DEBUG') && DEBUG) {
            error_log("데이터베이스 연결 성공: " . DB_HOST . ":" . DB_PORT . "/" . DB_NAME);
        }
        
        return $pdo;
        
    } catch(PDOException $e) {
        // 에러 로그 기록
        error_log("데이터베이스 연결 실패: " . $e->getMessage());
        
        // 사용자에게는 간단한 메시지 표시
        die("데이터베이스 연결에 실패했습니다. 관리자에게 문의하세요.");
    }
}

/**
 * 데이터베이스 연결 테스트
 * @return bool 연결 성공 여부
 */
function testDBConnection() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT 1");
        return true;
    } catch(Exception $e) {
        return false;
    }
}

/**
 * 안전한 쿼리 실행 함수
 * @param string $sql SQL 쿼리
 * @param array $params 바인딩 파라미터
 * @return PDOStatement
 */
function executeQuery($sql, $params = []) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * 단일 행 조회
 * @param string $sql SQL 쿼리
 * @param array $params 바인딩 파라미터
 * @return array|false
 */
function fetchOne($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    return $stmt->fetch();
}

/**
 * 여러 행 조회
 * @param string $sql SQL 쿼리
 * @param array $params 바인딩 파라미터
 * @return array
 */
function fetchAll($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    return $stmt->fetchAll();
}



// 개발 환경 설정 (필요시)
if (!defined('DEBUG')) {
    define('DEBUG', false);
}

// 연결 테스트 (페이지 로드 시 자동 실행)
if (defined('AUTO_TEST_CONNECTION') && AUTO_TEST_CONNECTION) {
    if (!testDBConnection()) {
        die("데이터베이스 연결을 확인할 수 없습니다.");
    }
}
?>
