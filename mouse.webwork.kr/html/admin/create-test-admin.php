<?php
// 테스트 관리자 사용자 생성
define('SKIP_METHOD_CHECK', true);

// 에러 리포팅 활성화
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 기본 헤더 설정
header('Content-Type: text/html; charset=utf-8');

// 세션 시작
require_once dirname(__DIR__) . '/config/init_global.inc.php';

echo "<h2>테스트 관리자 사용자 생성</h2>";

try {
    // 1. 데이터베이스 연결 확인
    echo "<h3>1. 데이터베이스 연결 상태</h3>";
    if (DB::$connection) {
        echo "✓ 데이터베이스 연결 성공<br>";
    } else {
        echo "✗ 데이터베이스 연결 실패<br>";
        exit;
    }
    
    // 2. 역할 테이블 확인 및 생성
    echo "<h3>2. 역할 테이블 확인</h3>";
    $roleExists = DB::queryFirstField("SELECT COUNT(*) FROM MOUSE_LEVEL_CATE WHERE ML_TITLE = 'ADMIN'");
    if ($roleExists == 0) {
        echo "ADMIN 역할이 없습니다. 생성합니다...<br>";
        DB::query("INSERT INTO MOUSE_LEVEL_CATE (ML_TITLE, ML_DESC, SORT_ORDER, IS_ACTIVE) VALUES ('ADMIN', '최고관리자', 1, 1)");
        echo "✓ ADMIN 역할 생성 완료<br>";
    } else {
        echo "✓ ADMIN 역할이 이미 존재합니다<br>";
    }
    
    // 3. 기존 admin 사용자 확인
    echo "<h3>3. 기존 admin 사용자 확인</h3>";
    $adminExists = DB::queryFirstField("SELECT COUNT(*) FROM MOUSE_USERS WHERE MU_ID = 'admin'");
    if ($adminExists > 0) {
        echo "admin 사용자가 이미 존재합니다. 삭제 후 재생성합니다...<br>";
        DB::query("DELETE FROM MOUSE_USERS WHERE MU_ID = 'admin'");
    }
    
    // 4. admin 사용자 생성
    echo "<h3>4. admin 사용자 생성</h3>";
    
    $ml_uid = DB::queryFirstField("SELECT ML_UID FROM MOUSE_LEVEL_CATE WHERE ML_TITLE = 'ADMIN'");
    $password = password_hash('123456', PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO MOUSE_USERS (
        ML_UID, MU_ID, MU_NAME, MU_EMAIl, MU_MP, MU_TEL, MU_PW, MU_STTS, 
        MU_REG_DT, MU_EDT_DT, MU_IP, MU_ADMIN, MU_CAGE, MU_ETHICS, MU_GENERAL
    ) VALUES (%i, %s, %s, %s, %s, %s, %s, %i, NOW(), NOW(), %s, %i, %i, %i, %i)";
    
    DB::query($sql, 
        $ml_uid, 'admin', '관리자', 'admin@example.com', '01000000000', '01000000000', 
        $password, 1, '127.0.0.1', 1, 0, 0, 0
    );
    
    $insertedId = DB::insertId();
    echo "✓ admin 사용자 생성 완료 - ID: $insertedId<br>";
    
    // 5. 생성된 사용자 확인
    echo "<h3>5. 생성된 사용자 확인</h3>";
    $adminUser = DB::queryFirstRow("SELECT * FROM MOUSE_USERS WHERE MU_ID = 'admin'");
    if ($adminUser) {
        echo "✓ admin 사용자 확인 성공<br>";
        echo "<pre>" . print_r($adminUser, true) . "</pre>";
    } else {
        echo "✗ admin 사용자 확인 실패<br>";
    }
    
    // 6. 로그인 테스트
    echo "<h3>6. 로그인 테스트</h3>";
    $loginUser = DB::queryFirstRow("SELECT * FROM MOUSE_USERS WHERE MU_ID = 'admin' AND MU_STTS = 1");
    if ($loginUser && password_verify('123456', $loginUser['MU_PW'])) {
        echo "✓ 로그인 테스트 성공<br>";
        echo "사용자 ID: " . $loginUser['MU_ID'] . "<br>";
        echo "사용자 이름: " . $loginUser['MU_NAME'] . "<br>";
        echo "이메일: " . $loginUser['MU_EMAIl'] . "<br>";
    } else {
        echo "✗ 로그인 테스트 실패<br>";
    }
    
} catch (Exception $e) {
    echo "<h3>오류 발생</h3>";
    echo "오류 메시지: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "파일: " . htmlspecialchars($e->getFile()) . "<br>";
    echo "라인: " . $e->getLine() . "<br>";
    echo "DB 오류: " . DB::getError() . "<br>";
}
?>
