<?php
/**
 * DB 데이터베이스 연결 설정 파일
 * DB 라이브러리를 사용한 간단한 데이터베이스 연결
 */

// DB 클래스 포함
require_once __DIR__ . '/db.class.php';

// 데이터베이스 연결 정보
define('DB_HOST', 'damfjdb.webwork.kr');
define('DB_NAME', 'mouselims');
define('DB_USER', 'mouselims');
define('DB_PASS', ')IoFvUPDbPOvUkAF');
define('DB_CHARSET', 'utf8mb4');
define('DB_PORT', 3306);

/**
 * DB 초기화 및 연결
 */
function initDB() {
    try {
        // 이미 연결되어 있으면 재연결하지 않음
        if (DB::$connection && !DB::$connection->connect_error) {
            return true;
        }
        
        // DB 연결 설정
        DB::$host = DB_HOST;
        DB::$user = DB_USER;
        DB::$password = DB_PASS;
        DB::$db = DB_NAME;
        DB::$port = DB_PORT;
        DB::$encoding = DB_CHARSET;
        
        // 에러 핸들러 설정
        DB::$error_handler = 'db_error_handler';
        DB::$throw_exception_on_error = true;
        
        // 데이터베이스 연결
        $result = DB::connect();
        
        if ($result) {
            if (defined('DEBUG') && DEBUG) {
                error_log("DB 연결 성공");
            }
            return true;
        } else {
            throw new Exception("DB 연결 실패");
        }
        
    } catch(Exception $e) {
        error_log("데이터베이스 연결 실패: " . $e->getMessage());
        return false;
    }
}

/**
 * 사용자 인증 (DB 사용)
 * @param string $login_id 로그인 ID (아이디, 이메일, 핸드폰)
 * @param string $password 비밀번호
 * @return array|false 사용자 정보 또는 false
 */
function authenticateUserMeekro($login_id, $password) {
    try {
        // 입력값 검증
        if (empty($login_id) || empty($password)) {
            return false;
        }
        
        // 1. ID로 검색
        $user = DB::queryFirstRow("SELECT * FROM MOUSE_USERS WHERE MU_ID = %s AND MU_STTS = 1", $login_id);
        
        // 2. ID로 찾지 못했으면 이메일로 검색
        if (!$user) {
            $user = DB::queryFirstRow("SELECT * FROM MOUSE_USERS WHERE MU_EMAIl = %s AND MU_STTS = 1", $login_id);
        }
        
        // 3. 이메일로도 찾지 못했으면 핸드폰으로 검색
        if (!$user) {
            $user = DB::queryFirstRow("SELECT * FROM MOUSE_USERS WHERE MU_MP = %s AND MU_STTS = 1", $login_id);
        }
        
        // 4. 사용자를 찾았는지 확인
        if (!$user) {
            return false;
        }
        
        // 5. 비밀번호 확인 (bcrypt 우선, 그다음 MD5, 최후 plain 비교)
        $storedHash = $user['MU_PW'] ?? '';
        $isValid = false;
        if (is_string($storedHash) && (strpos($storedHash, '$2y$') === 0 || strpos($storedHash, '$2a$') === 0)) {
            // bcrypt
            $isValid = password_verify($password, $storedHash);
        } elseif (is_string($storedHash) && strlen($storedHash) === 32 && ctype_xdigit($storedHash)) {
            // MD5 (하위 호환)
            $isValid = (strtolower($storedHash) === md5($password));
        } else {
            // 최후 수단: 평문 비교(과거 데이터 호환)
            $isValid = ($storedHash === $password);
        }
        if (!$isValid) {
            return false;
        }
        
        // 6. 마지막 로그인 시간 업데이트 (YYYYMMDDHHIISS)
        try {
            DB::query("UPDATE MOUSE_USERS SET MU_LAST_LOGIN = DATE_FORMAT(NOW(), '%Y%m%d%H%i%s') WHERE MU_UID = %i", $user['MU_UID']);
        } catch (Exception $e) {
            // 로그인 시간 업데이트 실패해도 로그인은 성공으로 처리
        }
        
        return $user;
        
    } catch(Exception $e) {
        return false;
    }
}

