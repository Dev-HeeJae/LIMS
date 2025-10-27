<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>팀 관리 - 실험동물 자원 정보 관리 시스템</title>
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
                <a href="{{ route('messages.index') }}" 
                   class="relative bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-envelope mr-2"></i>
                    메시지
                </a>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user text-gray-500"></i>
                    <span class="text-sm text-gray-700">{{ auth()->user()->name ?? '관리자' }}</span>
                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">
                        @if(auth()->check() && auth()->user() && auth()->user()->role)
                            {{ auth()->user()->getRoleDisplayName() }}
                        @else
                            관리자
                        @endif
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
                    <a href="{{ route('user-management') }}" class="sidebar-link">
                        <i class="fas fa-users mr-2"></i>사용자 관리
                    </a>
                    <a href="{{ route('building-management') }}" class="sidebar-link">
                        <i class="fas fa-building mr-2"></i>건물 관리
                    </a>
                    <a href="{{ route('room-management') }}" class="sidebar-link">
                        <i class="fas fa-home mr-2"></i>룸 관리
                    </a>
                    <a href="{{ route('team-management') }}" class="sidebar-link active">
                        <i class="fas fa-users-cog mr-2"></i>팀 관리
                    </a>
                    <a href="{{ route('statistics-reports') }}" class="sidebar-link">
                        <i class="fas fa-chart-bar mr-2"></i>통계 및 리포트
                    </a>
                    <a href="{{ route('messages.index') }}" class="sidebar-link">
                        <i class="fas fa-envelope mr-2"></i>메시지 관리
                    </a>
                </nav>
                <div id="user-profile" class="p-3 border-t border-gray-600">
                    <p class="font-semibold text-lg">{{ auth()->user()->name ?? '관리자' }}</p>
                    <p class="text-sm text-gray-300">
                        @if(auth()->check() && auth()->user() && auth()->user()->role)
                            {{ auth()->user()->getRoleDisplayName() }}
                        @else
                            관리자
                        @endif
                    </p>
                </div>
            </aside>

            <!-- 메인 콘텐츠 -->
            <main class="flex-grow overflow-auto">
                <div class="p-6">
                    <!-- 페이지 헤더 -->
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">팀 관리</h1>
                            <p class="text-gray-600 mt-1">시스템 내 팀 정보를 관리합니다</p>
                        </div>
                        <button id="add-team-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-plus mr-2"></i>팀 추가
                        </button>
                    </div>

                    <!-- 검색 및 필터 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                        <div class="flex flex-wrap gap-4">
                            <div class="flex-1 min-w-64">
                                <label class="block text-sm font-medium text-gray-700 mb-1">검색</label>
                                <div class="relative">
                                    <input type="text" id="search-input" placeholder="팀명 또는 코드로 검색..." 
                                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                </div>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">상태</label>
                                <select id="status-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">전체</option>
                                    <option value="active">활성</option>
                                    <option value="inactive">비활성</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button id="search-btn" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                                    <i class="fas fa-search mr-2"></i>검색
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 팀 목록 테이블 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">팀 목록</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">팀 코드</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">팀명</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">팀장</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">멤버 수</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">연결된 룸</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">생성일</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">작업</th>
                                    </tr>
                                </thead>
                                <tbody id="team-list-body" class="bg-white divide-y divide-gray-200">
                                    <!-- 팀 목록은 JavaScript로 동적 생성 -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- 팀 추가/수정 모달 -->
    <div id="team-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 id="modal-title" class="text-lg font-medium text-gray-900">팀 추가</h3>
                </div>
                <form id="team-form" class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">팀 코드 *</label>
                            <input type="text" id="team-code" name="code" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">팀명 *</label>
                            <input type="text" id="team-name" name="name" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">팀장 *</label>
                            <select id="team-leader" name="leader" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">선택하세요</option>
                                <option value="user1">김연구</option>
                                <option value="user2">이실험</option>
                                <option value="user3">박사육</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">상태</label>
                            <select id="team-status" name="status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="active">활성</option>
                                <option value="inactive">비활성</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">설명</label>
                            <textarea id="team-description" name="description" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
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

    <!-- 팀 멤버 관리 모달 -->
    <div id="team-members-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 id="members-modal-title" class="text-lg font-medium text-gray-900">팀 멤버 관리</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- 사용 가능한 사용자 -->
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-4">사용 가능한 사용자</h4>
                            <div class="border border-gray-300 rounded-lg p-4 max-h-64 overflow-y-auto">
                                <div id="available-users" class="space-y-2">
                                    <!-- 사용 가능한 사용자 목록 -->
                                </div>
                            </div>
                        </div>
                        <!-- 팀 멤버 -->
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-4">팀 멤버</h4>
                            <div class="border border-gray-300 rounded-lg p-4 max-h-64 overflow-y-auto">
                                <div id="team-members" class="space-y-2">
                                    <!-- 팀 멤버 목록 -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="close-members-btn" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                            닫기
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 팀 룸 연결 모달 -->
    <div id="team-rooms-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 id="rooms-modal-title" class="text-lg font-medium text-gray-900">팀 룸 연결</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- 사용 가능한 룸 -->
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-4">사용 가능한 룸</h4>
                            <div class="border border-gray-300 rounded-lg p-4 max-h-64 overflow-y-auto">
                                <div id="available-rooms" class="space-y-2">
                                    <!-- 사용 가능한 룸 목록 -->
                                </div>
                            </div>
                        </div>
                        <!-- 연결된 룸 -->
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-4">연결된 룸</h4>
                            <div class="border border-gray-300 rounded-lg p-4 max-h-64 overflow-y-auto">
                                <div id="connected-rooms" class="space-y-2">
                                    <!-- 연결된 룸 목록 -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="close-rooms-btn" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                            닫기
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 샘플 팀 데이터
            const teams = [
                {
                    id: 1,
                    code: 'RESEARCH1',
                    name: '연구팀1',
                    leader: '김연구',
                    memberCount: 5,
                    connectedRooms: ['A101', 'A102'],
                    status: 'active',
                    description: '주요 연구 프로젝트 담당 팀',
                    createdAt: '2024-01-15',
                    members: ['김연구', '이실험', '박분석', '최데이터', '정논문']
                },
                {
                    id: 2,
                    code: 'RESEARCH2',
                    name: '연구팀2',
                    leader: '박실험',
                    memberCount: 3,
                    connectedRooms: ['A201'],
                    status: 'active',
                    description: '부가 연구 프로젝트 담당 팀',
                    createdAt: '2024-01-20',
                    members: ['박실험', '김분석', '이데이터']
                },
                {
                    id: 3,
                    code: 'BREEDING',
                    name: '사육팀',
                    leader: '최사육',
                    memberCount: 8,
                    connectedRooms: ['A101', 'A102', 'A103'],
                    status: 'active',
                    description: '실험동물 사육 및 관리 담당 팀',
                    createdAt: '2024-01-10',
                    members: ['최사육', '김관리', '이청소', '박급식', '정건강', '한환경', '서안전', '윤품질']
                },
                {
                    id: 4,
                    code: 'MANAGEMENT',
                    name: '관리팀',
                    leader: '정관리',
                    memberCount: 4,
                    connectedRooms: ['C101'],
                    status: 'active',
                    description: '시스템 관리 및 운영 담당 팀',
                    createdAt: '2024-01-05',
                    members: ['정관리', '김운영', '이시스템', '박데이터']
                }
            ];

            // 샘플 사용자 데이터
            const users = [
                { id: 'user1', name: '김연구', role: 'user', team: 'RESEARCH1' },
                { id: 'user2', name: '이실험', role: 'user', team: 'RESEARCH1' },
                { id: 'user3', name: '박분석', role: 'user', team: 'RESEARCH1' },
                { id: 'user4', name: '최데이터', role: 'user', team: 'RESEARCH1' },
                { id: 'user5', name: '정논문', role: 'user', team: 'RESEARCH1' },
                { id: 'user6', name: '박실험', role: 'user', team: 'RESEARCH2' },
                { id: 'user7', name: '김분석', role: 'user', team: 'RESEARCH2' },
                { id: 'user8', name: '이데이터', role: 'user', team: 'RESEARCH2' },
                { id: 'user9', name: '최사육', role: 'user', team: 'BREEDING' },
                { id: 'user10', name: '김관리', role: 'user', team: 'BREEDING' },
                { id: 'user11', name: '이청소', role: 'user', team: 'BREEDING' },
                { id: 'user12', name: '박급식', role: 'user', team: 'BREEDING' },
                { id: 'user13', name: '정건강', role: 'user', team: 'BREEDING' },
                { id: 'user14', name: '한환경', role: 'user', team: 'BREEDING' },
                { id: 'user15', name: '서안전', role: 'user', team: 'BREEDING' },
                { id: 'user16', name: '윤품질', role: 'user', team: 'BREEDING' },
                { id: 'user17', name: '정관리', role: 'user', team: 'MANAGEMENT' },
                { id: 'user18', name: '김운영', role: 'user', team: 'MANAGEMENT' },
                { id: 'user19', name: '이시스템', role: 'user', team: 'MANAGEMENT' },
                { id: 'user20', name: '박데이터', role: 'user', team: 'MANAGEMENT' },
                { id: 'user21', name: '김자유', role: 'user', team: null },
                { id: 'user22', name: '이신규', role: 'user', team: null },
                { id: 'user23', name: '박대기', role: 'user', team: null }
            ];

            // 샘플 룸 데이터
            const rooms = [
                { id: 'A101', name: 'A101 (C57BL/6J 사육실)', building: 'A', connectedTeams: ['RESEARCH1', 'BREEDING'] },
                { id: 'A102', name: 'A102 (BALB/c 사육실)', building: 'A', connectedTeams: ['RESEARCH1', 'BREEDING'] },
                { id: 'A103', name: 'A103 (ICR 사육실)', building: 'A', connectedTeams: ['BREEDING'] },
                { id: 'A201', name: 'A201 (실험실)', building: 'A', connectedTeams: ['RESEARCH2'] },
                { id: 'B101', name: 'B101 (사육실)', building: 'B', connectedTeams: [] },
                { id: 'B102', name: 'B102 (실험실)', building: 'B', connectedTeams: [] },
                { id: 'C101', name: 'C101 (사무실)', building: 'C', connectedTeams: ['MANAGEMENT'] }
            ];

            let currentTeams = [...teams];
            let editingTeam = null;

            // 초기 로드
            loadTeamList();

            // 이벤트 리스너
            document.getElementById('add-team-btn').addEventListener('click', openModal);
            document.getElementById('search-btn').addEventListener('click', searchTeams);
            document.getElementById('cancel-btn').addEventListener('click', closeModal);
            document.getElementById('team-form').addEventListener('submit', saveTeam);
            document.getElementById('close-members-btn').addEventListener('click', closeMembersModal);
            document.getElementById('close-rooms-btn').addEventListener('click', closeRoomsModal);

            // 검색 입력 필드에서 엔터키 처리
            document.getElementById('search-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchTeams();
                }
            });

            function loadTeamList() {
                const tbody = document.getElementById('team-list-body');
                tbody.innerHTML = currentTeams.map(team => {
                    const statusColor = getStatusColor(team.status);
                    const statusText = getStatusText(team.status);
                    
                    return `
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${team.code}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${team.name}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${team.leader}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${team.memberCount}명</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex flex-wrap gap-1">
                                    ${team.connectedRooms.map(room => 
                                        `<span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">${room}</span>`
                                    ).join('')}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusColor}">
                                    ${statusText}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${team.createdAt}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                <div class="flex space-x-2 justify-center">
                                    <button onclick="editTeam(${team.id})" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs flex items-center">
                                        <i class="fas fa-edit mr-1"></i>수정
                                    </button>
                                    <button onclick="manageMembers(${team.id})" 
                                            class="bg-green-500 hover:bg-green-600 text-white px-2 py-1 rounded text-xs flex items-center">
                                        <i class="fas fa-users mr-1"></i>멤버
                                    </button>
                                    <button onclick="manageRooms(${team.id})" 
                                            class="bg-purple-500 hover:bg-purple-600 text-white px-2 py-1 rounded text-xs flex items-center">
                                        <i class="fas fa-home mr-1"></i>룸
                                    </button>
                                    <button onclick="deleteTeam(${team.id})" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs flex items-center">
                                        <i class="fas fa-trash mr-1"></i>삭제
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
            }

            function getStatusColor(status) {
                const colors = {
                    'active': 'bg-green-100 text-green-800',
                    'inactive': 'bg-gray-100 text-gray-800'
                };
                return colors[status] || 'bg-gray-100 text-gray-800';
            }

            function getStatusText(status) {
                const texts = {
                    'active': '활성',
                    'inactive': '비활성'
                };
                return texts[status] || status;
            }

            function searchTeams() {
                const searchTerm = document.getElementById('search-input').value.toLowerCase();
                const statusFilter = document.getElementById('status-filter').value;

                currentTeams = teams.filter(team => {
                    const matchesSearch = team.name.toLowerCase().includes(searchTerm) || 
                                        team.code.toLowerCase().includes(searchTerm);
                    const matchesStatus = !statusFilter || team.status === statusFilter;
                    
                    return matchesSearch && matchesStatus;
                });

                loadTeamList();
            }

            function openModal(team = null) {
                editingTeam = team;
                const modal = document.getElementById('team-modal');
                const title = document.getElementById('modal-title');
                const form = document.getElementById('team-form');
                
                if (team) {
                    title.textContent = '팀 수정';
                    document.getElementById('team-code').value = team.code;
                    document.getElementById('team-name').value = team.name;
                    document.getElementById('team-leader').value = team.leader;
                    document.getElementById('team-status').value = team.status;
                    document.getElementById('team-description').value = team.description || '';
                } else {
                    title.textContent = '팀 추가';
                    form.reset();
                }
                
                modal.classList.remove('hidden');
            }

            function closeModal() {
                document.getElementById('team-modal').classList.add('hidden');
                document.getElementById('team-form').reset();
                editingTeam = null;
            }

            function saveTeam(e) {
                e.preventDefault();
                
                const formData = new FormData(e.target);
                const teamData = {
                    code: formData.get('code'),
                    name: formData.get('name'),
                    leader: formData.get('leader'),
                    status: formData.get('status'),
                    description: formData.get('description')
                };

                if (editingTeam) {
                    // 팀 수정
                    const index = teams.findIndex(t => t.id === editingTeam.id);
                    if (index !== -1) {
                        teams[index] = { ...teams[index], ...teamData };
                    }
                } else {
                    // 팀 추가
                    const newTeam = {
                        id: teams.length + 1,
                        ...teamData,
                        memberCount: 1,
                        connectedRooms: [],
                        createdAt: new Date().toISOString().split('T')[0],
                        members: [teamData.leader]
                    };
                    teams.push(newTeam);
                }

                loadTeamList();
                closeModal();
                alert(editingTeam ? '팀이 수정되었습니다.' : '팀이 추가되었습니다.');
            }

            function manageMembers(teamId) {
                const team = teams.find(t => t.id === teamId);
                if (!team) return;

                document.getElementById('members-modal-title').textContent = `${team.name} 멤버 관리`;
                
                // 사용 가능한 사용자 목록
                const availableUsers = users.filter(user => !user.team || user.team !== team.code);
                const availableUsersHtml = availableUsers.map(user => `
                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                        <span class="text-sm">${user.name}</span>
                        <button onclick="addMemberToTeam('${user.id}', '${team.code}')" 
                                class="text-blue-600 hover:text-blue-800 text-xs">
                            <i class="fas fa-plus"></i> 추가
                        </button>
                    </div>
                `).join('');

                // 팀 멤버 목록
                const teamMembers = users.filter(user => user.team === team.code);
                const teamMembersHtml = teamMembers.map(user => `
                    <div class="flex items-center justify-between p-2 bg-blue-50 rounded">
                        <span class="text-sm">${user.name}</span>
                        <button onclick="removeMemberFromTeam('${user.id}', '${team.code}')" 
                                class="text-red-600 hover:text-red-800 text-xs">
                            <i class="fas fa-times"></i> 제거
                        </button>
                    </div>
                `).join('');

                document.getElementById('available-users').innerHTML = availableUsersHtml;
                document.getElementById('team-members').innerHTML = teamMembersHtml;
                document.getElementById('team-members-modal').classList.remove('hidden');
            }

            function manageRooms(teamId) {
                const team = teams.find(t => t.id === teamId);
                if (!team) return;

                document.getElementById('rooms-modal-title').textContent = `${team.name} 룸 연결`;
                
                // 사용 가능한 룸 목록
                const availableRooms = rooms.filter(room => !room.connectedTeams.includes(team.code));
                const availableRoomsHtml = availableRooms.map(room => `
                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                        <span class="text-sm">${room.name}</span>
                        <button onclick="connectRoomToTeam('${room.id}', '${team.code}')" 
                                class="text-blue-600 hover:text-blue-800 text-xs">
                            <i class="fas fa-plus"></i> 연결
                        </button>
                    </div>
                `).join('');

                // 연결된 룸 목록
                const connectedRooms = rooms.filter(room => room.connectedTeams.includes(team.code));
                const connectedRoomsHtml = connectedRooms.map(room => `
                    <div class="flex items-center justify-between p-2 bg-green-50 rounded">
                        <span class="text-sm">${room.name}</span>
                        <button onclick="disconnectRoomFromTeam('${room.id}', '${team.code}')" 
                                class="text-red-600 hover:text-red-800 text-xs">
                            <i class="fas fa-times"></i> 해제
                        </button>
                    </div>
                `).join('');

                document.getElementById('available-rooms').innerHTML = availableRoomsHtml;
                document.getElementById('connected-rooms').innerHTML = connectedRoomsHtml;
                document.getElementById('team-rooms-modal').classList.remove('hidden');
            }

            function closeMembersModal() {
                document.getElementById('team-members-modal').classList.add('hidden');
            }

            function closeRoomsModal() {
                document.getElementById('team-rooms-modal').classList.add('hidden');
            }

            function addMemberToTeam(userId, teamCode) {
                const user = users.find(u => u.id === userId);
                if (user) {
                    user.team = teamCode;
                    const team = teams.find(t => t.code === teamCode);
                    if (team) {
                        team.memberCount++;
                        team.members.push(user.name);
                    }
                    loadTeamList();
                    manageMembers(teams.find(t => t.code === teamCode).id);
                }
            }

            function removeMemberFromTeam(userId, teamCode) {
                const user = users.find(u => u.id === userId);
                if (user) {
                    user.team = null;
                    const team = teams.find(t => t.code === teamCode);
                    if (team) {
                        team.memberCount--;
                        team.members = team.members.filter(name => name !== user.name);
                    }
                    loadTeamList();
                    manageMembers(teams.find(t => t.code === teamCode).id);
                }
            }

            function connectRoomToTeam(roomId, teamCode) {
                const room = rooms.find(r => r.id === roomId);
                if (room && !room.connectedTeams.includes(teamCode)) {
                    room.connectedTeams.push(teamCode);
                    const team = teams.find(t => t.code === teamCode);
                    if (team && !team.connectedRooms.includes(roomId)) {
                        team.connectedRooms.push(roomId);
                    }
                    loadTeamList();
                    manageRooms(teams.find(t => t.code === teamCode).id);
                }
            }

            function disconnectRoomFromTeam(roomId, teamCode) {
                const room = rooms.find(r => r.id === roomId);
                if (room) {
                    room.connectedTeams = room.connectedTeams.filter(id => id !== teamCode);
                    const team = teams.find(t => t.code === teamCode);
                    if (team) {
                        team.connectedRooms = team.connectedRooms.filter(id => id !== roomId);
                    }
                    loadTeamList();
                    manageRooms(teams.find(t => t.code === teamCode).id);
                }
            }

            // 전역 함수로 등록
            window.editTeam = function(teamId) {
                const team = teams.find(t => t.id === teamId);
                if (team) {
                    openModal(team);
                }
            };

            window.deleteTeam = function(teamId) {
                if (confirm('정말로 이 팀을 삭제하시겠습니까?')) {
                    const index = teams.findIndex(t => t.id === teamId);
                    if (index !== -1) {
                        teams.splice(index, 1);
                        loadTeamList();
                        alert('팀이 삭제되었습니다.');
                    }
                }
            };

            window.manageMembers = function(teamId) {
                manageMembers(teamId);
            };

            window.manageRooms = function(teamId) {
                manageRooms(teamId);
            };

            window.addMemberToTeam = addMemberToTeam;
            window.removeMemberFromTeam = removeMemberFromTeam;
            window.connectRoomToTeam = connectRoomToTeam;
            window.disconnectRoomFromTeam = disconnectRoomFromTeam;
        });
    </script>
</body>
</html>
