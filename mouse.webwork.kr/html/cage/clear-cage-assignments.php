<?php
require_once '../config/database_meekro.php';
if (function_exists('initDB')) { initDB(); }

echo "<h3>케이지 할당 데이터 정리</h3>";

try {
    // 기존 할당 데이터 확인
    $existingAssignments = DB::queryFirstField('SELECT COUNT(*) FROM IACUC_CAGE WHERE IC_STTS = 1');
    echo "기존 활성 할당 수: " . $existingAssignments . "<br>";
    
    if ($existingAssignments > 0) {
        // 모든 할당 데이터 비활성화
        DB::query('UPDATE IACUC_CAGE SET IC_STTS = 0 WHERE IC_STTS = 1');
        echo "모든 케이지 할당을 비활성화했습니다.<br>";
        
        // 결과 확인
        $remainingAssignments = DB::queryFirstField('SELECT COUNT(*) FROM IACUC_CAGE WHERE IC_STTS = 1');
        echo "정리 후 활성 할당 수: " . $remainingAssignments . "<br>";
    } else {
        echo "정리할 할당 데이터가 없습니다.<br>";
    }
    
    echo "<br><strong>이제 케이지 할당 페이지에서 빈 케이지를 선택할 수 있습니다!</strong><br>";
    echo "<a href='cage-assignment.php?approval_id=1'>케이지 할당 페이지로 이동</a>";
    
} catch (Exception $e) {
    echo "오류 발생: " . $e->getMessage();
}
?>