/**
 * 사용자 역할 확인 (DB 사용)
 * @param int $user_id 사용자 ID
 * @return array 사용자 역할 정보
 */
function getUserRolesMeekro($user_id) {
    try {
        return DB::queryFirstRow(
            "SELECT 
                mu.MU_UID,
                mu.MU_ID,
                mu.MU_NAME,
                ml.ML_TITLE as ROLE_NAME,
                mu.MU_ADMIN,
                mu.MU_CAGE,
                mu.MU_ETHICS,
                mu.MU_GENERAL,
                mu.MU_DEPARTMENT,
                mu.MU_POSITION
             FROM MOUSE_USERS mu
             LEFT JOIN MOUSE_LEVEL_CATE ml ON mu.ML_UID = ml.ML_UID
             WHERE mu.MU_UID = %i AND mu.MU_STTS = 1",
            $user_id
        );
    } catch(Exception $e) {
        return false;
    }
}

/**
 * 사용자 목록 조회 (DB 사용)
 * @param int $limit 조회할 개수
 * @return array 사용자 목록
 */
function getUsersMeekro($limit = 10) {
    try {
        return DB::queryAllRows(
            "SELECT 
                mu.MU_UID,
                mu.MU_ID,
                mu.MU_NAME,
                mu.MU_EMAIl,
                mu.MU_MP,
                ml.ML_TITLE as ROLE_NAME,
                mu.MU_DEPARTMENT,
                mu.MU_POSITION,
                mu.MU_STTS,
                mu.MU_REG_DT
             FROM MOUSE_USERS mu
             LEFT JOIN MOUSE_LEVEL_CATE ml ON mu.ML_UID = ml.ML_UID
             ORDER BY mu.MU_REG_DT DESC
             LIMIT %i",
            $limit
        );
    } catch(Exception $e) {
        return [];
    }
}

/**
 * 사용자 추가 (DB 사용)
 * @param array $user_data 사용자 데이터
 * @return int|false 새 사용자 ID 또는 false
 */
function addUserMeekro($user_data) {
    try {
        DB::insert('MOUSE_USERS', $user_data);
        return DB::insertId();
    } catch(Exception $e) {
        return false;
    }
}

/**
 * 사용자 수정 (DB 사용)
 * @param int $user_id 사용자 ID
 * @param array $user_data 수정할 데이터
 * @return bool 성공 여부
 */
function updateUserMeekro($user_id, $user_data) {
    try {
        // DB::update 대신 직접 쿼리 사용
        $set_clauses = [];
        $values = [];
        
        foreach ($user_data as $key => $value) {
            $set_clauses[] = "$key = %s";
            $values[] = $value;
        }
        
        $query = "UPDATE MOUSE_USERS SET " . implode(', ', $set_clauses) . " WHERE MU_UID = %i";
        $values[] = $user_id;
        
        DB::query($query, $values);
        return true;
    } catch(Exception $e) {
        return false;
    }
}

/**
 * 사용자 삭제 (DB 사용)
 * @param int $user_id 사용자 ID
 * @return bool 성공 여부
 */
function deleteUserMeekro($user_id) {
    try {
        DB::delete('MOUSE_USERS', 'MU_UID = %i', $user_id);
        return true;
    } catch(Exception $e) {
        return false;
    }
}

/**
 * 테이블 목록 조회 (DB 사용)
 * @return array 테이블 목록
 */
function getTablesMeekro() {
    try {
        return DB::queryAllRows("SHOW TABLES");
    } catch(Exception $e) {
        return [];
    }
}

/**
 * 데이터베이스 연결 테스트 (DB 사용)
 * @return bool 연결 성공 여부
 */
function testMeekroConnection() {
    try {
        $result = DB::queryFirstField("SELECT 1");
        return $result == 1;
    } catch(Exception $e) {
        return false;
    }
}

// 개발 환경 설정
if (!defined('DEBUG')) {
    define('DEBUG', false);
}

/**
 * 통합 DB 저장, 업데이트, 삭제 함수
 * @param string $target 테이블명
 * @param array $data 데이터 (삽입/업데이트용)
 * @param string|null $where WHERE 조건 (업데이트/삭제용)
 * @param mixed|null $placeholder 쿼리 파라미터
 * @param string|null $mode 모드 ('delete' | 'replace')
 * @param bool|null $debugMode 디버그 모드
 * @return mixed
 */
