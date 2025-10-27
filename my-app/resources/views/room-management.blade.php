<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>룸 관리 - 실험동물 자원 정보 관리 시스템</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #d1d5db;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.2s;
        }
        .sidebar-link:hover {
            background-color: #374151;
            color: #ffffff;
        }
        .sidebar-link.active {
            background-color: #3b82f6;
            color: #ffffff;
        }
        .sidebar {
            background-color: #253140;
        }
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
                    <button type="submit" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-sign-out-alt text-lg"></i>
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
                    <a href="{{ route('user-management') }}" class="sidebar-link">
                        <i class="fas fa-users mr-2"></i>사용자 관리
                    </a>
                    <a href="{{ route('building-management') }}" class="sidebar-link">
                        <i class="fas fa-building mr-2"></i>건물 관리
                    </a>
                    <a href="{{ route('room-management') }}" class="sidebar-link active">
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
                <div class="p-6">
                    <!-- 페이지 헤더 -->
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">룸 관리</h1>
                            <p class="text-gray-600 mt-1">시설 내 룸 정보를 관리합니다</p>
                        </div>
                        <button id="add-room-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-plus mr-2"></i>룸 추가
                        </button>
                    </div>

                    <!-- 검색 및 필터 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                        <div class="flex flex-wrap gap-4">
                            <div class="flex-1 min-w-64">
                                <label class="block text-sm font-medium text-gray-700 mb-1">검색</label>
                                <div class="relative">
                                    <input type="text" id="search-input" placeholder="룸명 또는 코드로 검색..." 
                                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                </div>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">건물</label>
                                <select id="building-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">전체</option>
                                    <option value="A">동물실험동 A동</option>
                                    <option value="B">동물실험동 B동</option>
                                    <option value="C">사무동</option>
                                    <option value="D">창고동</option>
                                </select>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">상태</label>
                                <select id="status-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">전체</option>
                                    <option value="active">활성</option>
                                    <option value="inactive">비활성</option>
                                    <option value="maintenance">점검중</option>
                                </select>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">룸 유형</label>
                                <select id="type-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">전체</option>
                                    <option value="breeding">사육실</option>
                                    <option value="experiment">실험실</option>
                                    <option value="ivc">IVC</option>
                                    <option value="office">사무실</option>
                                    <option value="storage">창고</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button id="search-btn" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                                    <i class="fas fa-search mr-2"></i>검색
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 룸 목록 테이블 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">룸 목록</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <input type="checkbox" id="select-all-rooms" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">룸 코드</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">룸명</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">건물</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">층수</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">유형</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">사용 중</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">사용률</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">작업</th>
                                    </tr>
                                </thead>
                                <tbody id="room-list-body" class="bg-white divide-y divide-gray-200">
                                    <!-- 룸 목록은 JavaScript로 동적 생성 -->
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- 일괄 작업 버튼 -->
                        <div id="bulk-actions-rooms" class="px-6 py-4 bg-gray-50 border-t border-gray-200 hidden">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-700">
                                    <span id="selected-rooms-count">0</span>개 항목 선택됨
                                </span>
                                <div class="flex space-x-2">
                                    <button id="bulk-delete-rooms" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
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
                                    <select id="items-per-page-rooms" class="ml-2 px-2 py-1 border border-gray-300 rounded text-sm">
                                        <option value="5">5개</option>
                                        <option value="10" selected>10개</option>
                                        <option value="20">20개</option>
                                        <option value="50">50개</option>
                                    </select>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button id="prev-page-rooms" class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                        이전
                                    </button>
                                    <div id="page-numbers-rooms" class="flex space-x-1">
                                        <!-- 페이지 번호는 JavaScript로 동적 생성 -->
                                    </div>
                                    <button id="next-page-rooms" class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                        다음
                                    </button>
                                </div>
                                <div class="text-sm text-gray-700">
                                    <span id="page-info-rooms">1-10 / 8개 항목</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- 룸 추가/수정 모달 -->
    <div id="room-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 id="modal-title" class="text-lg font-medium text-gray-900">룸 추가</h3>
                </div>
                <form id="room-form" class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">룸 코드 *</label>
                            <input type="text" id="room-code" name="code" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">룸명 *</label>
                            <input type="text" id="room-name" name="name" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">건물 *</label>
                            <select id="room-building" name="building" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">선택하세요</option>
                                <option value="A">동물실험동 A동</option>
                                <option value="B">동물실험동 B동</option>
                                <option value="C">사무동</option>
                                <option value="D">창고동</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">해당 층 *</label>
                            <input type="number" id="room-floor" name="floor" required min="1" value="1"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">룸 유형 *</label>
                            <select id="room-type" name="type" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">선택하세요</option>
                                <option value="breeding">사육실</option>
                                <option value="experiment">실험실</option>
                                <option value="ivc">IVC</option>
                                <option value="office">사무실</option>
                                <option value="storage">창고</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">설명</label>
                            <textarea id="room-description" name="description" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">상태</label>
                            <select id="room-status" name="status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="active">활성</option>
                                <option value="inactive">비활성</option>
                                <option value="maintenance">점검중</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="cancel-btn" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                            취소
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            저장
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 샘플 룸 데이터
            const rooms = [
                {
                    id: 1,
                    code: 'A101',
                    name: 'A101 (C57BL/6J 사육실)',
                    building: 'A',
                    floor: 1,
                    teams: ['연구팀1', '사육팀'],
                    type: 'breeding',
                    rackCount: 4,
                    totalCages: 40,
                    usedCages: 10,
                    status: 'active',
                    description: 'C57BL/6J 마우스 사육실',
                    createdAt: '2024-01-15'
                },
                {
                    id: 2,
                    code: 'A102',
                    name: 'A102 (BALB/c 사육실)',
                    building: 'A',
                    floor: 1,
                    teams: ['연구팀2', '사육팀'],
                    type: 'breeding',
                    rackCount: 4,
                    totalCages: 40,
                    usedCages: 5,
                    status: 'active',
                    description: 'BALB/c 마우스 사육실',
                    createdAt: '2024-01-15'
                },
                {
                    id: 3,
                    code: 'A201',
                    name: 'A201 (실험실)',
                    building: 'A',
                    floor: 2,
                    teams: ['연구팀1', '연구팀2'],
                    type: 'experiment',
                    rackCount: 2,
                    totalCages: 20,
                    usedCages: 0,
                    status: 'active',
                    description: '일반 실험실',
                    createdAt: '2024-01-20'
                },
                {
                    id: 4,
                    code: '161',
                    name: '161 (C57BL/6J 사육실)',
                    building: 'A',
                    type: 'breeding',
                    rackCount: 2,
                    totalCages: 20,
                    usedCages: 20,
                    status: 'active',
                    description: 'C57BL/6J 마우스 사육실',
                    createdAt: '2024-01-10'
                },
                {
                    id: 5,
                    code: '162',
                    name: '162 (BALB/c 사육실)',
                    building: 'A',
                    type: 'breeding',
                    rackCount: 2,
                    totalCages: 20,
                    usedCages: 20,
                    status: 'active',
                    description: 'BALB/c 마우스 사육실',
                    createdAt: '2024-01-10'
                },
                {
                    id: 6,
                    code: '163',
                    name: '163 (ICR 사육실)',
                    building: 'A',
                    type: 'breeding',
                    rackCount: 2,
                    totalCages: 20,
                    usedCages: 20,
                    status: 'active',
                    description: 'ICR 마우스 사육실',
                    createdAt: '2024-01-10'
                },
                {
                    id: 7,
                    code: '172',
                    name: '172 (C57BL/6J 사육실-2)',
                    building: 'A',
                    type: 'breeding',
                    rackCount: 2,
                    totalCages: 20,
                    usedCages: 20,
                    status: 'active',
                    description: 'C57BL/6J 마우스 사육실-2',
                    createdAt: '2024-01-12'
                },
                {
                    id: 8,
                    code: '173',
                    name: '173 (BALB/c 사육실-2)',
                    building: 'A',
                    type: 'breeding',
                    rackCount: 2,
                    totalCages: 20,
                    usedCages: 20,
                    status: 'active',
                    description: 'BALB/c 마우스 사육실-2',
                    createdAt: '2024-01-12'
                },
                {
                    id: 9,
                    code: '174',
                    name: '174 (ICR 사육실-2)',
                    building: 'A',
                    type: 'breeding',
                    rackCount: 2,
                    totalCages: 20,
                    usedCages: 20,
                    status: 'active',
                    description: 'ICR 마우스 사육실-2',
                    createdAt: '2024-01-12'
                },
                {
                    id: 10,
                    code: '175',
                    name: '175 (혼합 사육실)',
                    building: 'A',
                    type: 'breeding',
                    rackCount: 2,
                    totalCages: 20,
                    usedCages: 20,
                    status: 'active',
                    description: '혼합 마우스 사육실',
                    createdAt: '2024-01-12'
                },
                {
                    id: 11,
                    code: '207',
                    name: '207 (IVC rack)',
                    building: 'A',
                    type: 'ivc',
                    rackCount: 1,
                    totalCages: 18,
                    usedCages: 0,
                    status: 'active',
                    description: 'IVC 랙',
                    createdAt: '2024-01-15'
                },
                {
                    id: 12,
                    code: '208',
                    name: '208 (IVC rack)',
                    building: 'A',
                    type: 'ivc',
                    rackCount: 1,
                    totalCages: 18,
                    usedCages: 0,
                    status: 'active',
                    description: 'IVC 랙',
                    createdAt: '2024-01-15'
                },
                {
                    id: 13,
                    code: '209',
                    name: '209 (IVC rack)',
                    building: 'A',
                    type: 'ivc',
                    rackCount: 1,
                    totalCages: 18,
                    usedCages: 0,
                    status: 'active',
                    description: 'IVC 랙',
                    createdAt: '2024-01-15'
                },
                {
                    id: 14,
                    code: '210',
                    name: '210 (동물제작실)',
                    building: 'A',
                    type: 'experiment',
                    rackCount: 1,
                    totalCages: 15,
                    usedCages: 5,
                    status: 'active',
                    description: '동물제작실',
                    createdAt: '2024-01-18'
                },
                {
                    id: 15,
                    code: '211',
                    name: '211 (탈의실)',
                    building: 'A',
                    type: 'office',
                    rackCount: 0,
                    totalCages: 0,
                    usedCages: 0,
                    status: 'active',
                    description: '탈의실',
                    createdAt: '2024-01-18'
                }
            ];

            let currentRooms = [...rooms];
            let editingRoom = null;
            
            // 페이징 관련 변수
            let currentPage = 1;
            let itemsPerPage = 10;
            let filteredRooms = [...rooms];
            let selectedRooms = new Set();

            // 초기 로드
            loadRoomList();

            // 이벤트 리스너
            document.getElementById('add-room-btn').addEventListener('click', openModal);
            document.getElementById('search-btn').addEventListener('click', searchRooms);
            document.getElementById('cancel-btn').addEventListener('click', closeModal);
            document.getElementById('room-form').addEventListener('submit', saveRoom);

            // 검색 입력 필드에서 엔터키 처리
            document.getElementById('search-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchRooms();
                }
            });

            // 페이징 이벤트 리스너
            document.getElementById('items-per-page-rooms').addEventListener('change', function() {
                itemsPerPage = parseInt(this.value);
                currentPage = 1;
                selectedRooms.clear();
                renderPagination();
                renderRoomTable();
            });

            document.getElementById('prev-page-rooms').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    renderPagination();
                    renderRoomTable();
                }
            });

            document.getElementById('next-page-rooms').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredRooms.length / itemsPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    renderPagination();
                    renderRoomTable();
                }
            });

            // 전체 선택 체크박스
            document.getElementById('select-all-rooms').addEventListener('change', function() {
                const currentPageRooms = getCurrentPageRooms();
                
                if (this.checked) {
                    currentPageRooms.forEach(room => selectedRooms.add(room.id));
                } else {
                    currentPageRooms.forEach(room => selectedRooms.delete(room.id));
                }
                
                renderRoomTable();
                updateBulkActions();
            });

            // 일괄 삭제
            document.getElementById('bulk-delete-rooms').addEventListener('click', function() {
                if (selectedRooms.size === 0) return;
                
                if (confirm(`선택된 ${selectedRooms.size}개의 룸을 삭제하시겠습니까?`)) {
                    // 선택된 룸들을 삭제
                    selectedRooms.forEach(roomId => {
                        const roomIndex = currentRooms.findIndex(room => room.id === roomId);
                        if (roomIndex > -1) {
                            currentRooms.splice(roomIndex, 1);
                        }
                    });
                    
                    // 선택 초기화 및 목록 새로고침
                    selectedRooms.clear();
                    loadRoomList();
                }
            });

            function loadRoomList() {
                filteredRooms = [...currentRooms];
                currentPage = 1;
                selectedRooms.clear();
                renderPagination();
                renderRoomTable();
            }

            function getCurrentPageRooms() {
                const startIndex = (currentPage - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                return filteredRooms.slice(startIndex, endIndex);
            }

            function renderPagination() {
                const totalPages = Math.ceil(filteredRooms.length / itemsPerPage);
                const pageNumbers = document.getElementById('page-numbers-rooms');
                const prevBtn = document.getElementById('prev-page-rooms');
                const nextBtn = document.getElementById('next-page-rooms');
                const pageInfo = document.getElementById('page-info-rooms');

                // 이전/다음 버튼 상태 업데이트
                prevBtn.disabled = currentPage === 1;
                nextBtn.disabled = currentPage === totalPages;

                // 페이지 번호 생성
                pageNumbers.innerHTML = '';
                const startPage = Math.max(1, currentPage - 2);
                const endPage = Math.min(totalPages, currentPage + 2);

                for (let i = startPage; i <= endPage; i++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.textContent = i;
                    pageBtn.className = `px-3 py-1 text-sm border rounded ${
                        i === currentPage 
                            ? 'bg-blue-500 text-white border-blue-500' 
                            : 'border-gray-300 hover:bg-gray-50'
                    }`;
                    pageBtn.addEventListener('click', () => {
                        currentPage = i;
                        renderPagination();
                        renderRoomTable();
                    });
                    pageNumbers.appendChild(pageBtn);
                }

                // 페이지 정보 업데이트
                const startItem = (currentPage - 1) * itemsPerPage + 1;
                const endItem = Math.min(currentPage * itemsPerPage, filteredRooms.length);
                pageInfo.textContent = `${startItem}-${endItem} / ${filteredRooms.length}개 항목`;
            }

            function renderRoomTable() {
                const tbody = document.getElementById('room-list-body');
                const currentPageRooms = getCurrentPageRooms();
                
                tbody.innerHTML = currentPageRooms.map(room => {
                    const buildingText = getBuildingText(room.building);
                    const typeText = getTypeText(room.type);
                    const statusColor = getStatusColor(room.status);
                    const statusText = getStatusText(room.status);
                    const usageRate = 0; // 사용률 계산을 위해 totalCages가 필요하므로 임시로 0으로 설정
                    const isSelected = selectedRooms.has(room.id);
                    
                    return `
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" class="room-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" 
                                       value="${room.id}" ${isSelected ? 'checked' : ''}>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${room.code}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${room.name}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${buildingText}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${room.floor || 1}층</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${typeText}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${room.usedCages}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${usageRate}%</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusColor}">
                                    ${statusText}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                <div class="flex space-x-2 justify-center">
                                    <button onclick="editRoom(${room.id})" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs flex items-center">
                                        <i class="fas fa-edit mr-1"></i>수정
                                    </button>
                                    <button onclick="deleteRoom(${room.id})" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs flex items-center">
                                        <i class="fas fa-trash mr-1"></i>삭제
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');

                // 체크박스 이벤트 리스너 추가
                document.querySelectorAll('.room-checkbox').forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        const roomId = parseInt(this.value);
                        if (this.checked) {
                            selectedRooms.add(roomId);
                        } else {
                            selectedRooms.delete(roomId);
                        }
                        updateBulkActions();
                        updateSelectAllCheckbox();
                    });
                });
            }

            function updateBulkActions() {
                const bulkActions = document.getElementById('bulk-actions-rooms');
                const selectedCount = document.getElementById('selected-rooms-count');
                
                if (selectedRooms.size > 0) {
                    bulkActions.classList.remove('hidden');
                    selectedCount.textContent = selectedRooms.size;
                } else {
                    bulkActions.classList.add('hidden');
                }
            }

            function updateSelectAllCheckbox() {
                const selectAllCheckbox = document.getElementById('select-all-rooms');
                const roomCheckboxes = document.querySelectorAll('.room-checkbox');
                const currentPageRooms = getCurrentPageRooms();
                
                if (currentPageRooms.length === 0) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                    return;
                }
                
                const selectedOnCurrentPage = currentPageRooms.filter(room => selectedRooms.has(room.id)).length;
                
                if (selectedOnCurrentPage === 0) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                } else if (selectedOnCurrentPage === currentPageRooms.length) {
                    selectAllCheckbox.checked = true;
                    selectAllCheckbox.indeterminate = false;
                } else {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = true;
                }
            }

            function getBuildingText(building) {
                const buildings = {
                    'A': '동물실험동 A동',
                    'B': '동물실험동 B동',
                    'C': '사무동',
                    'D': '창고동'
                };
                return buildings[building] || building;
            }

            function getTypeText(type) {
                const types = {
                    'breeding': '사육실',
                    'experiment': '실험실',
                    'ivc': 'IVC',
                    'office': '사무실',
                    'storage': '창고'
                };
                return types[type] || type;
            }

            function getStatusColor(status) {
                const colors = {
                    'active': 'bg-green-100 text-green-800',
                    'inactive': 'bg-gray-100 text-gray-800',
                    'maintenance': 'bg-yellow-100 text-yellow-800'
                };
                return colors[status] || 'bg-gray-100 text-gray-800';
            }

            function getStatusText(status) {
                const texts = {
                    'active': '활성',
                    'inactive': '비활성',
                    'maintenance': '점검중'
                };
                return texts[status] || status;
            }

            function searchRooms() {
                const searchTerm = document.getElementById('search-input').value.toLowerCase();
                const buildingFilter = document.getElementById('building-filter').value;
                const statusFilter = document.getElementById('status-filter').value;
                const typeFilter = document.getElementById('type-filter').value;

                filteredRooms = rooms.filter(room => {
                    const matchesSearch = room.name.toLowerCase().includes(searchTerm) || 
                                        room.code.toLowerCase().includes(searchTerm);
                    const matchesBuilding = !buildingFilter || room.building === buildingFilter;
                    const matchesStatus = !statusFilter || room.status === statusFilter;
                    const matchesType = !typeFilter || room.type === typeFilter;
                    
                    return matchesSearch && matchesBuilding && matchesStatus && matchesType;
                });

                currentPage = 1;
                selectedRooms.clear();
                renderPagination();
                renderRoomTable();
            }

            function openModal(room = null) {
                editingRoom = room;
                const modal = document.getElementById('room-modal');
                const title = document.getElementById('modal-title');
                const form = document.getElementById('room-form');
                
                if (room) {
                    title.textContent = '룸 수정';
                    document.getElementById('room-code').value = room.code;
                    document.getElementById('room-name').value = room.name;
                    document.getElementById('room-building').value = room.building;
                    document.getElementById('room-type').value = room.type;
                    document.getElementById('room-description').value = room.description || '';
                    document.getElementById('room-status').value = room.status;
                } else {
                    title.textContent = '룸 추가';
                    form.reset();
                }
                
                modal.classList.remove('hidden');
            }

            function closeModal() {
                document.getElementById('room-modal').classList.add('hidden');
                editingRoom = null;
            }

            function saveRoom(e) {
                e.preventDefault();
                
                const formData = new FormData(e.target);
                const roomData = {
                    code: formData.get('code'),
                    name: formData.get('name'),
                    building: formData.get('building'),
                    type: formData.get('type'),
                    description: formData.get('description'),
                    status: formData.get('status')
                };

                if (editingRoom) {
                    // 수정
                    const index = rooms.findIndex(r => r.id === editingRoom.id);
                    if (index !== -1) {
                        rooms[index] = { ...rooms[index], ...roomData };
                    }
                } else {
                    // 추가
                    const newRoom = {
                        id: Date.now(),
                        ...roomData,
                        usedCages: 0,
                        createdAt: new Date().toISOString().split('T')[0]
                    };
                    rooms.push(newRoom);
                }

                searchRooms();
                closeModal();
            }

            // 전역 함수로 등록
            window.editRoom = function(id) {
                const room = rooms.find(r => r.id === id);
                if (room) {
                    openModal(room);
                }
            };

            window.deleteRoom = function(id) {
                if (confirm('정말로 이 룸을 삭제하시겠습니까?')) {
                    const index = rooms.findIndex(r => r.id === id);
                    if (index !== -1) {
                        rooms.splice(index, 1);
                        searchRooms();
                    }
                }
            };
        });
    </script>
</body>
</html>
