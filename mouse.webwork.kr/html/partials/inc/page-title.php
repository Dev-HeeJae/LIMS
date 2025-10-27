<?php
// 현재 페이지에 따른 제목 설정
$page_titles = [
    'user-management.php' => ['title' => '사용자 관리', 'breadcrumb' => '사용자 관리'],
    'menu-manager.php' => ['title' => '메뉴 관리', 'breadcrumb' => '메뉴 관리'],
    'rack-management.php' => ['title' => '랙 관리', 'breadcrumb' => '랙 관리'],
    'cage-management.php' => ['title' => '케이지 관리', 'breadcrumb' => '케이지 관리'],
    'ethics-management.php' => ['title' => '윤리 관리', 'breadcrumb' => '윤리 관리'],
    'general-management.php' => ['title' => '일반 관리', 'breadcrumb' => '일반 관리']
];

$current_page = basename($_SERVER['PHP_SELF']);
$page_info = $page_titles[$current_page] ?? ['title' => '관리', 'breadcrumb' => '관리'];

// 카테고리 결정
$category = '관리';
if (strpos($current_page, 'admin/') !== false) {
    $category = '관리';
} elseif (strpos($current_page, 'cage/') !== false) {
    $category = '케이지 관리';
} elseif (strpos($current_page, 'ethics/') !== false) {
    $category = '윤리 관리';
} elseif (strpos($current_page, 'general/') !== false) {
    $category = '일반 관리';
}
?>
					<!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">LARRC</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);"><?php echo $category; ?></a></li>
                                        <li class="breadcrumb-item active"><?php echo $page_info['breadcrumb']; ?></li>
                                    </ol>
                                </div>
                                <h4 class="page-title"><?php echo $page_info['title']; ?></h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->