function indb($target, $data, $where = null, $placeholder = null, $mode = null, $debugMode = null) {
    if ($debugMode) DB::debugMode();
    
    if (!$where) {
        // INSERT 모드
        $result = DB::insert($target, $data);
        return DB::insertId();
    } else if ($where == "replace") {
        // REPLACE 모드
        $result = DB::replace($target, $data);
        return DB::insertId();
    } else if ($mode == "delete") {
        // DELETE 모드
        $result = DB::query("DELETE FROM $target WHERE $where", ...(array)$placeholder);
        return DB::affectedRows();
    } else {
        // UPDATE 모드
        $result = DB::update($target, $data, $where, ...(array)$placeholder);
        return DB::affectedRows();
    }
}

/**
 * 단일 행 조회
 * @param string $query SQL 쿼리
 * @param mixed ...$params 쿼리 파라미터
 * @return array|null
 */
function getOne($query, ...$params) {
    initDB();
    return DB::queryFirstRow($query, ...$params);
}

/**
 * 모든 행 조회
 * @param string $query SQL 쿼리
 * @param mixed ...$params 쿼리 파라미터
 * @return array
 */
function getAll($query, ...$params) {
    initDB();
    return DB::queryAllRows($query, ...$params);
}

/**
 * 단일 값 조회
 * @param string $query SQL 쿼리
 * @param mixed ...$params 쿼리 파라미터
 * @return mixed
 */
function getVal($query, ...$params) {
    initDB();
    return DB::queryFirstField($query, ...$params);
}

/**
 * 행 개수 조회
 * @param string $table 테이블명
 * @param string $where WHERE 조건 (선택사항)
 * @param mixed ...$params 쿼리 파라미터
 * @return int
 */
function getCount($table, $where = '', ...$params) {
    initDB();
    $query = "SELECT COUNT(*) FROM $table";
    if ($where) {
        $query .= " WHERE $where";
    }
    return (int)DB::queryFirstField($query, ...$params);
}

/**
 * 쿼리 실행
 * @param string $query SQL 쿼리
 * @param mixed ...$params 쿼리 파라미터
 * @return mixed
 */
function runQuery($query, ...$params) {
    initDB();
    return DB::query($query, ...$params);
}

/**
 * 테이블 존재 여부 확인
 * @param string $table 테이블명
 * @return bool
 */
function tableExists($table) {
    initDB();
    $count = DB::queryFirstField("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = %s", $table);
    return (int)$count > 0;
}

/**
 * 컬럼 존재 여부 확인
 * @param string $table 테이블명
 * @param string $column 컬럼명
 * @return bool
 */
function columnExists($table, $column) {
    initDB();
    $count = DB::queryFirstField("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = %s AND column_name = %s", $table, $column);
    return (int)$count > 0;
}

/**
 * 마지막 에러 메시지
 * @return string
 */
function getError() {
    return DB::getError() ?: '';
}

/**
 * 마지막 에러 코드
 * @return int
 */
function getErrno() {
    return DB::getErrno();
}

/**
 * SQL 평가 (NOW() 등)
 * @param string $expression SQL 표현식
 * @return mixed
 */
function sqlEval($expression) {
    return DB::sqleval($expression);
}

/**
 * 안전한 입력값 처리
 * @param mixed $value 입력값
 * @return mixed
 */
