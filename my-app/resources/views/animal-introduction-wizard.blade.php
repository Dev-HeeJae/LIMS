<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>동물도입마법사 - 실험동물 자원 정보 관리 시스템</title>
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
        .wizard-step {
            display: none;
        }
        .wizard-step.active {
            display: block;
        }
        .cage-grid {
            display: grid;
            gap: 4px;
        }
        .cage-cell {
            background-color: white;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 8px;
            text-align: center;
            font-size: 10px;
            cursor: pointer;
            transition: all 0.2s;
            min-height: 60px;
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
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .step {
            display: flex;
            align-items: center;
            margin: 0 1rem;
        }
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 0.5rem;
        }
        .step.active .step-number {
            background-color: #3b82f6;
            color: white;
        }
        .step.completed .step-number {
            background-color: #10b981;
            color: white;
        }
        .step:not(.active):not(.completed) .step-number {
            background-color: #e5e7eb;
            color: #6b7280;
        }
        .step-line {
            width: 60px;
            height: 2px;
            background-color: #e5e7eb;
            margin: 0 0.5rem;
        }
        .step.completed + .step-line {
            background-color: #10b981;
        }
        .cage-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        .cage-item {
            border: 3px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        .cage-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #1d4ed8);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        .cage-item:hover {
            border-color: #3b82f6;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        }
        .cage-item:hover::before {
            transform: scaleX(1);
        }
        .cage-item.selected {
            border-color: #3b82f6;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        }
        .cage-item.selected::before {
            transform: scaleX(1);
        }
        .cage-item.occupied {
            border-color: #ef4444;
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            cursor: not-allowed;
            opacity: 0.6;
        }
        .cage-item.occupied:hover {
            transform: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .cage-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #6b7280;
        }
        .cage-item.selected .cage-icon {
            color: #3b82f6;
        }
        .cage-item.occupied .cage-icon {
            color: #ef4444;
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
                    <span class="text-sm text-gray-700">일반사용자</span>
                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                        일반사용자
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
                    <!-- 일반 사용자 메뉴 -->
                    <a href="{{ route('general-user-dashboard') }}" class="sidebar-link">
                        <i class="fas fa-tachometer-alt mr-2"></i>내 케이지 관리
                    </a>
                    <a href="{{ route('animal-introduction-wizard') }}" class="sidebar-link active">
                        <i class="fas fa-magic mr-2"></i>동물도입마법사
                    </a>
                    <a href="{{ route('general-user-dashboard') }}#cage-admin" class="sidebar-link">
                        <i class="fas fa-th-list mr-2"></i>케이지 관리
                    </a>
                    <a href="{{ route('messages.index') }}" class="sidebar-link">
                        <i class="fas fa-envelope mr-2"></i>메시지
                    </a>
                </nav>
                <div id="user-profile" class="p-3 border-t border-gray-600">
                    <p class="font-semibold text-lg">일반사용자</p>
                    <p class="text-sm text-gray-300">일반사용자</p>
                </div>
            </aside>

            <!-- 메인 콘텐츠 -->
            <main class="flex-grow overflow-auto">
                <div class="p-6">
                    <!-- 페이지 헤더 -->
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-gray-900">동물도입마법사</h1>
                        <p class="text-gray-600 mt-1">새로운 동물을 입고시키는 과정을 단계별로 안내합니다</p>
                    </div>

                    <!-- 단계 표시기 -->
                    <div class="step-indicator">
                        <div class="step active" data-step="1">
                            <div class="step-number">1</div>
                            <span>동물 정보 입력</span>
                        </div>
                        <div class="step-line"></div>
                        <div class="step" data-step="2">
                            <div class="step-number">2</div>
                            <span>케이지 선택</span>
                        </div>
                        <div class="step-line"></div>
                        <div class="step" data-step="3">
                            <div class="step-number">3</div>
                            <span>최종 확인</span>
                        </div>
                    </div>

                    <!-- 1단계: 동물 정보 입력 -->
                    <div id="step-1" class="wizard-step active">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">1단계: 동물 정보 입력</h3>
                            <form id="animal-info-form">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">동물 종류 *</label>
                                        <input type="text" id="animal-species" name="species" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               placeholder="예: 마우스, 랫, 토끼, 기니피그 등">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">품종 *</label>
                                        <input type="text" id="animal-strain" name="strain" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               placeholder="예: C57BL/6J, BALB/c, ICR, NOD/SCID 등">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">암컷 수량 *</label>
                                        <input type="number" id="animal-female-quantity" name="female_quantity" required min="0" max="50"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               placeholder="암컷 개수">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">수컷 수량 *</label>
                                        <input type="number" id="animal-male-quantity" name="male_quantity" required min="0" max="50"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               placeholder="수컷 개수">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">생년월일 (DOB)</label>
                                        <input type="date" id="animal-dob" name="dob"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                    
                                </div>
                                <div class="mt-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">추가 정보</label>
                                    <textarea id="animal-notes" name="notes" rows="3"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                              placeholder="동물에 대한 추가 정보나 특이사항을 입력하세요"></textarea>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 2단계: 케이지 선택 -->
                    <div id="step-2" class="wizard-step">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">2단계: 케이지 선택</h3>
                            <p class="text-gray-600 mb-4">담당 케이지 중 하나를 선택하여 동물을 배치하세요</p>
                            
                            <!-- 룸 선택 -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">룸 선택 *</label>
                                <select id="room-select" class="w-full md:w-64 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" onchange="updateRackOptions()">
                                    <option value="">룸을 선택하세요</option>
                                    <option value="A101">연구동 A - 101호</option>
                                    <option value="A102">연구동 A - 102호</option>
                                    <option value="B101">연구동 B - 101호</option>
                                    <option value="B102">연구동 B - 102호</option>
                                </select>
                            </div>
                            
                            <!-- 랙 선택 -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">랙 선택 *</label>
                                <select id="rack-select" class="w-full md:w-64 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" onchange="updateCageList()" disabled>
                                    <option value="">먼저 룸을 선택하세요</option>
                                </select>
                            </div>
                            
                            <!-- 선택된 케이지 표시 (필터 위에) -->
                            <div id="selected-cages-display" class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg hidden">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-sm font-medium text-blue-900">선택된 케이지</h4>
                                        <button onclick="clearAllSelections()" class="text-xs text-red-600 hover:text-red-800 font-medium">
                                            전체 해제
                                        </button>
                                    </div>
                                <div id="selected-cages-list" class="flex flex-wrap gap-2">
                                    <!-- 선택된 케이지들이 여기에 표시됩니다 -->
                                </div>
                            </div>
                            
                            <!-- 케이지 그리드 -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">케이지 선택</label>
                                <div id="cage-list" class="space-y-6">
                                    <div class="text-center text-gray-500 py-8">
                                        먼저 룸과 랙을 선택하세요
                                    </div>
                                </div>
                            </div>
                            
                            <!-- 선택된 케이지별 동물 수량 입력 -->
                            <div id="cage-quantity-input" class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg hidden">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="text-sm font-medium text-blue-900">선택된 케이지별 동물 수량 입력</h4>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm text-blue-700">총 <span id="selected-count">0</span>개 선택</span>
                                        <button onclick="clearAllSelections()" class="text-xs text-red-600 hover:text-red-800 font-medium">
                                            전체 해제
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- 케이지별 수량 입력 영역 (테이블 렌더링) -->
                                <div id="cage-distribution-grid" class="w-full overflow-x-auto">
                                    <!-- 각 케이지별 수량 입력 폼이 여기에 동적으로 생성됩니다 -->
                                </div>
                                </div>
                                
                            <!-- 1단계 입력 정보 표시 -->
                            <div id="animal-info-display" class="mb-4 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                <h4 class="text-sm font-medium text-gray-900 mb-3">입력된 동물 정보</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-600">동물 종류:</span>
                                        <span class="font-medium text-gray-900" id="display-species">-</span>
                                        </div>
                                    <div>
                                        <span class="text-gray-600">품종:</span>
                                        <span class="font-medium text-gray-900" id="display-strain">-</span>
                                        </div>
                                    <div>
                                        <span class="text-gray-600">총 수량:</span>
                                        <span class="font-medium text-gray-900" id="display-total">-</span>
                                        </div>
                                    <div>
                                        <span class="text-gray-600">암컷:</span>
                                        <span class="font-medium text-gray-900" id="display-female">-</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">수컷:</span>
                                        <span class="font-medium text-gray-900" id="display-male">-</span>
                                        </div>
                                    <div>
                                        <span class="text-gray-600">유전형:</span>
                                        <span class="font-medium text-gray-900" id="display-genotype">-</span>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>

                    <!-- 3단계: 최종 확인 -->
                    <div id="step-3" class="wizard-step">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">3단계: 최종 확인</h3>
                            <p class="text-gray-600 mb-6">입력한 정보를 확인하고 입고 절차를 완료하세요</p>
                            
                            <!-- 선택된 정보 요약 -->
                            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                                <h4 class="text-md font-medium text-gray-900 mb-3">입력된 정보</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-500">동물 종류</p>
                                        <p class="font-medium text-gray-900" id="summary-species">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">품종</p>
                                        <p class="font-medium text-gray-900" id="summary-strain">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">암컷 수량</p>
                                        <p class="font-medium text-gray-900" id="summary-female-quantity">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">수컷 수량</p>
                                        <p class="font-medium text-gray-900" id="summary-male-quantity">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">총 수량</p>
                                        <p class="font-medium text-gray-900" id="summary-total-quantity">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">생년월일</p>
                                        <p class="font-medium text-gray-900" id="summary-dob">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">유전형</p>
                                        <p class="font-medium text-gray-900" id="summary-genotype">-</p>
                                    </div>
                                    <div class="md:col-span-2">
                                        <p class="text-sm text-gray-500">선택된 케이지</p>
                                        <div id="summary-cages" class="space-y-1 text-left">
                                            <!-- 선택된 케이지들이 여기에 표시됩니다 -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 네비게이션 버튼 -->
                    <div class="flex justify-between mt-6">
                        <button id="prev-btn" onclick="prevStep()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 hidden">
                            <i class="fas fa-arrow-left mr-2"></i>이전
                        </button>
                        <div class="flex space-x-3">
                            <button id="next-btn" onclick="nextStep()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                다음 <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                            <button id="complete-btn" onclick="completeWizard()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 hidden">
                                <i class="fas fa-check mr-2"></i>입고 완료
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let selectedCages = [];
        let animalData = {};
        let allCages = [];
        let totalAnimalCount = 0;

        // 케이지 데이터 (실제로는 서버에서 가져와야 함)
        const cageData = [
            { id: 'A101-R001-A1', room: 'A101', strain: 'C57BL/6J', count: 5, status: 'available', location: '연구동 A - 101호 - Rack-01' },
            { id: 'A101-R001-A2', room: 'A101', strain: 'C57BL/6J', count: 5, status: 'available', location: '연구동 A - 101호 - Rack-01' },
            { id: 'A101-R001-A3', room: 'A101', strain: 'C57BL/6J', count: 5, status: 'available', location: '연구동 A - 101호 - Rack-01' },
            { id: 'A101-R001-A4', room: 'A101', strain: '사용중', count: 0, status: 'occupied', location: '연구동 A - 101호 - Rack-01' },
            { id: 'A102-R002-B1', room: 'A102', strain: 'BALB/c', count: 5, status: 'available', location: '연구동 A - 102호 - Rack-02' },
            { id: 'A102-R002-B2', room: 'A102', strain: 'BALB/c', count: 5, status: 'available', location: '연구동 A - 102호 - Rack-02' },
            { id: 'A102-R002-B3', room: 'A102', strain: '사용중', count: 0, status: 'occupied', location: '연구동 A - 102호 - Rack-02' },
            { id: 'B101-R003-C1', room: 'B101', strain: 'NOD/SCID', count: 5, status: 'available', location: '연구동 B - 101호 - Rack-03' },
            { id: 'B101-R003-C2', room: 'B101', strain: 'ICR', count: 3, status: 'available', location: '연구동 B - 101호 - Rack-03' },
            { id: 'B101-R003-C3', room: 'B101', strain: '사용중', count: 0, status: 'occupied', location: '연구동 B - 101호 - Rack-03' }
        ];

        document.addEventListener('DOMContentLoaded', function() {
            allCages = [...cageData];
            renderCages();
            
            // 룸 필터 이벤트 (기존 시스템용 - 현재 사용하지 않음)
            const roomFilter = document.getElementById('room-filter');
            if (roomFilter) {
                roomFilter.addEventListener('change', function() {
                const selectedRoom = this.value;
                if (selectedRoom === 'all') {
                    allCages = [...cageData];
                } else {
                    allCages = cageData.filter(cage => cage.room === selectedRoom);
                }
                renderCages();
            });
            }
        });

        function renderCages() {
            const cageGrid = document.getElementById('cage-grid');
            if (!cageGrid) {
                console.log('cage-grid 요소를 찾을 수 없습니다. 이 함수는 더 이상 사용되지 않습니다.');
                return;
            }
            cageGrid.innerHTML = '';

            allCages.forEach(cage => {
                const cageElement = document.createElement('div');
                cageElement.className = `cage-item ${cage.status === 'occupied' ? 'occupied' : ''}`;
                cageElement.dataset.cage = cage.id;
                
                const icon = cage.status === 'occupied' ? 'fas fa-lock' : 'fas fa-cube';
                const statusText = cage.status === 'occupied' ? '사용중' : `${cage.count}마리`;
                
                cageElement.innerHTML = `
                    <div class="cage-icon">
                        <i class="${icon}"></i>
                    </div>
                    <div class="text-sm font-medium text-gray-900">${cage.id}</div>
                    <div class="text-xs text-gray-500 mt-1">${cage.strain}</div>
                    <div class="text-xs text-gray-500">${statusText}</div>
                `;
                
                cageElement.addEventListener('click', function() {
                    if (this.classList.contains('occupied')) return;
                    
                    const cageId = this.dataset.cage;
                    const cageIndex = selectedCages.findIndex(c => c.id === cageId);
                    
                    if (cageIndex > -1) {
                        // 이미 선택된 케이지면 선택 해제
                        selectedCages.splice(cageIndex, 1);
                        this.classList.remove('selected');
                    } else {
                        // 새로운 케이지 선택
                        selectedCages.push(cage);
                        this.classList.add('selected');
                    }
                    
                    // 선택된 케이지 정보 업데이트
                    updateSelectedCagesInfo();
                });
                
                cageGrid.appendChild(cageElement);
            });
        }

        function updateSelectedCagesInfo() {
            console.log('updateSelectedCagesInfo 호출됨, 선택된 케이지 수:', selectedCages.length);
            
            const cageQuantityInput = document.getElementById('cage-quantity-input');
            const selectedCount = document.getElementById('selected-count');
            const cageDistributionGrid = document.getElementById('cage-distribution-grid');
            
            console.log('요소 찾기 결과:', {
                cageQuantityInput: !!cageQuantityInput,
                selectedCount: !!selectedCount,
                cageDistributionGrid: !!cageDistributionGrid
            });
            
            if (!cageQuantityInput || !selectedCount || !cageDistributionGrid) {
                console.error('필요한 DOM 요소를 찾을 수 없습니다');
                return;
            }
            
            selectedCount.textContent = selectedCages.length;
            
            if (selectedCages.length === 0) {
                cageQuantityInput.classList.add('hidden');
                console.log('케이지가 선택되지 않음, 섹션 숨김');
                return;
            }
            
            cageQuantityInput.classList.remove('hidden');
            console.log('케이지 수량 입력 섹션 표시');
            
            // 1단계에서 입력한 정보 가져오기
            const totalFemale = parseInt(document.getElementById('animal-female-quantity').value) || 0;
            const totalMale = parseInt(document.getElementById('animal-male-quantity').value) || 0;
            
            console.log('1단계 정보:', { totalFemale, totalMale });
            
            // 케이지별 입력 테이블 생성 (유전형 포함)
            let tableHtml = '';
            tableHtml += `
                <div class="overflow-x-auto">
                  <table class="w-full table-auto divide-y divide-gray-200">
                    <thead class="bg-blue-50">
                      <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-blue-900">케이지</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-blue-900">위치</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-blue-900">수용량</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-blue-900">암컷</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-blue-900">수컷</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-blue-900">총 수</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-blue-900">유전형</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-blue-900">제거</th>
                      </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 text-sm">
            `;

            selectedCages.forEach((cage, index) => {
                const cageFemale = cage.femaleCount || 0;
                const cageMale = cage.maleCount || 0;
                const cageTotal = cageFemale + cageMale;
                const cageGenotype = cage.genotype || '';

                tableHtml += `
                  <tr class="align-top">
                    <td class="px-4 py-2">
                      <div class="font-medium text-gray-900">${cage.name}</div>
                    </td>
                    <td class="px-4 py-2 text-gray-600">${cage.position}</td>
                    <td class="px-4 py-2 text-gray-900">${cage.capacity}</td>
                    <td class="px-4 py-2">
                      <input type="number" id="cage-${cage.id}-female" min="0" max="${Math.min(totalFemale, cage.capacity)}" value="${cageFemale}" onchange="updateCageDistribution('${cage.id}', 'female', this.value)" class="w-24 text-left px-2 py-1 border border-gray-300 rounded text-sm focus:ring-1 focus:ring-blue-500">
                    </td>
                    <td class="px-4 py-2">
                      <input type="number" id="cage-${cage.id}-male" min="0" max="${Math.min(totalMale, cage.capacity)}" value="${cageMale}" onchange="updateCageDistribution('${cage.id}', 'male', this.value)" class="w-24 text-left px-2 py-1 border border-gray-300 rounded text-sm focus:ring-1 focus:ring-blue-500">
                    </td>
                    <td class="px-4 py-2">
                      <input type="number" id="cage-${cage.id}-total" min="0" max="${cage.capacity}" value="${cageTotal}" onchange="updateCageDistribution('${cage.id}', 'total', this.value)" class="w-24 text-left px-2 py-1 border border-gray-300 rounded text-sm focus:ring-1 focus:ring-blue-500">
                    </td>
                    <td class="px-4 py-2">
                      <div class="flex space-x-3">
                        <label class="flex items-center text-xs">
                          <input type="radio" name="cage-${cage.id}-genotype" value="wild" ${cageGenotype === 'wild' ? 'checked' : ''} onchange="updateCageDistribution('${cage.id}', 'genotype', this.value)" class="mr-1">
                          <span class="text-xs">와일드</span>
                        </label>
                        <label class="flex items-center text-xs">
                          <input type="radio" name="cage-${cage.id}-genotype" value="hetero" ${cageGenotype === 'hetero' ? 'checked' : ''} onchange="updateCageDistribution('${cage.id}', 'genotype', this.value)" class="mr-1">
                          <span class="text-xs">헤테로</span>
                        </label>
                        <label class="flex items-center text-xs">
                          <input type="radio" name="cage-${cage.id}-genotype" value="homo" ${cageGenotype === 'homo' ? 'checked' : ''} onchange="updateCageDistribution('${cage.id}', 'genotype', this.value)" class="mr-1">
                          <span class="text-xs">호모</span>
                        </label>
                      </div>
                    </td>
                    <td class="px-4 py-2">
                      <button onclick="removeCageSelection('${cage.id}')" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-times"></i>
                      </button>
                    </td>
                  </tr>
                `;
            });

            tableHtml += `
                    </tbody>
                  </table>
                </div>
            `;

            cageDistributionGrid.innerHTML = tableHtml;
            console.log('케이지 입력 테이블 업데이트 완료');
        }

        // 룸 → 랙 → 케이지 선택 함수들
        function updateRackOptions() {
            const roomSelect = document.getElementById('room-select');
            const rackSelect = document.getElementById('rack-select');
            const cageList = document.getElementById('cage-list');
            
            // 랙과 케이지 선택 초기화
            rackSelect.innerHTML = '<option value="">먼저 룸을 선택하세요</option>';
            rackSelect.disabled = true;
            cageList.innerHTML = '<div class="text-center text-gray-500 py-8">먼저 룸과 랙을 선택하세요</div>';
            
            if (roomSelect.value) {
                rackSelect.disabled = false;
                rackSelect.innerHTML = '<option value="">랙을 선택하세요</option>';
                
                // 룸별 랙 옵션 추가
                const rackOptions = {
                    'A101': [
                        { value: 'A101-R001', text: 'A101 R001' },
                        { value: 'A101-R002', text: 'A101 R002' },
                        { value: 'A101-R003', text: 'A101 R003' }
                    ],
                    'A102': [
                        { value: 'A102-R001', text: 'A102 R001' },
                        { value: 'A102-R002', text: 'A102 R002' }
                    ],
                    'B101': [
                        { value: 'B101-R001', text: 'B101 R001' },
                        { value: 'B101-R002', text: 'B101 R002' },
                        { value: 'B101-R003', text: 'B101 R003' }
                    ],
                    'B102': [
                        { value: 'B102-R001', text: 'B102 R001' },
                        { value: 'B102-R002', text: 'B102 R002' }
                    ]
                };
                
                const options = rackOptions[roomSelect.value] || [];
                options.forEach(option => {
                    const optionElement = document.createElement('option');
                    optionElement.value = option.value;
                    optionElement.textContent = option.text;
                    rackSelect.appendChild(optionElement);
                });
            }
        }
        
        function updateCageList() {
            const rackSelect = document.getElementById('rack-select');
            const cageList = document.getElementById('cage-list');
            
            if (!rackSelect.value) {
                cageList.innerHTML = '<div class="text-center text-gray-500 py-8">먼저 룸과 랙을 선택하세요</div>';
                return;
            }
            
            // 랙별 케이지 데이터
            const cageData = {
                'A101-R001': [
                    { id: 'A101-R001-A1', name: 'A101 R001-A1', position: '1x3', capacity: 6, status: 'available' },
                    { id: 'A101-R001-A2', name: 'A101 R001-A2', position: '2x3', capacity: 6, status: 'available' },
                    { id: 'A101-R001-A3', name: 'A101 R001-A3', position: '3x3', capacity: 6, status: 'occupied' }
                ],
                'A101-R002': [
                    { id: 'A101-R002-B1', name: 'A101 R002-B1', position: '1x2', capacity: 4, status: 'available' },
                    { id: 'A101-R002-B2', name: 'A101 R002-B2', position: '2x2', capacity: 4, status: 'available' }
                ],
                'A101-R003': [
                    { id: 'A101-R003-C1', name: 'A101 R003-C1', position: '1x4', capacity: 8, status: 'available' },
                    { id: 'A101-R003-C2', name: 'A101 R003-C2', position: '2x4', capacity: 8, status: 'available' }
                ],
                'A102-R001': [
                    { id: 'A102-R001-D1', name: 'A102 R001-D1', position: '1x3', capacity: 6, status: 'available' },
                    { id: 'A102-R001-D2', name: 'A102 R001-D2', position: '2x3', capacity: 6, status: 'available' }
                ],
                'A102-R002': [
                    { id: 'A102-R002-E1', name: 'A102 R002-E1', position: '1x2', capacity: 4, status: 'available' },
                    { id: 'A102-R002-E2', name: 'A102 R002-E2', position: '2x2', capacity: 4, status: 'occupied' }
                ],
                'B101-R001': [
                    { id: 'B101-R001-F1', name: 'B101 R001-F1', position: '1x5', capacity: 10, status: 'available' },
                    { id: 'B101-R001-F2', name: 'B101 R001-F2', position: '2x5', capacity: 10, status: 'available' }
                ],
                'B101-R002': [
                    { id: 'B101-R002-G1', name: 'B101 R002-G1', position: '1x4', capacity: 8, status: 'available' },
                    { id: 'B101-R002-G2', name: 'B101 R002-G2', position: '2x4', capacity: 8, status: 'occupied' }
                ],
                'B101-R003': [
                    { id: 'B101-R003-H1', name: 'B101 R003-H1', position: '1x3', capacity: 6, status: 'available' },
                    { id: 'B101-R003-H2', name: 'B101 R003-H2', position: '2x3', capacity: 6, status: 'available' }
                ],
                'B102-R001': [
                    { id: 'B102-R001-I1', name: 'B102 R001-I1', position: '1x6', capacity: 12, status: 'available' },
                    { id: 'B102-R001-I2', name: 'B102 R001-I2', position: '2x6', capacity: 12, status: 'available' }
                ],
                'B102-R002': [
                    { id: 'B102-R002-J1', name: 'B102 R002-J1', position: '1x4', capacity: 8, status: 'available' },
                    { id: 'B102-R002-J2', name: 'B102 R002-J2', position: '2x4', capacity: 8, status: 'occupied' }
                ]
            };
            
            const cages = cageData[rackSelect.value] || [];
            let html = '';
            
            if (cages.length === 0) {
                html = '<div class="text-center text-gray-500 py-8">사용 가능한 케이지가 없습니다</div>';
            } else {
                // 랙별로 케이지 그리드 생성
                const rackName = rackSelect.value;
                const availableCages = cages.filter(c => c.status === 'available').length;
                const totalCages = cages.length;
                
                html = `
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-medium text-gray-900">${rackName}</h4>
                            <div class="text-sm text-gray-600">
                                <span class="text-green-600">사용가능: ${availableCages}개</span>
                                <span class="text-gray-400 mx-2">|</span>
                                <span class="text-blue-600">총 ${totalCages}개</span>
                            </div>
                        </div>
                        <div class="cage-grid" id="rack-${rackName}" style="grid-template-columns: repeat(4, 1fr); gap: 4px;">
                `;
                
                // 케이지 그리드 생성 (4열로 배치)
                for (let i = 0; i < cages.length; i++) {
                    const cage = cages[i];
                    const isSelected = selectedCages.some(c => c.id === cage.id);
                    const statusClass = cage.status === 'available' ? 'bg-green-50 border-green-200' : 'bg-yellow-50 border-yellow-200';
                    const selectedClass = isSelected ? 'ring-2 ring-blue-500 bg-blue-50' : '';
                
                html += `
                        <div class="cage-cell ${statusClass} ${selectedClass}" 
                             onclick="toggleCageSelection('${cage.id}', '${cage.name}', '${cage.position}', ${cage.capacity}, '${cage.status}')">
                            <div class="text-xs text-gray-600 mb-1">C57BL/6NTac,6마리, 암, 연결과제:Xx000000</div>
                            <div class="text-xs text-gray-600 mb-1">C57BL/6NTac,6마리, 수, 연결과제:Xx000000</div>
                            <div class="text-xs text-red-600 font-medium">${cage.position}, 입력</div>
                            ${isSelected ? '<div class="mt-1"><i class="fas fa-check-circle text-blue-600 text-xs"></i></div>' : ''}
                        </div>
                    `;
                }
                
                html += '</div></div>';
            }
            
            cageList.innerHTML = html;
        }
        
        function toggleCageSelection(cageId, cageName, position, capacity, status) {
            console.log('케이지 선택 토글:', { cageId, cageName, position, capacity, status });
            
            if (status !== 'available') {
                alert('사용중인 케이지는 선택할 수 없습니다.');
                return;
            }
            
            const existingIndex = selectedCages.findIndex(c => c.id === cageId);
            console.log('기존 선택된 케이지 인덱스:', existingIndex);
            
            if (existingIndex > -1) {
                // 이미 선택된 경우 제거
                selectedCages.splice(existingIndex, 1);
                console.log('케이지 선택 해제, 현재 선택된 케이지 수:', selectedCages.length);
            } else {
                // 새로 선택하는 경우 추가
                selectedCages.push({
                    id: cageId,
                    name: cageName,
                    position: position,
                    capacity: capacity,
                    animalCount: 0,
                    femaleCount: 0,
                    maleCount: 0
                });
                console.log('케이지 선택 추가, 현재 선택된 케이지 수:', selectedCages.length);
            }
            
            updateCageList(); // UI 업데이트
            updateSelectedCagesDisplay(); // 선택된 케이지 표시 업데이트
        }
        
        function updateSelectedCagesDisplay() {
            console.log('updateSelectedCagesDisplay 호출됨, 선택된 케이지 수:', selectedCages.length);
            
            const animalInfoDisplay = document.getElementById('animal-info-display');
            const cageQuantityInput = document.getElementById('cage-quantity-input');
            
            console.log('요소 찾기 결과:', {
                animalInfoDisplay: !!animalInfoDisplay,
                cageQuantityInput: !!cageQuantityInput
            });
            
            if (selectedCages.length === 0) {
                if (animalInfoDisplay) animalInfoDisplay.classList.add('hidden');
                if (cageQuantityInput) cageQuantityInput.classList.add('hidden');
                console.log('케이지가 선택되지 않음, 섹션들 숨김');
                return;
            }
            
            if (animalInfoDisplay) animalInfoDisplay.classList.remove('hidden');
            if (cageQuantityInput) cageQuantityInput.classList.remove('hidden');
            console.log('섹션들 표시');
            
            // 1단계에서 입력한 정보 표시
            updateAnimalInfoDisplay();
            
            // 선택된 케이지별 수량 입력 표시
            updateSelectedCagesInfo();
        }
        
        function updateCageDistributionList() {
            const distributionList = document.getElementById('cage-distribution-list');
            const totalAnimals = totalAnimalCount;
            const femaleCount = parseInt(document.getElementById('animal-female-quantity').value) || 0;
            const maleCount = parseInt(document.getElementById('animal-male-quantity').value) || 0;
            
            let html = '';
            selectedCages.forEach((cage, index) => {
                const cageFemale = cage.femaleCount || 0;
                const cageMale = cage.maleCount || 0;
                const cageTotal = cageFemale + cageMale;
                    
                    html += `
                    <div class="bg-white border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-3">
                            <h6 class="font-medium text-gray-900">${cage.name} (${cage.position})</h6>
                            <span class="text-sm text-gray-500">수용량: ${cage.capacity}마리</span>
                            </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">암컷 수</label>
                                <input type="number" 
                                       id="cage-${cage.id}-female" 
                                       min="0" 
                                       max="${Math.min(femaleCount, cage.capacity)}"
                                       value="${cageFemale}"
                                       onchange="updateCageDistribution('${cage.id}', 'female', this.value)"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">수컷 수</label>
                                <input type="number" 
                                       id="cage-${cage.id}-male" 
                                       min="0" 
                                       max="${Math.min(maleCount, cage.capacity)}"
                                       value="${cageMale}"
                                       onchange="updateCageDistribution('${cage.id}', 'male', this.value)"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">총 수</label>
                                <input type="number" 
                                       id="cage-${cage.id}-total" 
                                       min="0" 
                                       max="${cage.capacity}"
                                       value="${cageTotal}"
                                       onchange="updateCageDistribution('${cage.id}', 'total', this.value)"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                            </div>
                        </div>
                        <div class="mt-2 text-xs text-gray-500">
                            남은 암컷: <span id="remaining-female-${cage.id}">${femaleCount - getTotalFemaleDistributed()}</span>마리 | 
                            남은 수컷: <span id="remaining-male-${cage.id}">${maleCount - getTotalMaleDistributed()}</span>마리
                        </div>
                    </div>
                `;
            });
            
            distributionList.innerHTML = html;
            updateDistributionInfo();
        }
        
        function updateCageDistribution(cageId, type, value) {
            const cage = selectedCages.find(c => c.id === cageId);
            if (!cage) return;
            
            const numValue = parseInt(value) || 0;
            
            if (type === 'female') {
                cage.femaleCount = numValue;
            } else if (type === 'male') {
                cage.maleCount = numValue;
            } else if (type === 'total') {
                // 총 수가 변경되면 암컷/수컷 비율 유지
                const currentTotal = (cage.femaleCount || 0) + (cage.maleCount || 0);
                if (currentTotal > 0) {
                    const ratio = numValue / currentTotal;
                    cage.femaleCount = Math.round((cage.femaleCount || 0) * ratio);
                    cage.maleCount = Math.round((cage.maleCount || 0) * ratio);
                } else {
                    cage.femaleCount = 0;
                    cage.maleCount = 0;
                }
            } else if (type === 'genotype') {
                cage.genotype = value;
            }
            
            // 다른 입력 필드들 동기화
            const femaleInput = document.getElementById(`cage-${cageId}-female`);
            const maleInput = document.getElementById(`cage-${cageId}-male`);
            const totalInput = document.getElementById(`cage-${cageId}-total`);
            
            if (femaleInput) femaleInput.value = cage.femaleCount || 0;
            if (maleInput) maleInput.value = cage.maleCount || 0;
            if (totalInput) totalInput.value = (cage.femaleCount || 0) + (cage.maleCount || 0);
            
            // 라디오 버튼 동기화
            const genotypeRadios = document.querySelectorAll(`input[name="cage-${cageId}-genotype"]`);
            genotypeRadios.forEach(radio => {
                radio.checked = radio.value === cage.genotype;
            });
            
            // 남은 수량 업데이트
            updateRemainingCounts();
        }
        
        function getTotalFemaleDistributed() {
            return selectedCages.reduce((sum, cage) => sum + (cage.femaleCount || 0), 0);
        }
        
        function getTotalMaleDistributed() {
            return selectedCages.reduce((sum, cage) => sum + (cage.maleCount || 0), 0);
        }
        
        function updateRemainingCounts() {
            const totalFemale = parseInt(document.getElementById('animal-female-quantity').value) || 0;
            const totalMale = parseInt(document.getElementById('animal-male-quantity').value) || 0;
            
            const distributedFemale = getTotalFemaleDistributed();
            const distributedMale = getTotalMaleDistributed();
            
            selectedCages.forEach(cage => {
                const remainingFemaleEl = document.getElementById(`remaining-female-${cage.id}`);
                const remainingMaleEl = document.getElementById(`remaining-male-${cage.id}`);
                
                if (remainingFemaleEl) {
                    remainingFemaleEl.textContent = Math.max(0, totalFemale - distributedFemale);
                }
                if (remainingMaleEl) {
                    remainingMaleEl.textContent = Math.max(0, totalMale - distributedMale);
                }
            });
        }
        
        function updateDistributionInfo() {
            // 분배 정보 섹션이 제거되었으므로 이 함수는 더 이상 사용하지 않음
            console.log('분배 정보 업데이트 (섹션 제거됨)');
        }
        
        function updateAnimalInfoDisplay() {
            // 1단계에서 입력한 정보 가져오기
            const species = document.getElementById('animal-species').value;
            const strain = document.getElementById('animal-strain').value;
            const femaleQuantity = document.getElementById('animal-female-quantity').value;
            const maleQuantity = document.getElementById('animal-male-quantity').value;
            const genotype = '';
            
            const total = (parseInt(femaleQuantity) || 0) + (parseInt(maleQuantity) || 0);
            
            // 표시 업데이트
            document.getElementById('display-species').textContent = species || '-';
            document.getElementById('display-strain').textContent = strain || '-';
            document.getElementById('display-total').textContent = total + '마리';
            document.getElementById('display-female').textContent = (femaleQuantity || 0) + '마리';
            document.getElementById('display-male').textContent = (maleQuantity || 0) + '마리';
            document.getElementById('display-genotype').textContent = '-';
            
            // 전역 변수 업데이트
            totalAnimalCount = total;
        }

        function removeCageSelection(cageId) {
            const cageIndex = selectedCages.findIndex(c => c.id === cageId);
            if (cageIndex > -1) {
                selectedCages.splice(cageIndex, 1);
                
                // UI에서 선택 해제
                const cageElement = document.querySelector(`[data-cage="${cageId}"]`);
                if (cageElement) {
                    cageElement.classList.remove('selected');
                }
                
                updateSelectedCagesInfo();
            }
        }

        function clearAllSelections() {
            selectedCages = [];
            updateCageList(); // 케이지 리스트 UI 업데이트
            updateSelectedCagesDisplay(); // 선택된 케이지 표시 업데이트
            updateSelectedCagesInfo(); // 기존 정보 업데이트
        }

        function updateCageAnimalCount(cageId, count) {
            const cage = selectedCages.find(c => c.id === cageId);
            if (cage) {
                const maxCount = Math.min(cage.count, totalAnimalCount);
                const newCount = Math.min(Math.max(0, parseInt(count) || 0), maxCount);
                cage.animalCount = newCount;
            }
        }

        function updateDistributionInfo() {
            // 분배 정보 섹션이 제거되었으므로 이 함수는 더 이상 사용하지 않음
            console.log('분배 정보 업데이트 (섹션 제거됨)');
        }

        function nextStep() {
            if (currentStep < 3) {
                // 현재 단계 검증
                if (currentStep === 1 && !validateStep1()) {
                    return;
                }
                if (currentStep === 2 && !validateStep2()) {
                    return;
                }

                // 다음 단계로 이동
                document.getElementById(`step-${currentStep}`).classList.remove('active');
                document.querySelector(`[data-step="${currentStep}"]`).classList.remove('active');
                
                currentStep++;
                
                document.getElementById(`step-${currentStep}`).classList.add('active');
                document.querySelector(`[data-step="${currentStep}"]`).classList.add('active');
                
                // 이전 단계 완료 표시
                document.querySelector(`[data-step="${currentStep - 1}"]`).classList.add('completed');
                
                updateNavigation();
                
                // 2단계에서 동물 정보 표시 업데이트
                if (currentStep === 2) {
                    updateAnimalInfoDisplay();
                }
                
                // 3단계에서 정보 요약 업데이트
                if (currentStep === 3) {
                    updateSummary();
                }
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                document.getElementById(`step-${currentStep}`).classList.remove('active');
                document.querySelector(`[data-step="${currentStep}"]`).classList.remove('active');
                
                currentStep--;
                
                document.getElementById(`step-${currentStep}`).classList.add('active');
                document.querySelector(`[data-step="${currentStep}"]`).classList.add('active');
                
                // 완료 표시 제거
                document.querySelector(`[data-step="${currentStep + 1}"]`).classList.remove('completed');
                
                updateNavigation();
            }
        }

        function updateNavigation() {
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const completeBtn = document.getElementById('complete-btn');
            
            prevBtn.classList.toggle('hidden', currentStep === 1);
            nextBtn.classList.toggle('hidden', currentStep === 3);
            completeBtn.classList.toggle('hidden', currentStep !== 3);
        }

        function validateStep1() {
            const species = document.getElementById('animal-species').value;
            const strain = document.getElementById('animal-strain').value;
            const femaleQuantity = document.getElementById('animal-female-quantity').value;
            const maleQuantity = document.getElementById('animal-male-quantity').value;
            
            if (!species || !strain || (!femaleQuantity && !maleQuantity)) {
                alert('필수 항목을 모두 입력해주세요. (암컷과 수컷 중 최소 하나는 입력해야 합니다)');
                return false;
            }
            
            const femaleCount = parseInt(femaleQuantity) || 0;
            const maleCount = parseInt(maleQuantity) || 0;
            const totalCount = femaleCount + maleCount;
            
            if (totalCount === 0) {
                alert('암컷과 수컷 중 최소 하나는 1마리 이상 입력해주세요.');
                return false;
            }
            
            if (totalCount > 50) {
                alert('총 동물 수는 50마리를 초과할 수 없습니다.');
                return false;
            }
            
            // 데이터 저장
            animalData = {
                species: species,
                strain: strain,
                femaleQuantity: femaleCount,
                maleQuantity: maleCount,
                totalQuantity: totalCount,
                dob: document.getElementById('animal-dob').value,
                genotype: '',
                notes: document.getElementById('animal-notes').value
            };
            
            // 총 동물 수량 저장
            totalAnimalCount = totalCount;
            
            return true;
        }

        function validateStep2() {
            // 케이지 선택 검증
            if (selectedCages.length === 0) {
                alert('최소 하나의 케이지를 선택해주세요.');
                return false;
            }
            
            // 1단계에서 입력한 동물 정보 검증
            const species = document.getElementById('animal-species').value;
            const strain = document.getElementById('animal-strain').value;
            const femaleQuantity = document.getElementById('animal-female-quantity').value;
            const maleQuantity = document.getElementById('animal-male-quantity').value;
            
            if (!species.trim()) {
                alert('1단계에서 동물 종류를 입력해주세요.');
                return false;
            }
            
            if (!strain.trim()) {
                alert('1단계에서 품종을 입력해주세요.');
                return false;
            }
            
            const female = parseInt(femaleQuantity) || 0;
            const male = parseInt(maleQuantity) || 0;
            const total = female + male;
            
            if (total < 1) {
                alert('1단계에서 총 동물 수를 1마리 이상 입력해주세요.');
                return false;
            }
            
            // 케이지별 분배 검증
            const distributedFemale = getTotalFemaleDistributed();
            const distributedMale = getTotalMaleDistributed();
            const distributedTotal = distributedFemale + distributedMale;
            
            if (distributedTotal === 0) {
                alert('각 케이지에 배치할 동물 수를 입력해주세요.');
                return false;
            }
            
            if (distributedTotal !== total) {
                alert(`총 동물 수(${total}마리)와 분배된 수(${distributedTotal}마리)가 일치하지 않습니다.`);
                return false;
            }
            
            if (distributedFemale !== female) {
                alert(`암컷 수(${female}마리)와 분배된 암컷 수(${distributedFemale}마리)가 일치하지 않습니다.`);
                return false;
            }
            
            if (distributedMale !== male) {
                alert(`수컷 수(${male}마리)와 분배된 수컷 수(${distributedMale}마리)가 일치하지 않습니다.`);
                return false;
            }
            
            // 전역 변수에 저장
            totalAnimalCount = total;
            
            return true;
        }

        function updateSummary() {
            // 1단계에서 입력한 동물 정보 사용
            const species = document.getElementById('animal-species').value;
            const strain = document.getElementById('animal-strain').value;
            const femaleQuantity = document.getElementById('animal-female-quantity').value;
            const maleQuantity = document.getElementById('animal-male-quantity').value;
            const dob = document.getElementById('animal-dob').value;
            const genotype = '';
            
            const total = (parseInt(femaleQuantity) || 0) + (parseInt(maleQuantity) || 0);
            
            document.getElementById('summary-species').textContent = species || '-';
            document.getElementById('summary-strain').textContent = strain || '-';
            document.getElementById('summary-female-quantity').textContent = (femaleQuantity || 0) + '마리';
            document.getElementById('summary-male-quantity').textContent = (maleQuantity || 0) + '마리';
            document.getElementById('summary-total-quantity').textContent = total + '마리';
            document.getElementById('summary-dob').textContent = dob || '-';
            document.getElementById('summary-genotype').textContent = '-';
            
            // 선택된 케이지들의 상세 정보 표로 표시 (유전형 포함)
            const summaryCages = document.getElementById('summary-cages');
            if (selectedCages.length === 0) {
                summaryCages.innerHTML = '<p class="text-gray-500">선택된 케이지가 없습니다.</p>';
                return;
            }

            let html = '';
            html += `
              <div class="overflow-x-auto text-left">
                <table class="w-full table-auto divide-y divide-gray-200 text-left">
                  <thead class="bg-gray-100">
                    <tr>
                      <th class="px-4 py-2 text-xs font-medium text-gray-700">케이지</th>
                      <th class="px-4 py-2 text-xs font-medium text-gray-700">위치</th>
                      <th class="px-4 py-2 text-xs font-medium text-gray-700">수용량</th>
                      <th class="px-4 py-2 text-xs font-medium text-gray-700">암컷</th>
                      <th class="px-4 py-2 text-xs font-medium text-gray-700">수컷</th>
                      <th class="px-4 py-2 text-xs font-medium text-gray-700">총 수</th>
                      <th class="px-4 py-2 text-xs font-medium text-gray-700">유전형</th>
                    </tr>
                  </thead>
                  <tbody class="bg-white divide-y divide-gray-200 text-sm">
            `;

            selectedCages.forEach(cage => {
                const femaleCount = cage.femaleCount || 0;
                const maleCount = cage.maleCount || 0;
                const totalCount = femaleCount + maleCount;
                const genotypeLabel = cage.genotype === 'wild' ? '와일드'
                  : cage.genotype === 'hetero' ? '헤테로'
                  : cage.genotype === 'homo' ? '호모'
                  : '-';

                html += `
                  <tr class="align-top">
                    <td class="px-4 py-2 font-medium text-gray-900">${cage.name}</td>
                    <td class="px-4 py-2 text-gray-600">${cage.position}</td>
                    <td class="px-4 py-2 text-gray-900">${cage.capacity}</td>
                    <td class="px-4 py-2 text-gray-900">${femaleCount}</td>
                    <td class="px-4 py-2 text-gray-900">${maleCount}</td>
                    <td class="px-4 py-2 text-gray-900">${totalCount}</td>
                    <td class="px-4 py-2 text-gray-900">${genotypeLabel}</td>
                  </tr>
                `;
            });

            html += `
                  </tbody>
                </table>
              </div>
            `;

            summaryCages.innerHTML = html;
        }

        function completeWizard() {
            if (selectedCages.length === 0) {
                alert('최소 하나의 케이지를 선택해주세요.');
                return;
            }
            
            const distributed = selectedCages.reduce((sum, cage) => sum + (cage.animalCount || 0), 0);
            if (distributed === 0) {
                alert('각 케이지에 배치할 동물 수를 입력해주세요.');
                return;
            }
            
            const cageList = selectedCages.map(cage => 
                `${cage.id} (${cage.location}) - ${cage.animalCount || 0}마리`
            ).join('\n');
            const confirmMessage = `입고 절차를 완료하시겠습니까?\n\n선택된 케이지:\n${cageList}\n\n총 분배된 동물 수: ${distributed}마리`;
            
            if (confirm(confirmMessage)) {
                // 실제로는 서버에 데이터 전송
                alert(`동물 입고가 완료되었습니다!\n\n${selectedCages.length}개의 케이지에 총 ${distributed}마리의 동물이 배치되었습니다.`);
                // 메인 페이지로 이동
                window.location.href = '/general-user-dashboard';
            }
        }
    </script>
</body>
</html>
