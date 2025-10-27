<?php
/**
 * 메뉴 관리 (Admin)
 */

// 전역 초기화(세션 시작 포함)
require_once dirname(__DIR__) . '/config/init_global.inc.php';

// 공통 함수 포함
require_once dirname(__DIR__) . '/config/functions.php';
require_once dirname(__DIR__) . '/config/menu_functions.php';

// 로그인 확인
requireLogin('../auth/login.php');

// 관리자 권한 확인
if (!isAdmin()) {
    header('Location: ' . getDashboardUrl());
    exit;
}

// DB 준비
require_once dirname(__DIR__) . '/config/database_meekro.php';
initDB();

$message = '';
$error = '';

// 초기화 완료 메시지 처리
if (isset($_GET['setup']) && $_GET['setup'] === 'ok') {
    $message = '메뉴 테이블이 초기화되었습니다.';
}

// 데이터 조회 준비
$categories = [];
$setup_needed = false;
try {
    $categories = getMenuCategories();
    if (empty($categories)) {
        $setup_needed = true;
    }
} catch (Exception $e) {
    $setup_needed = true;
}

include_once(dirname(__DIR__) . '/partials/inc/html.php');
?>

<head>
    <?php include_once(dirname(__DIR__) . '/partials/inc/title-meta.php'); ?>
    <?php include_once(dirname(__DIR__) . '/partials/inc/head-css.php'); ?>
</head>

