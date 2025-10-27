        <!-- ========== Topbar Start ========== -->
        <div class="navbar-custom">
            <div class="topbar container-fluid">
                <div class="d-flex align-items-center gap-lg-2 gap-1">

                    <!-- Topbar Brand Logo -->
                    <div class="logo-topbar">
                        <!-- Logo light -->
                        <a href="#index.php" class="logo-light d-flex align-items-center">
                            <span class="logo-lg">
                                <span class="brand-text">LARRC 실험동물 관리 시스템</span>
                            </span>
                        </a>

                        <!-- Logo Dark -->
                        <a href="#index.php" class="logo-dark d-flex align-items-center">
                            <span class="logo-lg">
                                <span class="brand-text">LARRC 실험동물 관리 시스템</span>
                            </span>
                        </a>
                    </div>

                    <!-- Sidebar Menu Toggle Button -->
                    <button class="button-toggle-menu">
                        <i class="ri-menu-5-line"></i>
                    </button>

                    <!-- Horizontal Menu Toggle Button -->
                    <button class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                        <div class="lines">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </button>

                    <!-- Topbar Search Form -->
                    <div class="app-search dropdown d-none d-lg-block">
                        <form>
                            <div class="input-group">
                                <input type="search" class="form-control" placeholder="동물, 사용자, 시설 검색..." id="top-search">
                                <span class="ri-search-line search-icon"></span>
                                <button class="input-group-text btn btn-primary dropdown-toggle" type="button">검색</button>
                            </div>
                        </form>

                        <div class="dropdown-menu dropdown-menu-animated dropdown-lg" id="search-dropdown">
                            <!-- item-->
                            <div class="dropdown-header noti-title">
                                <h5 class="text-overflow mb-2">오늘 신규 동물 <span class="text-danger">5</span> 마리 등록</h5>
                            </div>

                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="uil-chart-bar font-16 me-1"></i>
                                <span>시스템 현황 리포트</span>
                            </a>

                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="uil-life-ring font-16 me-1"></i>
                                <span>도움말 및 지원</span>
                            </a>

                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="uil-cog font-16 me-1"></i>
                                <span>시스템 설정</span>
                            </a>

                            <!-- item-->
                            <div class="dropdown-header noti-title">
                                <h6 class="text-overflow mb-2 text-uppercase">최근 등록된 동물</h6>
                            </div>

                            <div class="notification-list">
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <div class="d-flex">
                                        <img class="d-flex me-2 rounded-circle" src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/users/avatar-2.jpg" alt="Generic placeholder image" height="32">
                                        <div class="w-100">
                                            <h5 class="m-0 font-14">C57BL/6J #001</h5>
                                            <span class="font-12 mb-0">마우스 - 8주령</span>
                                        </div>
                                    </div>
                                </a>

                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <div class="d-flex">
                                        <img class="d-flex me-2 rounded-circle" src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/users/avatar-5.jpg" alt="Generic placeholder image" height="32">
                                        <div class="w-100">
                                            <h5 class="m-0 font-14">BALB/c #002</h5>
                                            <span class="font-12 mb-0">마우스 - 6주령</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <ul class="topbar-menu d-flex align-items-center gap-3">
                    <li class="dropdown d-lg-none">
                        <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="ri-search-line font-22"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-animated dropdown-lg p-0">
                            <form class="p-3">
                                <input type="search" class="form-control" placeholder="동물, 사용자, 시설 검색..." aria-label="동물, 사용자, 시설 검색">
                            </form>
                        </div>
                    </li>

                    <!-- 메시지 알림 -->
                    <li class="dropdown d-none d-sm-inline-block">
                        <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="ri-message-3-line font-22"></i>
                            <span class="badge bg-danger rounded-pill noti-icon-badge">3</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated dropdown-lg">
                            <!-- 헤더 -->
                            <div class="dropdown-header noti-title">
                                <h5 class="text-overflow mb-2">메시지 <span class="text-danger">3</span>개</h5>
                            </div>

                            <!-- 메시지 목록 -->
                            <div class="notification-list">
                                <!-- 메시지 1 -->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <div class="d-flex">
                                        <img class="d-flex me-2 rounded-circle" src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/users/avatar-2.jpg" alt="Generic placeholder image" height="32">
                                        <div class="w-100">
                                            <h5 class="m-0 font-14">시스템 관리자</h5>
                                            <span class="font-12 mb-0">새로운 동물이 등록되었습니다.</span>
                                            <small class="text-muted">2분 전</small>
                                        </div>
                                    </div>
                                </a>

                                <!-- 메시지 2 -->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <div class="d-flex">
                                        <img class="d-flex me-2 rounded-circle" src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/users/avatar-3.jpg" alt="Generic placeholder image" height="32">
                                        <div class="w-100">
                                            <h5 class="m-0 font-14">케이지 관리자</h5>
                                            <span class="font-12 mb-0">케이지 정리 작업이 완료되었습니다.</span>
                                            <small class="text-muted">10분 전</small>
                                        </div>
                                    </div>
                                </a>

                                <!-- 메시지 3 -->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <div class="d-flex">
                                        <img class="d-flex me-2 rounded-circle" src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/users/avatar-4.jpg" alt="Generic placeholder image" height="32">
                                        <div class="w-100">
                                            <h5 class="m-0 font-14">윤리 관리자</h5>
                                            <span class="font-12 mb-0">실험 승인 요청이 있습니다.</span>
                                            <small class="text-muted">1시간 전</small>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <!-- 푸터 -->
                            <div class="dropdown-footer text-center">
                                <a href="#messages.php" class="text-primary">모든 메시지 보기</a>
                            </div>
                        </div>
                    </li>


                    <li class="dropdown d-none d-sm-inline-block">
                        <a class="nav-link dropdown-toggle arrow-none" title="내가 즐겨찾는 메뉴" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="ri-apps-2-line font-22"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated dropdown-lg p-0">

                            <div class="p-2">
                                <div class="row g-0">
                                    <div class="col">
                                        <a class="dropdown-icon-item" href="#user-management.php">
                                            <img src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/brands/medical-100.png" alt="사용자관리">
                                            <span>사용자관리</span>
                                        </a>
                                    </div>
                                    <div class="col">
                                        <a class="dropdown-icon-item" href="#animal-management.php">
                                            <img src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/brands/mri-100.png" alt="동물관리">
                                            <span>동물관리</span>
                                        </a>
                                    </div>
                                    <div class="col">
                                        <a class="dropdown-icon-item" href="#building-management.php">
                                            <img src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/brands/diag-100.png" alt="시설관리">
                                            <span>시설관리</span>
                                        </a>
                                    </div>
                                </div>

                                <div class="row g-0">
                                    <div class="col">
                                        <a class="dropdown-icon-item" href="#approval-number-management.php">
                                            <img src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/brands/card-100.png" alt="승인번호관리">
                                            <span>승인번호관리</span>
                                        </a>
                                    </div>
                                    <div class="col">
                                        <a class="dropdown-icon-item" href="#statistics-reports.php">
                                            <img src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/brands/x_ray-100.png" alt="통계리포트">
                                            <span>통계리포트</span>
                                        </a>
                                    </div>
                                    <div class="col">
                                        <a class="dropdown-icon-item" href="#messages.php">
                                            <img src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/images/brands/messenger.png" alt="메시지관리">
                                            <span>메시지관리</span>
                                        </a>
                                    </div>
                                </div> <!-- end row-->
                            </div>

                        </div>
                    </li>

                    <li class="d-none d-sm-inline-block">
                        <a class="nav-link" data-bs-toggle="offcanvas" href="#theme-settings-offcanvas">
                            <i class="ri-settings-3-line font-22"></i>
                        </a>
                    </li>

                    <li class="d-none d-sm-inline-block">
                        <div class="nav-link" id="light-dark-mode">
                            <i class="ri-moon-line font-22"></i>
                        </div>
                    </li>


                    <li class="d-none d-md-inline-block">
                        <a class="nav-link" href="#" data-toggle="fullscreen">
                            <i class="ri-fullscreen-line font-22"></i>
                        </a>
                    </li>

                    <li class="dropdown">
                        <?php
    // 역할 표시 결정 로직 보강
    $displayRole = $_SESSION['role_name'] ?? null;

    // 세션에 명시적 역할이 없거나 ADMIN으로만 설정된 경우, DB에서 재확인
    if (empty($displayRole) || $displayRole === 'ADMIN') {
        $currentUid = $_SESSION['user_uid'] ?? null;
        if ($currentUid) {
            try {
                // DB 사용 가능 보장
                if (!class_exists('DB')) {
                    require_once __DIR__ . '/../../config/database_meekro.php';
                    if (function_exists('initDB')) { initDB(); }
                }
                // 역할명과 플래그 조회
                $row = DB::queryFirstRow(
                    "SELECT mu.MU_ADMIN, mu.MU_CAGE, mu.MU_ETHICS, mu.MU_GENERAL, COALESCE(ml.ML_TITLE, '') AS ROLE_NAME
                     FROM MOUSE_USERS mu
                     LEFT JOIN MOUSE_LEVEL_CATE ml ON mu.ML_UID = ml.ML_UID
                     WHERE mu.MU_UID = %i",
                    (int)$currentUid
                );
                if ($row) {
                    if (!empty($row['ROLE_NAME'])) {
                        $displayRole = $row['ROLE_NAME'];
                    } else if (!empty($row['MU_ADMIN'])) {
                        $displayRole = 'ADMIN';
                    } else if (!empty($row['MU_CAGE'])) {
                        $displayRole = '케이지관리자';
                    } else if (!empty($row['MU_ETHICS'])) {
                        $displayRole = '윤리관리자';
                    } else if (!empty($row['MU_GENERAL'])) {
                        $displayRole = '일반사용자';
                    }
                    if (!empty($displayRole)) {
                        $_SESSION['role_name'] = $displayRole; // 세션 캐시
                    }
                }
            } catch (Exception $e) {
                // 표시 실패 시 아래 폴백으로 처리
            }
        }
    }

    // 최종 폴백: 세션 플래그 기반
    if (empty($displayRole)) {
        if (!empty($_SESSION['is_admin'])) $displayRole = 'ADMIN';
        elseif (!empty($_SESSION['is_cage'])) $displayRole = '케이지관리자';
        elseif (!empty($_SESSION['is_ethics'])) $displayRole = '윤리관리자';
        elseif (!empty($_SESSION['is_general'])) $displayRole = '일반사용자';
        else $displayRole = 'ADMIN';
    }
