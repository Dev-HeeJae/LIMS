<?php
// 테스트 데이터 생성 스크립트
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once dirname(__DIR__) . '/config/init_global.inc.php';
require_once dirname(__DIR__) . '/config/database_meekro.php';

echo "<h2>테스트 데이터 생성</h2>";

try {
    initDB();
    echo "✓ 데이터베이스 연결 성공<br>";
    
    // 1. 룸 데이터 확인
    $rooms = DB::queryAllRows("SELECT CR_UID, CR_NAME FROM CATE_ROOM");
    echo "<h3>1. 룸 데이터:</h3>";
    foreach ($rooms as $room) {
        echo "- 룸 ID: {$room['CR_UID']}, 이름: {$room['CR_NAME']}<br>";
    }
    
    if (count($rooms) > 0) {
        $roomId = $rooms[0]['CR_UID'];
        echo "<h3>2. 테스트 랙 생성 (룸 ID: {$roomId})</h3>";
        
        // 랙 데이터 확인
        $existingRacks = DB::queryAllRows("SELECT CRK_UID, CRK_NAME FROM CATE_RACK WHERE CR_UID = %d", $roomId);
        echo "기존 랙 개수: " . count($existingRacks) . "<br>";
        
        if (count($existingRacks) == 0) {
            // 테스트 랙 생성
            DB::query("INSERT INTO CATE_RACK (CR_UID, CRK_NAME, CRK_SIZE, CRK_USE) VALUES (%d, %s, %s, %s)", 
                $roomId, '테스트랙-1', '3x5', 'Y');
            DB::query("INSERT INTO CATE_RACK (CR_UID, CRK_NAME, CRK_SIZE, CRK_USE) VALUES (%d, %s, %s, %s)", 
                $roomId, '테스트랙-2', '4x6', 'Y');
            echo "✓ 테스트 랙 2개 생성 완료<br>";
        }
        
        // 랙 목록 다시 조회
        $racks = DB::queryAllRows("SELECT CRK_UID, CRK_NAME FROM CATE_RACK WHERE CR_UID = %d", $roomId);
        echo "<h3>3. 랙 목록:</h3>";
        foreach ($racks as $rack) {
            echo "- 랙 ID: {$rack['CRK_UID']}, 이름: {$rack['CRK_NAME']}<br>";
        }
        
        // 4. 테스트 케이지 생성
        echo "<h3>4. 테스트 케이지 생성</h3>";
        foreach ($racks as $rack) {
            $rackId = $rack['CRK_UID'];
            $rackName = $rack['CRK_NAME'];
            
            // 각 랙에 10개씩 케이지 생성
            for ($i = 1; $i <= 10; $i++) {
                $cageId = "CAGE-{$rackId}-{$i}";
                $cageName = "{$rackName}-케이지{$i}";
                
                // 중복 확인
                $existing = DB::queryFirstField("SELECT COUNT(*) FROM MOUSE_CAGE WHERE MC_ID = %s", $cageId);
                
                if ($existing == 0) {
                    DB::query("INSERT INTO MOUSE_CAGE (CRK_UID, MC_ID, MC_NAME, MC_MAX, MC_USE, MC_REG_DT, MC_EDT_DT) VALUES (%d, %s, %s, %s, %s, %s, %s)",
                        $rackId, $cageId, $cageName, '10', 'Y', date('YmdHis'), date('YmdHis'));
                }
            }
            echo "✓ {$rackName}에 케이지 10개 생성 완료<br>";
        }
        
        // 5. 케이지 목록 확인
        $cages = DB::queryAllRows("
            SELECT MC.MC_UID, MC.MC_NAME, CRK.CRK_NAME, CR.CR_NAME 
            FROM MOUSE_CAGE MC
            LEFT JOIN CATE_RACK CRK ON MC.CRK_UID = CRK.CRK_UID
            LEFT JOIN CATE_ROOM CR ON CRK.CR_UID = CR.CR_UID
            WHERE CR.CR_UID = %d
            ORDER BY CRK.CRK_NAME, MC.MC_NAME
        ", $roomId);
        
        echo "<h3>5. 생성된 케이지 목록 (총 " . count($cages) . "개):</h3>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>케이지 ID</th><th>케이지 이름</th><th>랙</th><th>룸</th></tr>";
        foreach ($cages as $cage) {
            echo "<tr>";
            echo "<td>{$cage['MC_UID']}</td>";
            echo "<td>{$cage['MC_NAME']}</td>";
            echo "<td>{$cage['CRK_NAME']}</td>";
            echo "<td>{$cage['CR_NAME']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<h3>6. 테스트 완료!</h3>";
        echo "이제 케이지 할당 페이지에서 룸을 선택하면 케이지 목록이 표시됩니다.<br>";
        echo "<a href='cage-assignment.php?approval_id=1' target='_blank'>케이지 할당 페이지로 이동</a>";
        
    } else {
        echo "✗ 룸 데이터가 없습니다. 먼저 룸을 생성해주세요.";
    }
    
} catch (Exception $e) {
    echo "✗ 오류: " . $e->getMessage() . "<br>";
    echo "스택 트레이스: <pre>" . $e->getTraceAsString() . "</pre>";
}
?>
