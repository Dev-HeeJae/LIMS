<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>동물 입고 - 실험동물 자원 정보 관리 시스템</title>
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
        .cage-grid {
            display: grid;
            gap: 8px;
            padding: 16px;
        }
        .cage-item {
            aspect-ratio: 1;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        .cage-item:hover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        .cage-item.available {
            background-color: #f0fdf4;
            border-color: #22c55e;
        }
        .cage-item.occupied {
            background-color: #fef2f2;
            border-color: #ef4444;
        }
        .cage-item.selected {
            border-color: #3b82f6;
            background-color: #dbeafe;
        }
        .cage-number {
            font-size: 12px;
            font-weight: 600;
            color: #374151;
        }
        .cage-status {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        .status-available {
            background-color: #22c55e;
        }
        .status-occupied {
            background-color: #ef4444;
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
                            <h1 class="text-2xl font-bold text-gray-900">동물 입고</h1>
                            <p class="text-gray-600 mt-1">사용자에게 할당된 케이지에 동물을 입고합니다</p>
                        </div>
                        <div class="flex gap-2">
                            <button id="save-and-next-btn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center" disabled>
                                <i class="fas fa-save mr-2"></i>저장 및 다음
                            </button>
                            <button id="finish-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center" disabled>
                                <i class="fas fa-check mr-2"></i>완료
                            </button>
                        </div>
                    </div>

                    <!-- 랙 선택 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">랙 선택</h3>
                        <div class="flex gap-4">
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">건물</label>
                                <select id="building-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">선택하세요</option>
                                </select>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">룸</label>
                                <select id="room-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" disabled>
                                    <option value="">먼저 건물을 선택하세요</option>
                                </select>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">랙</label>
                                <select id="rack-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" disabled>
                                    <option value="">먼저 룸을 선택하세요</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 케이지 그리드 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">케이지 배치</h3>
                            <p class="text-sm text-gray-600 mt-1">사용 가능한 케이지를 클릭하여 동물을 입고하세요</p>
                        </div>
                        <div id="cage-grid-container" class="p-4">
                            <div class="text-center text-gray-500 py-8">
                                먼저 랙을 선택해주세요
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- 동물 정보 입력 모달 -->
    <div id="animal-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">동물 정보 입력</h3>
                    <p class="text-sm text-gray-600 mt-1">케이지: <span id="selected-cage-info"></span></p>
                </div>
                <form id="animal-form" class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">동물 이름 *</label>
                            <input type="text" id="animal-name" name="name" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="예: C57BL/6J 마우스">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">총 숫자</label>
                            <input type="number" id="total-count" name="total_count" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="예: 10">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">암수 숫자</label>
                            <input type="number" id="male-female-count" name="male_female_count" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="예: 5">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">수컷 숫자</label>
                            <input type="number" id="male-count" name="male_count" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="예: 5">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">암컷 숫자</label>
                            <input type="number" id="female-count" name="female_count" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">유전형</label>
                            <input type="text" id="genotype" name="genotype"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="예: WT, KO, TG">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">DOB</label>
                            <input type="date" id="dob" name="dob"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">메모</label>
                            <textarea id="memo" name="memo" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                      placeholder="특이사항이나 추가 정보를 입력하세요"></textarea>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="cancel-animal-btn" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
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
            // 샘플 데이터
            const buildings = [
                { id: 1, name: '동물실험동 A동', code: 'A' },
                { id: 2, name: '동물실험동 B동', code: 'B' }
            ];
            
            const rooms = [
                { id: 1, building_id: 1, name: 'A-101', type: 'laboratory' },
                { id: 2, building_id: 1, name: 'A-102', type: 'laboratory' },
                { id: 3, building_id: 2, name: 'B-101', type: 'laboratory' }
            ];
            
            const racks = [
                { id: 1, room_id: 1, name: 'Rack-01', rows: 4, columns: 6 },
                { id: 2, room_id: 1, name: 'Rack-02', rows: 4, columns: 6 },
                { id: 3, room_id: 2, name: 'Rack-03', rows: 3, columns: 8 }
            ];
            
            const cages = [
                // Rack 1의 케이지들
                { id: 1, rack_id: 1, row: 1, column: 1, assigned_project: null, assigned_users: [1] },
                { id: 2, rack_id: 1, row: 1, column: 2, assigned_project: 'PROJ-001', assigned_users: [1] },
                { id: 3, rack_id: 1, row: 1, column: 3, assigned_project: null, assigned_users: [1] },
                { id: 4, rack_id: 1, row: 1, column: 4, assigned_project: null, assigned_users: [1] },
                { id: 5, rack_id: 1, row: 1, column: 5, assigned_project: null, assigned_users: [1] },
                { id: 6, rack_id: 1, row: 1, column: 6, assigned_project: null, assigned_users: [1] },
                { id: 7, rack_id: 1, row: 2, column: 1, assigned_project: null, assigned_users: [1] },
                { id: 8, rack_id: 1, row: 2, column: 2, assigned_project: null, assigned_users: [1] },
                { id: 9, rack_id: 1, row: 2, column: 3, assigned_project: null, assigned_users: [1] },
                { id: 10, rack_id: 1, row: 2, column: 4, assigned_project: null, assigned_users: [1] },
                { id: 11, rack_id: 1, row: 2, column: 5, assigned_project: null, assigned_users: [1] },
                { id: 12, rack_id: 1, row: 2, column: 6, assigned_project: null, assigned_users: [1] },
                { id: 13, rack_id: 1, row: 3, column: 1, assigned_project: null, assigned_users: [1] },
                { id: 14, rack_id: 1, row: 3, column: 2, assigned_project: null, assigned_users: [1] },
                { id: 15, rack_id: 1, row: 3, column: 3, assigned_project: null, assigned_users: [1] },
                { id: 16, rack_id: 1, row: 3, column: 4, assigned_project: null, assigned_users: [1] },
                { id: 17, rack_id: 1, row: 3, column: 5, assigned_project: null, assigned_users: [1] },
                { id: 18, rack_id: 1, row: 3, column: 6, assigned_project: null, assigned_users: [1] },
                { id: 19, rack_id: 1, row: 4, column: 1, assigned_project: null, assigned_users: [1] },
                { id: 20, rack_id: 1, row: 4, column: 2, assigned_project: null, assigned_users: [1] },
                { id: 21, rack_id: 1, row: 4, column: 3, assigned_project: null, assigned_users: [1] },
                { id: 22, rack_id: 1, row: 4, column: 4, assigned_project: null, assigned_users: [1] },
                { id: 23, rack_id: 1, row: 4, column: 5, assigned_project: null, assigned_users: [1] },
                { id: 24, rack_id: 1, row: 4, column: 6, assigned_project: null, assigned_users: [1] }
            ];

            let selectedCage = null;
            let currentRack = null;
            let pendingAnimals = [];

            // 이벤트 리스너
            document.getElementById('building-select').addEventListener('change', loadRooms);
            document.getElementById('room-select').addEventListener('change', loadRacks);
            document.getElementById('rack-select').addEventListener('change', loadCages);
            document.getElementById('cancel-animal-btn').addEventListener('click', closeAnimalModal);
            document.getElementById('animal-form').addEventListener('submit', saveAnimal);
            document.getElementById('save-and-next-btn').addEventListener('click', saveAndNext);
            document.getElementById('finish-btn').addEventListener('click', finishIntake);

            // 건물 목록 로드
            loadBuildings();

            function loadBuildings() {
                const select = document.getElementById('building-select');
                select.innerHTML = '<option value="">선택하세요</option>' +
                    buildings.map(building => 
                        `<option value="${building.id}">${building.name}</option>`
                    ).join('');
            }

            function loadRooms() {
                const buildingId = document.getElementById('building-select').value;
                const roomSelect = document.getElementById('room-select');
                const rackSelect = document.getElementById('rack-select');
                
                if (!buildingId) {
                    roomSelect.innerHTML = '<option value="">먼저 건물을 선택하세요</option>';
                    roomSelect.disabled = true;
                    rackSelect.innerHTML = '<option value="">먼저 룸을 선택하세요</option>';
                    rackSelect.disabled = true;
                    return;
                }

                const filteredRooms = rooms.filter(room => room.building_id == buildingId);
                roomSelect.innerHTML = '<option value="">선택하세요</option>' +
                    filteredRooms.map(room => 
                        `<option value="${room.id}">${room.name}</option>`
                    ).join('');
                roomSelect.disabled = false;
                
                rackSelect.innerHTML = '<option value="">먼저 룸을 선택하세요</option>';
                rackSelect.disabled = true;
            }

            function loadRacks() {
                const roomId = document.getElementById('room-select').value;
                const rackSelect = document.getElementById('rack-select');
                
                if (!roomId) {
                    rackSelect.innerHTML = '<option value="">먼저 룸을 선택하세요</option>';
                    rackSelect.disabled = true;
                    return;
                }

                const filteredRacks = racks.filter(rack => rack.room_id == roomId);
                rackSelect.innerHTML = '<option value="">선택하세요</option>' +
                    filteredRacks.map(rack => 
                        `<option value="${rack.id}">${rack.name} (${rack.rows}×${rack.columns})</option>`
                    ).join('');
                rackSelect.disabled = false;
            }

            function loadCages() {
                const rackId = document.getElementById('rack-select').value;
                const container = document.getElementById('cage-grid-container');
                
                if (!rackId) {
                    container.innerHTML = '<div class="text-center text-gray-500 py-8">먼저 랙을 선택해주세요</div>';
                    return;
                }

                currentRack = racks.find(rack => rack.id == rackId);
                const rackCages = cages.filter(cage => cage.rack_id == rackId);
                
                // 그리드 생성
                const gridStyle = `grid-template-columns: repeat(${currentRack.columns}, 1fr);`;
                container.innerHTML = `
                    <div class="cage-grid" style="${gridStyle}">
                        ${rackCages.map(cage => {
                            const isAvailable = !cage.assigned_project;
                            const isOccupied = cage.assigned_project;
                            return `
                                <div class="cage-item ${isAvailable ? 'available' : 'occupied'}" 
                                     data-cage-id="${cage.id}" 
                                     data-row="${cage.row}" 
                                     data-column="${cage.column}"
                                     onclick="selectCage(${cage.id}, ${cage.row}, ${cage.column}, ${isAvailable})">
                                    <div class="cage-number">${cage.row}-${cage.column}</div>
                                    <div class="cage-status ${isAvailable ? 'status-available' : 'status-occupied'}"></div>
                                </div>
                            `;
                        }).join('')}
                    </div>
                `;
            }

            function selectCage(cageId, row, column, isAvailable) {
                if (!isAvailable) {
                    alert('이미 사용 중인 케이지입니다.');
                    return;
                }

                selectedCage = { id: cageId, row, column };
                
                // 선택된 케이지 하이라이트
                document.querySelectorAll('.cage-item').forEach(item => {
                    item.classList.remove('selected');
                });
                document.querySelector(`[data-cage-id="${cageId}"]`).classList.add('selected');

                // 모달 열기
                document.getElementById('selected-cage-info').textContent = `${row}행 ${column}열`;
                document.getElementById('animal-modal').classList.remove('hidden');
            }

            function closeAnimalModal() {
                document.getElementById('animal-modal').classList.add('hidden');
                selectedCage = null;
                
                // 선택 해제
                document.querySelectorAll('.cage-item').forEach(item => {
                    item.classList.remove('selected');
                });
            }

            function saveAnimal(e) {
                e.preventDefault();
                
                const formData = new FormData(e.target);
                const animalData = {
                    cage_id: selectedCage.id,
                    name: formData.get('name'),
                    total_count: parseInt(formData.get('total_count')) || 0,
                    male_count: parseInt(formData.get('male_count')) || 0,
                    female_count: parseInt(formData.get('female_count')) || 0,
                    genotype: formData.get('genotype'),
                    dob: formData.get('dob'),
                    memo: formData.get('memo')
                };

                // 유효성 검사
                if (!animalData.name) {
                    alert('동물 이름은 필수입니다.');
                    return;
                }

                if (animalData.total_count === 0 && animalData.male_count === 0 && animalData.female_count === 0) {
                    alert('총 숫자 또는 암수 숫자 중 하나는 반드시 입력해야 합니다.');
                    return;
                }

                // 암수 숫자 합계 검증
                if (animalData.male_count > 0 && animalData.female_count > 0) {
                    const totalSexCount = animalData.male_count + animalData.female_count;
                    if (animalData.total_count > 0 && totalSexCount !== animalData.total_count) {
                        alert('총 숫자와 암수 숫자의 합이 일치하지 않습니다.');
                        return;
                    }
                }

                // 대기 목록에 추가
                pendingAnimals.push(animalData);
                
                // 케이지를 사용 중으로 표시
                const cageElement = document.querySelector(`[data-cage-id="${selectedCage.id}"]`);
                cageElement.classList.remove('available');
                cageElement.classList.add('occupied');
                cageElement.querySelector('.cage-status').classList.remove('status-available');
                cageElement.querySelector('.cage-status').classList.add('status-occupied');

                // 버튼 활성화
                document.getElementById('save-and-next-btn').disabled = false;
                document.getElementById('finish-btn').disabled = false;

                closeAnimalModal();
                e.target.reset();
            }

            function saveAndNext() {
                if (pendingAnimals.length === 0) {
                    alert('저장할 동물 정보가 없습니다.');
                    return;
                }

                // 실제 저장 로직
                saveAnimalsToDatabase();
            }

            async function saveAnimalsToDatabase() {
                try {
                    const promises = pendingAnimals.map(animalData => {
                        return fetch('{{ route("animal-intake.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                            },
                            body: JSON.stringify(animalData)
                        });
                    });

                    const responses = await Promise.all(promises);
                    const results = await Promise.all(responses.map(r => r.json()));

                    // 모든 저장이 성공했는지 확인
                    const allSuccess = results.every(result => result.success);
                    
                    if (allSuccess) {
                        alert(`${pendingAnimals.length}마리의 동물이 성공적으로 입고되었습니다.`);
                        
                        // 초기화
                        pendingAnimals = [];
                        document.getElementById('save-and-next-btn').disabled = true;
                        document.getElementById('finish-btn').disabled = true;
                        
                        // 케이지 그리드 새로고침
                        loadCages();
                    } else {
                        const errors = results.filter(r => !r.success).map(r => r.error).join(', ');
                        alert(`일부 동물 저장에 실패했습니다: ${errors}`);
                    }
                } catch (error) {
                    console.error('저장 중 오류:', error);
                    alert('동물 저장 중 오류가 발생했습니다.');
                }
            }

            function finishIntake() {
                if (pendingAnimals.length === 0) {
                    alert('저장할 동물 정보가 없습니다.');
                    return;
                }

                saveAndNext();
                // 페이지 이동 또는 초기화
                window.location.href = '{{ route("dashboard") }}';
            }

            // 전역 함수로 등록
            window.selectCage = selectCage;
        });
    </script>
</body>
</html>
