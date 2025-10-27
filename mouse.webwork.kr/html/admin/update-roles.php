<?php
/**
 * 역할 데이터 업데이트 스크립트
 */

// 전역 초기화
require_once dirname(__DIR__) . '/config/init_global.inc.php';
require_once dirname(__DIR__) . '/config/database_meekro.php';

// 관리자 권한 확인
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    die('로그인이 필요합니다.');
}

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    die('관리자 권한이 필요합니다.');
}

echo "<h2>역할 데이터 업데이트</h2>";

try {
    // DB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    echo "<h3>1. 현재 역할 데이터 확인</h3>";
    
    $roles = DB::queryAllRows("SELECT * FROM MOUSE_LEVEL_CATE ORDER BY ML_UID");
    
    if (empty($roles)) {
        echo "❌ 역할 데이터가 없습니다.<br>";
        echo "<a href='create-role-data.php'>역할 데이터 생성</a>";
        exit;
    }
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ML_UID</th><th>ML_TITLE</th><th>ML_DESC</th><th>SORT_ORDER</th><th>IS_ACTIVE</th></tr>";
    foreach ($roles as $role) {
        echo "<tr>";
        echo "<td>{$role['ML_UID']}</td>";
        echo "<td>{$role['ML_TITLE']}</td>";
        echo "<td>" . ($role['ML_DESC'] ?? 'NULL') . "</td>";
        echo "<td>" . ($role['SORT_ORDER'] ?? 'NULL') . "</td>";
        echo "<td>" . (isset($role['IS_ACTIVE']) && $role['IS_ACTIVE'] ? '활성' : '비활성') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>2. 역할 데이터 업데이트</h3>";
    
    // 역할별 업데이트 데이터
    $roleUpdates = [
        'ADMIN' => ['desc' => '시스템 관리자', 'sort' => 1, 'active' => 1],
        '케이지관리자' => ['desc' => '케이지 관리자', 'sort' => 2, 'active' => 1],
        '윤리관리자' => ['desc' => '윤리 관리자', 'sort' => 3, 'active' => 1],
        '일반사용자' => ['desc' => '일반 사용자', 'sort' => 4, 'active' => 1]
    ];
    
    foreach ($roleUpdates as $title => $data) {
        // 컬럼 존재 여부 확인 후 업데이트
        $updateFields = [];
        $updateValues = [];
        
        // ML_DESC 컬럼이 있는지 확인
        $hasDesc = DB::queryFirstField("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'MOUSE_LEVEL_CATE' AND column_name = 'ML_DESC'");
        if ($hasDesc) {
            $updateFields[] = "ML_DESC = %s";
            $updateValues[] = $data['desc'];
        }
        
        // SORT_ORDER 컬럼이 있는지 확인
        $hasSort = DB::queryFirstField("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'MOUSE_LEVEL_CATE' AND column_name = 'SORT_ORDER'");
        if ($hasSort) {
            $updateFields[] = "SORT_ORDER = %i";
            $updateValues[] = $data['sort'];
        }
        
        // IS_ACTIVE 컬럼이 있는지 확인
        $hasActive = DB::queryFirstField("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'MOUSE_LEVEL_CATE' AND column_name = 'IS_ACTIVE'");
        if ($hasActive) {
            $updateFields[] = "IS_ACTIVE = %i";
            $updateValues[] = $data['active'];
        }
        
        if (!empty($updateFields)) {
            $updateQuery = "UPDATE MOUSE_LEVEL_CATE SET " . implode(', ', $updateFields) . " WHERE ML_TITLE = %s";
            $updateValues[] = $title;
            
            DB::query($updateQuery, ...$updateValues);
            echo "✓ 역할 '{$title}' 업데이트 완료<br>";
        } else {
            echo "- 역할 '{$title}' 업데이트할 필드가 없음<br>";
        }
    }
    
    echo "<h3>3. 업데이트된 역할 데이터 확인</h3>";
    
    $updatedRoles = DB::queryAllRows("SELECT * FROM MOUSE_LEVEL_CATE ORDER BY ML_UID");
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ML_UID</th><th>ML_TITLE</th><th>ML_DESC</th><th>SORT_ORDER</th><th>IS_ACTIVE</th></tr>";
    foreach ($updatedRoles as $role) {
        echo "<tr>";
        echo "<td>{$role['ML_UID']}</td>";
        echo "<td>{$role['ML_TITLE']}</td>";
        echo "<td>" . ($role['ML_DESC'] ?? 'NULL') . "</td>";
        echo "<td>" . ($role['SORT_ORDER'] ?? 'NULL') . "</td>";
        echo "<td>" . (isset($role['IS_ACTIVE']) && $role['IS_ACTIVE'] ? '활성' : '비활성') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<br><h3>4. 업데이트 완료!</h3>";
    echo "<p>역할 데이터가 성공적으로 업데이트되었습니다.</p>";
    echo "<a href='user-management.php' class='btn btn-primary'>사용자 관리로 이동</a>";
    echo "<br><br>";
    echo "<a href='check-roles.php' class='btn btn-secondary'>역할 확인으로 돌아가기</a>";
    
} catch (Exception $e) {
    echo "<div style='color: red;'>오류: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<div>파일: " . htmlspecialchars($e->getFile()) . "</div>";
    echo "<div>라인: " . $e->getLine() . "</div>";
}
?>
