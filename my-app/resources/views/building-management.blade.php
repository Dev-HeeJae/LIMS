<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>건물 관리 - 실험동물 자원 정보 관리 시스템</title>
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
                    <a href="{{ route('building-management') }}" class="sidebar-link active">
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
                <div class="p-6">
                    <!-- 페이지 헤더 -->
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">건물 관리</h1>
                            <p class="text-gray-600 mt-1">시설 내 건물 정보를 관리합니다</p>
                        </div>
                        <button id="add-building-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-plus mr-2"></i>건물 추가
                        </button>
                    </div>

                    <!-- 검색 및 필터 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                        <div class="flex flex-wrap gap-4">
                            <div class="flex-1 min-w-64">
                                <label class="block text-sm font-medium text-gray-700 mb-1">검색</label>
                                <div class="relative">
                                    <input type="text" id="search-input" placeholder="건물명 또는 코드로 검색..." 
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
                                    <option value="maintenance">점검중</option>
                                </select>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">건물 유형</label>
                                <select id="type-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">전체</option>
                                    <option value="laboratory">실험동</option>
                                    <option value="office">사무동</option>
                                    <option value="storage">창고</option>
                                    <option value="facility">시설동</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button id="search-btn" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                                    <i class="fas fa-search mr-2"></i>검색
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 건물 목록 테이블 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">건물 목록</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">건물 코드</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">건물명</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">위치</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">층고</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">유형</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">총 룸</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">총 케이지</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">작업</th>
                                    </tr>
                                </thead>
                                <tbody id="building-list-body" class="bg-white divide-y divide-gray-200">
                                    <!-- 건물 목록은 JavaScript로 동적 생성 -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- 건물 추가/수정 모달 -->
    <div id="building-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 id="modal-title" class="text-lg font-medium text-gray-900">건물 추가</h3>
                </div>
                <form id="building-form" class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">건물 코드 *</label>
                            <input type="text" id="building-code" name="code" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">건물명 *</label>
                            <input type="text" id="building-name" name="name" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">건물 유형 *</label>
                            <select id="building-type" name="type" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">선택하세요</option>
                                <option value="laboratory">실험동</option>
                                <option value="office">사무동</option>
                                <option value="storage">창고</option>
                                <option value="facility">시설동</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">층고 (m) *</label>
                            <input type="number" id="building-height" name="height" required step="0.1" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="예: 3.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">위치 *</label>
                            <input type="text" id="building-location" name="location" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="예: 청주시 상당구 중흥로71">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">설명</label>
                            <textarea id="building-description" name="description" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">상태</label>
                            <select id="building-status" name="status"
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
            // 샘플 건물 데이터
            const buildings = [
                {
                    id: 1,
                    code: 'A',
                    name: '동물실험동 A동',
                    type: 'laboratory',
                    location: '청주시 상당구 중흥로71',
                    height: 3.5,
                    totalRooms: 15,
                    totalCages: 320,
                    status: 'active',
                    description: '주요 실험동물 사육 및 실험 공간',
                    createdAt: '2024-01-15'
                },
                {
                    id: 2,
                    code: 'B',
                    name: '동물실험동 B동',
                    type: 'laboratory',
                    location: '청주시 상당구 중흥로71',
                    height: 3.2,
                    totalRooms: 12,
                    totalCages: 240,
                    status: 'active',
                    description: '추가 실험동물 사육 공간',
                    createdAt: '2024-02-01'
                },
                {
                    id: 3,
                    code: 'C',
                    name: '사무동',
                    type: 'office',
                    location: '청주시 상당구 중흥로71',
                    height: 2.8,
                    totalRooms: 8,
                    totalCages: 0,
                    status: 'active',
                    description: '관리자 및 연구진 사무 공간',
                    createdAt: '2024-01-10'
                },
                {
                    id: 4,
                    code: 'D',
                    name: '창고동',
                    type: 'storage',
                    location: '청주시 상당구 중흥로71',
                    height: 3.0,
                    totalRooms: 5,
                    totalCages: 0,
                    status: 'active',
                    description: '사료 및 장비 보관 공간',
                    createdAt: '2024-01-20'
                }
            ];

            let currentBuildings = [...buildings];
            let editingBuilding = null;

            // 초기 로드
            loadBuildingList();

            // 이벤트 리스너
            document.getElementById('add-building-btn').addEventListener('click', openModal);
            document.getElementById('search-btn').addEventListener('click', searchBuildings);
            document.getElementById('cancel-btn').addEventListener('click', closeModal);
            document.getElementById('building-form').addEventListener('submit', saveBuilding);

            // 검색 입력 필드에서 엔터키 처리
            document.getElementById('search-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchBuildings();
                }
            });

            function loadBuildingList() {
                const tbody = document.getElementById('building-list-body');
                tbody.innerHTML = currentBuildings.map(building => {
                    const typeText = getTypeText(building.type);
                    const statusColor = getStatusColor(building.status);
                    const statusText = getStatusText(building.status);
                    
                    return `
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${building.code}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${building.name}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${building.location || '-'}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${building.height ? building.height + 'm' : '-'}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${typeText}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${building.totalRooms}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${building.totalCages}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusColor}">
                                    ${statusText}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                <div class="flex space-x-2 justify-center">
                                    <button onclick="editBuilding(${building.id})" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs flex items-center">
                                        <i class="fas fa-edit mr-1"></i>수정
                                    </button>
                                    <button onclick="deleteBuilding(${building.id})" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs flex items-center">
                                        <i class="fas fa-trash mr-1"></i>삭제
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
            }

            function getTypeText(type) {
                const types = {
                    'laboratory': '실험동',
                    'office': '사무동',
                    'storage': '창고',
                    'facility': '시설동'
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

            function searchBuildings() {
                const searchTerm = document.getElementById('search-input').value.toLowerCase();
                const statusFilter = document.getElementById('status-filter').value;
                const typeFilter = document.getElementById('type-filter').value;

                currentBuildings = buildings.filter(building => {
                    const matchesSearch = building.name.toLowerCase().includes(searchTerm) || 
                                        building.code.toLowerCase().includes(searchTerm);
                    const matchesStatus = !statusFilter || building.status === statusFilter;
                    const matchesType = !typeFilter || building.type === typeFilter;
                    
                    return matchesSearch && matchesStatus && matchesType;
                });

                loadBuildingList();
            }

            function openModal(building = null) {
                editingBuilding = building;
                const modal = document.getElementById('building-modal');
                const title = document.getElementById('modal-title');
                const form = document.getElementById('building-form');
                
                if (building) {
                    title.textContent = '건물 수정';
                    document.getElementById('building-code').value = building.code;
                    document.getElementById('building-name').value = building.name;
                    document.getElementById('building-type').value = building.type;
                    document.getElementById('building-description').value = building.description || '';
                    document.getElementById('building-status').value = building.status;
                } else {
                    title.textContent = '건물 추가';
                    form.reset();
                }
                
                modal.classList.remove('hidden');
            }

            function closeModal() {
                document.getElementById('building-modal').classList.add('hidden');
                editingBuilding = null;
            }

            function saveBuilding(e) {
                e.preventDefault();
                
                const formData = new FormData(e.target);
                const buildingData = {
                    code: formData.get('code'),
                    name: formData.get('name'),
                    type: formData.get('type'),
                    description: formData.get('description'),
                    status: formData.get('status')
                };

                if (editingBuilding) {
                    // 수정
                    const index = buildings.findIndex(b => b.id === editingBuilding.id);
                    if (index !== -1) {
                        buildings[index] = { ...buildings[index], ...buildingData };
                    }
                } else {
                    // 추가
                    const newBuilding = {
                        id: Date.now(),
                        ...buildingData,
                        totalRooms: 0,
                        totalCages: 0,
                        createdAt: new Date().toISOString().split('T')[0]
                    };
                    buildings.push(newBuilding);
                }

                searchBuildings();
                closeModal();
            }

            // 전역 함수로 등록
            window.editBuilding = function(id) {
                const building = buildings.find(b => b.id === id);
                if (building) {
                    openModal(building);
                }
            };

            window.deleteBuilding = function(id) {
                if (confirm('정말로 이 건물을 삭제하시겠습니까?')) {
                    const index = buildings.findIndex(b => b.id === id);
                    if (index !== -1) {
                        buildings.splice(index, 1);
                        searchBuildings();
                    }
                }
            };
        });
    </script>
</body>
</html>
