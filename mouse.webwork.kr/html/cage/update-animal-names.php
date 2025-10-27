<?php
require_once '../config/database_meekro.php';
if (function_exists('initDB')) { initDB(); }

echo "<h3>동물명 데이터 업데이트</h3>";

try {
    // IM_UID 1, 2, 3에 동물명 추가
    $updates = [
        [1, 'C57BL/6NTac', 5],
        [2, 'BALB/c', 3],
        [3, 'ICR', 2]
    ];
    
    foreach ($updates as $update) {
        $imUid = $update[0];
        $animalName = $update[1];
        $animalCount = $update[2];
        
        DB::query(
            "UPDATE IACUC_MASTER SET IM_ANIMAL_NAME = %s, IM_ANIMAL = %d WHERE IM_UID = %d",
            $animalName, $animalCount, $imUid
        );
        
        echo "IM_UID {$imUid}: {$animalName} ({$animalCount}마리) 업데이트 완료<br>";
    }
    
    echo "<br><strong>업데이트 완료! 이제 케이지 할당 페이지를 새로고침해보세요.</strong>";
    
} catch (Exception $e) {
    echo "오류 발생: " . $e->getMessage();
}
?>
