<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>사용자 관리 - 실험동물 자원 정보 관리 시스템</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { background-color: #253140; min-width: 256px; width: 256px; }
        .sidebar-link { 
            display: block; padding: 0.75rem 1.25rem; border-radius: 0.375rem;
            transition: background-color 0.2s; cursor: pointer; color: white; text-decoration: none;
        }
        .sidebar-link:hover { background-color: rgba(255, 255, 255, 0.1); color: white; }
        .sidebar-link.active { background-color: rgba(255, 255, 255, 0.2); color: white; font-weight: 500; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex flex-col h-screen">
        <!-- 메인 헤더 -->
        <header class="bg-white shadow-sm p-3 flex justify-between items-center flex-shrink-0" style="height: 106.8px;">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" title="메인으로">
                    <img src="image2.png" alt="LARRc 로고" class="h-12">
                </a>
                <h2 class="text-lg font-semibold text-gray-600 mb-0">실험동물 자원 정보 관리 시스템</h2>
            </div>
            <div class="flex items-center gap-3">
                <a href="?action=message_center" 
                   class="relative bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-envelope mr-2"></i>
                    메시지
                    <?php if ($controller->getUnreadMessageCount() > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                            <?= $controller->getUnreadMessageCount() ?>
                        </span>
                    <?php endif; ?>
                </a>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user text-gray-500"></i>
                    <span class="text-sm text-gray-700">사용자</span>
                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">
                        관리자
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-sign-out-alt mr-2"></i>로그아웃
                    </button>
                </form>
            </div>
        </header>

        <!-- 사이드바 및 콘텐츠 영역 컨테이너 -->
        <div class="flex flex-grow overflow-hidden" style="min-height: 0;">
            <!-- 사이드바 -->
            <aside class="sidebar text-white flex flex-col p-3" style="background-color: #253140; min-width: 256px; width: 256px;">
                <nav id="sidebar-nav" class="flex-grow flex flex-col gap-2">
                    <!-- 기본 메뉴 -->
                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <i class="fas fa-tachometer-alt mr-2"></i>대시보드
                    </a>
                    <a href="{{ route('user-management') }}" class="sidebar-link active">
                        <i class="fas fa-users mr-2"></i>사용자 관리
                    </a>
                    <a href="{{ route('building-management') }}" class="sidebar-link">
                        <i class="fas fa-building mr-2"></i>건물 관리
                    </a>
                    <a href="{{ route('room-management') }}" class="sidebar-link">
                        <i class="fas fa-home mr-2"></i>룸 관리
                    </a>
                    <a href="{{ route('statistics-reports') }}" class="sidebar-link">
                        <i class="fas fa-chart-bar mr-2"></i>통계 및 리포트
                    </a>
                </nav>
                <div id="user-profile" class="p-3 border-t border-gray-600">
                    <p class="font-semibold text-lg">사용자</p>
                    <p class="text-sm text-gray-300">사용자</p>
                </div>
            </aside>

            <!-- 메인 콘텐츠 -->
            <main class="flex-grow overflow-auto">
            <div class="p-4">
                <!-- 사용자 관리 페이지 -->
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">
                        <i class="fas fa-users text-blue-500 mr-2"></i>사용자 관리
                    </h3>
                    <button id="add-user-btn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-plus mr-2"></i>사용자 추가
                    </button>
                </div>

                <!-- 검색 및 필터 -->
                <div class="bg-white shadow rounded-lg mb-6">
                    <div class="px-6 py-4">
                        <div class="flex flex-wrap gap-4 items-end">
                            <div class="flex-1 min-w-64">
                                <label class="block text-sm font-medium text-gray-700 mb-2">검색</label>
                                <input type="text" id="user-search" placeholder="이름, 이메일로 검색..." 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-2">역할 필터</label>
                                <select id="role-filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">모든 역할</option>
                                    <option value="admin">관리자</option>
                                    <option value="cage_manager">케이지배분관리자</option>
                                    <option value="user">일반사용자</option>
                                    <option value="ethics_manager">윤리관리자</option>
                                </select>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-2">상태 필터</label>
                                <select id="status-filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">모든 상태</option>
                                    <option value="active">활성</option>
                                    <option value="inactive">비활성</option>
                                    <option value="pending">대기중</option>
                                </select>
                            </div>
                            <button id="search-btn" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm">
                                <i class="fas fa-search mr-2"></i>검색
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 사용자 목록 -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h4 class="text-lg font-medium text-gray-900">사용자 목록</h4>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <input type="checkbox" id="select-all" class="h-4 w-4 text-blue-600 rounded">
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">이름</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">역할</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">이메일</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">전화번호</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">마지막 로그인</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">작업</th>
                                </tr>
                            </thead>
                            <tbody id="user-table-body" class="bg-white divide-y divide-gray-200">
                                <!-- 사용자 목록은 JavaScript로 동적 생성 -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- 일괄 작업 버튼 -->
                    <div id="bulk-actions" class="px-6 py-4 bg-gray-50 border-t border-gray-200 hidden">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">
                                <span id="selected-count">0</span>개 항목 선택됨
                            </span>
                            <div class="flex space-x-2">
                                <button id="bulk-delete" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                    일괄 삭제
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 페이징 -->
                    <div class="px-6 py-4 bg-white border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-sm text-gray-700">
                                <span>페이지당 표시할 항목 수:</span>
                                <select id="items-per-page" class="ml-2 px-2 py-1 border border-gray-300 rounded text-sm">
                                    <option value="5">5개</option>
                                    <option value="10" selected>10개</option>
                                    <option value="20">20개</option>
                                    <option value="50">50개</option>
                                </select>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button id="prev-page" class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                    이전
                                </button>
                                <div id="page-numbers" class="flex space-x-1">
                                    <!-- 페이지 번호는 JavaScript로 동적 생성 -->
                                </div>
                                <button id="next-page" class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                    다음
                                </button>
                            </div>
                            <div class="text-sm text-gray-700">
                                <span id="page-info">1-10 / 8개 항목</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </main>
        </div>
    </div>

    <!-- 사용자 추가/수정 모달 -->
    <div id="user-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900" id="modal-title">사용자 추가</h3>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form id="user-form">
                    <input type="hidden" id="user-id" name="id">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">이름 *</label>
                        <input type="text" id="user-name" name="name" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">이메일 *</label>
                        <input type="email" id="user-email" name="email" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">전화번호</label>
                        <input type="tel" id="user-phone" name="phone"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">역할 *</label>
                        <select id="user-role" name="role" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">역할을 선택하세요</option>
                            <option value="admin">관리자</option>
                            <option value="cage_manager">케이지배분관리자</option>
                            <option value="user">일반사용자</option>
                            <option value="ethics_manager">윤리관리자</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">상태</label>
                        <select id="user-status" name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="active">활성</option>
                            <option value="inactive">비활성</option>
                            <option value="pending">대기중</option>
                        </select>
                    </div>
                    
                    <div id="password-section" class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">비밀번호 *</label>
                        <input type="password" id="user-password" name="password"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">최소 8자 이상, 영문, 숫자, 특수문자 포함</p>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" id="cancel-user" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md text-sm">
                            취소
                        </button>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm">
                            저장
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script>
        // 사용자 관리 JavaScript 코드
        document.addEventListener('DOMContentLoaded', function() {
            initUserManagement();
        });

        function initUserManagement() {
            loadUserList();
            initEventListeners();
            // 사용자 관리 기능 초기화 (기존 코드와 동일)
            // ... (기존 JavaScript 코드 유지)
        }

        function initEventListeners() {
            // 사용자 추가 버튼
            document.getElementById('add-user-btn').addEventListener('click', function() {
                openUserModal();
            });

            // 사용자 추가/수정 모달 폼 제출
            document.getElementById('user-form').addEventListener('submit', function(e) {
                e.preventDefault();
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
                    // 선택된 사용자들 삭제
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
            const modal = document.getElementById('user-modal');
            const form = document.getElementById('user-form');
            const modalTitle = document.getElementById('modal-title');
            
            if (userId) {
                // 수정 모드
                modalTitle.textContent = '사용자 수정';
                const user = users.find(u => u.id === userId);
                if (user) {
                    document.getElementById('user-name').value = user.name;
                    document.getElementById('user-email').value = user.email;
                    document.getElementById('user-phone').value = user.phone;
                    document.getElementById('user-role').value = user.role;
                    document.getElementById('user-status').value = user.status;
                }
            } else {
                // 추가 모드
                modalTitle.textContent = '사용자 추가';
                form.reset();
            }
            
            modal.classList.remove('hidden');
        }

        function closeUserModal() {
            document.getElementById('user-modal').classList.add('hidden');
            document.getElementById('user-form').reset();
        }

        function saveUser() {
            const formData = new FormData(document.getElementById('user-form'));
            const userData = {
                name: formData.get('name'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                role: formData.get('role'),
                status: formData.get('status')
            };

            // 새 사용자 ID 생성
            const newId = Math.max(...users.map(u => u.id)) + 1;
            userData.id = newId;

            // 사용자 추가
            users.push(userData);
            
            // 목록 새로고침
            loadUserList();
            
            // 모달 닫기
            closeUserModal();
            
            alert('사용자가 성공적으로 추가되었습니다.');
        }

        function filterUsers() {
            const searchTerm = document.getElementById('user-search').value.toLowerCase();
            const roleFilter = document.getElementById('role-filter').value;
            const statusFilter = document.getElementById('status-filter').value;

            filteredUsers = users.filter(user => {
                const matchesSearch = user.name.toLowerCase().includes(searchTerm) || 
                                    user.email.toLowerCase().includes(searchTerm);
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
            
            userTableBody.innerHTML = userList.map(user => {
                const roleColor = user.role === 'admin' ? 'bg-red-100 text-red-800' : 
                                 user.role === 'cage_manager' ? 'bg-blue-100 text-blue-800' : 
                                 user.role === 'user' ? 'bg-green-100 text-green-800' : 
                                 user.role === 'ethics_manager' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800';
                
                const roleText = user.role === 'admin' ? '관리자' : 
                                user.role === 'cage_manager' ? '케이지배분관리자' : 
                                user.role === 'user' ? '일반사용자' : 
                                user.role === 'ethics_manager' ? '윤리관리자' : '사용자';
                
                const isChecked = selectedUsers.has(user.id) ? 'checked' : '';
                
                return `
                    <tr class="user-row" data-role="${user.role}" data-status="${user.status}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" class="user-checkbox h-4 w-4 text-blue-600 rounded" value="${user.id}" ${isChecked}>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            ${user.name}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${roleColor}">
                                ${roleText}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${user.email}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${user.phone}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                활성
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${new Date().toLocaleString('ko-KR', { year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit' })}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <button class="edit-user-btn text-blue-600 hover:text-blue-900" data-user-id="${user.id}" onclick="openUserModal(${user.id})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="delete-user-btn text-red-600 hover:text-red-900" data-user-id="${user.id}" onclick="deleteUser(${user.id})">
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
                const index = users.findIndex(u => u.id === userId);
                if (index > -1) {
                    users.splice(index, 1);
                    loadUserList();
                    alert('사용자가 삭제되었습니다.');
                }
            }
        }

        function resetPassword(userId) {
            if (confirm('이 사용자의 비밀번호를 초기화하시겠습니까?')) {
                alert('비밀번호가 초기화되었습니다. (새 비밀번호: 123456)');
            }
        }


        // 전역 사용자 데이터
        let users = [
            { id: 1, name: '사용자1', role: 'admin', email: 'admin@example.com', phone: '010-0001-0001', status: 'active' },
            { id: 2, name: '사용자2', role: 'cage_manager', email: 'cage@example.com', phone: '010-0002-0002', status: 'active' },
            { id: 3, name: '사용자3', role: 'user', email: 'user@example.com', phone: '010-0003-0003', status: 'active' },
            { id: 4, name: '사용자4', role: 'ethics_manager', email: 'ethics@example.com', phone: '010-0004-0004', status: 'active' },
            { id: 5, name: '사용자5', role: 'admin', email: 'admin2@example.com', phone: '010-0005-0005', status: 'active' },
            { id: 6, name: '사용자6', role: 'cage_manager', email: 'cage2@example.com', phone: '010-0006-0006', status: 'active' },
            { id: 7, name: '사용자7', role: 'user', email: 'user2@example.com', phone: '010-0007-0007', status: 'active' },
            { id: 8, name: '사용자8', role: 'ethics_manager', email: 'ethics2@example.com', phone: '010-0008-0008', status: 'active' },
            { id: 9, name: '사용자9', role: 'admin', email: 'admin3@example.com', phone: '010-0009-0009', status: 'active' },
            { id: 10, name: '사용자10', role: 'user', email: 'user3@example.com', phone: '010-0010-0010', status: 'active' },
            { id: 11, name: '사용자11', role: 'cage_manager', email: 'cage3@example.com', phone: '010-0011-0011', status: 'active' },
            { id: 12, name: '사용자12', role: 'ethics_manager', email: 'ethics3@example.com', phone: '010-0012-0012', status: 'active' }
        ];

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
                pageBtn.className = `px-3 py-1 text-sm border rounded ${
                    i === currentPage 
                        ? 'bg-blue-500 text-white border-blue-500' 
                        : 'border-gray-300 hover:bg-gray-50'
                }`;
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
                bulkActions.classList.remove('hidden');
                selectedCount.textContent = selectedUsers.size;
            } else {
                bulkActions.classList.add('hidden');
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
