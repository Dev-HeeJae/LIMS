<?php
require_once '../config/database_meekro.php';
if (function_exists('initDB')) { initDB(); }

echo "<h3>데이터 매칭 확인</h3>";

// IACUC_CAGE 테이블의 IM_UID 확인
echo "<h4>IACUC_CAGE 테이블:</h4>";
$cageAssignments = DB::queryAllRows('SELECT MC_UID, IM_UID, IC_STTS FROM IACUC_CAGE WHERE IC_STTS = 1');
foreach ($cageAssignments as $assignment) {
    echo "MC_UID: " . $assignment['MC_UID'] . ", IM_UID: " . $assignment['IM_UID'] . "<br>";
}

// IACUC_MASTER 테이블의 IM_UID 확인
echo "<h4>IACUC_MASTER 테이블:</h4>";
$masters = DB::queryAllRows('SELECT IM_UID, IM_OK_SERIAL, IM_ANIMAL_NAME FROM IACUC_MASTER');
foreach ($masters as $master) {
    echo "IM_UID: " . $master['IM_UID'] . 
         ", 승인번호: " . $master['IM_OK_SERIAL'] . 
         ", 동물명: " . ($master['IM_ANIMAL_NAME'] ?: 'NULL') . "<br>";
}

// 매칭 확인
echo "<h4>매칭 확인:</h4>";
$matchingQuery = "
    SELECT 
        IC.MC_UID,
        IC.IM_UID,
        IM.IM_OK_SERIAL,
        IM.IM_ANIMAL_NAME
    FROM IACUC_CAGE IC
    LEFT JOIN IACUC_MASTER IM ON IC.IM_UID = IM.IM_UID
    WHERE IC.IC_STTS = 1
";
$matches = DB::queryAllRows($matchingQuery);
foreach ($matches as $match) {
    echo "MC_UID: " . $match['MC_UID'] . 
         ", IM_UID: " . $match['IM_UID'] . 
         ", 승인번호: " . ($match['IM_OK_SERIAL'] ?: 'NULL') . 
         ", 동물명: " . ($match['IM_ANIMAL_NAME'] ?: 'NULL') . "<br>";
}
?>
