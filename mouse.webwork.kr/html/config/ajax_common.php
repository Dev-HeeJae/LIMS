<?php
// AJAX 공통 환경 설정 파일

// 에러 리포팅 활성화 (디버깅용)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// AJAX 전용 헤더 설정 (Content-Type은 이미 설정됨)
header('Access-Control-Allow-Origin: *');
if (defined('SKIP_METHOD_CHECK')) {
    header('Access-Control-Allow-Methods: GET, POST');
} else {
    header('Access-Control-Allow-Methods: POST');
}
header('Access-Control-Allow-Headers: Content-Type');

// 로그인 확인 (간단한 방식)
if (empty($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    sendAjaxResponse(false, '로그인이 필요합니다.');
}

// 관리자 권한 확인 (간단한 방식)
if (!defined('ALLOW_NON_ADMIN') || ALLOW_NON_ADMIN !== true) {
    if (empty($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
        sendAjaxResponse(false, '관리자 권한이 필요합니다.');
    }
}

// POST 데이터 확인 (직접 실행 시에는 건너뛰기)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !defined('SKIP_METHOD_CHECK')) {
    sendAjaxResponse(false, '잘못된 요청 방법입니다.');
}

// 입력 데이터 받기 (JSON 또는 POST 데이터)
if (defined('SKIP_METHOD_CHECK')) {
    // 직접 실행 시에는 빈 입력 데이터 사용
    $input = [];
} else {
    // POST 데이터가 있으면 사용, 없으면 JSON 데이터 시도
    if (!empty($_POST)) {
        $input = $_POST;
    } else {
        $rawBody = file_get_contents('php://input');
        $input = json_decode($rawBody, true);

        // 빈 바디는 허용 (필요 시 엔드포인트별로 필드 검증)
        if ($rawBody === '' || $rawBody === false) {
            $input = [];
        }

        // 파싱 실패만 에러 처리
        if (json_last_error() !== JSON_ERROR_NONE) {
            sendAjaxResponse(false, '잘못된 데이터 형식입니다.');
        }
    }
}

// 공통 함수들 먼저 정의
function sendAjaxResponse($success, $message, $data = null) {
    // 출력 버퍼 정리 (오류 메시지 제거)
    if (ob_get_level()) {
        ob_clean();
    }
    
    $response = [
        'success' => $success, 
        'message' => $message
    ];
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    // JSON 헤더 재설정
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

function validateRequiredFields($input, $required_fields) {
    foreach ($required_fields as $field) {
        if (empty($input[$field])) {
            sendAjaxResponse(false, $field . ' 필드는 필수입니다.');
        }
    }
}

function getRolePermissions($role) {
    $permissions = [
        'is_admin' => 0,
        'is_cage' => 0,
        'is_ethics' => 0,
        'is_general' => 0
    ];
    
    // 상수가 정의되지 않았을 경우 기본값 사용
    $role_admin = defined('ROLE_ADMIN') ? ROLE_ADMIN : 'ADMIN';
    $role_cage = defined('ROLE_CAGE_MANAGER') ? ROLE_CAGE_MANAGER : '케이지관리자';
    $role_ethics = defined('ROLE_ETHICS_MANAGER') ? ROLE_ETHICS_MANAGER : '윤리관리자';
    $role_general = defined('ROLE_GENERAL_USER') ? ROLE_GENERAL_USER : '일반사용자';
    
    switch ($role) {
        case $role_admin:
            $permissions['is_admin'] = 1;
            break;
        case $role_cage:
            $permissions['is_cage'] = 1;
            break;
        case $role_ethics:
            $permissions['is_ethics'] = 1;
            break;
        case $role_general:
            $permissions['is_general'] = 1;
            break;
        default:
            $permissions['is_general'] = 1;
            break;
    }
    
    return $permissions;
}

function getCurrentTime() {
    return date('Y-m-d H:i:s');
}

function getCurrentTimestamp() {
    return date('YmdHis');
}

function logActivity($action, $details = '') {
    $debug_mode = defined('DEBUG_MODE') ? DEBUG_MODE : true;
    if (!$debug_mode) return;
    
    $logData = [
        'timestamp' => getCurrentTime(),
        'user_id' => $_SESSION['user_id'] ?? 'unknown',
        'action' => $action,
        'details' => $details,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ];
    
    $log_path = defined('LOG_PATH') ? LOG_PATH : dirname(__DIR__) . '/logs/';
    $logFile = $log_path . 'activity_' . date('Y-m-d') . '.log';
    
    // 로그 디렉토리가 없으면 생성
    if (!file_exists($log_path)) {
        mkdir($log_path, 0755, true);
    }
    
    file_put_contents($logFile, json_encode($logData) . "\n", FILE_APPEND | LOCK_EX);
}

function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generateUserId() {
    return 'user_' . time() . '_' . rand(1000, 9999);
}

// hashPassword와 verifyPassword 함수는 database_meekro.php에서 이미 정의됨

// 파싱 실패만 에러 처리
if (json_last_error() !== JSON_ERROR_NONE) {
    sendAjaxResponse(false, '잘못된 데이터 형식입니다.');
}

// 데이터베이스 초기화 보장
try {
    if (!class_exists('DB')) {
        require_once __DIR__ . '/database_meekro.php';
    }
    if (function_exists('initDB')) {
        initDB();
    } else {
        sendAjaxResponse(false, 'DB 초기화 함수를 찾을 수 없습니다.');
    }
} catch (Exception $e) {
    sendAjaxResponse(false, 'DB 초기화 오류: ' . $e->getMessage());
}
?>
