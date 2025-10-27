<?php
// 간단한 테스트 파일
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP 실행 중...\n";

try {
    echo "1. ajax_common.php 로드 시도...\n";
    require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';
    echo "2. ajax_common.php 로드 성공\n";
    
    echo "3. 세션 상태: " . (isset($_SESSION) ? '설정됨' : '설정 안됨') . "\n";
    echo "4. 인증 상태: " . (isset($_SESSION['authenticated']) ? '인증됨' : '인증 안됨') . "\n";
    
} catch (Exception $e) {
    echo "오류 발생: " . $e->getMessage() . "\n";
    echo "파일: " . $e->getFile() . "\n";
    echo "라인: " . $e->getLine() . "\n";
} catch (Error $e) {
    echo "PHP 오류 발생: " . $e->getMessage() . "\n";
    echo "파일: " . $e->getFile() . "\n";
    echo "라인: " . $e->getLine() . "\n";
}
?>



