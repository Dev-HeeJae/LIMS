<?php
/**
 * 간단한 로그인 테스트
 */

// 에러 표시 설정
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

try {
    require_once '../config/database_meekro.php';
    initDB();
    echo "<p>✅ 데이터베이스 연결 성공</p>";
} catch (Exception $e) {
    die("❌ 데이터베이스 연결 실패: " . $e->getMessage());
}

$message = '';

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
<html>
<head>
    <title>간단한 로그인 테스트</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .message { margin: 20px 0; padding: 10px; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>간단한 로그인 테스트</h2>
    
    <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>사용자 ID:</label>
            <input type="text" name="user_id" required value="<?= htmlspecialchars($_POST['user_id'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label>비밀번호:</label>
            <input type="password" name="password" required>
        </div>
        
        <button type="submit">로그인</button>
    </form>
    
    <p><strong>테스트 계정:</strong></p>
    <ul>
        <li>heejae0011 / didgmlwo123!</li>
        <li>admin / admin123</li>
    </ul>
    
    <p><a href="login.php">원래 로그인 페이지로</a></p>
</body>
</html>





