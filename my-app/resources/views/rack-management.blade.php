<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>랙 관리 - 실험동물 자원 정보 관리 시스템</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/treemap.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { background-color: #253140; min-width: 256px; width: 256px; }
        .sidebar-link { 
            display: block; padding: 0.75rem 1.25rem; border-radius: 0.375rem;
            transition: background-color 0.2s; cursor: pointer; color: white; text-decoration: none;
        }
        .sidebar-link:hover { background-color: rgba(255, 255, 255, 0.1); color: white; }
        .sidebar-link.active { background-color: rgba(255, 255, 255, 0.2); color: white; font-weight: 500; }
        .tab-button { 
            padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: 500; 
            transition: all 0.2s; cursor: pointer; border: 2px solid transparent;
        }
        .tab-button.active { 
            background-color: #3b82f6; color: white; border-color: #3b82f6;
        }
        .tab-button.inactive { 
            background-color: #f3f4f6; color: #6b7280; border-color: #e5e7eb;
        }
        .tab-button.inactive:hover { 
            background-color: #e5e7eb; color: #374151;
        }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .cage-cell-matrix {
            background-color: white;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 6px;
            text-align: center;
            font-size: 9px;
            cursor: pointer;
            transition: all 0.2s;
            min-height: 60px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            line-height: 1.2;
        }
        .cage-cell-matrix:hover {
            background-color: #f3f4f6;
            border-color: #3b82f6;
        }
        .cage-cell-matrix.selected {
            background-color: #3b82f6;
            color: white;
            border-color: #1d4ed8;
        }
        .cage-cell-matrix.empty {
            background-color: #f9fafb;
            color: #9ca3af;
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
                    <a href="{{ route('rack-management') }}" class="sidebar-link active">
                        <i class="fas fa-layer-group mr-2"></i>랙 관리
                    </a>
                    <a href="{{ route('approval-number-management') }}" class="sidebar-link">
                        <i class="fas fa-file-alt mr-2"></i>동물실험승인번호 관리
                    </a>
                    <a href="{{ route('cage-distribution') }}" class="sidebar-link">
                        <i class="fas fa-cube mr-2"></i>케이지 배분
                    </a>
                    <a href="{{ route('general-user-dashboard') }}" class="sidebar-link">
                        <i class="fas fa-user mr-2"></i>일반사용자 대시보드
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
                        <h1 class="text-2xl font-bold text-gray-900">랙 관리</h1>
                        <p class="text-gray-600 mt-1">랙 현황 조회 및 랙 생성/이동/폐기 관리</p>
                    </div>

                    <!-- 탭 메뉴 -->
                    <div class="mb-6">
                        <div class="flex space-x-4">
                            <button id="rack-status-tab" class="tab-button active">
                                <i class="fas fa-chart-bar mr-2"></i>랙 현황
                            </button>
                            <button id="rack-operations-tab" class="tab-button inactive">
                                <i class="fas fa-cogs mr-2"></i>랙 생성/이동/폐기
                            </button>
                            <button id="cage-assignment-tab" class="tab-button inactive">
                                <i class="fas fa-cube mr-2"></i>케이지 할당
                            </button>
                        </div>
                    </div>

                    <!-- 랙 현황 탭 -->
                    <div id="rack-status-content" class="tab-content active">
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <div class="flex justify-between items-center">
                                <h3 class="text-lg font-medium text-gray-900">랙 현황</h3>
                                    <div class="flex items-center space-x-4">
                                        <!-- 룸별 필터 -->
                                        <div class="flex items-center space-x-2">
                                            <label class="text-sm font-medium text-gray-700">룸 필터:</label>
                                            <select id="room-filter" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="all">전체 룸</option>
                                                <option value="L1-101">L1-101</option>
                                                <option value="L1-102">L1-102</option>
                                                <option value="L1-103">L1-103</option>
                                                <option value="L2-201">L2-201</option>
                                                <option value="L2-202">L2-202</option>
                                                <option value="L2-203">L2-203</option>
                                                <option value="L3-301">L3-301</option>
                                                <option value="L3-302">L3-302</option>
                                            </select>
                                        </div>
                                        <!-- 검색 -->
                                        <div class="flex items-center space-x-2">
                                            <input type="text" id="search-input" placeholder="랙 이름 검색..." 
                                                   class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <button id="search-btn" class="px-3 py-1 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-blue-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">랙이름</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">건물</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">룸</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">총 케이지 공간</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">운용 케이지 수</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">여유 케이지 수</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">상태</th>
                                        </tr>
                                    </thead>
                                    <tbody id="rack-table-body" class="bg-white divide-y divide-gray-200">
                                        <!-- 랙 데이터가 여기에 동적으로 로드됩니다 -->
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- 페이징 네비게이션 -->
                            <div class="px-6 py-4 border-t border-gray-200">
                                <div class="flex items-center justify-between">
                                    <!-- 페이지당 표시 항목 수 (왼쪽) -->
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm text-gray-700">페이지당 표시:</span>
                                        <select id="items-per-page" class="px-2 py-1 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500">
                                            <option value="10">10개</option>
                                            <option value="20" selected>20개</option>
                                            <option value="50">50개</option>
                                            <option value="100">100개</option>
                                        </select>
                                    </div>
                                    
                                    <!-- 페이징 컨트롤 (가운데) -->
                                    <div class="flex flex-col items-center space-y-2">
                                        <!-- 페이지 정보 -->
                                        <span id="pagination-info" class="text-sm text-gray-700">1-20 / 총 0개</span>
                                        
                                        <!-- 페이지 네비게이션 -->
                                        <div class="flex items-center space-x-1">
                                            <button id="prev-page" class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                                <i class="fas fa-chevron-left"></i>
                                            </button>
                                            <div id="page-numbers" class="flex space-x-1">
                                                <!-- 페이지 번호들이 여기에 동적으로 생성됩니다 -->
                                            </div>
                                            <button id="next-page" class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                                <i class="fas fa-chevron-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- 빈 공간 (오른쪽 균형을 위해) -->
                                    <div class="w-32"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 랙 생성/이동/폐기 탭 -->
                    <div id="rack-operations-content" class="tab-content">
                        <div class="space-y-6">
                            <!-- 랙 생성 -->
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">
                                    <i class="fas fa-plus-circle text-green-500 mr-2"></i>랙 생성
                                </h3>
                                <form class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">랙 이름 *</label>
                                        <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="예: 개나리-3">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">건물 *</label>
                                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                            <option value="">선택하세요</option>
                                            <option value="L1">L1</option>
                                            <option value="L2">L2</option>
                                            <option value="L3">L3</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">룸 *</label>
                                        <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="예: 203">
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">가로 케이지 수 *</label>
                                            <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="5">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">세로 케이지 수 *</label>
                                            <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="4">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">랙 유형</label>
                                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                            <option value="standard">일반 랙</option>
                                            <option value="ivc">IVC 랙</option>
                                            <option value="breeding">사육 랙</option>
                                            <option value="experiment">실험 랙</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-plus mr-2"></i>랙 생성
                                    </button>
                                </form>
                            </div>

                            <!-- 랙 이동/폐기 -->
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">
                                    <i class="fas fa-exchange-alt text-blue-500 mr-2"></i>랙 이동/폐기
                                </h3>
                                <form class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">랙 선택 *</label>
                                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                            <option value="">랙을 선택하세요</option>
                                            <?php foreach ($rackData['racks'] as $rack): ?>
                                            <option value="<?= $rack->name ?>"><?= $rack->name ?> (<?= $rack->building_name ?>-<?= $rack->room_name ?>)</option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">작업 유형 *</label>
                                        <div class="space-y-2">
                                            <label class="flex items-center">
                                                <input type="radio" name="operation" value="move" class="mr-2">
                                                <span class="text-sm">랙 이동</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" name="operation" value="dispose" class="mr-2">
                                                <span class="text-sm">랙 폐기</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div id="move-options" class="hidden space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">이동할 건물</label>
                                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                <option value="">선택하세요</option>
                                                <option value="L1">L1</option>
                                                <option value="L2">L2</option>
                                                <option value="L3">L3</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">이동할 룸</label>
                                            <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="예: 204">
                                        </div>
                                    </div>
                                    <div id="dispose-options" class="hidden space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">폐기 사유</label>
                                            <textarea class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" rows="3" placeholder="랙 폐기 사유를 입력하세요"></textarea>
                                        </div>
                                    </div>
                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-check mr-2"></i>작업 실행
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- 최근 랙 작업 이력 -->
                        <div class="mt-6 bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">
                                <i class="fas fa-history text-gray-500 mr-2"></i>최근 랙 작업 이력
                            </h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-plus-circle text-green-500"></i>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">개나리-6 랙 생성</p>
                                            <p class="text-xs text-gray-500">L2-204룸에 20(5x4) 랙 생성</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">2시간 전</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-exchange-alt text-blue-500"></i>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Just4 랙 이동</p>
                                            <p class="text-xs text-gray-500">L2-12룸에서 L2-203룸으로 이동</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">1일 전</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-trash text-red-500"></i>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">구형-1 랙 폐기</p>
                                            <p class="text-xs text-gray-500">노후화로 인한 폐기</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">3일 전</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 케이지 할당 탭 -->
                    <div id="cage-assignment-content" class="tab-content">
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">케이지 할당 대기 목록</h3>
                                <p class="text-sm text-gray-600 mt-1">케이지 배분관리자/케이지배분에서 요청된 케이지 할당을 처리하세요</p>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물실험승인번호</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">과제명</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">연구책임자</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물종류</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">필요케이지갯수</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">요청일</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">액션</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200" id="cage-assignment-tbody">
                                        <!-- 동적으로 생성될 케이지 할당 목록 -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // 케이지 할당 대기 목록 데이터
        const cageAssignmentData = [
            { 
                id: 1, 
                approvalNumber: 'IACUC-2024-001', 
                projectName: '알츠하이머 치료제 개발 연구', 
                researcher: '김교수', 
                animalType: 'C57BL/6', 
                requiredCages: 5, 
                originalCages: 3, 
                requestDate: '2024-01-15',
                hasChange: true
            },
            { 
                id: 2, 
                approvalNumber: 'IACUC-2024-002', 
                projectName: '당뇨병 치료제 효능 평가', 
                researcher: '이교수', 
                animalType: 'BALB/c', 
                requiredCages: 8, 
                originalCages: 8, 
                requestDate: '2024-01-14',
                hasChange: false
            },
            { 
                id: 3, 
                approvalNumber: 'IACUC-2024-003', 
                projectName: '암 치료제 개발 연구', 
                researcher: '박교수', 
                animalType: 'NOD/SCID', 
                requiredCages: 12, 
                originalCages: 10, 
                requestDate: '2024-01-13',
                hasChange: true
            },
            { 
                id: 4, 
                approvalNumber: 'IACUC-2024-004', 
                projectName: '신경퇴행성 질환 연구', 
                researcher: '최교수', 
                animalType: 'APP/PS1', 
                requiredCages: 6, 
                originalCages: 6, 
                requestDate: '2024-01-12',
                hasChange: false
            }
        ];

        // 랙 데이터 (실제로는 서버에서 가져와야 함)
        const rackData = [
            { id: 1, name: '개나리-1', building: 'L1', room: '101', totalSpace: 20, usedCages: 15, availableCages: 5, status: 'active' },
            { id: 2, name: '개나리-2', building: 'L1', room: '101', totalSpace: 20, usedCages: 20, availableCages: 0, status: 'active' },
            { id: 3, name: '개나리-3', building: 'L1', room: '102', totalSpace: 20, usedCages: 8, availableCages: 12, status: 'active' },
            { id: 4, name: '개나리-4', building: 'L1', room: '102', totalSpace: 20, usedCages: 20, availableCages: 0, status: 'active' },
            { id: 5, name: '개나리-5', building: 'L1', room: '103', totalSpace: 20, usedCages: 12, availableCages: 8, status: 'active' },
            { id: 6, name: '개나리-6', building: 'L2', room: '201', totalSpace: 20, usedCages: 5, availableCages: 15, status: 'active' },
            { id: 7, name: '개나리-7', building: 'L2', room: '201', totalSpace: 20, usedCages: 18, availableCages: 2, status: 'active' },
            { id: 8, name: '개나리-8', building: 'L2', room: '202', totalSpace: 20, usedCages: 20, availableCages: 0, status: 'active' },
            { id: 9, name: '개나리-9', building: 'L2', room: '202', totalSpace: 20, usedCages: 10, availableCages: 10, status: 'active' },
            { id: 10, name: '개나리-10', building: 'L2', room: '203', totalSpace: 20, usedCages: 20, availableCages: 0, status: 'active' },
            { id: 11, name: '개나리-11', building: 'L2', room: '203', totalSpace: 20, usedCages: 15, availableCages: 5, status: 'active' },
            { id: 12, name: '개나리-12', building: 'L3', room: '301', totalSpace: 20, usedCages: 8, availableCages: 12, status: 'active' },
            { id: 13, name: '개나리-13', building: 'L3', room: '301', totalSpace: 20, usedCages: 20, availableCages: 0, status: 'active' },
            { id: 14, name: '개나리-14', building: 'L3', room: '302', totalSpace: 20, usedCages: 12, availableCages: 8, status: 'active' },
            { id: 15, name: '개나리-15', building: 'L3', room: '302', totalSpace: 20, usedCages: 20, availableCages: 0, status: 'active' },
            { id: 16, name: 'Just4-1', building: 'L1', room: '101', totalSpace: 20, usedCages: 10, availableCages: 10, status: 'active' },
            { id: 17, name: 'Just4-2', building: 'L1', room: '102', totalSpace: 20, usedCages: 15, availableCages: 5, status: 'active' },
            { id: 18, name: 'Just4-3', building: 'L2', room: '201', totalSpace: 20, usedCages: 20, availableCages: 0, status: 'active' },
            { id: 19, name: 'Just4-4', building: 'L2', room: '202', totalSpace: 20, usedCages: 8, availableCages: 12, status: 'active' },
            { id: 20, name: 'Just4-5', building: 'L3', room: '301', totalSpace: 20, usedCages: 18, availableCages: 2, status: 'active' },
            { id: 21, name: '구형-1', building: 'L1', room: '103', totalSpace: 20, usedCages: 20, availableCages: 0, status: 'maintenance' },
            { id: 22, name: '구형-2', building: 'L2', room: '203', totalSpace: 20, usedCages: 12, availableCages: 8, status: 'active' },
            { id: 23, name: '구형-3', building: 'L3', room: '302', totalSpace: 20, usedCages: 20, availableCages: 0, status: 'active' }
        ];

        let currentPage = 1;
        let itemsPerPage = 20;
        let filteredData = [...rackData];
        let searchTerm = '';
        let roomFilter = 'all';

        document.addEventListener('DOMContentLoaded', function() {
            // 탭 전환 기능
            const rackStatusTab = document.getElementById('rack-status-tab');
            const rackOperationsTab = document.getElementById('rack-operations-tab');
            const cageAssignmentTab = document.getElementById('cage-assignment-tab');
            const rackStatusContent = document.getElementById('rack-status-content');
            const rackOperationsContent = document.getElementById('rack-operations-content');
            const cageAssignmentContent = document.getElementById('cage-assignment-content');

            rackStatusTab.addEventListener('click', function() {
                // 탭 버튼 스타일 변경
                rackStatusTab.classList.remove('inactive');
                rackStatusTab.classList.add('active');
                rackOperationsTab.classList.remove('active');
                rackOperationsTab.classList.add('inactive');

                // 콘텐츠 표시/숨김
                rackStatusContent.classList.add('active');
                rackStatusContent.classList.remove('hidden');
                rackOperationsContent.classList.remove('active');
                rackOperationsContent.classList.add('hidden');
            });

            rackOperationsTab.addEventListener('click', function() {
                // 탭 버튼 스타일 변경
                rackOperationsTab.classList.remove('inactive');
                rackOperationsTab.classList.add('active');
                rackStatusTab.classList.remove('active');
                rackStatusTab.classList.add('inactive');
                cageAssignmentTab.classList.remove('active');
                cageAssignmentTab.classList.add('inactive');

                // 콘텐츠 표시/숨김
                rackOperationsContent.classList.add('active');
                rackOperationsContent.classList.remove('hidden');
                rackStatusContent.classList.remove('active');
                rackStatusContent.classList.add('hidden');
                cageAssignmentContent.classList.remove('active');
                cageAssignmentContent.classList.add('hidden');
            });

            cageAssignmentTab.addEventListener('click', function() {
                // 탭 버튼 스타일 변경
                cageAssignmentTab.classList.remove('inactive');
                cageAssignmentTab.classList.add('active');
                rackStatusTab.classList.remove('active');
                rackStatusTab.classList.add('inactive');
                rackOperationsTab.classList.remove('active');
                rackOperationsTab.classList.add('inactive');

                // 콘텐츠 표시/숨김
                cageAssignmentContent.classList.add('active');
                cageAssignmentContent.classList.remove('hidden');
                rackStatusContent.classList.remove('active');
                rackStatusContent.classList.add('hidden');
                rackOperationsContent.classList.remove('active');
                rackOperationsContent.classList.add('hidden');

                // 케이지 할당 목록 렌더링
                renderCageAssignmentTable();
            });

            // 작업 유형에 따른 옵션 표시/숨김
            const operationRadios = document.querySelectorAll('input[name="operation"]');
            const moveOptions = document.getElementById('move-options');
            const disposeOptions = document.getElementById('dispose-options');

            operationRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.value === 'move') {
                        moveOptions.classList.remove('hidden');
                        disposeOptions.classList.add('hidden');
                    } else if (this.value === 'dispose') {
                        disposeOptions.classList.remove('hidden');
                        moveOptions.classList.add('hidden');
                    }
                });
            });

            // 필터링 및 페이징 이벤트 리스너
            setupEventListeners();
            
            // 초기 데이터 로드
            renderRackTable();
        });

        function setupEventListeners() {
            // 룸 필터
            document.getElementById('room-filter').addEventListener('change', function() {
                roomFilter = this.value;
                currentPage = 1;
                applyFilters();
            });

            // 검색
            document.getElementById('search-btn').addEventListener('click', function() {
                searchTerm = document.getElementById('search-input').value.toLowerCase();
                currentPage = 1;
                applyFilters();
            });

            // 엔터키로 검색
            document.getElementById('search-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchTerm = this.value.toLowerCase();
                    currentPage = 1;
                    applyFilters();
                }
            });

            // 페이지당 항목 수 변경
            document.getElementById('items-per-page').addEventListener('change', function() {
                itemsPerPage = parseInt(this.value);
                currentPage = 1;
                renderRackTable();
            });

            // 이전/다음 페이지
            document.getElementById('prev-page').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    renderRackTable();
                }
            });

            document.getElementById('next-page').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredData.length / itemsPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    renderRackTable();
                }
            });
        }

        function applyFilters() {
            filteredData = rackData.filter(rack => {
                // 룸 필터
                const roomMatch = roomFilter === 'all' || `${rack.building}-${rack.room}` === roomFilter;
                
                // 검색어 필터
                const searchMatch = searchTerm === '' || 
                    rack.name.toLowerCase().includes(searchTerm) ||
                    rack.building.toLowerCase().includes(searchTerm) ||
                    rack.room.toLowerCase().includes(searchTerm);
                
                return roomMatch && searchMatch;
            });
            
            renderRackTable();
        }

        function renderRackTable() {
            const tbody = document.getElementById('rack-table-body');
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const pageData = filteredData.slice(startIndex, endIndex);

            tbody.innerHTML = '';

            if (pageData.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-search text-4xl mb-2"></i>
                            <p>검색 결과가 없습니다.</p>
                        </td>
                    </tr>
                `;
            } else {
                pageData.forEach(rack => {
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-gray-50';
                    row.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${rack.name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${rack.building}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${rack.room}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${rack.totalSpace}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${rack.usedCages}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${rack.availableCages}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="px-2 py-1 text-xs font-medium rounded-full ${rack.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">
                                ${rack.status === 'active' ? '운영중' : '점검중'}
                            </span>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            }

            updatePagination();
        }

        function updatePagination() {
            const totalItems = filteredData.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startItem = (currentPage - 1) * itemsPerPage + 1;
            const endItem = Math.min(currentPage * itemsPerPage, totalItems);

            // 페이지 정보 업데이트
            document.getElementById('pagination-info').textContent = `${startItem}-${endItem} / 총 ${totalItems}개`;

            // 이전/다음 버튼 상태 업데이트
            document.getElementById('prev-page').disabled = currentPage === 1;
            document.getElementById('next-page').disabled = currentPage === totalPages;

            // 페이지 번호 생성
            const pageNumbers = document.getElementById('page-numbers');
            pageNumbers.innerHTML = '';

            const maxVisiblePages = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

            if (endPage - startPage + 1 < maxVisiblePages) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }

            for (let i = startPage; i <= endPage; i++) {
                const pageBtn = document.createElement('button');
                pageBtn.className = `px-3 py-1 text-sm border rounded-md ${
                    i === currentPage 
                        ? 'bg-blue-600 text-white border-blue-600' 
                        : 'border-gray-300 hover:bg-gray-50'
                }`;
                pageBtn.textContent = i;
                pageBtn.addEventListener('click', () => {
                    currentPage = i;
                    renderRackTable();
                });
                pageNumbers.appendChild(pageBtn);
            }
        }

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

        // 케이지 할당 테이블 렌더링
        function renderCageAssignmentTable() {
            const tbody = document.getElementById('cage-assignment-tbody');
            if (!tbody) return;

            if (cageAssignmentData.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2"></i>
                            <p>대기 중인 케이지 할당 요청이 없습니다.</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = cageAssignmentData.map(item => {
                const cageCountDisplay = item.hasChange 
                    ? `${item.originalCages}→${item.requiredCages}` 
                    : item.requiredCages;
                
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            ${item.approvalNumber}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${item.projectName}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${item.researcher}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${item.animalType}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${item.hasChange ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800'}">
                                ${cageCountDisplay}
                                ${item.hasChange ? ' (요구 케이지 ' + (item.requiredCages - item.originalCages) + '개 증가)' : ''}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${item.requestDate}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="assignCages(${item.id})" 
                                    class="px-3 py-1 bg-blue-600 text-white rounded-md hover:bg-blue-700 mr-2">
                                케이지 할당
                            </button>
                            <button onclick="viewDetails(${item.id})" 
                                    class="px-3 py-1 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                                상세보기
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // 케이지 할당 처리
        function assignCages(assignmentId) {
            const assignment = cageAssignmentData.find(item => item.id === assignmentId);
            if (!assignment) return;

            // 케이지 할당 모달 열기
            openCageAssignmentModal(assignment);
        }

        // 상세보기
        function viewDetails(assignmentId) {
            const assignment = cageAssignmentData.find(item => item.id === assignmentId);
            if (!assignment) return;

            const detailsMessage = `=== 케이지 할당 요청 상세 ===\n\n` +
                `승인번호: ${assignment.approvalNumber}\n` +
                `과제명: ${assignment.projectName}\n` +
                `연구책임자: ${assignment.researcher}\n` +
                `동물종류: ${assignment.animalType}\n` +
                `필요 케이지: ${assignment.requiredCages}개\n` +
                `요청일: ${assignment.requestDate}\n` +
                `변경사항: ${assignment.hasChange ? '있음' : '없음'}`;

            alert(detailsMessage);
        }

        // 케이지 할당 모달 열기
        function openCageAssignmentModal(assignment) {
            // 모달 HTML 생성
            const modalHTML = `
                <div id="cage-assignment-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                    <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-7xl shadow-lg rounded-md bg-white">
                        <div class="mt-3">
                            <!-- 헤더 -->
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    케이지배분관리자/케이지배분/케이지할당-${assignment.approvalNumber}
                                </h3>
                                <button onclick="closeCageAssignmentModal()" class="text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                            </div>
                            
                            <!-- 요구 조건 -->
                            <div class="bg-blue-50 p-4 rounded-lg mb-4">
                                <p class="text-sm text-blue-800">
                                    <strong>요구 조건:</strong> 실험 ${assignment.approvalNumber}, 케이지관리자 "개나리", 요구 케이지 "${assignment.requiredCages}"개
                                </p>
                            </div>

                            <!-- 랙 할당 현황 -->
                            <div class="mb-6">
                                <h4 class="text-md font-medium text-gray-900 mb-3">랙 할당 현황 보기</h4>
                                <p class="text-sm text-gray-600 mb-4">(케이지를 아래에서 지정하고 저장하시면 반영됩니다. 요구케이지수와 동일하지 않아도 됩니다)</p>
                                
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">건물</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">방</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">랙이름</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">총 케이지 공간</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">운용케이지 수</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">여유 케이지수</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">동물수</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">동물명</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">신규할당</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200" id="rack-assignment-tbody">
                                            <!-- 동적으로 생성될 랙 할당 현황 -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- 케이지 할당 -->
                            <div class="mb-6">
                                <h4 class="text-md font-medium text-gray-900 mb-3">케이지 할당</h4>
                                <p class="text-sm text-gray-600 mb-4">(모든 케이지를 랙별로 보여주어서 선택하고 저장할수 있게함. 저장하면 위의 랙할당현황에 반영됨)</p>
                                
                                <!-- 룸 선택 -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">룸 선택</label>
                                    <select id="room-select" class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500" onchange="updateCageSelection()">
                                        <option value="">룸을 선택하세요</option>
                                        <option value="203">203</option>
                                        <option value="204">204</option>
                                        <option value="205">205</option>
                                    </select>
                                </div>

                                <!-- 케이지 트리맵 -->
                                <div id="cage-selection-grid" class="hidden">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- 개나리-2 랙 트리맵 -->
                                        <div class="border rounded-lg p-4">
                                            <h5 class="font-medium text-gray-900 mb-3">개나리-2 (L1-203) - 20(5x4)</h5>
                                            <div id="cage-treemap-1" style="height: 300px;"></div>
                                        </div>
                                        
                                        <!-- 개나리-5 랙 트리맵 -->
                                        <div class="border rounded-lg p-4">
                                            <h5 class="font-medium text-gray-900 mb-3">개나리-5 (L1-203) - 90(9x10)</h5>
                                            <div id="cage-treemap-2" style="height: 300px;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 버튼 -->
                            <div class="flex justify-end space-x-3">
                                <button onclick="closeCageAssignmentModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                                    취소
                                </button>
                                <button onclick="saveCageAssignment()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                    저장
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // 모달을 body에 추가
            document.body.insertAdjacentHTML('beforeend', modalHTML);
            
            // 랙 할당 현황 초기화
            renderRackAssignmentStatus();
            
            // 케이지 그리드 초기화
            initializeCageGrids();
        }

        // 랙 할당 현황 렌더링
        function renderRackAssignmentStatus() {
            const tbody = document.getElementById('rack-assignment-tbody');
            if (!tbody) return;

            const rackData = [
                { building: 'L1', room: '203', rackName: '개나리-2', totalSpace: '20(5x4)', operating: 10, available: 10, animalCount: 62, animalName: '3', newAssignment: 0 },
                { building: 'L1', room: '203', rackName: '개나리-5', totalSpace: '90(9x10)', operating: 87, available: 3, animalCount: 820, animalName: '1', newAssignment: 0 }
            ];

            tbody.innerHTML = rackData.map(rack => `
                <tr>
                    <td class="px-4 py-2 text-sm text-gray-900">${rack.building}</td>
                    <td class="px-4 py-2 text-sm text-gray-900">${rack.room}</td>
                    <td class="px-4 py-2 text-sm text-gray-900">${rack.rackName}</td>
                    <td class="px-4 py-2 text-sm text-gray-900">${rack.totalSpace}</td>
                    <td class="px-4 py-2 text-sm text-gray-900">${rack.operating}</td>
                    <td class="px-4 py-2 text-sm text-gray-900">${rack.available}</td>
                    <td class="px-4 py-2 text-sm text-gray-900">${rack.animalCount}</td>
                    <td class="px-4 py-2 text-sm text-gray-900">${rack.animalName}</td>
                    <td class="px-4 py-2 text-sm text-gray-900">
                        <span id="new-assignment-${rack.rackName}" class="text-blue-600 font-medium">0</span>
                    </td>
                </tr>
            `).join('');
        }

        // 케이지 트리맵 초기화
        function initializeCageGrids() {
            // 개나리-2 트리맵 (5x4 = 20개 케이지)
            initializeTreemap('cage-treemap-1', '개나리-2', 5, 4);
            
            // 개나리-5 트리맵 (9x10 = 90개 케이지)
            initializeTreemap('cage-treemap-2', '개나리-5', 9, 10);
        }

        // 트리맵 초기화 함수
        function initializeTreemap(containerId, rackName, rows, cols) {
            const data = [];
            const totalCages = rows * cols;
            
            for (let i = 1; i <= totalCages; i++) {
                const cageData = getCageData(rackName, i);
                const row = Math.ceil(i / cols);
                const col = ((i - 1) % cols) + 1;
                
                data.push({
                    id: `${rackName}-${i}`,
                    name: `케이지 ${i}`,
                    value: 1,
                    color: cageData.animalType ? '#e5e7eb' : '#f3f4f6',
                    custom: {
                        rack: rackName,
                        position: i,
                        row: row,
                        col: col,
                        animalType: cageData.animalType,
                        count: cageData.count,
                        gender: cageData.gender,
                        project: cageData.project,
                        isEmpty: !cageData.animalType
                    }
                });
            }

            Highcharts.chart(containerId, {
                chart: {
                    type: 'treemap',
                    backgroundColor: 'transparent'
                },
                title: {
                    text: ''
                },
                credits: {
                    enabled: false
                },
                plotOptions: {
                    treemap: {
                        layoutAlgorithm: 'squarified',
                        allowTraversingTree: false,
                        dataLabels: {
                            enabled: true,
                            style: {
                                fontSize: '10px',
                                fontWeight: 'bold'
                            },
                            formatter: function() {
                                return this.point.name;
                            }
                        },
                        levels: [{
                            level: 1,
                            dataLabels: {
                                enabled: true,
                                style: {
                                    fontSize: '10px',
                                    fontWeight: 'bold'
                                }
                            },
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    }
                },
                series: [{
                    name: '케이지',
                    data: data,
                    point: {
                        events: {
                            click: function() {
                                toggleTreemapSelection(this, rackName);
                            }
                        }
                    }
                }],
                tooltip: {
                    formatter: function() {
                        const custom = this.point.custom;
                        if (custom.isEmpty) {
                            return `<b>${custom.rack} - 케이지 ${custom.position}</b><br/>빈 케이지`;
                        }
                        return `<b>${custom.rack} - 케이지 ${custom.position}</b><br/>
                                동물: ${custom.animalType}<br/>
                                수량: ${custom.count}마리<br/>
                                성별: ${custom.gender}<br/>
                                과제: ${custom.project}`;
                    }
                }
            });
        }

        // 트리맵 케이지 선택 토글
        function toggleTreemapSelection(point, rackName) {
            const isSelected = point.color === '#3b82f6';
            
            if (isSelected) {
                // 선택 해제
                point.update({
                    color: point.custom.isEmpty ? '#f3f4f6' : '#e5e7eb'
                }, true);
            } else {
                // 선택
                point.update({
                    color: '#3b82f6'
                }, true);
            }
            
            updateNewAssignmentCount(rackName);
        }

        // 케이지 데이터 생성 (데모 데이터)
        function getCageData(rackName, position) {
            const animalTypes = ['C57BL/6NTac', 'BALB/c', 'NOD/SCID', 'APP/PS1'];
            const genders = ['암', '수', '암/수'];
            const projects = ['Xx000000', 'Xx000001', 'Xx000002', 'Xx000003'];
            
            // 일부 케이지는 비어있도록 설정
            if (position % 3 === 0) {
                return {
                    animalType: '',
                    count: '',
                    gender: '',
                    project: ''
                };
            }
            
            return {
                animalType: animalTypes[position % animalTypes.length],
                count: (position % 6) + 1,
                gender: genders[position % genders.length],
                project: projects[position % projects.length]
            };
        }

        // 룸 선택 시 케이지 그리드 표시
        function updateCageSelection() {
            const roomSelect = document.getElementById('room-select');
            const cageGrid = document.getElementById('cage-selection-grid');
            
            if (roomSelect.value) {
                cageGrid.classList.remove('hidden');
            } else {
                cageGrid.classList.add('hidden');
            }
        }

        // 케이지 선택 토글
        function toggleCageSelection(cell, rackName) {
            if (cell.classList.contains('selected')) {
                cell.classList.remove('selected');
            } else {
                cell.classList.add('selected');
            }
            updateNewAssignmentCount(rackName);
        }

        // 신규 할당 수 업데이트
        function updateNewAssignmentCount(rackName) {
            // 트리맵에서 선택된 케이지 수 계산
            let selectedCount = 0;
            const charts = Highcharts.charts;
            
            charts.forEach(chart => {
                if (chart && chart.series && chart.series[0]) {
                    chart.series[0].data.forEach(point => {
                        if (point.custom && point.custom.rack === rackName && point.color === '#3b82f6') {
                            selectedCount++;
                        }
                    });
                }
            });
            
            const countElement = document.getElementById(`new-assignment-${rackName}`);
            if (countElement) {
                countElement.textContent = selectedCount;
            }
        }

        // 케이지 할당 저장
        function saveCageAssignment() {
            const selectedCages = [];
            const charts = Highcharts.charts;
            
            charts.forEach(chart => {
                if (chart && chart.series && chart.series[0]) {
                    chart.series[0].data.forEach(point => {
                        if (point.custom && point.color === '#3b82f6') {
                            selectedCages.push({
                                rack: point.custom.rack,
                                position: point.custom.position,
                                row: point.custom.row,
                                col: point.custom.col,
                                animalType: point.custom.animalType,
                                count: point.custom.count,
                                gender: point.custom.gender,
                                project: point.custom.project
                            });
                        }
                    });
                }
            });

            if (selectedCages.length === 0) {
                alert('최소 1개 이상의 케이지를 선택해주세요.');
                return;
            }

            const cageList = selectedCages.map(c => 
                `${c.rack}-${c.position} (${c.animalType || '빈 케이지'}, ${c.count || 0}마리)`
            ).join('\n');

            alert(`케이지 할당이 완료되었습니다.\n선택된 케이지: ${selectedCages.length}개\n\n${cageList}`);
            
            closeCageAssignmentModal();
        }

        // 케이지 할당 모달 닫기
        function closeCageAssignmentModal() {
            const modal = document.getElementById('cage-assignment-modal');
            if (modal) {
                modal.remove();
            }
        }
    </script>
</body>
</html>
