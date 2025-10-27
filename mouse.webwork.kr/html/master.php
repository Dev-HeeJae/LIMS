<?php
require_once __DIR__ . '/config/init_global.inc.php';
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/config/database_meekro.php';

// 세션 명시적 시작 (올바른 세션 이름 사용)
if (session_status() == PHP_SESSION_NONE) {
    session_name('larrc_lims');
    session_start();
}

// 로그인 상태 확인
if (!isLoggedIn()) {
    header('Location: /auth/login.php');
    exit;
}

initDB();

// 현재 역할 키 계산
function getCurrentRoleKey(): string {
    if (!empty($_SESSION['is_admin'])) return 'admin';
    if (!empty($_SESSION['is_cage'])) return 'cage_manager';
    if (!empty($_SESSION['is_ethics'])) return 'ethics_manager';
    if (!empty($_SESSION['is_general'])) return 'general_user';
    // role_name 기반 폴백
    $roleName = $_SESSION['role_name'] ?? '';
    if ($roleName === 'ADMIN') return 'admin';
    if ($roleName === '케이지관리자') return 'cage_manager';
    if ($roleName === '윤리관리자') return 'ethics_manager';
    return 'general_user';
}

$currentRole = getCurrentRoleKey();

$src = isset($_GET['src']) ? (int)$_GET['src'] : 10;

// 10 = 대시보드 (고정)
if ($src === 10) {
    switch ($currentRole) {
        case 'admin':         include __DIR__ . '/admin/admin-dashboard.php'; break;
        case 'cage_manager':  include __DIR__ . '/cage/cage-dashboard.php'; break;
        case 'ethics_manager':include __DIR__ . '/ethics/ethics-dashboard.php'; break;
        case 'general_user':
        default:              include __DIR__ . '/general/general-dashboard.php'; break;
    }
    exit;
}

// src를 MENU_ID로 해석하여 메뉴 URL 매핑 (MENU_MASTER/MENU_ITEMS 호환)
$menuUrl = '';
$isActive = true;
try {
    $row = DB::queryFirstRow("SELECT MENU_URL, MENU_USE FROM MENU_MASTER WHERE MENU_ID = %i", $src);
    if ($row && !empty($row['MENU_URL'])) {
        $menuUrl = $row['MENU_URL'];
        $isActive = !in_array((string)$row['MENU_USE'], ['N','0'], true);
    }
} catch (Exception $e) {
    // 무시하고 하위 호환 쿼리 시도
}
if ($menuUrl === '') {
    try {
        $row2 = DB::queryFirstRow("SELECT MENU_URL, IS_ACTIVE FROM MENU_ITEMS WHERE MENU_ID = %i", $src);
        if ($row2 && !empty($row2['MENU_URL'])) {
            $menuUrl = $row2['MENU_URL'];
            $isActive = !in_array((string)$row2['IS_ACTIVE'], ['0','N'], true);
        }
    } catch (Exception $e) {
        // 무시
    }
}

if (empty($menuUrl) || !$isActive) {
    // 잘못된 코드 또는 비활성 메뉴 → 대시보드로 폴백
    header('Location: master.php?src=10');
    exit;
}

$menuUrl = trim($menuUrl);
// 절대/상대 경로 정리 및 디렉토리 이동 방지
$menuUrl = ltrim(str_replace('..', '', $menuUrl), '/');
$targetFile = __DIR__ . '/' . $menuUrl;

// 역할 기반 접근 제어(디렉토리 프리픽스 규칙)
$prefix = strtolower(strtok($menuUrl, '/'));
$allowed = false;
if ($currentRole === 'admin') {
    $allowed = true;
} else {
    switch ($prefix) {
        case 'admin':
            $allowed = false;
            break;
        case 'cage':
            $allowed = ($currentRole === 'cage_manager');
            break;
        case 'ethics':
            $allowed = ($currentRole === 'ethics_manager');
            break;
        case 'general':
        case 'common':
        default:
            $allowed = true; // 일반/기타는 허용
            break;
    }
}

if (!$allowed) {
    http_response_code(403);
    echo '<div style="padding:24px;font-family:system-ui;">권한이 없습니다. <a href="master.php?src=10">대시보드로 이동</a></div>';
    exit;
}

if (!is_file($targetFile)) {
    http_response_code(404);
    echo '<div style="padding:24px;font-family:system-ui;">메뉴 파일을 찾을 수 없습니다. (MENU_ID=' . htmlspecialchars((string)$src) . ')</div>';
    exit;
}

// 포함된 페이지의 상대 AJAX 경로(ajax/...)가 루트 기준으로 잘못 나가는 문제를 보정
$basePrefix = '/' . $prefix . '/';
echo "<script>(function(){var P='" . htmlspecialchars($basePrefix, ENT_QUOTES) . "';var of=window.fetch;window.fetch=function(i,n){try{var u=typeof i==='string'?i:i&&i.url;if(u && !/^https?:|^\//i.test(u) && u.indexOf('ajax/')===0){i=P+u;}}catch(e){}return of(i,n);};var oo=XMLHttpRequest.prototype.open;XMLHttpRequest.prototype.open=function(m,u){try{if(u && !/^https?:|^\//i.test(u) && u.indexOf('ajax/')===0){u=P+u;}}catch(e){}return oo.apply(this,arguments);};})();</script>";

// URL 파라미터 정리 - 불필요한 파라미터 제거
echo "<script>
(function() {
    if (window.history && window.history.replaceState) {
        var url = new URL(window.location);
        var params = url.searchParams;
        var hasUnwantedParams = false;
        
        // menu_id, menu_name, menu_url, menu_icon, sort_order 파라미터 제거
        var unwantedParams = ['menu_id', 'menu_name', 'menu_url', 'menu_icon', 'sort_order'];
        unwantedParams.forEach(function(param) {
            if (params.has(param)) {
                params.delete(param);
                hasUnwantedParams = true;
            }
        });
        
        // src 파라미터만 남기고 정리된 URL로 교체
        if (hasUnwantedParams) {
            var cleanUrl = url.origin + url.pathname;
            if (params.has('src')) {
                cleanUrl += '?src=' + params.get('src');
            }
            window.history.replaceState({}, '', cleanUrl);
        }
    }
})();
</script>";

include $targetFile;

// 회원정보 모달 템플릿 및 스크립트 (공통으로 로드)
?>
<div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">회원정보 수정</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0" id="profileModalBody" style="min-height:300px;">
        <div class="text-center py-5 text-muted">불러오는 중...</div>
      </div>
    </div>
  </div>
</div>
<script>
function openProfileModal(){
  var m = new bootstrap.Modal(document.getElementById('profileModal'));
  document.getElementById('profileModalBody').innerHTML = '<div class="text-center py-5 text-muted">불러오는 중...</div>';
  m.show();
  fetch('common/user-profile.php?embed=1',{credentials:'same-origin'})
    .then(function(r){return r.text();})
    .then(function(html){document.getElementById('profileModalBody').innerHTML = html;})
    .catch(function(){document.getElementById('profileModalBody').innerHTML = '<div class="text-danger p-3">불러오기에 실패했습니다.</div>';});
}
</script>
<?php
