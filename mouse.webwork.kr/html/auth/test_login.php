<?php
/**
 * 간단한 로그인 테스트 페이지
 */

// 에러 표시 설정
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// MeekroDB 설정 파일 포함
try {
    require_once '../config/database_meekro.php';
    initDB();
} catch (Exception $e) {
    die("데이터베이스 연결 오류: " . $e->getMessage());
}

$message = '';

// 로그인 처리
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($user_id) || empty($password)) {
        $message = '<div style="color: red;">사용자 ID와 비밀번호를 모두 입력해주세요.</div>';
    } else {
        try {
            $user = authenticateUserMeekro($user_id, $password);
            
            if ($user) {
                $_SESSION['authenticated'] = true;
                $_SESSION['user_id'] = $user['MU_ID'];
                $_SESSION['user_name'] = $user['MU_NAME'];
                $_SESSION['user_email'] = $user['MU_EMAIl'];
                $_SESSION['user_phone'] = $user['MU_MP'];
                $_SESSION['user_uid'] = $user['MU_UID'];
                
                $message = '<div style="color: green;">로그인 성공! ' . $user['MU_NAME'] . '님 환영합니다.</div>';
                $message .= '<p><a href="../index.php">대시보드로 이동</a></p>';
            } else {
                $message = '<div style="color: red;">사용자 ID 또는 비밀번호가 올바르지 않습니다.</div>';
            }
        } catch (Exception $e) {
            $message = '<div style="color: red;">로그인 중 오류가 발생했습니다: ' . $e->getMessage() . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>로그인 테스트</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .login-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            margin: 20px 0;
            padding: 10px;
            border-radius: 4px;
        }
        .test-accounts {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 4px;
        }
        .test-accounts h4 {
            margin-top: 0;
        }
        .test-accounts ul {
            margin: 10px 0;
            padding-left: 20px;
        }
    </style>
</head>
<body>
    <div class="login-form">
        <h2>🔐 로그인 테스트</h2>
        
        <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="user_id">사용자 ID</label>
                <input type="text" id="user_id" name="user_id" required 
                       placeholder="사용자 ID를 입력하세요" 
                       value="<?= htmlspecialchars($_POST['user_id'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="password">비밀번호</label>
                <input type="password" id="password" name="password" required 
                       placeholder="비밀번호를 입력하세요">
            </div>
            
            <button type="submit">로그인</button>
        </form>
        
        <div class="test-accounts">
            <h4>테스트 계정</h4>
            <ul>
                <li><strong>양희재</strong>: heejae0011 / didgmlwo123!</li>
                <li><strong>관리자</strong>: admin / admin123</li>
                <li><strong>케이지관리자</strong>: cage_mgr / cage123</li>
                <li><strong>일반사용자</strong>: user1 / user123</li>
                <li><strong>윤리관리자</strong>: ethics_mgr / ethics123</li>
            </ul>
        </div>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="login.php">원래 로그인 페이지로</a> | 
            <a href="../index.php">대시보드</a>
        </p>
    </div>
</body>
</html>
