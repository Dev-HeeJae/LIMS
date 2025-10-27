<?php
/**
 * 공통 함수 모음
 * 사용자 인증, 권한 관리, 유틸리티 함수들
 */

// 에러 표시 설정 (개발 환경에서만)
if (!defined('PRODUCTION')) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

/**
 * 사용자 인증
 * @param string $login_id 사용자 ID, 이메일, 또는 핸드폰 번호
 * @param string $password 비밀번호
 * @return array|false 인증 성공 시 사용자 정보, 실패 시 false
 */
function authenticateUser($login_id, $password) {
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
        
        // 5. 비밀번호 확인 (MD5 암호화)
        if ($user['MU_PW'] !== md5($password)) {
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
 * 사용자 역할 정보 가져오기
 * @param int $user_id 사용자 ID
 * @return array 사용자 역할 정보
 */
function getUserRoles($user_id) {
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
                mu.MU_GENERAL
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
 * 사용자 권한 확인
 * @param string $permission 권한 타입 (admin, cage, ethics, general)
 * @return bool 권한 여부
 */
function hasPermission($permission) {
    if (!isset($_SESSION['authenticated']) || !$_SESSION['authenticated']) {
        return false;
    }
    
    switch ($permission) {
        case 'admin':
            return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
        case 'cage':
            return isset($_SESSION['is_cage']) && $_SESSION['is_cage'] == 1;
        case 'ethics':
            return isset($_SESSION['is_ethics']) && $_SESSION['is_ethics'] == 1;
        case 'general':
            return isset($_SESSION['is_general']) && $_SESSION['is_general'] == 1;
        default:
            return false;
    }
}

/**
 * 관리자 권한 확인
 * @return bool 관리자 여부
 */
function isAdmin() {
    return hasPermission('admin') || (isset($_SESSION['role_name']) && $_SESSION['role_name'] === 'ADMIN');
}

/**
 * 케이지 관리자 권한 확인
 * @return bool 케이지 관리자 여부
 */
function isCageManager() {
    return hasPermission('cage') || (isset($_SESSION['role_name']) && $_SESSION['role_name'] === '케이지관리자');
}

/**
 * 윤리 관리자 권한 확인
 * @return bool 윤리 관리자 여부
 */
function isEthicsManager() {
    return hasPermission('ethics') || (isset($_SESSION['role_name']) && $_SESSION['role_name'] === '윤리관리자');
}

/**
 * 일반 사용자 권한 확인
 * @return bool 일반 사용자 여부
 */
function isGeneralUser() {
    return hasPermission('general') || (isset($_SESSION['role_name']) && $_SESSION['role_name'] === '일반사용자');
}

/**
 * 로그인 세션 설정
 * @param array $user 사용자 정보
 * @return void
 */
function setLoginSession($user) {
    $roles = getUserRoles($user['MU_UID']);
    
    $_SESSION['authenticated'] = true;
    $_SESSION['user_id'] = $user['MU_ID'];
    $_SESSION['user_name'] = $user['MU_NAME'];
    $_SESSION['user_email'] = $user['MU_EMAIl'];
    $_SESSION['user_phone'] = $user['MU_MP'];
    $_SESSION['user_uid'] = $user['MU_UID'];
    $_SESSION['user_role'] = $user['ML_UID'];
    
    if ($roles) {
        $_SESSION['role_name'] = $roles['ROLE_NAME'];
        $_SESSION['is_admin'] = $roles['MU_ADMIN'];
        $_SESSION['is_cage'] = $roles['MU_CAGE'];
        $_SESSION['is_ethics'] = $roles['MU_ETHICS'];
        $_SESSION['is_general'] = $roles['MU_GENERAL'];
    } else {
        // 기본값 설정
        $_SESSION['role_name'] = 'ADMIN';
        $_SESSION['is_admin'] = 1;
        $_SESSION['is_cage'] = 0;
        $_SESSION['is_ethics'] = 0;
        $_SESSION['is_general'] = 0;
    }
}

/**
 * 로그인 확인
 * @return bool 로그인 여부
 */
function isLoggedIn() {
    return isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true;
}

/**
 * 로그인 리다이렉트
 * @param string $redirect_url 리다이렉트 URL
 * @return void
 */
function requireLogin($redirect_url = 'auth/login.php') {
    // 세션이 시작되지 않았다면 시작
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isLoggedIn()) {
        // 절대 URL이 아닌 경우 현재 디렉토리 기준으로 변환
        if (!preg_match('/^https?:\/\//', $redirect_url)) {
            $current_dir = dirname($_SERVER['SCRIPT_NAME']);
            if ($current_dir !== '/') {
                $redirect_url = $current_dir . '/' . $redirect_url;
            } else {
                $redirect_url = '/' . $redirect_url;
            }
        }
        
        header('Location: ' . $redirect_url);
        exit;
    }
}

/**
 * 역할에 따른 대시보드 URL 반환
 * @return string 대시보드 URL
 */
function getDashboardUrl() {
    if (!isset($_SESSION['role_name'])) {
        return 'general/general-dashboard.php';
    }
    
    switch ($_SESSION['role_name']) {
        case '일반사용자':
            return 'general/general-dashboard.php';
        case '케이지관리자':
            return 'cage/cage-dashboard.php';
        case '윤리관리자':
            return 'ethics/ethics-dashboard.php';
        case 'ADMIN':
        default:
            return 'admin/admin-dashboard.php';
    }
}

/**
 * 사용자 목록 조회
 * @param int $limit 조회할 개수
 * @return array 사용자 목록
 */
function getUsers($limit = 10) {
    try {
        return DB::queryAllRows(
            "SELECT 
                mu.MU_UID,
                mu.MU_ID,
                mu.MU_NAME,
                mu.MU_EMAIl,
                mu.MU_MP,
                ml.ML_TITLE as ROLE_NAME,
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
 * 사용자 추가
 * @param array $user_data 사용자 데이터
 * @return int|false 새 사용자 ID 또는 false
 */
function addUser($user_data) {
    try {
        DB::query("INSERT INTO MOUSE_USERS (ML_UID, MU_ID, MU_NAME, MU_PW, MU_EMAIl, MU_TEL, MU_MP, MU_STTS, MU_REG_DT, MU_ADMIN, MU_CAGE, MU_ETHICS, MU_GENERAL) VALUES (%i, %s, %s, %s, %s, %s, %s, %i, NOW(), %i, %i, %i, %i)", 
            $user_data['ML_UID'], $user_data['MU_ID'], $user_data['MU_NAME'], $user_data['MU_PW'], 
            $user_data['MU_EMAIl'], $user_data['MU_TEL'], $user_data['MU_MP'], $user_data['MU_STTS'],
            $user_data['MU_ADMIN'], $user_data['MU_CAGE'], $user_data['MU_ETHICS'], $user_data['MU_GENERAL']);
        return DB::insertId();
    } catch(Exception $e) {
        return false;
    }
}

/**
 * 사용자 수정
 * @param int $user_id 사용자 ID
 * @param array $user_data 수정할 데이터
 * @return bool 성공 여부
 */
function updateUser($user_id, $user_data) {
    try {
        $set_clauses = [];
        $values = [];
        
        foreach ($user_data as $key => $value) {
            $set_clauses[] = "$key = %s";
            $values[] = $value;
        }
        
        $query = "UPDATE MOUSE_USERS SET " . implode(', ', $set_clauses) . " WHERE MU_UID = %i";
        $values[] = $user_id;
        
        // 값 배열을 가변 인자로 펼쳐 전달
        DB::query($query, ...$values);
        return true;
    } catch(Exception $e) {
        return false;
    }
}

/**
 * 사용자 삭제
 * @param int $user_id 사용자 ID
 * @return bool 성공 여부
 */
function deleteUser($user_id) {
    try {
        DB::query("DELETE FROM MOUSE_USERS WHERE MU_UID = %i", $user_id);
        return true;
    } catch(Exception $e) {
        return false;
    }
}

/**
 * 테이블 목록 조회
 * @return array 테이블 목록
 */
function getTables() {
    try {
        return DB::queryAllRows("SHOW TABLES");
    } catch(Exception $e) {
        return [];
    }
}

/**
 * 데이터베이스 연결 테스트
 * @return bool 연결 성공 여부
 */
function testConnection() {
    try {
        $result = DB::queryFirstField("SELECT 1");
        return $result == 1;
    } catch(Exception $e) {
        return false;
    }
}

/**
 * HTML 이스케이프
 * @param string $string 이스케이프할 문자열
 * @return string 이스케이프된 문자열
 */
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * 현재 사용자 이름 반환
 * @return string 사용자 이름
 */
function getCurrentUserName() {
    return $_SESSION['user_name'] ?? '사용자';
}

/**
 * 현재 사용자 역할 반환
 * @return string 사용자 역할
 */
function getCurrentUserRole() {
    return $_SESSION['role_name'] ?? 'ADMIN';
}

/**
 * 로그아웃 처리
 * @return void
 */
function logout() {
    session_unset();
    session_destroy();
    header('Location: auth/login.php');
    exit;
}

/**
 * 성공 메시지 설정
 * @param string $message 메시지
 * @return void
 */
function setSuccessMessage($message) {
    $_SESSION['success_message'] = $message;
}

/**
 * 에러 메시지 설정
 * @param string $message 메시지
 * @return void
 */
function setErrorMessage($message) {
    $_SESSION['error_message'] = $message;
}

/**
 * 성공 메시지 표시 및 제거
 * @return string 성공 메시지
 */
function getSuccessMessage() {
    if (isset($_SESSION['success_message'])) {
        $message = $_SESSION['success_message'];
        unset($_SESSION['success_message']);
        return $message;
    }
    return '';
}

/**
 * 에러 메시지 표시 및 제거
 * @return string 에러 메시지
 */
function getErrorMessage() {
    if (isset($_SESSION['error_message'])) {
        $message = $_SESSION['error_message'];
        unset($_SESSION['error_message']);
        return $message;
    }
    return '';
}
?>
