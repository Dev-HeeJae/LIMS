<?php
/**
 * 역할 데이터 생성 스크립트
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

echo "<h2>역할 데이터 생성</h2>";

try {
    // DB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결 실패');
    }
    
    echo "<h3>1. 기존 역할 데이터 삭제</h3>";
    
    // 기존 데이터 삭제
    DB::query("DELETE FROM MOUSE_LEVEL_CATE");
    echo "✓ 기존 역할 데이터 삭제 완료<br>";
    
    // AUTO_INCREMENT 리셋
    DB::query("ALTER TABLE MOUSE_LEVEL_CATE AUTO_INCREMENT = 1");
    echo "✓ ID 리셋 완료<br>";
    
    echo "<h3>2. 기본 역할 데이터 생성</h3>";
    
    // 기본 역할 데이터
    $roles = [
        ['title' => 'ADMIN', 'desc' => '시스템 관리자', 'sort' => 1],
        ['title' => '케이지관리자', 'desc' => '케이지 관리자', 'sort' => 2],
        ['title' => '윤리관리자', 'desc' => '윤리 관리자', 'sort' => 3],
        ['title' => '일반사용자', 'desc' => '일반 사용자', 'sort' => 4]
    ];
    
    foreach ($roles as $role) {
        DB::query("INSERT INTO MOUSE_LEVEL_CATE (ML_TITLE, ML_DESC, SORT_ORDER, IS_ACTIVE) VALUES (%s, %s, %i, %i)",
            $role['title'], $role['desc'], $role['sort'], 1);
        $roleId = DB::insertId();
        echo "✓ 역할 '{$role['title']}' 생성 완료 (ID: $roleId)<br>";
    }
    
    echo "<h3>3. 생성된 역할 확인</h3>";
    
    $createdRoles = DB::queryAllRows("SELECT * FROM MOUSE_LEVEL_CATE ORDER BY ML_UID");
    
    if (!empty($createdRoles)) {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ML_UID</th><th>ML_TITLE</th><th>ML_DESC</th><th>SORT_ORDER</th><th>IS_ACTIVE</th></tr>";
        foreach ($createdRoles as $role) {
            echo "<tr>";
            echo "<td>{$role['ML_UID']}</td>";
            echo "<td>{$role['ML_TITLE']}</td>";
            echo "<td>{$role['ML_DESC']}</td>";
            echo "<td>{$role['SORT_ORDER']}</td>";
            echo "<td>" . ($role['IS_ACTIVE'] ? '활성' : '비활성') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<br><h3>4. 생성 완료!</h3>";
    echo "<p>역할 데이터가 성공적으로 생성되었습니다.</p>";
    echo "<a href='user-management.php' class='btn btn-primary'>사용자 관리로 이동</a>";
    echo "<br><br>";
    echo "<a href='check-roles.php' class='btn btn-secondary'>역할 확인으로 돌아가기</a>";
    
} catch (Exception $e) {
    echo "<div style='color: red;'>오류: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<div>파일: " . htmlspecialchars($e->getFile()) . "</div>";
    echo "<div>라인: " . $e->getLine() . "</div>";
}
?>