function escape($value) {
    if (is_null($value)) return null;
    if (is_bool($value)) return $value ? 1 : 0;
    if (is_numeric($value)) return $value;
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * 페이지네이션을 위한 데이터 조회
 * @param string $query SQL 쿼리
 * @param int $page 페이지 번호 (1부터 시작)
 * @param int $limit 페이지당 행 수
 * @param mixed ...$params 쿼리 파라미터
 * @return array ['data' => [], 'total' => 0, 'pages' => 0, 'current_page' => 1]
 */
function getPaginated($query, $page = 1, $limit = 20, ...$params) {
    initDB();
    
    // 전체 개수 조회
    $countQuery = "SELECT COUNT(*) as total FROM ($query) as count_table";
    $total = (int)DB::queryFirstField($countQuery, ...$params);
    
    // 페이지네이션 계산
    $offset = ($page - 1) * $limit;
    $pages = ceil($total / $limit);
    
    // 데이터 조회
    $dataQuery = "$query LIMIT $limit OFFSET $offset";
    $data = DB::queryAllRows($dataQuery, ...$params);
    
    return [
        'data' => $data,
        'total' => $total,
        'pages' => $pages,
        'current_page' => $page,
        'limit' => $limit
    ];
}

/**
 * 배치 삽입
 * @param string $table 테이블명
 * @param array $dataArray 삽입할 데이터 배열
 * @return int 삽입된 행 수
 */
function insertBatch($table, $dataArray) {
    if (empty($dataArray)) return 0;
    
    initDB();
    $count = 0;
    foreach ($dataArray as $data) {
        DB::insert($table, $data);
        $count++;
    }
    return $count;
}

/**
 * IN 조건을 위한 안전한 배열 처리
 * @param array $values 값 배열
 * @return string SQL IN 조건 문자열
 */
function inCondition($values) {
    if (empty($values)) return 'IN (NULL)';
    
    $placeholders = str_repeat('%s,', count($values) - 1) . '%s';
    return "IN ($placeholders)";
}

/**
 * LIKE 검색을 위한 안전한 문자열 처리
 * @param string $value 검색값
 * @param string $wildcard 와일드카드 위치 ('%'|'%'|'%'|'%')
 * @return string
 */
function likeSearch($value, $wildcard = '%') {
    $escaped = escape($value);
    return $wildcard . $escaped . $wildcard;
}

/**
 * 날짜 범위 조건 생성
 * @param string $column 날짜 컬럼명
 * @param string $startDate 시작일
 * @param string $endDate 종료일
 * @return string
 */
function dateRange($column, $startDate, $endDate) {
    return "$column >= %s AND $column <= %s";
}

/**
 * 정렬 조건 생성
 * @param array $sortArray 정렬 배열 ['column' => 'ASC|DESC']
 * @return string
 */
function orderBy($sortArray) {
    if (empty($sortArray)) return '';
    
    $orderParts = [];
    foreach ($sortArray as $column => $direction) {
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $orderParts[] = "$column $direction";
    }
    
    return 'ORDER BY ' . implode(', ', $orderParts);
}

/**
 * WHERE 조건 배열을 SQL 문자열로 변환
 * @param array $conditions 조건 배열
 * @param string $operator AND|OR
 * @return string
 */
function whereCondition($conditions, $operator = 'AND') {
    if (empty($conditions)) return '';
    
    $operator = strtoupper($operator);
    return 'WHERE ' . implode(" $operator ", $conditions);
}

/**
 * 현재 시간
 * @return string
 */
function now() {
    return sqlEval('NOW()');
}

/**
 * 현재 날짜
 * @return string
 */
function today() {
    return sqlEval('CURDATE()');
}

/**
 * 현재 시간
 * @return string
 */
function timeNow() {
    return sqlEval('CURTIME()');
}

/**
 * UUID 생성
 * @return string
 */
function uuid() {
    return sqlEval('UUID()');
}

/**
 * 랜덤 문자열 생성
 * @param int $length 길이
 * @return string
 */
function randomString($length = 10) {
    return sqlEval("SUBSTRING(MD5(RAND()), 1, $length)");
}

/**
 * 비밀번호 해시
 * @param string $password 비밀번호
 * @return string
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * 비밀번호 검증
 * @param string $password 비밀번호
 * @param string $hash 해시값
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * JSON 안전 인코딩
 * @param mixed $data 데이터
 * @return string
 */
function jsonSafe($data) {
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

/**
 * JSON 안전 디코딩
 * @param string $json JSON 문자열
 * @param bool $assoc 연관 배열로 반환
 * @return mixed
 */
function jsonParse($json, $assoc = true) {
    return json_decode($json, $assoc);
}

/**
 * MeekroDB 초기화 함수 (호환성을 위해)
 */
function initMeekroDB() {
    return initDB();
}

// 자동 연결 초기화
if (defined('AUTO_INIT_DB') && AUTO_INIT_DB) {
    initDB();
}
?>
