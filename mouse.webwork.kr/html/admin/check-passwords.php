<?php
// 비밀번호 확인 및 변경
define('SKIP_METHOD_CHECK', true);

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/html; charset=utf-8');

require_once dirname(__DIR__) . '/config/init_global.inc.php';

if (!DB::$connection) {
    initDB();
    if (!DB::$connection) {
        echo "<h2>데이터베이스 연결 실패</h2>";
        exit;
    }
}

echo "<h2>비밀번호 확인 및 변경</h2>";

try {
    // 1. 현재 사용자들의 비밀번호 확인
    echo "<h3>1. 현재 사용자들의 비밀번호 확인</h3>";
    $users = DB::queryAllRows("SELECT MU_UID, MU_ID, MU_NAME, MU_PW FROM MOUSE_USERS ORDER BY MU_UID");
    
    if (empty($users)) {
        echo "사용자가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>UID</th><th>ID</th><th>Name</th><th>Password Hash</th><th>Hash Type</th>";
        echo "</tr>";
        
        foreach ($users as $user) {
            $password = $user['MU_PW'] ?? '';
            $hashType = 'Unknown';
            
            if (strlen($password) == 32 && ctype_xdigit($password)) {
                $hashType = 'MD5';
            } elseif (strlen($password) == 64 && ctype_xdigit($password)) {
                $hashType = 'SHA256';
            } elseif (strpos($password, '$2y$') === 0) {
                $hashType = 'bcrypt';
            } elseif (strpos($password, '$2a$') === 0) {
                $hashType = 'bcrypt (old)';
            }
            
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars(substr($password, 0, 20)) . "...</td>";
            echo "<td>" . $hashType . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 2. 비밀번호를 1234로 변경
    echo "<h3>2. 모든 사용자 비밀번호를 '1234'로 변경</h3>";
    
    // MD5로 해시
    $new_password_md5 = md5('1234');
    echo "MD5 해시: $new_password_md5<br>";
    
    // bcrypt로 해시 (권장)
    $new_password_bcrypt = password_hash('1234', PASSWORD_DEFAULT);
    echo "bcrypt 해시: " . substr($new_password_bcrypt, 0, 30) . "...<br>";
    
    // 사용자에게 선택하게 하기
    echo "<h4>변경 방법 선택:</h4>";
    echo "<a href='?action=md5' style='margin-right: 20px; padding: 10px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>MD5로 변경</a>";
    echo "<a href='?action=bcrypt' style='padding: 10px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>bcrypt로 변경 (권장)</a>";
    
    // 실제 변경 실행
    if (isset($_GET['action'])) {
        $action = $_GET['action'];
        
        if ($action === 'md5') {
            $new_password = $new_password_md5;
            $method = 'MD5';
        } elseif ($action === 'bcrypt') {
            $new_password = $new_password_bcrypt;
            $method = 'bcrypt';
        } else {
            throw new Exception("잘못된 액션입니다.");
        }
        
        echo "<h4>비밀번호 변경 중... ($method)</h4>";
        
        $updateResult = DB::query("UPDATE MOUSE_USERS SET MU_PW = %s", $new_password);
        $affectedRows = DB::affectedRows();
        
        echo "변경된 사용자 수: $affectedRows<br>";
        
        // 변경 후 확인
        echo "<h4>변경 후 확인</h4>";
        $updatedUsers = DB::queryAllRows("SELECT MU_UID, MU_ID, MU_NAME, MU_PW FROM MOUSE_USERS ORDER BY MU_UID");
        
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr style='background-color: #f0f0f0;'>";
        echo "<th>UID</th><th>ID</th><th>Name</th><th>New Password Hash</th>";
        echo "</tr>";
        
        foreach ($updatedUsers as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars(substr($user['MU_PW'], 0, 30)) . "...</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<h4>완료!</h4>";
        echo "모든 사용자의 비밀번호가 '1234'로 변경되었습니다. ($method 해시 사용)<br>";
    }
    
} catch (Exception $e) {
    echo "<h3>오류 발생</h3>";
    echo "오류 메시지: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "DB 오류: " . DB::getError() . "<br>";
}
?>
