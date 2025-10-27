<?php
/**
 * 세션 상태 확인 페이지
 */

// 전역 초기화(세션 시작 포함)
require_once __DIR__ . '/config/init_global.inc.php';

// 공통 함수 포함
require_once __DIR__ . '/config/functions.php';

// 데이터베이스 초기화
try {
    require_once __DIR__ . '/config/database_meekro.php';
    initDB();
} catch (Exception $e) {
    die("데이터베이스 연결 오류: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>세션 상태 확인</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .info { background-color: #d1ecf1; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .success { background-color: #d4edda; }
        .error { background-color: #f8d7da; }
        pre { background-color: #f8f9fa; padding: 10px; border-radius: 3px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>세션 상태 확인</h1>
    
    <div class="info <?= isLoggedIn() ? 'success' : 'error' ?>">
        <h2>로그인 상태</h2>
        <p><strong>로그인 여부:</strong> <?= isLoggedIn() ? '로그인됨' : '로그인 안됨' ?></p>
        <p><strong>세션 ID:</strong> <?= session_id() ?></p>
        <p><strong>세션 이름:</strong> <?= session_name() ?></p>
    </div>
    
    <div class="info">
        <h2>세션 데이터</h2>
        <pre><?= htmlspecialchars(print_r($_SESSION, true)) ?></pre>
    </div>
    
    <div class="info">
        <h2>데이터베이스 연결</h2>
        <p><strong>연결 상태:</strong> <?= testMeekroConnection() ? '연결됨' : '연결 안됨' ?></p>
    </div>
    
    <div class="info">
        <h2>액션</h2>
        <p><a href="auth/login.php">로그인 페이지</a></p>
        <p><a href="auth/logout.php">로그아웃</a></p>
        <p><a href="index.php">메인 페이지</a></p>
        <p><a href="debug.php">디버그 페이지</a></p>
    </div>
</body>
</html>
