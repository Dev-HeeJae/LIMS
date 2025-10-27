<?php
// 간단한 사용자 추가 테스트
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// 세션 시작
session_start();

// 로그인 확인 (더 유연한 방식)
$is_logged_in = false;
$is_admin = false;

if (isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
    $is_logged_in = true;
}

if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
    $is_admin = true;
}

// 로그인되지 않은 경우
if (!$is_logged_in) {
    echo json_encode(['success' => false, 'message' => '로그인이 필요합니다.']);
    exit;
}

// 관리자 권한이 없는 경우
if (!$is_admin) {
    echo json_encode(['success' => false, 'message' => '관리자 권한이 필요합니다.']);
    exit;
}

// MeekroDB 설정
try {
    $dbFile = dirname(dirname(__DIR__)) . '/config/database_meekro.php';
    if (file_exists($dbFile)) {
        require_once $dbFile;
        initDB();
    } else {
        echo json_encode(['success' => false, 'message' => '데이터베이스 설정 파일을 찾을 수 없습니다.']);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '데이터베이스 연결 오류: ' . $e->getMessage()]);
    exit;
}

// POST 데이터 확인
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => '잘못된 요청 방법입니다.']);
    exit;
}

// JSON 데이터 받기
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => '잘못된 데이터 형식입니다.']);
    exit;
}

// 필수 필드 확인
$required_fields = ['name', 'email', 'role', 'status'];
foreach ($required_fields as $field) {
    if (empty($input[$field])) {
        echo json_encode(['success' => false, 'message' => $field . ' 필드는 필수입니다.']);
        exit;
    }
}

try {
    // 한국 시간대로 설정
    date_default_timezone_set('Asia/Seoul');
    $current_time = date('Y-m-d H:i:s');
    
    // 역할에 따른 권한 설정
    $is_admin = 0;
    $is_cage = 0;
    $is_ethics = 0;
    $is_general = 0;
    
    switch ($input['role']) {
        case 'ADMIN':
            $is_admin = 1;
            break;
        case '케이지관리자':
            $is_cage = 1;
            break;
        case '윤리관리자':
            $is_ethics = 1;
            break;
        case '일반사용자':
            $is_general = 1;
            break;
        default:
            $is_general = 1;
            break;
    }
    
    // 상태 값 변환
    $status = ($input['status'] === 'active') ? 1 : 0;
    
    // 사용자 ID 생성
    $user_id = 'user_' . time() . '_' . rand(1000, 9999);
    
    // 비밀번호 해시화
    $password = password_hash('123456', PASSWORD_DEFAULT);
    
    // 사용자 추가
    $result = DB::insert('MOUSE_USERS', [
        'MU_ID' => $user_id,
        'MU_NAME' => $input['name'],
        'MU_EMAIl' => $input['email'],
        'MU_MP' => $input['phone'] ?? '',
        'MU_TEL' => $input['phone'] ?? '',
        'MU_PW' => $password,
        'MU_STTS' => $status,
        'MU_REG_DT' => $current_time,
        'MU_EDT_DT' => $current_time,
        'MU_LAST_LOGIN' => null,
        'MU_IP' => $_SERVER['REMOTE_ADDR'] ?? '',
        'MU_ADMIN' => $is_admin,
        'MU_CAGE' => $is_cage,
        'MU_ETHICS' => $is_ethics,
        'MU_GENERAL' => $is_general
    ]);
    
    if ($result) {
        echo json_encode([
            'success' => true, 
            'message' => '사용자가 성공적으로 추가되었습니다.',
            'user_id' => $user_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => '사용자 추가에 실패했습니다.']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '오류가 발생했습니다: ' . $e->getMessage()]);
}
?>