?>
                        <a class="nav-link dropdown-toggle arrow-none nav-user px-2" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <span class="d-lg-flex flex-column gap-1 d-none">
                                <h5 class="my-0"><?= htmlspecialchars($_SESSION['user_name'] ?? '사용자') ?></h5>
                                <h6 class="my-0 fw-normal"><?= htmlspecialchars($displayRole) ?></h6>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated profile-dropdown">
                            <!-- item-->
                            <div class=" dropdown-header noti-title">
                                <h6 class="text-overflow m-0">환영합니다, <?= htmlspecialchars($_SESSION['user_name'] ?? '사용자') ?>님</h6>
                                <p class="text-muted mb-0"><?= htmlspecialchars($displayRole) ?></p>
                            </div>

                            <!-- item-->
                            <a href="#profile.php" class="dropdown-item">
                                <i class="ri-user-smile-line font-16 me-1"></i>
                                <span>나의 계정</span>
                            </a>

                            <!-- item-->
                            <a href="#profile-edit.php" class="dropdown-item">
                                <i class="ri-user-settings-line font-16 me-1"></i>
                                <span>회원정보변경</span>
                            </a>

                            <!-- item-->
                            <a href="#messages.php" class="dropdown-item">
                                <i class="ri-message-3-line font-16 me-1"></i>
                                <span>메시지</span>
                            </a>

                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item">
                                <i class="ri-lifebuoy-line font-16 me-1"></i>
                                <span>지원</span>
                            </a>

                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item">
                                <i class="ri-lock-line font-16 me-1"></i>
                                <span>Lock Screen</span>
                            </a>

                            <!-- item-->
                            <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>auth/logout.php" class="dropdown-item">
                                <i class="ri-login-circle-line font-16 me-1"></i>
                                <span>로그아웃</span>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <!-- ========== Topbar End ========== -->