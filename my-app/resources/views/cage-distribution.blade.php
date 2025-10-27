<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>케이지 배분 - 실험동물 자원 정보 관리 시스템</title>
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
        .cage-grid {
            display: grid;
            gap: 2px;
            background-color: #e5e7eb;
            padding: 4px;
            border-radius: 4px;
            max-height: 200px;
            overflow-y: auto;
        }
        .cage-cell {
            background-color: white;
            border: 1px solid #d1d5db;
            border-radius: 2px;
            padding: 4px;
            text-align: center;
            font-size: 10px;
            cursor: pointer;
            transition: all 0.2s;
            min-height: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .cage-cell:hover {
            background-color: #f3f4f6;
        }
        .cage-cell.selected {
            background-color: #3b82f6;
            color: white;
            border-color: #1d4ed8;
        }
        .cage-cell.occupied {
            background-color: #fef3c7;
            border-color: #f59e0b;
        }
        .cage-cell.empty {
            background-color: #dcfce7;
            border-color: #16a34a;
        }
        .assignment-modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
        }
        .assignment-content {
            background-color: white;
            border-radius: 8px;
            padding: 24px;
            max-width: 90vw;
            max-height: 90vh;
            overflow-y: auto;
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
                    <?php if ($controller->getUnreadMessageCount() > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                            <?= $controller->getUnreadMessageCount() ?>
                        </span>
                    <?php endif; ?>
                </a>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user text-gray-500"></i>
                    <span class="text-sm text-gray-700">양희재</span>
                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                        케이지 관리자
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
                    <!-- 케이지 관리자 메뉴 -->
                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <i class="fas fa-chart-pie mr-2"></i>케이지 배분 현황
                    </a>
                    <a href="#" onclick="showCageAdmin()" class="sidebar-link">
                        <i class="fas fa-th-list mr-2"></i>케이지 관리
                    </a>
                    <a href="{{ route('rack-management') }}" class="sidebar-link">
                        <i class="fas fa-layer-group mr-2"></i>랙 관리
                    </a>
                    <a href="{{ route('approval-number-management') }}" class="sidebar-link">
                        <i class="fas fa-file-alt mr-2"></i>동물실험승인번호 관리
                    </a>
                    <a href="{{ route('cage-distribution') }}" class="sidebar-link active">
                        <i class="fas fa-cube mr-2"></i>케이지 배분
                    </a>
                </nav>
                <div id="user-profile" class="p-3 border-t border-gray-600">
                    <p class="font-semibold text-lg">양희재</p>
                    <p class="text-sm text-gray-300">케이지 관리자</p>
                </div>
            </aside>

            <!-- 메인 콘텐츠 -->
            <main class="flex-grow overflow-auto">
                <div class="p-6">
                    <!-- 케이지 관리 섹션 -->
                    <div id="cage-admin-section" class="mb-8 hidden">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">케이지 관리</h1>
                                <p class="text-gray-600 mt-1">룸과 랙을 선택해 케이지를 관리하세요</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-4">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">룸</label>
                                    <select id="admin-room-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        <option value="">룸을 선택하세요</option>
                                        <option value="A101">연구동 A - 101호</option>
                                        <option value="A102">연구동 A - 102호</option>
                                        <option value="B101">연구동 B - 101호</option>
                                        <option value="B102">연구동 B - 102호</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">랙</label>
                                    <select id="admin-rack-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" disabled>
                                        <option value="">먼저 룸을 선택하세요</option>
                                    </select>
                                </div>
                                <div class="md:col-span-2 flex items-end justify-end">
                                    <button id="admin-refresh" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">새로고침</button>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200" id="cage-admin-table">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">케이지 ID</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">위치</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">총 케이지 공간</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">운용케이지 수</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">여유 케이지 수</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">동물수</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">상태</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">작업</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200" id="cage-admin-tbody">
                                        <tr><td class="px-4 py-3 text-gray-500" colspan="8">룸과 랙을 먼저 선택하세요</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- 페이지 헤더 -->
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-gray-900">케이지 배분</h1>
                        <p class="text-gray-600 mt-1">동물실험승인번호별 케이지 할당 및 관리</p>
                    </div>

                    <?php 
                    $cageData = $controller->getCageDistributionData();
                    ?>

                    <!-- 대기 중인 케이지 할당 목록 -->
                    <div class="bg-white rounded-lg shadow mb-6">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">동물실험승인번호-케이지 할당을 위해서는 선택</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-blue-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">동물실험승인번호</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">과제명</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">연구책임자</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">실험책임자</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">실험기간</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">동물명</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">필요케이지 갯수</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">케이지할당/변경</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($cageData['pendingAssignments'] as $assignment): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $assignment->approvalNumber ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $assignment->projectName ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $assignment->researcher ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $assignment->experimenter ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $assignment->experimentPeriod ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $assignment->animalName ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $assignment->requiredCages ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <button onclick="openAssignmentModal('<?= $assignment->approvalNumber ?>', <?= $assignment->requiredCages ?>, '<?= $assignment->animalName ?>')" 
                                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                케이지 할당
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- 랙 현황 -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">랙 현황</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">건물</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">룸</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">랙이름</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">총 케이지 공간</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">운용케이지 수</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">여유 케이지수</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물수</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물명</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">신규할당</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($cageData['rackStatus'] as $rack): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $rack->building ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $rack->room ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $rack->rackName ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $rack->totalCageSpace ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $rack->operatingCages ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $rack->availableCages ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $rack->animalCount ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $rack->animalName ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $rack->newAssignment ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- 케이지 할당 모달 -->
    <div id="assignment-modal" class="assignment-modal hidden">
        <div class="assignment-content">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900" id="modal-title">케이지 할당</h3>
                <button onclick="closeAssignmentModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-800" id="requirement-info">
                    *요구 조건: 실험 <span id="approval-number"></span>, 케이지관리자 "양희재", 요구 케이지 "<span id="required-cages"></span>"개
                </p>
            </div>

            <!-- 진행 상황 표시 -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-gray-700">선택 진행률</span>
                    <span class="text-sm text-gray-600">
                        <span id="selected-count">0</span> / <span id="required-count">0</span>개
                    </span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2 mb-2">
                    <div id="progress-bar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
                <p id="selection-status" class="text-sm text-gray-500">케이지를 선택해주세요.</p>
            </div>

            <!-- 랙 선택 탭 -->
            <div class="mb-4">
                <div class="flex space-x-1 bg-gray-100 p-1 rounded-lg">
                    <button id="all-racks-tab" onclick="showAllRacks()" class="flex-1 px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-900 shadow-sm">
                        전체 랙 보기
                    </button>
                    <button id="filter-tab" onclick="showFilteredRacks()" class="flex-1 px-3 py-2 text-sm font-medium rounded-md text-gray-500 hover:text-gray-700">
                        룸별 필터
                    </button>
                </div>
            </div>

            <!-- 룸별 필터 (숨김) -->
            <div id="room-filter" class="mb-4 hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">룸 선택</label>
                <select id="room-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" onchange="filterRacksByRoom()">
                    <option value="">모든 룸</option>
                </select>
            </div>

            <!-- 선택된 케이지 표시 영역 -->
            <div id="selected-cages-section" class="mb-6 hidden">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="font-medium text-blue-900 mb-3">선택된 케이지 목록</h4>
                    <div id="selected-cages-list" class="space-y-2">
                        <!-- 선택된 케이지들이 여기에 표시됩니다 -->
                    </div>
                    <div class="mt-3 pt-3 border-t border-blue-200">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-blue-700">총 선택된 케이지: <span id="total-selected-count">0</span>개</span>
                            <button onclick="clearAllSelections()" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                전체 선택 해제
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 랙 컨테이너 -->
            <div id="racks-container" class="space-y-6">
                <!-- 랙들은 JavaScript로 동적 생성 -->
            </div>

            <div class="flex justify-between items-center mt-6">
                <div class="text-sm text-gray-600">
                    <span id="selected-count">0</span>개 선택됨
                    <span class="text-gray-400 mx-2">|</span>
                    <span class="text-blue-600">여러 랙에서 선택 가능</span>
                </div>
                <div class="space-x-3">
                    <button onclick="clearAllSelections()" class="px-3 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 text-sm">
                        전체 선택 해제
                    </button>
                    <button onclick="closeAssignmentModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                        취소
                    </button>
                    <button onclick="saveAssignment()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        할당 저장
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentAssignment = null;
        let selectedCages = [];

        function openAssignmentModal(approvalNumber, requiredCages, animalName) {
            currentAssignment = { approvalNumber, requiredCages, animalName };
            selectedCages = [];
            
            document.getElementById('approval-number').textContent = approvalNumber;
            document.getElementById('required-cages').textContent = requiredCages;
            document.getElementById('selected-count').textContent = '0';
            
            // 케이지 그리드 생성
            generateCageGrids();
            
            document.getElementById('assignment-modal').classList.remove('hidden');
        }

        function closeAssignmentModal() {
            document.getElementById('assignment-modal').classList.add('hidden');
            currentAssignment = null;
            selectedCages = [];
            document.getElementById('selected-cages-section').classList.add('hidden');
        }


        let allRacksData = <?= json_encode($cageData['cageGridDetails']) ?>;
        let rackStatusData = <?= json_encode($cageData['rackStatus']) ?>;
        let currentFilter = 'all';

        function generateCageGrids() {
            const container = document.getElementById('racks-container');
            container.innerHTML = '';
            
            // 룸 선택 옵션 생성
            populateRoomFilter();
            
            // 모든 랙 표시
            showAllRacks();
        }

        function populateRoomFilter() {
            const roomSelect = document.getElementById('room-select');
            const rooms = [...new Set(rackStatusData.map(rack => rack.room))];
            
            roomSelect.innerHTML = '<option value="">모든 룸</option>';
            rooms.forEach(room => {
                const option = document.createElement('option');
                option.value = room;
                option.textContent = room;
                roomSelect.appendChild(option);
            });
        }

        function showAllRacks() {
            currentFilter = 'all';
            updateTabButtons();
            renderRacks(Object.keys(allRacksData));
        }

        function showFilteredRacks() {
            currentFilter = 'filter';
            updateTabButtons();
            document.getElementById('room-filter').classList.remove('hidden');
            filterRacksByRoom();
        }

        function updateTabButtons() {
            const allTab = document.getElementById('all-racks-tab');
            const filterTab = document.getElementById('filter-tab');
            
            if (currentFilter === 'all') {
                allTab.className = 'flex-1 px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-900 shadow-sm';
                filterTab.className = 'flex-1 px-3 py-2 text-sm font-medium rounded-md text-gray-500 hover:text-gray-700';
                document.getElementById('room-filter').classList.add('hidden');
            } else {
                allTab.className = 'flex-1 px-3 py-2 text-sm font-medium rounded-md text-gray-500 hover:text-gray-700';
                filterTab.className = 'flex-1 px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-900 shadow-sm';
            }
        }

        function filterRacksByRoom() {
            const selectedRoom = document.getElementById('room-select').value;
            let racksToShow = Object.keys(allRacksData);
            
            if (selectedRoom) {
                racksToShow = rackStatusData
                    .filter(rack => rack.room === selectedRoom)
                    .map(rack => rack.rackName);
            }
            
            renderRacks(racksToShow);
        }

        function renderRacks(rackNames) {
            const container = document.getElementById('racks-container');
            container.innerHTML = '';
            
            rackNames.forEach(rackName => {
                const rack = allRacksData[rackName];
                if (!rack) return;
                
                const rackInfo = rackStatusData.find(r => r.rackName === rackName);
                const availableCages = rackInfo ? rackInfo.availableCages : 0;
                
                const rackDiv = document.createElement('div');
                rackDiv.className = 'border border-gray-200 rounded-lg p-4';
                rackDiv.innerHTML = `
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="font-medium text-gray-900">${rackName}</h4>
                        <div class="text-sm text-gray-600">
                            <span class="text-green-600">사용가능: ${availableCages}개</span>
                            <span class="text-gray-400 mx-2">|</span>
                            <span class="text-blue-600">총 ${rack.layout[0] * rack.layout[1]}개</span>
                        </div>
                    </div>
                    <div class="cage-grid" id="rack-${rackName}" style="grid-template-columns: repeat(${rack.layout[0]}, 1fr);">
                        <!-- 케이지 그리드는 아래에서 생성 -->
                    </div>
                `;
                
                container.appendChild(rackDiv);
                
                // 케이지 그리드 생성
                const grid = document.getElementById(`rack-${rackName}`);
                generateRackGrid(grid, rack, rackName);
            });
        }

        function generateRackGrid(grid, rack, rackName) {
            grid.innerHTML = '';
            
            for (let y = 1; y <= rack.layout[1]; y++) {
                for (let x = 1; x <= rack.layout[0]; x++) {
                    const cell = document.createElement('div');
                    cell.className = 'cage-cell empty';
                    cell.dataset.x = x;
                    cell.dataset.y = y;
                    cell.dataset.rack = rackName;
                    
                    // 기존 케이지 정보 확인
                    const cageKey = `${String.fromCharCode(64 + y)}-${x}-${y}`;
                    const existingCage = rack.cages[cageKey];
                    if (existingCage && existingCage.status === 'occupied') {
                        cell.className = 'cage-cell occupied';
                        cell.innerHTML = `
                            <div class="font-medium text-xs">${existingCage.project || 'N/A'}</div>
                            <div class="text-xs">${existingCage.animals}마리</div>
                        `;
                        cell.onclick = null;
                    } else {
                        cell.innerHTML = `${x},${y}`;
                        cell.onclick = () => toggleCageSelection(cell, x, y, rackName);
                    }
                    
                    grid.appendChild(cell);
                }
            }
        }

        function toggleCageSelection(cell, x, y, rackName) {
            // 이미 할당된 케이지는 선택할 수 없음
            if (cell.classList.contains('occupied')) {
                alert('이미 사용 중인 케이지입니다.');
                return;
            }

            if (cell.classList.contains('selected')) {
                // 선택 해제
                cell.classList.remove('selected');
                selectedCages = selectedCages.filter(c => !(c.x === x && c.y === y && c.rack === rackName));
            } else {
                // 선택 추가
                cell.classList.add('selected');
                selectedCages.push({ x, y, rack: rackName });
            }
            
            updateSelectionStatus();
        }

        function updateSelectionStatus() {
            const selectedCount = selectedCages.length;
            const requiredCount = currentAssignment.requiredCages;
            
            document.getElementById('selected-count').textContent = selectedCount;
            document.getElementById('required-count').textContent = requiredCount;
            document.getElementById('total-selected-count').textContent = selectedCount;
            
            // 진행률 표시
            const progress = Math.min((selectedCount / requiredCount) * 100, 100);
            document.getElementById('progress-bar').style.width = progress + '%';
            
            // 상태 메시지 업데이트
            const statusElement = document.getElementById('selection-status');
            if (selectedCount === 0) {
                statusElement.textContent = '케이지를 선택해주세요.';
                statusElement.className = 'text-gray-500';
            } else if (selectedCount < requiredCount) {
                statusElement.textContent = `${requiredCount - selectedCount}개의 케이지가 더 필요합니다.`;
                statusElement.className = 'text-yellow-600';
            } else if (selectedCount === requiredCount) {
                statusElement.textContent = '필요한 케이지 수를 모두 선택했습니다.';
                statusElement.className = 'text-green-600';
            } else {
                statusElement.textContent = `${selectedCount - requiredCount}개의 케이지를 더 선택할 수 있습니다.`;
                statusElement.className = 'text-blue-600';
            }
            
            // 선택된 케이지 목록 업데이트
            updateSelectedCagesList();
        }

        function updateSelectedCagesList() {
            const selectedCagesSection = document.getElementById('selected-cages-section');
            const selectedCagesList = document.getElementById('selected-cages-list');
            
            if (selectedCages.length === 0) {
                selectedCagesSection.classList.add('hidden');
                return;
            }
            
            selectedCagesSection.classList.remove('hidden');
            
            // 룸별로 그룹화
            const groupedByRoom = selectedCages.reduce((groups, cage) => {
                const rackInfo = rackStatusData.find(r => r.rackName === cage.rack);
                const room = rackInfo ? rackInfo.room : 'Unknown';
                const building = rackInfo ? rackInfo.building : 'Unknown';
                
                if (!groups[room]) {
                    groups[room] = {
                        building: building,
                        racks: {}
                    };
                }
                
                if (!groups[room].racks[cage.rack]) {
                    groups[room].racks[cage.rack] = [];
                }
                
                groups[room].racks[cage.rack].push(cage);
                return groups;
            }, {});
            
            // HTML 생성
            let html = '';
            Object.keys(groupedByRoom).forEach(room => {
                const roomData = groupedByRoom[room];
                html += `
                    <div class="border border-blue-200 rounded-lg p-3 bg-white">
                        <div class="flex items-center justify-between mb-2">
                            <h5 class="font-medium text-gray-900">${roomData.building} - ${room}</h5>
                            <span class="text-xs text-gray-500">${Object.values(roomData.racks).flat().length}개 선택</span>
                        </div>
                        <div class="space-y-2">
                `;
                
                Object.keys(roomData.racks).forEach(rackName => {
                    const cages = roomData.racks[rackName];
                    html += `
                        <div class="flex items-center justify-between bg-gray-50 rounded p-2">
                            <div class="flex items-center space-x-2">
                                <span class="font-medium text-sm text-gray-700">${rackName}</span>
                                <span class="text-xs text-gray-500">(${cages.length}개)</span>
                            </div>
                            <div class="flex flex-wrap gap-1">
                    `;
                    
                    cages.forEach(cage => {
                        html += `
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                (${cage.x},${cage.y})
                                <button onclick="removeCageSelection('${cage.rack}', ${cage.x}, ${cage.y})" 
                                        class="ml-1 text-blue-600 hover:text-blue-800">
                                    ×
                                </button>
                            </span>
                        `;
                    });
                    
                    html += `
                            </div>
                        </div>
                    `;
                });
                
                html += `
                        </div>
                    </div>
                `;
            });
            
            selectedCagesList.innerHTML = html;
        }

        function removeCageSelection(rackName, x, y) {
            // 선택된 케이지에서 제거
            selectedCages = selectedCages.filter(c => !(c.x === x && c.y === y && c.rack === rackName));
            
            // UI에서 선택 해제
            const cell = document.querySelector(`[data-rack="${rackName}"][data-x="${x}"][data-y="${y}"]`);
            if (cell) {
                cell.classList.remove('selected');
            }
            
            updateSelectionStatus();
        }

        function clearAllSelections() {
            // 모든 선택된 케이지 해제
            selectedCages.forEach(cage => {
                const cell = document.querySelector(`[data-rack="${cage.rack}"][data-x="${cage.x}"][data-y="${cage.y}"]`);
                if (cell) {
                    cell.classList.remove('selected');
                }
            });
            
            selectedCages = [];
            updateSelectionStatus();
        }

        function saveAssignment() {
            if (selectedCages.length === 0) {
                alert('최소 1개 이상의 케이지를 선택해주세요.');
                return;
            }

            if (selectedCages.length < currentAssignment.requiredCages) {
                const confirmSave = confirm(`현재 ${selectedCages.length}개의 케이지만 선택되었습니다.\n필요한 케이지 수는 ${currentAssignment.requiredCages}개입니다.\n\n부분 할당으로 진행하시겠습니까?\n(나중에 추가 할당 가능)`);
                if (!confirmSave) {
                    return;
                }
            }

            // 할당 정보 수집
            const assignmentInfo = {
                approvalNumber: currentAssignment.approvalNumber,
                projectName: currentAssignment.projectName,
                animalName: currentAssignment.animalName,
                requiredCages: currentAssignment.requiredCages,
                selectedCages: selectedCages.length,
                cages: selectedCages.map(cage => {
                    const rackInfo = rackStatusData.find(r => r.rackName === cage.rack);
                    return {
                        rack: cage.rack,
                        room: rackInfo ? rackInfo.room : 'N/A',
                        building: rackInfo ? rackInfo.building : 'N/A',
                        position: `${cage.rack}-${cage.x}-${cage.y}`,
                        fullLocation: `${rackInfo ? rackInfo.building : 'N/A'} ${rackInfo ? rackInfo.room : 'N/A'} ${cage.rack} (${cage.x},${cage.y})`,
                        x: cage.x,
                        y: cage.y
                    };
                })
            };

            // 할당 완료 처리
            const message = `케이지 할당이 완료되었습니다.\n\n승인번호: ${assignmentInfo.approvalNumber}\n프로젝트: ${assignmentInfo.projectName}\n동물종류: ${assignmentInfo.animalName}\n할당된 케이지: ${assignmentInfo.selectedCages}개\n\n할당된 케이지 위치:\n${assignmentInfo.cages.map(c => c.fullLocation).join('\n')}`;
            
            alert(message);
            
            // 목록에서 제거 (실제로는 서버에 저장)
            closeAssignmentModal();
            
            // 페이지 새로고침 또는 목록 업데이트
            location.reload();
        }

        // 모달 외부 클릭 시 닫기
        document.getElementById('assignment-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAssignmentModal();
            }
        });

        // 케이지 관리자 섹션 표시
        function showCageAdmin() {
            // 케이지 관리 섹션 표시
            document.getElementById('cage-admin-section').classList.remove('hidden');
            
            // 다른 모든 섹션들 숨기기
            const allSections = document.querySelectorAll('main > div > div:not(#cage-admin-section)');
            allSections.forEach(section => {
                if (section.id !== 'cage-admin-section') {
                    section.style.display = 'none';
                }
            });
        }

        // 룸 선택 시 랙 옵션 업데이트
        const adminRoomSelect = document.getElementById('admin-room-select');
        const adminRackSelect = document.getElementById('admin-rack-select');
        const adminRefresh = document.getElementById('admin-refresh');
        const adminTbody = document.getElementById('cage-admin-tbody');

        if (adminRoomSelect) {
            adminRoomSelect.addEventListener('change', function() {
                const room = this.value;
                adminRackSelect.innerHTML = '';
                if (!room) {
                    adminRackSelect.innerHTML = '<option value="">먼저 룸을 선택하세요</option>';
                    adminRackSelect.disabled = true;
                    return;
                }
                const racks = room.startsWith('A') ? ['사용자1-1','사용자1-2','사용자1-3'] : ['사용자2-1','사용자2-2'];
                adminRackSelect.innerHTML = '<option value="">랙을 선택하세요</option>' + racks.map(r=>`<option value="${r}">${r}</option>`).join('');
                adminRackSelect.disabled = false;
            });
        }

        function renderCageAdminTable(room, rack) {
            if (!adminTbody) return;
            if (!room || !rack) {
                adminTbody.innerHTML = '<tr><td class="px-4 py-3 text-gray-500" colspan="8">룸과 랙을 먼저 선택하세요</td></tr>';
                return;
            }
            // 데모 데이터 생성
            const demoCages = Array.from({length: 6}).map((_,i)=>({
                id: `${room}-${rack}-${i+1}`,
                position: `${Math.ceil((i+1)/3)}행 ${((i)%3)+1}열`,
                totalSpace: 20, // 총 케이지 공간
                totalSpaceDisplay: '20(5x4)', // 표시용
                operatingCages: i%2===0 ? 10 : 8, // 운용케이지 수
                availableCages: i%2===0 ? 10 : 12, // 여유 케이지 수
                animalCount: i%3+2, // 동물수
                status: i%2===0 ? '사용중' : '비어있음',
                female: i%3+1,
                male: (i+2)%3+1
            }));
            adminTbody.innerHTML = demoCages.map(c=>`
                <tr>
                    <td class="px-4 py-3 text-sm text-gray-900">${c.id}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${c.position}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${c.totalSpaceDisplay}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${c.operatingCages}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${c.availableCages}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${c.animalCount}</td>
                    <td class="px-4 py-3 text-sm ${c.status==='사용중'?'text-green-700':'text-gray-500'}">${c.status}</td>
                    <td class="px-4 py-3 text-sm">
                        <button class="text-blue-600 hover:text-blue-800" onclick="openCageManagement('${c.id}')">관리</button>
                    </td>
                </tr>
            `).join('');
        }

        if (adminRefresh) {
            adminRefresh.addEventListener('click', function() {
                const room = adminRoomSelect.value;
                const rack = adminRackSelect.value;
                renderCageAdminTable(room, rack);
            });
        }

        function openCageManagement(cageId) {
            alert(`케이지 ${cageId} 관리 기능을 열었습니다.`);
        }
    </script>
</body>
</html>
