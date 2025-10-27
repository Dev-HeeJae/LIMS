<?php
// 데이터베이스 연결 테스트
define('SKIP_METHOD_CHECK', true);

// 에러 리포팅 활성화
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 기본 헤더 설정
header('Content-Type: text/html; charset=utf-8');

echo "<h2>데이터베이스 연결 테스트</h2>";

try {
    // 1. 설정 파일 직접 포함
    echo "<h3>1. 설정 파일 포함</h3>";
    require_once dirname(__DIR__) . '/config/database_meekro.php';
    echo "✓ database_meekro.php 포함 완료<br>";
    
    // 2. DB 클래스 확인
    echo "<h3>2. DB 클래스 확인</h3>";
    if (class_exists('DB')) {
        echo "✓ DB 클래스 존재<br>";
    } else {
        echo "✗ DB 클래스 없음<br>";
        exit;
    }
    
    // 3. 데이터베이스 연결 시도
    echo "<h3>3. 데이터베이스 연결 시도</h3>";
    echo "호스트: " . DB_HOST . "<br>";
    echo "데이터베이스: " . DB_NAME . "<br>";
    echo "사용자: " . DB_USER . "<br>";
    echo "포트: " . DB_PORT . "<br>";
    
    initDB();
    
    if (DB::$connection) {
        echo "✓ 데이터베이스 연결 성공<br>";
        
        // 4. 간단한 쿼리 테스트
        echo "<h3>4. 쿼리 테스트</h3>";
        $result = DB::query("SELECT 1 as test");
        if ($result) {
            echo "✓ 쿼리 실행 성공<br>";
            echo "결과: " . print_r($result, true) . "<br>";
        } else {
            echo "✗ 쿼리 실행 실패<br>";
            echo "오류: " . DB::getError() . "<br>";
        }
        
        // 5. 테이블 존재 확인
        echo "<h3>5. 테이블 존재 확인</h3>";
        $tables = DB::queryAllRows("SHOW TABLES");
        if ($tables) {
            echo "✓ 테이블 목록 조회 성공<br>";
            echo "테이블 수: " . count($tables) . "<br>";
            foreach ($tables as $table) {
                $tableName = array_values($table)[0];
                echo "- " . $tableName . "<br>";
            }
        } else {
            echo "✗ 테이블 목록 조회 실패<br>";
            echo "오류: " . DB::getError() . "<br>";
        }
        
        // 6. MOUSE_USERS 테이블 확인
        echo "<h3>6. MOUSE_USERS 테이블 확인</h3>";
        $userCount = DB::queryFirstField("SELECT COUNT(*) FROM MOUSE_USERS");
        if ($userCount !== false) {
            echo "✓ MOUSE_USERS 테이블 접근 성공<br>";
            echo "사용자 수: $userCount<br>";
        } else {
            echo "✗ MOUSE_USERS 테이블 접근 실패<br>";
            echo "오류: " . DB::getError() . "<br>";
        }
        
    } else {
        echo "✗ 데이터베이스 연결 실패<br>";
        echo "오류: " . DB::getError() . "<br>";
    }
    
} catch (Exception $e) {
    echo "<h3>오류 발생</h3>";
    echo "오류 메시지: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "파일: " . htmlspecialchars($e->getFile()) . "<br>";
    echo "라인: " . $e->getLine() . "<br>";
    echo "스택 트레이스: <pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
?>
