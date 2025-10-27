<?php
/**
 * 테스트용 사용자 데이터 생성 스크립트
 * 사용자 관리 페이지에서 사용자가 안 뜨는 문제를 해결하기 위한 테스트 데이터 생성
 */

// 전역 초기화
require_once dirname(__DIR__) . '/config/init_global.inc.php';
require_once dirname(__DIR__) . '/config/database_meekro.php';

// 관리자 권한 확인
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    die('로그인이 필요합니다.');
}

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    die('관리자 권한이 필요합니다.');
}

try {
    // DB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    // 테이블 존재 여부 확인
    $tableExists = DB::queryFirstField("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'MOUSE_USERS'");
    if (!$tableExists) {
        throw new Exception('MOUSE_USERS 테이블이 존재하지 않습니다.');
    }
    
    // 역할 테이블 확인 및 생성
    $roleTableExists = DB::queryFirstField("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'MOUSE_LEVEL_CATE'");
    if (!$roleTableExists) {
        // 역할 테이블 생성
        DB::query("CREATE TABLE MOUSE_LEVEL_CATE (
            ML_UID INT AUTO_INCREMENT PRIMARY KEY,
            ML_TITLE VARCHAR(50) NOT NULL,
            ML_DESC TEXT,
            ML_STTS INT DEFAULT 1,
            ML_REG_DT TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // 기본 역할 데이터 삽입
        DB::query("INSERT INTO MOUSE_LEVEL_CATE (ML_TITLE, ML_DESC) VALUES 
            ('ADMIN', '시스템 관리자'),
            ('케이지관리자', '케이지 관리자'),
            ('윤리관리자', '윤리 관리자'),
            ('일반사용자', '일반 사용자')
        ");
    }
    
    // 기존 사용자 수 확인
    $userCount = DB::queryFirstField("SELECT COUNT(*) FROM MOUSE_USERS");
    
    if ($userCount == 0) {
        // 테스트 사용자 데이터 생성
        $testUsers = [
            [
                'login_id' => 'admin',
                'name' => '관리자',
                'email' => 'admin@larrc.com',
                'phone' => '010-1234-5678',
                'role' => 'ADMIN',
                'password' => password_hash('123456', PASSWORD_DEFAULT)
            ],
            [
                'login_id' => 'cage_manager',
                'name' => '김케이지',
                'email' => 'cage@larrc.com',
                'phone' => '010-2345-6789',
                'role' => '케이지관리자',
                'password' => password_hash('123456', PASSWORD_DEFAULT)
            ],
            [
                'login_id' => 'ethics_manager',
                'name' => '이윤리',
                'email' => 'ethics@larrc.com',
                'phone' => '010-3456-7890',
                'role' => '윤리관리자',
                'password' => password_hash('123456', PASSWORD_DEFAULT)
            ],
            [
                'login_id' => 'general_user',
                'name' => '박일반',
                'email' => 'general@larrc.com',
                'phone' => '010-4567-8901',
                'role' => '일반사용자',
                'password' => password_hash('123456', PASSWORD_DEFAULT)
            ]
        ];
        
        foreach ($testUsers as $userData) {
            // 역할 ID 조회
            $ml_uid = DB::queryFirstField("SELECT ML_UID FROM MOUSE_LEVEL_CATE WHERE ML_TITLE = %s", $userData['role']);
            
            if (!$ml_uid) {
                echo "역할 '{$userData['role']}'을 찾을 수 없습니다.<br>";
                continue;
            }
            
            // 권한 설정
            $permissions = [
                'ADMIN' => ['admin' => 1, 'cage' => 0, 'ethics' => 0, 'general' => 0],
                '케이지관리자' => ['admin' => 0, 'cage' => 1, 'ethics' => 0, 'general' => 0],
                '윤리관리자' => ['admin' => 0, 'cage' => 0, 'ethics' => 1, 'general' => 0],
                '일반사용자' => ['admin' => 0, 'cage' => 0, 'ethics' => 0, 'general' => 1]
            ];
            
            $perm = $permissions[$userData['role']];
            
            // 사용자 삽입
            DB::query("INSERT INTO MOUSE_USERS (
                ML_UID, MU_ID, MU_NAME, MU_EMAIl, MU_MP, MU_TEL, MU_PW, MU_STTS,
                MU_REG_DT, MU_EDT_DT, MU_LAST_LOGIN, MU_IP, MU_ADMIN, MU_CAGE, MU_ETHICS, MU_GENERAL
            ) VALUES (
                %i, %s, %s, %s, %s, %s, %s, %i, NOW(), NOW(), NULL, %s, %i, %i, %i, %i
            )",
                $ml_uid,
                $userData['login_id'],
                $userData['name'],
                $userData['email'],
                $userData['phone'],
                $userData['phone'],
                $userData['password'],
                1, // 활성 상태
                ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'),
                $perm['admin'],
                $perm['cage'],
                $perm['ethics'],
                $perm['general']
            );
            
            echo "사용자 '{$userData['name']}' ({$userData['login_id']}) 생성 완료<br>";
        }
        
        echo "<br><strong>테스트 사용자 생성 완료!</strong><br>";
        echo "기본 비밀번호: 123456<br>";
        echo "<a href='user-management.php'>사용자 관리 페이지로 이동</a><br>";
        
    } else {
        echo "이미 사용자 데이터가 존재합니다. (총 {$userCount}명)<br>";
        echo "<a href='user-management.php'>사용자 관리 페이지로 이동</a><br>";
    }
    
    // 현재 사용자 목록 출력
    echo "<br><h3>현재 사용자 목록:</h3>";
    $users = DB::queryAllRows("
        SELECT 
            mu.MU_UID,
            mu.MU_ID,
            mu.MU_NAME,
            mu.MU_EMAIl,
            mu.MU_MP,
            mu.MU_STTS,
            ml.ML_TITLE as ROLE_NAME
        FROM MOUSE_USERS mu
        LEFT JOIN MOUSE_LEVEL_CATE ml ON mu.ML_UID = ml.ML_UID
        ORDER BY mu.MU_REG_DT DESC
    ");
    
    if (empty($users)) {
        echo "사용자가 없습니다.";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>이름</th><th>이메일</th><th>전화번호</th><th>역할</th><th>상태</th></tr>";
        foreach ($users as $user) {
            $status = $user['MU_STTS'] == 1 ? '활성' : '비활성';
            echo "<tr>";
            echo "<td>{$user['MU_ID']}</td>";
            echo "<td>{$user['MU_NAME']}</td>";
            echo "<td>{$user['MU_EMAIl']}</td>";
            echo "<td>{$user['MU_MP']}</td>";
            echo "<td>{$user['ROLE_NAME']}</td>";
            echo "<td>{$status}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<div style='color: red;'>오류: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<div>파일: " . htmlspecialchars($e->getFile()) . "</div>";
    echo "<div>라인: " . $e->getLine() . "</div>";
}
?>

