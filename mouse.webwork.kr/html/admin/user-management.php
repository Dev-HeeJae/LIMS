<?php
/**
 * 사용자 관리 페이지
 */

// 전역 초기화(세션 시작 포함)
require_once dirname(__DIR__) . '/config/init_global.inc.php';

// 공통 함수 포함
require_once dirname(__DIR__) . '/config/functions.php';

// 로그인 확인
requireLogin('../auth/login.php');

// 관리자 권한 확인
if (!isAdmin()) {
    header('Location: ' . getDashboardUrl());
    exit;
}

// 데이터베이스에서 사용자 데이터 가져오기
$formattedUsers = [];

try {
    // MeekroDB 설정 파일 포함
    require_once dirname(__DIR__) . '/config/database_meekro.php';
    
    // MeekroDB 초기화
    if (!initDB()) {
        throw new Exception('데이터베이스 연결에 실패했습니다.');
    }
    
    // MeekroDB 클래스가 사용 가능한지 확인
    if (!class_exists('DB')) {
        throw new Exception('DB 클래스를 찾을 수 없습니다.');
    }
    
    // 먼저 테이블 존재 여부 확인
    $tableExists = DB::queryFirstField("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'MOUSE_USERS'");
    if (!$tableExists) {
        throw new Exception('MOUSE_USERS 테이블이 존재하지 않습니다.');
    }
    
    // MOUSE_USERS 테이블에서 사용자 데이터 조회
    $users = DB::queryAllRows("
        SELECT 
            mu.MU_UID,
            mu.MU_ID,
            mu.MU_NAME,
            mu.MU_EMAIl,
            mu.MU_MP,
            mu.MU_TEL,
            mu.MU_STTS,
            mu.MU_REG_DT,
            mu.MU_EDT_DT,
            mu.MU_LAST_LOGIN,
            mu.MU_ADMIN,
            mu.MU_CAGE,
            mu.MU_ETHICS,
            mu.MU_GENERAL,
            COALESCE(ml.ML_TITLE, '미지정') as ROLE_NAME
        FROM MOUSE_USERS mu
        LEFT JOIN MOUSE_LEVEL_CATE ml ON mu.ML_UID = ml.ML_UID
        ORDER BY mu.MU_REG_DT DESC
    ");
    
    // 데이터 포맷팅
    foreach ($users as $user) {
        // 역할 결정 (권한에 따라)
        $role = '일반사용자';
        if ($user['MU_ADMIN'] == 1) {
            $role = 'ADMIN';
        } elseif ($user['MU_CAGE'] == 1) {
            $role = '케이지관리자';
        } elseif ($user['MU_ETHICS'] == 1) {
            $role = '윤리관리자';
        } elseif ($user['MU_GENERAL'] == 1) {
            $role = '일반사용자';
        }
        
        $formattedUsers[] = [
            'id' => $user['MU_UID'],
            'login_id' => $user['MU_ID'] ?: '',
            'name' => $user['MU_NAME'] ?: '미등록',
            'role' => $user['MU_ADMIN'] == 1 ? 'ADMIN' : $role,
            'email' => $user['MU_EMAIl'] ?: '미등록',
            'phone' => $user['MU_MP'] ?: ($user['MU_TEL'] ?: '미등록'),
            'status' => ($user['MU_STTS'] == 1) ? 'active' : 'inactive',
            'master' => $user['MU_NAME'] ?: '미지정', // 연구책임자로 이름 사용
            'sub' => '미지정', // 실험책임자
            'charge' => '미지정', // 실험진행자
            'reg_date' => $user['MU_REG_DT'] ?: '미등록',
            'end_date' => $user['MU_EDT_DT'] ?: '미등록',
            'last_update' => ($user['MU_LAST_LOGIN'] && $user['MU_LAST_LOGIN'] !== 'NULL' && $user['MU_LAST_LOGIN'] !== '') ? $user['MU_LAST_LOGIN'] : ($user['MU_REG_DT'] ?: null)
        ];
    }
    
} catch (Exception $e) {
    $formattedUsers = [];
    error_log("사용자 데이터 로드 오류: " . $e->getMessage());
    
    // 디버깅을 위해 오류 메시지 출력 (개발 환경에서만)
    if (isset($_GET['debug'])) {
        echo "<div class='alert alert-danger'>";
        echo "<h5>사용자 데이터 로드 오류</h5>";
        echo "<p><strong>오류 메시지:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p><strong>파일:</strong> " . htmlspecialchars($e->getFile()) . "</p>";
        echo "<p><strong>라인:</strong> " . $e->getLine() . "</p>";
        echo "</div>";
    }
    
    // 사용자에게 친화적인 메시지 표시
    $error_message = "사용자 데이터를 불러오는 중 오류가 발생했습니다. 관리자에게 문의하세요.";
}


include_once(dirname(__DIR__) . '/partials/inc/html.php'); 
?>

<head>
    <?php include_once(dirname(__DIR__) . '/partials/inc/title-meta.php'); ?>
    <?php include_once(dirname(__DIR__) . '/partials/inc/head-css.php'); ?>
</head>

<body>
    <?php include_once(dirname(__DIR__) . '/partials/inc/preloader.php'); ?>
    
    <!-- Begin page -->
    <div class="wrapper">
        <?php include_once(dirname(__DIR__) . '/partials/inc/menu.php'); ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    <?php 
                        $page_tit_data = array("subtitle"=>"관리자", "title"=>"사용자 관리");
                        include_once(dirname(__DIR__) . '/partials/inc/page-title.php'); 
                    ?>
                    
                    
                    <!-- 사용자 관리 내용 -->
                    <div class="row">
                        <div class="col-12">
                            <!-- 페이지 헤더 -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title mb-0">
                                    <i class="fas fa-users text-primary me-2"></i>사용자 관리
                                </h4>
                                <button id="add-user-btn" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>사용자 추가
                                </button>
                            </div>

                            <!-- 검색 및 필터 -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">검색</label>
                            <input type="text" id="user-search" class="form-control" placeholder="이름, 이메일로 검색...">
                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">역할 필터</label>
                                            <select id="role-filter" class="form-select">
                                                <option value="">모든 역할</option>
                                                <option value="ADMIN">관리자</option>
                                                <option value="케이지관리자">케이지관리자</option>
                                                <option value="윤리관리자">윤리관리자</option>
                                                <option value="일반사용자">일반사용자</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">상태 필터</label>
                                            <select id="status-filter" class="form-select">
                                                <option value="">모든 상태</option>
                                                <option value="active">활성</option>
                                                <option value="inactive">비활성</option>
                                                <option value="pending">대기중</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">&nbsp;</label>
                                            <button id="search-btn" class="btn btn-secondary w-100">
                                                <i class="fas fa-search me-2"></i>검색
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 사용자 목록 -->
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-centered table-nowrap mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>
                                                        <input type="checkbox" id="select-all" class="form-check-input">
                                                    </th>
                                                    <th>이름</th>
                                                    <th>역할</th>
                                                    <th>이메일</th>
                                                    <th>전화번호</th>
                                                    <th>상태</th>
                                                    <th>마지막 로그인</th>
                                                    <th class="text-center">작업</th>
                                                </tr>
                                            </thead>
                                            <tbody id="user-table-body">
                                                <?php if (isset($error_message)): ?>
                                                <tr>
                                                    <td colspan="8" class="text-center text-danger py-4">
                                                        <i class="fas fa-exclamation-triangle fa-2x text-danger mb-2"></i><br>
                                                        <?= htmlspecialchars($error_message) ?><br>
                                                        <small class="text-muted">URL에 ?debug=1을 추가하여 자세한 오류 정보를 확인할 수 있습니다.</small>
                                                    </td>
                                                </tr>
                                                <?php elseif (empty($formattedUsers)): ?>
                                                <tr>
                                                    <td colspan="8" class="text-center text-muted py-4">
                                                        <i class="fas fa-users fa-2x text-muted mb-2"></i><br>
                                                        등록된 사용자가 없습니다.
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- 일괄 작업 -->
                                    <div id="bulk-actions" class="d-flex justify-content-between align-items-center mt-3 p-3 bg-light rounded d-none">
                                        <span class="text-muted">
                                            <span id="selected-count">0</span>개 항목 선택됨
                                        </span>
                                        <div>
                                            <button id="bulk-delete" class="btn btn-danger btn-sm">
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
                                            <span id="page-info">1-10 / 8개 항목</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- container -->
            </div> <!-- content -->
            <?php include_once(dirname(__DIR__) . '/partials/inc/footer.php'); ?>
        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->

    <!-- 사용자 추가/수정 모달 -->
    <div id="user-modal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">사용자 추가</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="user-form">
                        <input type="hidden" id="user-id" name="id">

                        <div class="mb-3">
                            <label class="form-label">아이디 *</label>
                            <input type="text" id="user-login-id" name="login_id" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">이름 *</label>
                            <input type="text" id="user-name" name="name" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">이메일 *</label>
                            <input type="email" id="user-email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">전화번호</label>
                            <input type="tel" id="user-phone" name="phone" class="form-control">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">역할 *</label>
                            <select id="user-role" name="role" class="form-select" required>
                                <option value="">역할을 선택하세요</option>
                                <option value="ADMIN">관리자</option>
                                <option value="케이지관리자">케이지관리자</option>
                                <option value="윤리관리자">윤리관리자</option>
                                <option value="일반사용자">일반사용자</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">상태</label>
                            <select id="user-status" name="status" class="form-select">
                                <option value="active">활성</option>
                                <option value="inactive">비활성</option>
                                <option value="pending">대기중</option>
                            </select>
                        </div>
                        
                        <div id="password-section" class="mb-3">
                            <label class="form-label">비밀번호 *</label>
                            <input type="password" id="user-password" name="password" class="form-control">
                            <div class="form-text">최소 8자 이상, 영문, 숫자, 특수문자 포함</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                    <button type="button" id="save-user" class="btn btn-primary">저장</button>
                </div>
            </div>
        </div>
    </div>

    <?php 
        include_once(dirname(__DIR__) . '/partials/inc/right-sidebar.php'); 
        include_once(dirname(__DIR__) . '/partials/inc/footer-scripts.php'); 
    ?>

    <script>
        // 사용자 관리 JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            initUserManagement();
        });

        function initUserManagement() {
            loadUserList();
            initEventListeners();
        }

        function initEventListeners() {
            // 사용자 추가 버튼
            document.getElementById('add-user-btn').addEventListener('click', function() {
                openUserModal();
            });

            // 사용자 저장 버튼
            document.getElementById('save-user').addEventListener('click', function() {
                saveUser();
            });

            // 검색 기능
            document.getElementById('user-search').addEventListener('input', function() {
                filterUsers();
            });

            // 역할 필터
            document.getElementById('role-filter').addEventListener('change', function() {
                filterUsers();
            });

            // 상태 필터
            document.getElementById('status-filter').addEventListener('change', function() {
                filterUsers();
            });

            // 페이지당 항목 수 변경
            document.getElementById('items-per-page').addEventListener('change', function() {
                itemsPerPage = parseInt(this.value);
                currentPage = 1;
                renderPagination();
                renderUserTable(getCurrentPageUsers());
            });

            // 이전 페이지
            document.getElementById('prev-page').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    renderPagination();
                    renderUserTable(getCurrentPageUsers());
                }
            });

            // 다음 페이지
            document.getElementById('next-page').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    renderPagination();
                    renderUserTable(getCurrentPageUsers());
                }
            });

            // 일괄 삭제
            document.getElementById('bulk-delete').addEventListener('click', function() {
                if (selectedUsers.size === 0) {
                    alert('삭제할 사용자를 선택해주세요.');
                    return;
                }
                
                if (confirm(`선택된 ${selectedUsers.size}명의 사용자를 삭제하시겠습니까?`)) {
                    selectedUsers.forEach(userId => {
                        const index = users.findIndex(u => u.id === userId);
                        if (index > -1) {
                            users.splice(index, 1);
                        }
                    });
                    
                    selectedUsers.clear();
                    filterUsers();
                    updateBulkActions();
                    alert('선택된 사용자들이 삭제되었습니다.');
                }
            });

            // 전체 선택 체크박스
            document.getElementById('select-all').addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('.user-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                    if (this.checked) {
                        selectedUsers.add(parseInt(checkbox.value));
                    } else {
                        selectedUsers.delete(parseInt(checkbox.value));
                    }
                });
                updateBulkActions();
            });
        }

        function openUserModal(userId = null) {
            const modal = new bootstrap.Modal(document.getElementById('user-modal'));
            const modalTitle = document.getElementById('modal-title');
            
            if (userId) {
                // 수정 모드
                modalTitle.textContent = '사용자 수정';
                const uid = Number(userId);
                const user = users.find(u => Number(u.id) === uid) || users.find(u => String(u.id) === String(userId));
                if (user) {
                    document.getElementById('user-login-id').value = safeVal(user.login_id);
                    document.getElementById('user-name').value = safeVal(user.name);
                    document.getElementById('user-email').value = safeVal(user.email);
                    document.getElementById('user-phone').value = safeVal(user.phone);
                    if (user.role) document.getElementById('user-role').value = user.role;
                    if (user.status) document.getElementById('user-status').value = user.status;
                    document.getElementById('user-id').value = user.id;
                    // 비밀번호는 보안상 기존값을 표시하지 않음. 입력 시에만 변경 적용
                    document.getElementById('user-password').value = '';
                    document.getElementById('password-section').style.display = 'block';
                }
            } else {
                // 추가 모드
                modalTitle.textContent = '사용자 추가';
                document.getElementById('user-form').reset();
                document.getElementById('user-id').value = '';
                document.getElementById('password-section').style.display = 'block';
            }
            
            modal.show();
        }

        function saveUser() {
            const formData = new FormData(document.getElementById('user-form'));
            const userData = {
                login_id: formData.get('login_id'),
                name: formData.get('name'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                role: formData.get('role'),
                status: formData.get('status'),
                password: formData.get('password')
            };

            const userId = document.getElementById('user-id').value;
            
            
            if (userId) {
                // AJAX로 사용자 수정
                userData.id = parseInt(userId);
                fetch('ajax/update-user.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(userData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('사용자 정보가 성공적으로 수정되었습니다.');
                        // 목록 새로고침
                        location.reload();
                    } else {
                        alert('오류: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('서버 오류가 발생했습니다.');
                });
            } else {
                // AJAX로 사용자 추가
                fetch('ajax/add-user.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(userData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('사용자가 추가되었습니다.');
                        location.reload();
                    } else {
                        alert(data.message || '추가에 실패했습니다.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('서버 오류가 발생했습니다.');
                });
            }
        }

        function filterUsers() {
            const searchTerm = document.getElementById('user-search').value.toLowerCase();
            const roleFilter = document.getElementById('role-filter').value;
            const statusFilter = document.getElementById('status-filter').value;

            filteredUsers = users.filter(user => {
                const matchesSearch = user.name.toLowerCase().includes(searchTerm) || 
                                    user.email.toLowerCase().includes(searchTerm) ||
                                    user.phone.toLowerCase().includes(searchTerm);
                const matchesRole = !roleFilter || user.role === roleFilter;
                const matchesStatus = !statusFilter || user.status === statusFilter;
                
                return matchesSearch && matchesRole && matchesStatus;
            });

            currentPage = 1;
            selectedUsers.clear();
            renderPagination();
            renderUserTable(getCurrentPageUsers());
            updateBulkActions();
        }

        function renderUserTable(userList) {
            const userTableBody = document.getElementById('user-table-body');
            
            if (userList.length === 0) {
                userTableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-users fa-2x text-muted mb-2"></i><br>
                            등록된 사용자가 없습니다.
                        </td>
                    </tr>
                `;
                return;
            }
            
            userTableBody.innerHTML = userList.map(user => {
                const roleColor = user.role === 'ADMIN' ? 'bg-danger' : 
                                 user.role === '케이지관리자' ? 'bg-primary' : 
                                 user.role === '윤리관리자' ? 'bg-warning' : 
                                 user.role === '일반사용자' ? 'bg-success' : 'bg-secondary';
                
                const roleText = user.role === 'ADMIN' ? '관리자' : 
                                user.role === '케이지관리자' ? '케이지관리자' : 
                                user.role === '윤리관리자' ? '윤리관리자' : 
                                user.role === '일반사용자' ? '일반사용자' : '사용자';
                
                const isChecked = selectedUsers.has(user.id) ? 'checked' : '';
                
                return `
                    <tr class="user-row" data-role="${user.role}" data-status="${user.status}">
                        <td>
                            <input type="checkbox" class="user-checkbox form-check-input" value="${user.id}" ${isChecked}>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div>
                                    <h6 class="mb-0">${user.name}</h6>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge ${roleColor} px-2 py-1">${roleText}</span>
                        </td>
                        <td>${user.email}</td>
                        <td>${user.phone}</td>
                        <td>
                            <span class="badge ${user.status === 'active' ? 'bg-success' : 'bg-danger'} px-2 py-1">
                                ${user.status === 'active' ? '활성' : '비활성'}
                            </span>
                        </td>
                        <td>
                            <span class="text-muted">
                                ${user.last_update ? 
                                    formatLastLogin(user.last_update) : '로그인 기록 없음'}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-primary" onclick="openUserModal(${user.id})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteUser(${user.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');

            // 체크박스 이벤트 리스너 추가
            document.querySelectorAll('.user-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const userId = parseInt(this.value);
                    if (this.checked) {
                        selectedUsers.add(userId);
                    } else {
                        selectedUsers.delete(userId);
                    }
                    updateBulkActions();
                    updateSelectAllCheckbox();
                });
            });
        }

        function deleteUser(userId) {
            if (confirm('정말로 이 사용자를 삭제하시겠습니까?')) {
                // AJAX로 사용자 삭제
                fetch('ajax/delete-user.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: userId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('사용자가 성공적으로 삭제되었습니다.');
                        // 목록 새로고침
                        location.reload();
                    } else {
                        alert('오류: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('서버 오류가 발생했습니다.');
                });
            }
        }

        // 전역 사용자 데이터 (DB에서 로드)
        let users = <?php echo json_encode($formattedUsers ?: []); ?>;
        
        // 폼 채움용 안전 값 반환
        function safeVal(v) { return (!v || v === '미등록') ? '' : v; }
        
        // 마지막 로그인 시간 포맷팅 함수
        function formatLastLogin(lastLogin) {
            // NULL, 빈 값, 또는 유효하지 않은 값 처리
            if (!lastLogin || lastLogin === 'NULL' || lastLogin === 'null' || lastLogin === '') {
                return '로그인 기록 없음';
            }
            
            // YYYYMMDDHHMMSS 형식인 경우
            if (lastLogin.length === 14 && /^\d{14}$/.test(lastLogin)) {
                const year = lastLogin.substring(0, 4);
                const month = lastLogin.substring(4, 6);
                const day = lastLogin.substring(6, 8);
                const hour = lastLogin.substring(8, 10);
                const minute = lastLogin.substring(10, 12);
                const second = lastLogin.substring(12, 14);
                
                return `${year}-${month}-${day} ${hour}:${minute}:${second}`;
            }
            
            // 이미 날짜 형식인 경우
            try {
                const date = new Date(lastLogin);
                if (isNaN(date.getTime())) {
                    return '로그인 기록 없음';
                }
                return date.toLocaleString('ko-KR', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            } catch (e) {
                return '로그인 기록 없음';
            }
        }

        // 페이징 관련 전역 변수
        let currentPage = 1;
        let itemsPerPage = 10;
        let filteredUsers = [];
        let selectedUsers = new Set();

        function loadUserList() {
            filteredUsers = [...users];
            currentPage = 1;
            selectedUsers.clear();
            renderPagination();
            renderUserTable(getCurrentPageUsers());
            updateBulkActions();
        }

        function getCurrentPageUsers() {
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            return filteredUsers.slice(startIndex, endIndex);
        }

        function renderPagination() {
            const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
            const pageNumbers = document.getElementById('page-numbers');
            const prevBtn = document.getElementById('prev-page');
            const nextBtn = document.getElementById('next-page');
            const pageInfo = document.getElementById('page-info');

            // 이전/다음 버튼 상태 업데이트
            prevBtn.disabled = currentPage === 1;
            nextBtn.disabled = currentPage === totalPages;

            // 페이지 번호 생성
            pageNumbers.innerHTML = '';
            const maxVisiblePages = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

            if (endPage - startPage + 1 < maxVisiblePages) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }

            for (let i = startPage; i <= endPage; i++) {
                const pageBtn = document.createElement('button');
                pageBtn.className = `btn btn-sm me-1 ${i === currentPage ? 'btn-primary' : 'btn-outline-secondary'}`;
                pageBtn.textContent = i;
                pageBtn.addEventListener('click', () => {
                    currentPage = i;
                    renderPagination();
                    renderUserTable(getCurrentPageUsers());
                });
                pageNumbers.appendChild(pageBtn);
            }

            // 페이지 정보 업데이트
            const startItem = (currentPage - 1) * itemsPerPage + 1;
            const endItem = Math.min(currentPage * itemsPerPage, filteredUsers.length);
            pageInfo.textContent = `${startItem}-${endItem} / ${filteredUsers.length}개 항목`;
        }

        function updateBulkActions() {
            const bulkActions = document.getElementById('bulk-actions');
            const selectedCount = document.getElementById('selected-count');
            
            if (selectedUsers.size > 0) {
                bulkActions.classList.remove('d-none');
                selectedCount.textContent = selectedUsers.size;
            } else {
                bulkActions.classList.add('d-none');
            }
        }

        function updateSelectAllCheckbox() {
            const selectAllCheckbox = document.getElementById('select-all');
            const userCheckboxes = document.querySelectorAll('.user-checkbox');
            const checkedCount = document.querySelectorAll('.user-checkbox:checked').length;
            
            if (checkedCount === 0) {
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = false;
            } else if (checkedCount === userCheckboxes.length) {
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = true;
            } else {
                selectAllCheckbox.indeterminate = true;
            }
        }
    </script>
</body>
</html>
