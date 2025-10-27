<?php
require_once __DIR__ . '/config/init_global.inc.php';
require_once __DIR__ . '/config/functions.php';

// 로그인 필요
requireLogin('auth/login.php');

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

// 라우트 매핑: src 코드 => 파일 및 허용 역할
$routes = [
    // 10대: 대시보드(역할별 내부 분기)
    10 => ['type' => 'dashboard'],

    // 50대: 관리자
    51 => ['file' => 'admin/user-management.php',    'roles' => ['admin']],
    52 => ['file' => 'admin/menu-manager.php',       'roles' => ['admin']],
    53 => ['file' => 'admin/building-management.php','roles' => ['admin']],

    // 60대: 케이지
    61 => ['file' => 'cage/cage-management.php',     'roles' => ['admin','cage_manager']],
    62 => ['file' => 'cage/rack-management.php',     'roles' => ['admin','cage_manager']],

    // 70대: 윤리
    71 => ['file' => 'ethics/system-logs.php',       'roles' => ['admin','ethics_manager']],

    // 80대: 일반
    81 => ['file' => 'general/my-cages.php',         'roles' => ['admin','general_user']],
];

$src = isset($_GET['src']) ? (int)$_GET['src'] : 10;
$route = $routes[$src] ?? $routes[10];

if (($route['type'] ?? '') === 'dashboard') {
    // 역할별 대시보드 내부 include (URL은 app.php 유지)
    switch ($currentRole) {
        case 'admin':         include __DIR__ . '/admin/admin-dashboard.php'; break;
        case 'cage_manager':  include __DIR__ . '/cage/cage-dashboard.php'; break;
        case 'ethics_manager':include __DIR__ . '/ethics/ethics-dashboard.php'; break;
        case 'general_user':
        default:              include __DIR__ . '/general/general-dashboard.php'; break;
    }
    exit;
}

// 파일 라우트
if (!empty($route['file'])) {
    // 권한 체크
    $allowed = $route['roles'] ?? [];
    if (!in_array($currentRole, $allowed, true)) {
        http_response_code(403);
        echo '<div style="padding:24px;font-family:system-ui;">권한이 없습니다. <a href="app.php?src=10">대시보드로 이동</a></div>';
        exit;
    }
    include __DIR__ . '/' . $route['file'];
    exit;
}

// 폴백
include __DIR__ . '/general/general-dashboard.php';