<body>
    <?php include_once(dirname(__DIR__) . '/partials/inc/preloader.php'); ?>
    <div class="wrapper">
        <?php include_once(dirname(__DIR__) . '/partials/inc/menu.php'); ?>

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <?php 
                        $page_tit_data = array("subtitle"=>"관리자", "title"=>"메뉴 관리");
                        include_once(dirname(__DIR__) . '/partials/inc/page-title.php'); 
                    ?>

                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title mb-0">
                                    <i class="fas fa-bars text-primary me-2"></i>메뉴 관리
                                </h4>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMenuModal">
                                    <i class="fas fa-plus me-2"></i>메뉴 추가
                                </button>
                            </div>

                            <?php if ($message): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <?= htmlspecialchars($message) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?= htmlspecialchars($error) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($setup_needed): ?>
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <h5 class="alert-heading">메뉴 테이블이 초기화되지 않았습니다</h5>
                                    <p>메뉴 관리 기능을 사용하려면 먼저 메뉴 테이블을 초기화해야 합니다.</p>
                                    <hr>
                                    <a href="../setup_menu_tables.php" class="btn btn-primary">
                                        <i class="fas fa-database me-2"></i>메뉴 테이블 초기화
                                    </a>
                                </div>
                            <?php else: ?>

                            <!-- 검색 및 필터 -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label">검색</label>
                                            <input type="text" id="menu-search" class="form-control" placeholder="메뉴명, URL로 검색...">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">카테고리</label>
                                            <select id="category-filter" class="form-select">
                                                <option value="">전체</option>
                                                <?php foreach ($categories as $category): ?>
                                                    <?php 
                                                        $catId = $category['CATEGORY_ID'] ?? $category['category_id'] ?? '';
                                                        $catName = $category['CATEGORY_NAME'] ?? $category['category_name'] ?? '';
                                                    ?>
                                                    <option value="<?= (int)$catId ?>"><?= htmlspecialchars($catName) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">공통 여부</label>
                                            <select id="common-filter" class="form-select">
                                                <option value="">전체</option>
                                                <option value="1">공통</option>
                                                <option value="0">비공통</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">&nbsp;</label>
                                            <button id="menu-search-btn" class="btn btn-secondary w-100">
                                                <i class="fas fa-search me-2"></i>검색
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 메뉴 목록 -->
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-centered table-nowrap mb-0" id="menu-table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 50px;">
                                                        <input type="checkbox" id="select-all" class="form-check-input">
                                                    </th>
                                                    <th style="width: 80px;">ID</th>
                                                    <th style="width: 120px;">카테고리</th>
                                                    <th style="width: 150px;">메뉴명</th>
                                                    <th style="width: 200px;">URL</th>
                                                    <th style="width: 80px;">정렬</th>
                                                    <th style="width: 80px;">공통</th>
                                                    <th style="width: 120px;" class="text-center">작업</th>
                                                </tr>
                                            </thead>
                                            <tbody id="menu-table-body">
                                                <tr>
                                                    <td colspan="8" class="text-center text-muted py-4">
                                                        <i class="fas fa-spinner fa-spin me-2"></i>로딩 중...
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- 일괄 작업 -->
                                    <div id="bulk-actions" class="d-flex justify-content-between align-items-center mt-3 p-3 bg-light rounded d-none">
                                        <span class="text-muted">
                                            <span id="selected-count">0</span>개 항목 선택됨
                                        </span>
                                        <div>
                                            <button id="bulk-delete" class="btn btn-danger btn-sm" disabled>
                                                <i class="fas fa-trash me-1"></i>일괄 삭제
                                            </button>
                                        </div>
                                    </div>

                                    <!-- 페이징 -->
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center">
                                            <span class="text-muted me-2">페이지당 표시할 항목 수:</span>
                                            <select id="items-per-page" class="form-select form-select-sm" style="width: auto;">
                                                <option value="5">5개</option>
                                                <option value="10" selected>10개</option>
                                                <option value="20">20개</option>
                                                <option value="50">50개</option>
                                            </select>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <button id="prev-page" class="btn btn-outline-secondary btn-sm me-2">
                                                <i class="fas fa-chevron-left"></i> 이전
                                            </button>
                                            <div id="page-numbers" class="d-flex">
                                                <!-- 페이지 번호는 JavaScript로 동적 생성 -->
                                            </div>
                                            <button id="next-page" class="btn btn-outline-secondary btn-sm ms-2">
                                                다음 <i class="fas fa-chevron-right"></i>
                                            </button>
                                        </div>
                                        <div class="text-muted">
                                            <span id="page-info">1-10 / 0개 항목</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include_once(dirname(__DIR__) . '/partials/inc/footer.php'); ?>
        </div>
    </div>

    <?php include_once(dirname(__DIR__) . '/partials/inc/right-sidebar.php'); ?>
    <?php include_once(dirname(__DIR__) . '/partials/inc/footer-scripts.php'); ?>

    <!-- 메뉴 추가 모달 -->
    <div class="modal fade" id="addMenuModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">메뉴 추가</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addMenuForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">메뉴 ID</label>
                            <input type="number" name="menu_id" class="form-control" placeholder="자동 생성 (비워두면 자동 할당)">
                            <div class="form-text">비워두면 자동으로 다음 ID가 할당됩니다.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">카테고리 <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">카테고리 선택</option>
                                <?php foreach ($categories as $category): ?>
                                    <?php 
                                        $catId = $category['CATEGORY_ID'] ?? $category['category_id'] ?? '';
                                        $catName = $category['CATEGORY_NAME'] ?? $category['category_name'] ?? '';
                                    ?>
                                    <option value="<?= htmlspecialchars((string)$catId, ENT_QUOTES) ?>"><?= htmlspecialchars((string)$catName, ENT_QUOTES) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">메뉴명 <span class="text-danger">*</span></label>
                            <input type="text" name="menu_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">URL <span class="text-danger">*</span></label>
                            <input type="text" name="menu_url" class="form-control" placeholder="예: admin/user-management.php" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">아이콘</label>
                            <input type="text" name="menu_icon" class="form-control" placeholder="예: uil-users-alt">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">정렬 순서</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_common" class="form-check-input" id="is_common">
                                <label class="form-check-label" for="is_common">공통 메뉴</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                        <button type="submit" class="btn btn-primary">추가</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 메뉴 수정 모달 -->
    <div class="modal fade" id="editMenuModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">메뉴 수정</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editMenuForm">
                    <div class="modal-body">
                        <input type="hidden" name="menu_id" id="edit_menu_id">
                        <div class="mb-3">
                            <label class="form-label">메뉴 ID</label>
                            <input type="number" id="edit_menu_id_display" class="form-control" readonly>
                            <div class="form-text">메뉴 ID는 수정할 수 없습니다.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">카테고리 <span class="text-danger">*</span></label>
                            <select name="category_id" id="edit_category_id" class="form-select" required>
                                <option value="">카테고리 선택</option>
                                <?php foreach ($categories as $category): ?>
                                    <?php 
                                        $catId = $category['CATEGORY_ID'] ?? $category['category_id'] ?? '';
                                        $catName = $category['CATEGORY_NAME'] ?? $category['category_name'] ?? '';
                                    ?>
                                    <option value="<?= htmlspecialchars((string)$catId, ENT_QUOTES) ?>"><?= htmlspecialchars((string)$catName, ENT_QUOTES) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">메뉴명 <span class="text-danger">*</span></label>
                            <input type="text" name="menu_name" id="edit_menu_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">URL <span class="text-danger">*</span></label>
                            <input type="text" name="menu_url" id="edit_menu_url" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">아이콘</label>
                            <input type="text" name="menu_icon" id="edit_menu_icon" class="form-control" placeholder="예: uil-users-alt">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">정렬 순서</label>
                            <input type="number" name="sort_order" id="edit_sort_order" class="form-control" value="0">
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_common" id="edit_is_common" class="form-check-input">
                                <label class="form-check-label" for="edit_is_common">공통 메뉴</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                        <button type="submit" class="btn btn-primary">수정</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 삭제 확인 모달 -->
    <div class="modal fade" id="deleteMenuModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">메뉴 삭제</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="deleteMenuForm">
                    <div class="modal-body">
                        <input type="hidden" name="menu_id" id="delete_menu_id">
                        <p>정말로 이 메뉴를 삭제하시겠습니까?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                        <button type="submit" class="btn btn-danger">삭제</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(btn) {
            const tr = btn.closest('tr');
            if (!tr) return;
            
            // 기본 필드 설정
            document.getElementById('edit_menu_id').value = tr.dataset.menuId;
            document.getElementById('edit_menu_id_display').value = tr.dataset.menuId;
            document.getElementById('edit_menu_name').value = tr.dataset.menuName || '';
            document.getElementById('edit_menu_url').value = tr.dataset.menuUrl || '';
            document.getElementById('edit_menu_icon').value = tr.dataset.menuIcon || '';
            document.getElementById('edit_sort_order').value = tr.dataset.sortOrder || 0;
            document.getElementById('edit_is_common').checked = (parseInt(tr.dataset.isCommon || '0', 10) === 1);
            
            // 카테고리 선택 설정
            const categorySelect = document.getElementById('edit_category_id');
            if (categorySelect) {
                categorySelect.value = tr.dataset.categoryId || '';
            }
            
            new bootstrap.Modal(document.getElementById('editMenuModal')).show();
        }

        function deleteMenu(menuId) {
            document.getElementById('delete_menu_id').value = menuId;
            new bootstrap.Modal(document.getElementById('deleteMenuModal')).show();
        }

        // 선택/페이징 상태
        let allMenus = [];
        let currentPage = 1;
        let itemsPerPage = 10;
        const selectedIds = new Set();

        function computePageInfo() {
            if (!Array.isArray(allMenus)) {
                const pageInfo = document.getElementById('page-info');
                if (pageInfo) pageInfo.textContent = '0-0 / 0개 항목';
                return;
            }
            const total = allMenus.length;
            const start = total === 0 ? 0 : (currentPage - 1) * itemsPerPage + 1;
            const end = Math.min(total, currentPage * itemsPerPage);
            const pageInfo = document.getElementById('page-info');
            if (pageInfo) pageInfo.textContent = `${start}-${end} / ${total}개 항목`;
        }

        function getPagedItems() {
            if (!Array.isArray(allMenus)) {
                return [];
            }
            const start = (currentPage - 1) * itemsPerPage;
            return allMenus.slice(start, start + itemsPerPage);
        }

        function updatePageNumbers() {
            if (!Array.isArray(allMenus)) {
                return;
            }
            const totalPages = Math.max(1, Math.ceil(allMenus.length / itemsPerPage));
            const wrap = document.getElementById('page-numbers');
            if (!wrap) return;
            wrap.innerHTML = '';
            for (let i=1;i<=totalPages;i++) {
                const btn = document.createElement('button');
                btn.className = 'btn btn-sm ' + (i===currentPage ? 'btn-primary' : 'btn-outline-secondary') + ' me-1';
                btn.textContent = i;
                btn.addEventListener('click', ()=>{ currentPage=i; renderPage(); });
                wrap.appendChild(btn);
            }
            const prevBtn = document.getElementById('prev-page');
            const nextBtn = document.getElementById('next-page');
            if (prevBtn) prevBtn.disabled = currentPage<=1;
            if (nextBtn) nextBtn.disabled = currentPage>=totalPages;
        }

        function renderRows(items) {
            const tbody = document.getElementById('menu-table-body');
            tbody.innerHTML = '';
            if (!items || items.length === 0) {
                const tr = document.createElement('tr');
                tr.innerHTML = '<td colspan="8" class="text-center text-muted py-4">등록된 메뉴가 없습니다.</td>';
                tbody.appendChild(tr);
                return;
            }
            items.forEach(row => {
                const tr = document.createElement('tr');
                const menuId = row.MENU_ID || row.menu_id || '';
                const categoryId = row.CATEGORY_ID || row.category_id || '';
                const categoryName = row.CATEGORY_NAME || row.category_name || '';
                const menuName = row.MENU_NAME || row.menu_name || '';
                const menuUrl = row.MENU_URL || row.menu_url || '';
                const menuIcon = row.MENU_ICON || row.menu_icon || '';
                const sortOrder = row.SORT_ORDER || row.sort_order || 0;
                const isCommon = row.IS_COMMON || row.is_common || 0;

                // tr 요소에 데이터 속성 설정
                tr.dataset.menuId = menuId;
                tr.dataset.categoryId = categoryId;
                tr.dataset.menuName = menuName;
                tr.dataset.menuUrl = menuUrl;
                tr.dataset.menuIcon = menuIcon;
                tr.dataset.sortOrder = sortOrder;
                tr.dataset.isCommon = isCommon;

                const checked = selectedIds.has(String(menuId)) ? 'checked' : '';
                tr.innerHTML = `
                    <td>
                        <input type="checkbox" class="row-check form-check-input" value="${menuId}" ${checked}>
                    </td>
                    <td>#${menuId}</td>
                    <td>${categoryName}</td>
                    <td><i class="${menuIcon} me-1"></i>${menuName}</td>
                    <td><code>${menuUrl}</code></td>
                    <td>${sortOrder}</td>
                    <td>${(parseInt(isCommon,10)===1)?'<span class="badge bg-success">예</span>':'<span class="badge bg-secondary">아니오</span>'}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary me-1" onclick="openEditModal(this)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteMenu(${menuId})"><i class="fas fa-trash"></i></button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
            tbody.querySelectorAll('.row-check').forEach(chk => {
                chk.addEventListener('change', (e) => {
                    const id = e.target.value;
                    if (e.target.checked) selectedIds.add(String(id));
                    else selectedIds.delete(String(id));
                    updateBulkBar();
                });
            });
        }

        function updateBulkBar() {
            const bulkBar = document.getElementById('bulk-actions');
            const count = document.getElementById('selected-count');
            if (!bulkBar || !count) return;
            count.textContent = String(selectedIds.size);
            bulkBar.classList.toggle('d-none', selectedIds.size===0);
        }

        function renderPage() {
            renderRows(getPagedItems());
            updatePageNumbers();
            computePageInfo();
            updateBulkBar();
        }

        function loadMenuList(params={}) {
            fetch('ajax/menu-list.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(params)
            })
            .then(r => r.json())
            .then(({success, data, message}) => {
                if (!success) throw new Error(message || '목록 조회 실패');
                if (data && data.setup_needed) {
                    const body = document.querySelector('.card-body');
                    if (body) {
                        body.innerHTML = `
                            <div class="alert alert-warning" role="alert">
                                메뉴 관리 테이블이 존재하지 않습니다. 아래 버튼을 눌러 초기화하세요.
                            </div>
                            <a href="../setup_menu_tables.php" class="btn btn-sm btn-primary">메뉴 테이블 초기화</a>
                        `;
                    }
                    return;
                }
                
                // 디버깅 정보 출력
                if (data.debug) {
                    console.log('Menu List Debug:', data.debug);
                }
                
                allMenus = data.items || [];
                console.log('Loaded menus:', allMenus.length, 'items');
                currentPage = 1;
                renderPage();
            })
            .catch(err => {
                console.error('Load error:', err);
                alert(err.message);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (!<?= $setup_needed ? 'true' : 'false' ?>) {
                loadMenuList();
            }
            const master = document.getElementById('select-all');
            if (master) {
                master.addEventListener('change', (e) => {
                    const tbody = document.getElementById('menu-table-body');
                    tbody.querySelectorAll('.row-check').forEach(chk => {
                        chk.checked = e.target.checked;
                        const id = chk.value;
                        if (e.target.checked) selectedIds.add(String(id));
                        else selectedIds.delete(String(id));
                    });
                    renderPage();
                });
            }
            const pageSizeSel = document.getElementById('items-per-page');
            if (pageSizeSel) {
                pageSizeSel.addEventListener('change', () => {
                    itemsPerPage = parseInt(pageSizeSel.value, 10) || 10;
                    currentPage = 1;
                    renderPage();
                });
            }
            const prevBtn = document.getElementById('prev-page');
            const nextBtn = document.getElementById('next-page');
            if (prevBtn) prevBtn.addEventListener('click', () => { if (currentPage > 1) { currentPage--; renderPage(); }});
            if (nextBtn) nextBtn.addEventListener('click', () => {
                const totalPages = Math.max(1, Math.ceil(allMenus.length / itemsPerPage));
                if (currentPage < totalPages) { currentPage++; renderPage(); }
            });
            const bulkBtn = document.getElementById('bulk-delete');
            if (bulkBtn) {
                bulkBtn.addEventListener('click', async () => {
                    if (selectedIds.size === 0) return;
                    if (!confirm(`선택한 ${selectedIds.size}개 메뉴를 삭제하시겠습니까?`)) return;
                    try {
                        for (const id of Array.from(selectedIds)) {
                            const r = await fetch('ajax/menu-delete.php', {
                                method: 'POST', headers: {'Content-Type': 'application/json'},
                                body: JSON.stringify({ menu_id: id })
                            });
                            const j = await r.json();
                            if (!j.success) throw new Error(j.message || '삭제 실패');
                        }
                        selectedIds.clear();
                        renderPage();
                    } catch (err) {
                        alert(err.message);
                    }
                });
            }
            // 검색 및 필터 이벤트 리스너
            const searchBtn = document.getElementById('menu-search-btn');
            const searchInput = document.getElementById('menu-search');
            const categoryFilter = document.getElementById('category-filter');
            const commonFilter = document.getElementById('common-filter');
            
            // 검색 실행 함수
            function performSearch() {
                const params = {
                    q: searchInput.value.trim(),
                    category_id: categoryFilter.value || undefined,
                    is_common: commonFilter.value !== '' ? parseInt(commonFilter.value, 10) : undefined
                };
                selectedIds.clear();
                loadMenuList(params);
            }
            
            // 검색 버튼 클릭
            if (searchBtn) {
                searchBtn.addEventListener('click', performSearch);
            }
            
            // 검색 입력 시 엔터키
            if (searchInput) {
                searchInput.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        performSearch();
                    }
                });
            }
            
            // 필터 변경 시 자동 검색
            if (categoryFilter) {
                categoryFilter.addEventListener('change', performSearch);
            }
            
            if (commonFilter) {
                commonFilter.addEventListener('change', performSearch);
            }
            
            // 메뉴 추가 폼 제출
            const addForm = document.getElementById('addMenuForm');
            if (addForm) {
                addForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const formData = new FormData(addForm);
                    const data = {
                        menu_id: formData.get('menu_id') || null,
                        category_id: formData.get('category_id'),
                        menu_name: formData.get('menu_name'),
                        menu_url: formData.get('menu_url'),
                        menu_icon: formData.get('menu_icon'),
                        sort_order: formData.get('sort_order'),
                        is_common: formData.get('is_common') ? 1 : 0
                    };
                    
                    try {
                        const response = await fetch('ajax/menu-add.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(data)
                        });
                        const result = await response.json();
                        
                        if (result.success) {
                            bootstrap.Modal.getInstance(document.getElementById('addMenuModal')).hide();
                            addForm.reset();
                            // ID 필드 초기화
                            document.querySelector('input[name="menu_id"]').value = '';
                            loadMenuList();
                        } else {
                            alert(result.message || '추가에 실패했습니다.');
                        }
                    } catch (error) {
                        alert('오류가 발생했습니다: ' + error.message);
                    }
                });
            }
            
            // 메뉴 수정 폼 제출
            const editForm = document.getElementById('editMenuForm');
            if (editForm) {
                editForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const formData = new FormData(editForm);
                    const data = {
                        menu_id: formData.get('menu_id'),
                        category_id: formData.get('category_id'),
                        menu_name: formData.get('menu_name'),
                        menu_url: formData.get('menu_url'),
                        menu_icon: formData.get('menu_icon'),
                        sort_order: formData.get('sort_order'),
                        is_common: formData.get('is_common') ? 1 : 0
                    };
                    
                    try {
                        const response = await fetch('ajax/menu-update.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(data)
                        });
                        const result = await response.json();
                        
                        if (result.success) {
                            bootstrap.Modal.getInstance(document.getElementById('editMenuModal')).hide();
                            loadMenuList();
                        } else {
                            alert(result.message || '수정에 실패했습니다.');
                        }
                    } catch (error) {
                        alert('오류가 발생했습니다: ' + error.message);
                    }
                });
            }
        });
    </script>
    <?php endif; // setup_needed 조건 닫기 ?>
</body>
</html>


