<?php
// 디버깅: 사용자 삽입 상태 확인
define('SKIP_METHOD_CHECK', true);

// 에러 리포팅 활성화
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 기본 헤더 설정
header('Content-Type: text/html; charset=utf-8');

// 세션 시작
require_once dirname(__DIR__) . '/config/init_global.inc.php';

echo "<h2>사용자 삽입 디버깅</h2>";

try {
    // 1. 데이터베이스 연결 확인
    echo "<h3>1. 데이터베이스 연결 상태</h3>";
    if (DB::$connection) {
        echo "✓ 데이터베이스 연결 성공<br>";
    } else {
        echo "✗ 데이터베이스 연결 실패<br>";
        exit;
    }
    
    // 2. 테이블 구조 확인
    echo "<h3>2. MOUSE_USERS 테이블 구조</h3>";
    $columns = DB::query("DESCRIBE MOUSE_USERS");
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($col['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Default'] ?? 'NULL') . "</td>";
        echo "<td>" . htmlspecialchars($col['Extra']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // 3. 현재 사용자 데이터 확인
    echo "<h3>3. 현재 사용자 데이터</h3>";
    $users = DB::query("SELECT * FROM MOUSE_USERS ORDER BY MU_UID DESC LIMIT 5");
    if (empty($users)) {
        echo "사용자 데이터가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>MU_UID</th><th>ML_UID</th><th>MU_ID</th><th>MU_NAME</th><th>MU_EMAIL</th><th>MU_STTS</th><th>MU_REG_DT</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['ML_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_EMAIl'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_STTS'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_REG_DT'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 4. 테스트 사용자 삽입
    echo "<h3>4. 테스트 사용자 삽입</h3>";
    
    $testData = [
        'ML_UID' => 1,
        'MU_ID' => 'test_' . time(),
        'MU_NAME' => '테스트사용자',
        'MU_EMAIl' => 'test@example.com',
        'MU_MP' => '01012345678',
        'MU_TEL' => '01012345678',
        'MU_PW' => password_hash('123456', PASSWORD_DEFAULT),
        'MU_STTS' => 1,
        'MU_IP' => '127.0.0.1',
        'MU_ADMIN' => 1,
        'MU_CAGE' => 0,
        'MU_ETHICS' => 0,
        'MU_GENERAL' => 0
    ];
    
    echo "삽입할 데이터: <pre>" . print_r($testData, true) . "</pre>";
    
    // 직접 SQL로 삽입 시도
    $sql = "INSERT INTO MOUSE_USERS (
        ML_UID, MU_ID, MU_NAME, MU_EMAIl, MU_MP, MU_TEL, MU_PW, MU_STTS, 
        MU_REG_DT, MU_EDT_DT, MU_IP, MU_ADMIN, MU_CAGE, MU_ETHICS, MU_GENERAL
    ) VALUES (%i, %s, %s, %s, %s, %s, %s, %i, NOW(), NOW(), %s, %i, %i, %i, %i)";
    
    echo "실행할 SQL: " . htmlspecialchars($sql) . "<br>";
    
    DB::query($sql, 
        $testData['ML_UID'], $testData['MU_ID'], $testData['MU_NAME'], 
        $testData['MU_EMAIl'], $testData['MU_MP'], $testData['MU_TEL'], 
        $testData['MU_PW'], $testData['MU_STTS'], $testData['MU_IP'], 
        $testData['MU_ADMIN'], $testData['MU_CAGE'], $testData['MU_ETHICS'], 
        $testData['MU_GENERAL']
    );
    
    $insertedId = DB::insertId();
    echo "삽입된 ID: $insertedId<br>";
    echo "영향받은 행 수: " . DB::affectedRows() . "<br>";
    
    if ($insertedId) {
        echo "✓ 테스트 사용자 삽입 성공<br>";
        
        // 삽입된 사용자 확인
        $insertedUser = DB::queryFirstRow("SELECT * FROM MOUSE_USERS WHERE MU_UID = %i", $insertedId);
        if ($insertedUser) {
            echo "✓ 삽입된 사용자 확인 성공<br>";
            echo "<pre>" . print_r($insertedUser, true) . "</pre>";
        } else {
            echo "✗ 삽입된 사용자 확인 실패<br>";
        }
    } else {
        echo "✗ 테스트 사용자 삽입 실패<br>";
        echo "DB 오류: " . DB::getError() . "<br>";
    }
    
    // 5. 최종 사용자 목록 확인
    echo "<h3>5. 최종 사용자 목록</h3>";
    $finalUsers = DB::query("SELECT * FROM MOUSE_USERS ORDER BY MU_UID DESC LIMIT 10");
    if (empty($finalUsers)) {
        echo "사용자 데이터가 없습니다.<br>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>MU_UID</th><th>ML_UID</th><th>MU_ID</th><th>MU_NAME</th><th>MU_EMAIL</th><th>MU_STTS</th><th>MU_REG_DT</th></tr>";
        foreach ($finalUsers as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user['MU_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['ML_UID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_ID'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_NAME'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_EMAIl'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_STTS'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($user['MU_REG_DT'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<h3>오류 발생</h3>";
    echo "오류 메시지: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "파일: " . htmlspecialchars($e->getFile()) . "<br>";
    echo "라인: " . $e->getLine() . "<br>";
    echo "스택 트레이스: <pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
?>
