<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>동물실험승인번호 관리 - 실험동물 자원 정보 관리 시스템</title>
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
                    <span id="header-user-name" class="text-sm text-gray-700">사용자</span>
                    <span id="header-user-role" class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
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
                    <a href="{{ route('approval-number-management') }}" class="sidebar-link active">
                        <i class="fas fa-file-alt mr-2"></i>동물실험승인번호 관리
                    </a>
                    <a href="{{ route('cage-distribution') }}" class="sidebar-link">
                        <i class="fas fa-cube mr-2"></i>케이지 배분
                    </a>
                    <a href="{{ route('animal-introduction-wizard') }}" class="sidebar-link">
                        <i class="fas fa-magic mr-2"></i>동물도입마법사
                    </a>
                    
                    <!-- 윤리관리자 전용 로그 메뉴 -->
                    <div id="ethics-manager-menu" style="display: none;">
                        <div class="text-xs text-gray-400 mt-4 mb-2 px-2">윤리관리자 전용</div>
                        <a href="{{ route('ethics.audit.system-logs') }}" class="sidebar-link">
                            <i class="fas fa-server mr-2"></i>시스템 로그
                        </a>
                        <a href="{{ route('ethics.audit.user-activity') }}" class="sidebar-link">
                            <i class="fas fa-users mr-2"></i>사용자 로그
                        </a>
                        <a href="{{ route('ethics.audit.iacuc') }}" class="sidebar-link">
                            <i class="fas fa-file-check mr-2"></i>승인 로그
                        </a>
                        <a href="{{ route('ethics.audit.cages') }}" class="sidebar-link">
                            <i class="fas fa-cube mr-2"></i>케이지 로그
                        </a>
                        <a href="{{ route('ethics.audit.animals') }}" class="sidebar-link">
                            <i class="fas fa-paw mr-2"></i>동물 로그
                        </a>
                        <a href="{{ route('ethics.audit.work-logs') }}" class="sidebar-link">
                            <i class="fas fa-tasks mr-2"></i>작업 로그
                        </a>
                        <a href="{{ route('ethics.audit.message-logs') }}" class="sidebar-link">
                            <i class="fas fa-envelope mr-2"></i>메시지 전송 로그
                        </a>
                        <a href="{{ route('ethics.audit.user-activity') }}" class="sidebar-link">
                            <i class="fas fa-user-clock mr-2"></i>사용자 활동 로그
                        </a>
                        <a href="{{ route('ethics.audit.users') }}" class="sidebar-link">
                            <i class="fas fa-user-shield mr-2"></i>사용자 감사
                        </a>
                        <a href="{{ route('ethics.audit.buildings') }}" class="sidebar-link">
                            <i class="fas fa-building mr-2"></i>건물 감사
                        </a>
                        <a href="{{ route('ethics.audit.rooms') }}" class="sidebar-link">
                            <i class="fas fa-door-open mr-2"></i>룸 감사
                        </a>
                        <a href="{{ route('ethics.audit.racks') }}" class="sidebar-link">
                            <i class="fas fa-layer-group mr-2"></i>랙 감사
                        </a>
                        <a href="{{ route('ethics.audit.cages') }}" class="sidebar-link">
                            <i class="fas fa-cube mr-2"></i>케이지 감사
                        </a>
                        <a href="{{ route('ethics.audit.animals') }}" class="sidebar-link">
                            <i class="fas fa-paw mr-2"></i>동물 감사
                        </a>
                        <a href="{{ route('ethics.audit.iacuc') }}" class="sidebar-link">
                            <i class="fas fa-file-medical mr-2"></i>IACUC 감사
                        </a>
                        <a href="{{ route('ethics.audit.messages') }}" class="sidebar-link">
                            <i class="fas fa-comments mr-2"></i>메시지 감사
                        </a>
                        <a href="{{ route('ethics.audit.work-logs') }}" class="sidebar-link">
                            <i class="fas fa-clipboard-check mr-2"></i>작업 로그 감사
                        </a>
                    </div>
                </nav>
                <div id="user-profile" class="p-3 border-t border-gray-600">
                    <p id="sidebar-user-name" class="font-semibold text-lg">사용자</p>
                    <p id="sidebar-user-role" class="text-sm text-gray-300">관리자</p>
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
                        <h1 class="text-2xl font-bold text-gray-900">동물실험승인번호 관리</h1>
                        <p class="text-gray-600 mt-1">동물실험승인번호 현황 조회 및 생성/변경/폐기 관리</p>
                    </div>

                    <!-- 탭 메뉴 -->
                    <div class="mb-6">
                        <div class="flex space-x-4">
                            <button id="approval-status-tab" class="tab-button active">
                                <i class="fas fa-chart-bar mr-2"></i>동물실험승인번호 현황
                            </button>
                            <button id="approval-create-tab" class="tab-button inactive" onclick="switchTab('approval-create-tab')">
                                <i class="fas fa-plus-circle mr-2"></i>승인번호 생성
                            </button>
                            <button id="approval-modify-tab" class="tab-button inactive" onclick="switchTab('approval-modify-tab')">
                                <i class="fas fa-edit mr-2"></i>승인번호 변경/폐기
                            </button>
                            <!-- 윤리관리자 전용 로그 탭 -->
                            <button id="log-tab" class="tab-button inactive" style="display: none;">
                                <i class="fas fa-list-alt mr-2"></i>로그 관리
                            </button>
                        </div>
                    </div>

                    <!-- 동물실험승인번호 현황 탭 -->
                    <div id="approval-status-content" class="tab-content active">
                        <div class="bg-white rounded-lg shadow">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <div class="flex justify-between items-center">
                                    <h3 class="text-lg font-medium text-gray-900">동물실험승인번호 현황</h3>
                                    
                                    <!-- 날짜 필터링 -->
                                    <div class="flex items-center space-x-4">
                                        <div class="flex items-center space-x-2">
                                            <label class="text-sm font-medium text-gray-700">시작일:</label>
                                            <input type="date" id="filter-start-date" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <label class="text-sm font-medium text-gray-700">종료일:</label>
                                            <input type="date" id="filter-end-date" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        </div>
                                        <button id="apply-date-filter" class="px-4 py-1 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm">
                                            필터 적용
                                        </button>
                                        <button id="clear-date-filter" class="px-4 py-1 bg-gray-500 text-white rounded-md hover:bg-gray-600 text-sm">
                                            초기화
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-blue-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">동물실험승인번호</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">과제명</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">실험명</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">건물</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">방</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">랙</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">케이지 위치</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">동물수</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">동물명</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">실험기간</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">실험책임자</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">실험참여자</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">실험관리기록</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <!-- JavaScript로 동적 렌더링 -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <!-- 승인번호 변경/폐기 탭 -->
                    <div id="approval-modify-content" class="tab-content hidden">
                        <div class="space-y-6">
                            <!-- 승인번호 변경/폐기 -->
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">
                                    <i class="fas fa-edit text-blue-500 mr-2"></i>동물실험승인번호 정보변경/폐기
                                </h3>
                                <form class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">승인번호 선택 *</label>
                                        <select id="approval-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                            <option value="">승인번호를 선택하세요</option>
                                            <option value="Xx000001" data-animals="15" data-status="active">Xx000001 - Rfam유전자 Deletion</option>
                                            <option value="Xx000002" data-animals="8" data-status="active">Xx000002 - BALB/c 마우스 면역반응</option>
                                            <option value="Xx000003" data-animals="12" data-status="active">Xx000003 - Ubxn4유전자 Deletion</option>
                                            <option value="Xx000004" data-animals="0" data-status="pending">Xx000004 - 신약개발 연구</option>
                                            <option value="Xx000005" data-animals="20" data-status="completed">Xx000005 - 암 치료제 연구</option>
                                        </select>
                                    </div>
                                    
                                    <!-- 승인번호 정보 미리보기 -->
                                    <div id="approval-preview-container" class="hidden">
                                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                            <h4 class="text-sm font-medium text-gray-900 mb-3">
                                                <i class="fas fa-info-circle text-green-500 mr-2"></i>선택된 승인번호 정보
                                            </h4>
                                            <div id="approval-preview" class="space-y-2">
                                                <div class="text-center text-gray-500 py-4">
                                                    승인번호를 선택하면 정보가 표시됩니다.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">작업 유형 *</label>
                                        <div class="space-y-2">
                                            <label class="flex items-center">
                                                <input type="radio" name="operation" value="modify" class="mr-2" onchange="toggleOperationOptions()">
                                                <span class="text-sm">승인번호 정보변경</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" name="operation" value="dispose" class="mr-2" onchange="toggleOperationOptions()">
                                                <span class="text-sm">승인번호 폐기 (오작성시만 가능)</span>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- 정보변경 옵션 -->
                                    <div id="modify-options" class="hidden space-y-4">
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                                            <p class="text-sm text-yellow-800">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                동물이 있는 경우 변경이 제한될 수 있습니다.
                                            </p>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">연구 제목</label>
                                            <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="연구 제목을 입력하세요">
                                            </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">연구책임자</label>
                                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                <option value="">선택하세요</option>
                                                <option value="user1">사용자1</option>
                                                <option value="user2">사용자2</option>
                                                <option value="user3">사용자3</option>
                                                <option value="user4">사용자4</option>
                                            </select>
                                            </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">실험참여자</label>
                                            <div class="space-y-2">
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="participants[]" value="user1" class="mr-2">
                                                    <span class="text-sm">사용자1</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="participants[]" value="user2" class="mr-2">
                                                    <span class="text-sm">사용자2</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="participants[]" value="user3" class="mr-2">
                                                    <span class="text-sm">사용자3</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="participants[]" value="user4" class="mr-2">
                                                    <span class="text-sm">사용자4</span>
                                                </label>
                                                </div>
                                                </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">예상 동물 수</label>
                                            <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="예상 동물 수를 입력하세요">
                                            </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">변경 사유 *</label>
                                            <textarea class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" rows="3" placeholder="변경 사유를 입력하세요"></textarea>
                                        </div>
                                    </div>
                                    
                                    <!-- 폐기 옵션 -->
                                    <div id="dispose-options" class="hidden space-y-4">
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                            <p class="text-sm text-red-800">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                <strong>폐기 제한사항:</strong><br>
                                                • 동물이 있을 시 폐기 불가<br>
                                                • 실험이 완료되어도 폐기 불가<br>
                                                • 승인번호 오작성시만 폐기 가능
                                            </p>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">폐기 사유 *</label>
                                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                <option value="">선택하세요</option>
                                                <option value="wrong_number">승인번호 오작성</option>
                                                <option value="duplicate">중복 승인번호</option>
                                                <option value="system_error">시스템 오류</option>
                                            </select>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">상세 폐기 사유 *</label>
                                            <textarea class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" rows="3" placeholder="폐기 사유를 상세히 입력하세요"></textarea>
                                        </div>
                                    </div>
                                    
                                    <button type="button" onclick="executeApprovalOperation()" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-check mr-2"></i>작업 실행
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- 최근 변경/폐기 이력 -->
                        <div class="mt-6 bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">
                                <i class="fas fa-history text-gray-500 mr-2"></i>최근 변경/폐기 이력
                            </h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-edit text-blue-500"></i>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Xx000001 승인번호 정보변경</p>
                                            <p class="text-xs text-gray-500">연구책임자 변경: 사용자1 → 사용자2</p>
                                        </div>
                                        </div>
                                    <span class="text-xs text-gray-500">2시간 전</span>
                                        </div>
                                
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-trash text-red-500"></i>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Xx000077 승인번호 폐기</p>
                                            <p class="text-xs text-gray-500">오작성으로 인한 폐기</p>
                                        </div>
                                        </div>
                                    <span class="text-xs text-gray-500">1일 전</span>
                                </div>
                                
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-edit text-blue-500"></i>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Xx000002 승인번호 정보변경</p>
                                            <p class="text-xs text-gray-500">실험참여자 추가: 사용자3</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">3일 전</span>
                                </div>
                                        </div>
                                    </div>
                                </div>

                    <!-- 승인번호 생성 탭 -->
                    <div id="approval-create-content" class="tab-content hidden">
                        <div class="grid grid-cols-1 gap-6">
                            <!-- 승인번호 생성 및 케이지 현황 -->
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">
                                    <i class="fas fa-plus-circle text-green-500 mr-2"></i>동물실험승인번호 생성 및 케이지 현황
                                </h3>
                                <form id="approval-create-form" class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">동물실험승인번호 *</label>
                                        <div class="flex space-x-2">
                                            <input type="text" id="approval-number" name="approval_number" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="예: IACUC-2024-001" required>
                                            <button type="button" onclick="generateApprovalNumber()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                                                자동생성
                                            </button>
                                        </div>
                                        </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">과제명 *</label>
                                        <input type="text" id="project-title" name="project_title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="예: 신약개발 연구" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">실험명 *</label>
                                        <input type="text" id="experiment-name" name="experiment_name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="예: 마우스 독성실험" required>
                                </div>
                                
                                    <!-- 실험 관련자 선택 -->
                                    <div class="bg-white border border-gray-200 rounded-lg p-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-3">실험 관련자 선택 *</label>
                                        <div class="text-sm text-gray-600 mb-4">사용자 목록에서 역할별로 선택하세요</div>
                                        
                                        <!-- 검색 -->
                                        <div class="mb-4">
                                            <input type="text" id="user-search" placeholder="이름 또는 이메일로 검색..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                
                                        <!-- 사용자 목록 -->
                                        <div id="users-list-container" class="space-y-2 max-h-64 overflow-y-auto">
                                            <!-- 사용자 목록이 여기에 동적으로 생성됩니다 -->
                                    </div>

                                        <!-- 페이징 -->
                                        <div class="mt-4 flex items-center justify-between">
                                            <div class="flex items-center space-x-2">
                                                <span class="text-sm text-gray-600">페이지당:</span>
                                                <select id="users-per-page" class="px-2 py-1 border border-gray-300 rounded text-sm">
                                                    <option value="5">5개</option>
                                                    <option value="10" selected>10개</option>
                                                    <option value="20">20개</option>
                                                </select>
                                    </div>
                                            <div class="flex items-center space-x-2">
                                                <button id="prev-users" class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                                    이전
                                                </button>
                                                <span id="users-page-info" class="text-sm text-gray-600">1 / 1</span>
                                                <button id="next-users" class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                                                    다음
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">실험기간 시작일 *</label>
                                        <input type="date" id="start-date" name="start_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">실험기간 종료일 *</label>
                                        <input type="date" id="end-date" name="end_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">동물명 *</label>
                                        <input type="text" id="animal-species" name="animal_species" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">예상 사용 동물수 *</label>
                                        <input type="number" id="expected-animal-count" name="expected_animal_count" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="10" min="1" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">필요 케이지 개수 *</label>
                                        <input type="number" id="required-cages" name="required_cages" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="5" min="1" required>
                                </div>
                                
                                <!-- 생성 버튼들 -->
                                    <div class="flex space-x-3 mt-6">
                                    <button type="button" onclick="saveApprovalOnly()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-save mr-2"></i>승인번호만 생성
                                    </button>
                                    <button type="button" onclick="saveApprovalWithCages()" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-plus mr-2"></i>승인번호 생성 및 케이지 할당
                                    </button>
                                </div>
                                </form>
                                
                                <!-- 케이지 현황 및 선택 섹션 -->
                                <div class="border-t border-gray-200 pt-6 mt-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <h4 class="text-lg font-medium text-gray-900">
                                            <i class="fas fa-th text-green-500 mr-2"></i>케이지 현황 및 선택
                                        </h4>
                                        <div class="flex space-x-2">
                                            <button onclick="refreshCageStatus()" class="px-3 py-1 text-sm bg-gray-500 text-white rounded hover:bg-gray-600">
                                                <i class="fas fa-sync-alt mr-1"></i>새로고침
                                            </button>
                            </div>
                        </div>

                                    <!-- 건물/방/랙 선택 -->
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">건물</label>
                                            <select id="create-building-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                <option value="">건물을 선택하세요</option>
                                                <option value="A">A동</option>
                                                <option value="B">B동</option>
                                                <option value="C">C동</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">방</label>
                                            <select id="create-room-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" disabled>
                                                <option value="">방을 선택하세요</option>
                                            </select>
                                    </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">랙</label>
                                            <select id="create-rack-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" disabled>
                                                <option value="">랙을 선택하세요</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- 케이지 그리드 -->
                                    <div id="create-cage-grid" class="hidden">
                                        <h5 class="text-sm font-medium text-gray-700 mb-3">케이지 선택</h5>
                                        <div class="grid grid-cols-5 gap-2 p-4 border border-gray-200 rounded-lg bg-gray-50">
                                            <!-- 케이지들이 여기에 동적으로 생성됩니다 -->
                                </div>
                                        </div>
                                    
                                    <!-- 선택된 케이지 표시 -->
                                    <div id="create-selected-cages" class="hidden mt-4">
                                        <h5 class="text-sm font-medium text-gray-700 mb-2">선택된 케이지</h5>
                                        <div id="create-selected-cages-list" class="space-y-2 max-h-32 overflow-y-auto border border-gray-200 rounded-lg p-3 bg-gray-50">
                                            <!-- 선택된 케이지들이 여기에 표시됩니다 -->
                                    </div>
                                        <div class="mt-2 text-sm text-gray-600">
                                            총 <span id="create-total-selected-cages">0</span>개 선택됨
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 케이지 할당 탭 -->
                    <div id="cage-assignment-content" class="tab-content">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- 승인번호 선택 및 케이지 할당 -->
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">
                                    <i class="fas fa-cube text-green-500 mr-2"></i>케이지 할당
                                </h3>
                                <form id="cage-assignment-form" class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">승인번호 선택 *</label>
                                        <select id="assignment-approval" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" onchange="loadCageAssignment()">
                                            <option value="">승인번호를 선택하세요</option>
                                            <?php foreach ($approvalData['approvals'] as $approval): ?>
                                            <option value="<?= $approval->approval_number ?>" data-animals="<?= $approval->expected_animal_count ?>"><?= $approval->approval_number ?> - <?= $approval->title ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div id="assignment-info" class="hidden">
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                            <h4 class="font-medium text-blue-900 mb-2">선택된 승인번호 정보</h4>
                                            <div class="text-sm text-blue-800">
                                                <p><span class="font-medium">승인번호:</span> <span id="selected-approval-number">-</span></p>
                                                <p><span class="font-medium">실험명:</span> <span id="selected-experiment-name">-</span></p>
                                                <p><span class="font-medium">현재 동물 수:</span> <span id="current-animal-count">-</span>마리</p>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- 랙별 케이지 현황 -->
                            <div class="bg-white rounded-lg shadow p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">
                                    <i class="fas fa-th-large text-blue-500 mr-2"></i>랙별 케이지 현황
                                </h3>
                                <div id="rack-cage-grid" class="space-y-4">
                                    <!-- 케이지 그리드가 여기에 동적으로 생성됩니다 -->
                                </div>
                            </div>
                        </div>

                        <!-- 선택된 케이지 정보 -->
                        <div id="selected-cages-info" class="mt-6 bg-white rounded-lg shadow p-6 hidden">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>선택된 케이지 정보
                            </h3>
                            <div id="selected-cages-list" class="space-y-2">
                                <!-- 선택된 케이지 목록이 여기에 표시됩니다 -->
                            </div>
                            <div class="mt-4 flex justify-end space-x-3">
                                <button type="button" onclick="clearSelection()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                    선택 초기화
                                </button>
                                <button type="button" onclick="saveCageAssignment()" class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-md">
                                    <i class="fas fa-save mr-1"></i>케이지 할당 저장
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 로그 관리 탭 -->
                    <div id="log-content" class="tab-content">
                        <!-- 로그 콘텐츠는 JavaScript로 동적으로 생성됩니다 -->
                    </div>

                </div>
            </main>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 날짜 포맷팅 함수 (25.10.1 형식)
            function formatDate(dateString) {
                if (!dateString) return '';
                const date = new Date(dateString);
                const year = date.getFullYear().toString().slice(-2); // 뒤 2자리만
                const month = date.getMonth() + 1;
                const day = date.getDate();
                return `${year}.${month}.${day}`;
            }

            // 날짜 범위 포맷팅 함수
            function formatDateRange(startDate, endDate) {
                const start = formatDate(startDate);
                const end = formatDate(endDate);
                return `${start} ~ ${end}`;
            }

            // 승인번호 데이터 (샘플)
            let approvalData = [
                {
                    id: 1,
                    approvalNumber: 'IACUC-2024-001',
                    projectTitle: '신약개발 연구',
                    experimentName: '마우스 독성실험',
                    building: '연구동 A',
                    room: '101호',
                    rack: 'Rack-01',
                    cagePosition: '4x5',
                    animalCount: '8마리',
                    animalName: 'C57BL/6J',
                    startDate: '2024-01-01',
                    endDate: '2024-03-31',
                    principalInvestigator: '김연구원',
                    participants: '박연구원, 이연구원'
                },
                {
                    id: 2,
                    approvalNumber: 'IACUC-2024-002',
                    projectTitle: '면역반응 연구',
                    experimentName: '쥐 면역실험',
                    building: '연구동 B',
                    room: '205호',
                    rack: 'Rack-03',
                    cagePosition: '3x4',
                    animalCount: '12마리',
                    animalName: 'BALB/c',
                    startDate: '2024-02-01',
                    endDate: '2024-05-31',
                    principalInvestigator: '최연구원',
                    participants: '정연구원, 한연구원'
                },
                {
                    id: 3,
                    approvalNumber: 'IACUC-2024-003',
                    projectTitle: '항암제 효과 연구',
                    experimentName: '마우스 항암실험',
                    building: '연구동 A',
                    room: '102호',
                    rack: 'Rack-02',
                    cagePosition: '2x3',
                    animalCount: '6마리',
                    animalName: 'ICR',
                    startDate: '2024-03-01',
                    endDate: '2024-06-30',
                    principalInvestigator: '윤연구원',
                    participants: '강연구원'
                },
                {
                    id: 4,
                    approvalNumber: 'IACUC-2024-004',
                    projectTitle: '신경계 연구',
                    experimentName: '쥐 신경실험',
                    building: '연구동 C',
                    room: '301호',
                    rack: 'Rack-05',
                    cagePosition: '4x4',
                    animalCount: '16마리',
                    animalName: 'Sprague-Dawley',
                    startDate: '2024-04-01',
                    endDate: '2024-07-31',
                    principalInvestigator: '조연구원',
                    participants: '서연구원, 임연구원, 오연구원'
                },
                {
                    id: 5,
                    approvalNumber: 'IACUC-2024-005',
                    projectTitle: '심혈관 연구',
                    experimentName: '마우스 심혈관실험',
                    building: '연구동 B',
                    room: '208호',
                    rack: 'Rack-04',
                    cagePosition: '2x5',
                    animalCount: '10마리',
                    animalName: 'C57BL/6J',
                    startDate: '2024-05-01',
                    endDate: '2024-08-31',
                    principalInvestigator: '홍연구원',
                    participants: '노연구원, 송연구원'
                },
                {
                    id: 6,
                    approvalNumber: 'IACUC-2025-001',
                    projectTitle: '면역치료 연구',
                    experimentName: '쥐 면역치료실험',
                    building: '연구동 A',
                    room: '103호',
                    rack: 'Rack-06',
                    cagePosition: '3x3',
                    animalCount: '9마리',
                    animalName: 'BALB/c',
                    startDate: '2025-01-15',
                    endDate: '2025-04-15',
                    principalInvestigator: '이연구원',
                    participants: '김연구원, 박연구원'
                },
                {
                    id: 7,
                    approvalNumber: 'IACUC-2025-002',
                    projectTitle: '항암제 개발',
                    experimentName: '마우스 항암제실험',
                    building: '연구동 C',
                    room: '302호',
                    rack: 'Rack-07',
                    cagePosition: '4x3',
                    animalCount: '12마리',
                    animalName: 'ICR',
                    startDate: '2025-02-01',
                    endDate: '2025-05-31',
                    principalInvestigator: '정연구원',
                    participants: '최연구원, 윤연구원, 강연구원'
                }
            ];

            let filteredApprovalData = [...approvalData];

            // 승인번호 목록 렌더링
            function renderApprovalList() {
                const tbody = document.querySelector('#approval-status-content tbody');
                if (!tbody) return;

                tbody.innerHTML = filteredApprovalData.map(item => `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${item.approvalNumber}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.projectTitle}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.experimentName}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.building}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.room}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.rack}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.cagePosition}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.animalCount}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.animalName}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatDateRange(item.startDate, item.endDate)}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.principalInvestigator}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.participants}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <button class="text-blue-600 hover:text-blue-800">보기</button>
                        </td>
                    </tr>
                `).join('');
            }

            // 날짜 필터링 함수
            function applyDateFilter() {
                const startDate = document.getElementById('filter-start-date').value;
                const endDate = document.getElementById('filter-end-date').value;

                filteredApprovalData = approvalData.filter(item => {
                    const itemStartDate = new Date(item.startDate);
                    const itemEndDate = new Date(item.endDate);
                    
                    let matchesStart = true;
                    let matchesEnd = true;

                    if (startDate) {
                        const filterStartDate = new Date(startDate);
                        matchesStart = itemStartDate >= filterStartDate || itemEndDate >= filterStartDate;
                    }

                    if (endDate) {
                        const filterEndDate = new Date(endDate);
                        matchesEnd = itemStartDate <= filterEndDate || itemEndDate <= filterEndDate;
                    }

                    return matchesStart && matchesEnd;
                });

                renderApprovalList();
            }

            // 날짜 필터 초기화
            function clearDateFilter() {
                document.getElementById('filter-start-date').value = '';
                document.getElementById('filter-end-date').value = '';
                filteredApprovalData = [...approvalData];
                renderApprovalList();
            }

            // 이벤트 리스너 등록
            document.getElementById('apply-date-filter').addEventListener('click', applyDateFilter);
            document.getElementById('clear-date-filter').addEventListener('click', clearDateFilter);

            // 초기 렌더링
            renderApprovalList();

            // 사용자 목록 관리
            let users = [
                { id: 1, name: '사용자1', email: 'user1@example.com', role: 'admin', roleName: '관리자' },
                { id: 2, name: '사용자2', email: 'user2@example.com', role: 'admin', roleName: '관리자' },
                { id: 3, name: '사용자3', email: 'user3@example.com', role: 'cage_manager', roleName: '케이지관리자' },
                { id: 4, name: '사용자4', email: 'user4@example.com', role: 'cage_manager', roleName: '케이지관리자' },
                { id: 5, name: '사용자5', email: 'user5@example.com', role: 'ethics_manager', roleName: '윤리관리자' },
                { id: 6, name: '사용자6', email: 'user6@example.com', role: 'ethics_manager', roleName: '윤리관리자' },
                { id: 7, name: '사용자7', email: 'user7@example.com', role: 'admin', roleName: '관리자' },
                { id: 8, name: '사용자8', email: 'user8@example.com', role: 'cage_manager', roleName: '케이지관리자' },
                { id: 9, name: '사용자9', email: 'user9@example.com', role: 'ethics_manager', roleName: '윤리관리자' },
                { id: 10, name: '사용자10', email: 'user10@example.com', role: 'admin', roleName: '관리자' },
                { id: 11, name: '사용자11', email: 'user11@example.com', role: 'cage_manager', roleName: '케이지관리자' },
                { id: 12, name: '사용자12', email: 'user12@example.com', role: 'ethics_manager', roleName: '윤리관리자' }
            ];

            let filteredUsers = [...users];
            let currentPage = 1;
            let itemsPerPage = 10;

            // 사용자 목록 렌더링
            function renderUsers() {
                const container = document.getElementById('users-list-container');
                const startIndex = (currentPage - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                const pageUsers = filteredUsers.slice(startIndex, endIndex);

                container.innerHTML = pageUsers.map(user => `
                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-700">${user.name}</span>
                            <span class="ml-2 text-xs text-gray-400">${user.email}</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <label class="flex items-center">
                                <input type="checkbox" name="principal_investigator[]" value="${user.name}" class="mr-2">
                                <span class="text-sm">연구책임자</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="experiment_manager[]" value="${user.name}" class="mr-2">
                                <span class="text-sm">실험책임자</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="experiment_participant[]" value="${user.name}" class="mr-2">
                                <span class="text-sm">실험진행자</span>
                            </label>
                        </div>
                    </div>
                `).join('');

                updatePagination();
            }

            // 페이징 업데이트
            function updatePagination() {
                const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
                const pageInfo = document.getElementById('users-page-info');
                const prevBtn = document.getElementById('prev-users');
                const nextBtn = document.getElementById('next-users');

                pageInfo.textContent = `${currentPage} / ${totalPages}`;
                prevBtn.disabled = currentPage === 1;
                nextBtn.disabled = currentPage === totalPages;
            }

            // 검색 기능 (이름 또는 이메일)
            document.getElementById('user-search').addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                filteredUsers = users.filter(user => 
                    user.name.toLowerCase().includes(searchTerm) || 
                    user.email.toLowerCase().includes(searchTerm)
                );
                currentPage = 1;
                renderUsers();
            });

            // 페이지당 항목 수 변경
            document.getElementById('users-per-page').addEventListener('change', function(e) {
                itemsPerPage = parseInt(e.target.value);
                currentPage = 1;
                renderUsers();
            });

            // 이전 페이지
            document.getElementById('prev-users').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    renderUsers();
                }
            });

            // 다음 페이지
            document.getElementById('next-users').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    renderUsers();
                }
            });

            // 초기 렌더링
            renderUsers();

            // 승인번호 변경용 사용자 목록 관리
            let modifyUsers = [...users];
            let modifyFilteredUsers = [...users];
            let modifyCurrentPage = 1;
            let modifyItemsPerPage = 10;

            // 승인번호 변경용 사용자 목록 렌더링
            function renderModifyUsers() {
                const container = document.getElementById('modify-users-list-container');
                const startIndex = (modifyCurrentPage - 1) * modifyItemsPerPage;
                const endIndex = startIndex + modifyItemsPerPage;
                const pageUsers = modifyFilteredUsers.slice(startIndex, endIndex);

                container.innerHTML = pageUsers.map(user => `
                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-700">${user.name}</span>
                            <span class="ml-2 text-xs text-gray-400">${user.email}</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <label class="flex items-center">
                                <input type="checkbox" name="modify_principal_investigator[]" value="${user.name}" class="mr-2">
                                <span class="text-sm">연구책임자</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="modify_experiment_manager[]" value="${user.name}" class="mr-2">
                                <span class="text-sm">실험책임자</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="modify_experiment_participant[]" value="${user.name}" class="mr-2">
                                <span class="text-sm">실험진행자</span>
                            </label>
                        </div>
                    </div>
                `).join('');

                updateModifyPagination();
            }

            // 승인번호 변경용 페이징 업데이트
            function updateModifyPagination() {
                const totalPages = Math.ceil(modifyFilteredUsers.length / modifyItemsPerPage);
                const pageInfo = document.getElementById('modify-users-page-info');
                const prevBtn = document.getElementById('modify-prev-users');
                const nextBtn = document.getElementById('modify-next-users');

                pageInfo.textContent = `${modifyCurrentPage} / ${totalPages}`;
                prevBtn.disabled = modifyCurrentPage === 1;
                nextBtn.disabled = modifyCurrentPage === totalPages;
            }

            // 승인번호 변경용 검색 기능
            document.getElementById('modify-user-search').addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                modifyFilteredUsers = modifyUsers.filter(user => 
                    user.name.toLowerCase().includes(searchTerm) || 
                    user.email.toLowerCase().includes(searchTerm)
                );
                modifyCurrentPage = 1;
                renderModifyUsers();
            });

            // 승인번호 변경용 페이지당 항목 수 변경
            document.getElementById('modify-users-per-page').addEventListener('change', function(e) {
                modifyItemsPerPage = parseInt(e.target.value);
                modifyCurrentPage = 1;
                renderModifyUsers();
            });

            // 승인번호 변경용 이전 페이지
            document.getElementById('modify-prev-users').addEventListener('click', function() {
                if (modifyCurrentPage > 1) {
                    modifyCurrentPage--;
                    renderModifyUsers();
                }
            });

            // 승인번호 변경용 다음 페이지
            document.getElementById('modify-next-users').addEventListener('click', function() {
                const totalPages = Math.ceil(modifyFilteredUsers.length / modifyItemsPerPage);
                if (modifyCurrentPage < totalPages) {
                    modifyCurrentPage++;
                    renderModifyUsers();
                }
            });

            // 승인번호 변경용 초기 렌더링
            renderModifyUsers();

            // 필요 케이지 수 변경 시 진행률 업데이트
            const requiredCagesInput = document.getElementById('required-cages');
            if (requiredCagesInput) {
                requiredCagesInput.addEventListener('input', updateProgress);
            }

            // 룸-랙 선택 기능
            const roomSelect = document.getElementById('room-select');
            const rackSelect = document.getElementById('rack-select');
            const roomSelection = document.getElementById('room-selection');
            const rackSelection = document.getElementById('rack-selection');
            const backToRoomsBtn = document.getElementById('back-to-rooms');
            const racksContainer = document.getElementById('racks-container');

            // 룸별 랙 데이터
            const roomRacks = {
                'room1': [
                    { id: 'rack1-1', name: '랙 1-1', cages: 20 },
                    { id: 'rack1-2', name: '랙 1-2', cages: 20 },
                    { id: 'rack1-3', name: '랙 1-3', cages: 20 }
                ],
                'room2': [
                    { id: 'rack2-1', name: '랙 2-1', cages: 15 },
                    { id: 'rack2-2', name: '랙 2-2', cages: 15 },
                    { id: 'rack2-3', name: '랙 2-3', cages: 15 }
                ],
                'room3': [
                    { id: 'rack3-1', name: '랙 3-1', cages: 25 },
                    { id: 'rack3-2', name: '랙 3-2', cages: 25 }
                ],
                'room4': [
                    { id: 'rack4-1', name: '랙 4-1', cages: 18 },
                    { id: 'rack4-2', name: '랙 4-2', cages: 18 },
                    { id: 'rack4-3', name: '랙 4-3', cages: 18 },
                    { id: 'rack4-4', name: '랙 4-4', cages: 18 }
                ]
            };

            // 룸 선택 시 랙 목록 업데이트
            roomSelect.addEventListener('change', function() {
                const selectedRoom = this.value;
                rackSelect.innerHTML = '<option value="">랙을 선택하세요</option>';
                
                if (selectedRoom && roomRacks[selectedRoom]) {
                    roomRacks[selectedRoom].forEach(rack => {
                        const option = document.createElement('option');
                        option.value = rack.id;
                        option.textContent = `${rack.name} (${rack.cages}개 케이지)`;
                        rackSelect.appendChild(option);
                    });
                    
                    // 랙 선택 영역 표시
                    rackSelection.classList.remove('hidden');
                    backToRoomsBtn.classList.remove('hidden');
                } else {
                    rackSelection.classList.add('hidden');
                    backToRoomsBtn.classList.add('hidden');
                    racksContainer.innerHTML = '';
                }
            });

            // 랙 선택 시 케이지 그리드 표시
            rackSelect.addEventListener('change', function() {
                const selectedRoom = roomSelect.value;
                const selectedRack = this.value;
                
                if (selectedRoom && selectedRack && roomRacks[selectedRoom]) {
                    const rack = roomRacks[selectedRoom].find(r => r.id === selectedRack);
                    if (rack) {
                        renderCageGrid(rack);
                    }
                } else {
                    racksContainer.innerHTML = '';
                }
            });

            // 뒤로가기 버튼
            backToRoomsBtn.addEventListener('click', function() {
                roomSelect.value = '';
                rackSelect.innerHTML = '<option value="">랙을 선택하세요</option>';
                rackSelection.classList.add('hidden');
                this.classList.add('hidden');
                racksContainer.innerHTML = '';
            });

            // 케이지 그리드 렌더링
            function renderCageGrid(rack) {
                const gridSize = Math.ceil(Math.sqrt(rack.cages));
                let gridHTML = `
                    <div class="mb-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-3">${rack.name} - 케이지 선택</h4>
                        <div class="grid gap-2" style="grid-template-columns: repeat(${gridSize}, 1fr); max-width: 100%;">
                `;
                
                for (let i = 1; i <= rack.cages; i++) {
                    gridHTML += `
                        <label class="flex items-center justify-center w-12 h-12 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-300 transition-all duration-200">
                            <input type="checkbox" name="selected_cages[]" value="${rack.id}-cage${i}" class="hidden">
                            <span class="text-sm font-medium">${i}</span>
                        </label>
                    `;
                }
                
                gridHTML += `
                        </div>
                        <div class="mt-3 text-sm text-gray-600 font-medium">
                            총 ${rack.cages}개 케이지 중 <span id="selected-cage-count" class="text-blue-600">0</span>개 선택됨
                        </div>
                    </div>
                `;
                
                racksContainer.innerHTML = gridHTML;
                
                // 케이지 선택 이벤트 리스너 추가
                const checkboxes = racksContainer.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        const label = this.parentElement;
                        if (this.checked) {
                            label.classList.add('bg-blue-500', 'text-white', 'border-blue-500', 'shadow-md');
                            label.classList.remove('hover:bg-blue-50', 'hover:border-blue-300');
                        } else {
                            label.classList.remove('bg-blue-500', 'text-white', 'border-blue-500', 'shadow-md');
                            label.classList.add('hover:bg-blue-50', 'hover:border-blue-300');
                        }
                        updateSelectedCageCount();
                        updateProgress();
                    });
                });
            }

            // 선택된 케이지 수 업데이트
            function updateSelectedCageCount() {
                const selectedCount = racksContainer.querySelectorAll('input[type="checkbox"]:checked').length;
                const countElement = document.getElementById('selected-cage-count');
                if (countElement) {
                    countElement.textContent = selectedCount;
                }
            }

            // 진행률 업데이트
            function updateProgress() {
                const selectedCount = racksContainer.querySelectorAll('input[type="checkbox"]:checked').length;
                const totalCages = racksContainer.querySelectorAll('input[type="checkbox"]').length;
                const requiredCages = parseInt(document.getElementById('required-cages').value) || 0;
                
                const progressBar = document.getElementById('progress-bar');
                const selectedCountSpan = document.getElementById('selected-count');
                const requiredCountSpan = document.getElementById('required-count');
                const statusText = document.getElementById('selection-status');
                
                // 선택된 케이지 수와 필요 케이지 수 업데이트
                if (selectedCountSpan) selectedCountSpan.textContent = selectedCount;
                if (requiredCountSpan) requiredCountSpan.textContent = requiredCages;
                
                // 진행률 계산 (필요 케이지 수 기준)
                let progressPercentage = 0;
                if (requiredCages > 0) {
                    progressPercentage = Math.min((selectedCount / requiredCages) * 100, 100);
                }
                
                // 진행률 바 업데이트
                if (progressBar) {
                    progressBar.style.width = `${progressPercentage}%`;
                }
                
                // 상태 메시지 업데이트
                if (statusText) {
                    if (selectedCount === 0) {
                        statusText.textContent = '케이지를 선택해주세요.';
                    } else if (selectedCount < requiredCages) {
                        statusText.textContent = `${requiredCages - selectedCount}개 더 선택해주세요.`;
                    } else if (selectedCount === requiredCages) {
                        statusText.textContent = '필요한 케이지를 모두 선택했습니다!';
                    } else {
                        statusText.textContent = `필요한 케이지보다 ${selectedCount - requiredCages}개 더 선택했습니다.`;
                    }
                }
            }

            // 탭 전환 기능
            const approvalStatusTab = document.getElementById('approval-status-tab');
            const approvalCreateTab = document.getElementById('approval-create-tab');
            const approvalModifyTab = document.getElementById('approval-modify-tab');
            const approvalStatusContent = document.getElementById('approval-status-content');
            const approvalCreateContent = document.getElementById('approval-create-content');
            const approvalModifyContent = document.getElementById('approval-modify-content');

            approvalStatusTab.addEventListener('click', function() {
                // 탭 버튼 스타일 변경
                approvalStatusTab.classList.remove('inactive');
                approvalStatusTab.classList.add('active');
                approvalCreateTab.classList.remove('active');
                approvalCreateTab.classList.add('inactive');
                approvalModifyTab.classList.remove('active');
                approvalModifyTab.classList.add('inactive');

                // 콘텐츠 표시/숨김
                approvalStatusContent.classList.add('active');
                approvalStatusContent.classList.remove('hidden');
                approvalCreateContent.classList.remove('active');
                approvalCreateContent.classList.add('hidden');
                approvalModifyContent.classList.remove('active');
                approvalModifyContent.classList.add('hidden');
            });

            approvalCreateTab.addEventListener('click', function() {
                // 탭 버튼 스타일 변경
                approvalCreateTab.classList.remove('inactive');
                approvalCreateTab.classList.add('active');
                approvalStatusTab.classList.remove('active');
                approvalStatusTab.classList.add('inactive');
                approvalModifyTab.classList.remove('active');
                approvalModifyTab.classList.add('inactive');

                // 콘텐츠 표시/숨김
                approvalCreateContent.classList.add('active');
                approvalCreateContent.classList.remove('hidden');
                approvalStatusContent.classList.remove('active');
                approvalStatusContent.classList.add('hidden');
                approvalModifyContent.classList.remove('active');
                approvalModifyContent.classList.add('hidden');
            });

            approvalModifyTab.addEventListener('click', function() {
                // 탭 버튼 스타일 변경
                approvalModifyTab.classList.remove('inactive');
                approvalModifyTab.classList.add('active');
                approvalStatusTab.classList.remove('active');
                approvalStatusTab.classList.add('inactive');
                approvalCreateTab.classList.remove('active');
                approvalCreateTab.classList.add('inactive');

                // 콘텐츠 표시/숨김
                approvalModifyContent.classList.add('active');
                approvalModifyContent.classList.remove('hidden');
                approvalStatusContent.classList.remove('active');
                approvalStatusContent.classList.add('hidden');
                approvalCreateContent.classList.remove('active');
                approvalCreateContent.classList.add('hidden');
            });

            // 로그 탭 이벤트 리스너 추가
            const logTab = document.getElementById('log-tab');
            
            if (logTab) {
                logTab.addEventListener('click', function() {
                    showLogTab('system-log');
                });
            }


            // 작업 유형에 따른 옵션 표시/숨김
            const operationRadios = document.querySelectorAll('input[name="operation"]');
            const modifyOptions = document.getElementById('modify-options');
            const disposeOptions = document.getElementById('dispose-options');

            operationRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.value === 'modify') {
                        modifyOptions.classList.remove('hidden');
                        disposeOptions.classList.add('hidden');
                    } else if (this.value === 'dispose') {
                        disposeOptions.classList.remove('hidden');
                        modifyOptions.classList.add('hidden');
                    }
                });
            });

            // 승인번호 생성 시 케이지 할당 관련 기능
            const createBuildingSelect = document.getElementById('create-building-select');
            const createRoomSelect = document.getElementById('create-room-select');
            const createRackSelect = document.getElementById('create-rack-select');
            const createCageGrid = document.getElementById('create-cage-grid');
            const createSelectedCages = document.getElementById('create-selected-cages');
            const createSelectedCagesList = document.getElementById('create-selected-cages-list');

            // 건물 선택 시 룸 옵션 업데이트
            if (createBuildingSelect) {
            createBuildingSelect.addEventListener('change', function() {
                createRoomSelect.disabled = !this.value;
                createRackSelect.disabled = true;
                createRoomSelect.innerHTML = '<option value="">먼저 건물을 선택하세요</option>';
                createRackSelect.innerHTML = '<option value="">먼저 룸을 선택하세요</option>';
                createCageGrid.innerHTML = '<div class="text-center text-gray-500 py-8"><i class="fas fa-cube text-4xl mb-2"></i><p>먼저 랙을 선택하세요</p></div>';

                if (this.value === 'L1') {
                    const rooms = [
                        { value: '203', text: '203호실' },
                        { value: '204', text: '204호실' },
                        { value: '207', text: '207호실 (IVC rack)' },
                        { value: '208', text: '208호실 (IVC rack)' },
                        { value: '209', text: '209호실 (IVC rack)' }
                    ];
                    rooms.forEach(room => {
                        const option = document.createElement('option');
                        option.value = room.value;
                        option.textContent = room.text;
                        createRoomSelect.appendChild(option);
                    });
                } else if (this.value === 'L2') {
                    const rooms = [
                        { value: '301', text: '301호실' },
                        { value: '302', text: '302호실' }
                    ];
                    rooms.forEach(room => {
                        const option = document.createElement('option');
                        option.value = room.value;
                        option.textContent = room.text;
                        createRoomSelect.appendChild(option);
                    });
                }
            });
            }

            // 룸 선택 시 랙 옵션 업데이트
            if (createRoomSelect) {
            createRoomSelect.addEventListener('change', function() {
                createRackSelect.disabled = !this.value;
                createRackSelect.innerHTML = '<option value="">먼저 룸을 선택하세요</option>';
                createCageGrid.innerHTML = '<div class="text-center text-gray-500 py-8"><i class="fas fa-cube text-4xl mb-2"></i><p>먼저 랙을 선택하세요</p></div>';

                if (this.value) {
                    const racks = [
                        { value: '개나리-2', text: '개나리-2 (5x4)' },
                        { value: '개나리-5', text: '개나리-5 (9x10)' },
                        { value: 'Just4', text: 'Just4 (5x4)' },
                        { value: '실험-1', text: '실험-1 (8x5)' },
                        { value: 'IVC-1', text: 'IVC-1 (3x6)' },
                        { value: 'IVC-2', text: 'IVC-2 (3x6)' }
                    ];
                    racks.forEach(rack => {
                        const option = document.createElement('option');
                        option.value = rack.value;
                        option.textContent = rack.text;
                        createRackSelect.appendChild(option);
                    });
                }
            });

            // 랙 선택 시 케이지 그리드 표시
            createRackSelect.addEventListener('change', function() {
                if (this.value) {
                    generateCreateCageGrid(this.value);
                } else {
                    createCageGrid.innerHTML = '<div class="text-center text-gray-500 py-8"><i class="fas fa-cube text-4xl mb-2"></i><p>먼저 랙을 선택하세요</p></div>';
                }
            });

            // 케이지 그리드 생성 함수
            function generateCreateCageGrid(rackName) {
                const rackConfigs = {
                    '개나리-2': { rows: 4, cols: 5 },
                    '개나리-5': { rows: 10, cols: 9 },
                    'Just4': { rows: 4, cols: 5 },
                    '실험-1': { rows: 5, cols: 8 },
                    'IVC-1': { rows: 6, cols: 3 },
                    'IVC-2': { rows: 6, cols: 3 }
                };

                const config = rackConfigs[rackName] || { rows: 4, cols: 5 };
                const grid = document.createElement('div');
                grid.className = 'grid gap-1 p-4 bg-gray-100 rounded-lg';
                grid.style.gridTemplateColumns = `repeat(${config.cols}, 1fr)`;

                for (let row = 1; row <= config.rows; row++) {
                    for (let col = 1; col <= config.cols; col++) {
                        const cage = document.createElement('div');
                        cage.className = 'w-12 h-12 bg-white border-2 border-gray-300 rounded cursor-pointer flex items-center justify-center text-xs font-medium hover:bg-blue-100 transition-colors';
                        cage.textContent = `${col}x${row}`;
                        cage.dataset.position = `${col}x${row}`;
                        cage.addEventListener('click', function() {
                            toggleCreateCageSelection(this);
                        });
                        grid.appendChild(cage);
                    }
                }

                createCageGrid.innerHTML = '';
                createCageGrid.appendChild(grid);
            }
            }

            // 케이지 선택 토글
            function toggleCreateCageSelection(cageElement) {
                if (cageElement.classList.contains('bg-blue-500')) {
                    cageElement.classList.remove('bg-blue-500', 'text-white');
                    cageElement.classList.add('bg-white', 'border-gray-300');
                } else {
                    cageElement.classList.remove('bg-white', 'border-gray-300');
                    cageElement.classList.add('bg-blue-500', 'text-white');
                }
                updateCreateSelectedCages();
            }

            // 선택된 케이지 업데이트
            function updateCreateSelectedCages() {
                const selectedCageElements = createCageGrid.querySelectorAll('.bg-blue-500');
                if (selectedCageElements.length > 0) {
                    createSelectedCages.classList.remove('hidden');
                    createSelectedCagesList.innerHTML = '';
                    selectedCageElements.forEach(cage => {
                        const div = document.createElement('div');
                        div.className = 'flex items-center justify-between p-2 bg-blue-50 rounded';
                        div.innerHTML = `
                            <span class="text-sm font-medium">${cage.dataset.position}</span>
                            <button onclick="removeCreateCageSelection(this)" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                        createSelectedCagesList.appendChild(div);
                    });
                } else {
                    createSelectedCages.classList.add('hidden');
                }
            }

            // 케이지 선택 제거
            window.removeCreateCageSelection = function(button) {
                const position = button.parentElement.querySelector('span').textContent;
                const cageElement = createCageGrid.querySelector(`[data-position="${position}"]`);
                if (cageElement) {
                    cageElement.classList.remove('bg-blue-500', 'text-white');
                    cageElement.classList.add('bg-white', 'border-gray-300');
                    updateCreateSelectedCages();
                }
            };

            // 케이지 할당 관련 전역 변수
            let selectedCages = [];
            let currentApprovalNumber = '';

            // 승인번호 선택 시 케이지 할당 로드
            window.loadCageAssignment = function() {
                const select = document.getElementById('assignment-approval');
                const selectedOption = select.options[select.selectedIndex];
                
                if (selectedOption.value) {
                    currentApprovalNumber = selectedOption.value;
                    const experimentName = selectedOption.textContent.split(' - ')[1];
                    const animalCount = selectedOption.dataset.animals;
                    
                    // 승인번호 정보 표시
                    document.getElementById('selected-approval-number').textContent = currentApprovalNumber;
                    document.getElementById('selected-experiment-name').textContent = experimentName;
                    document.getElementById('current-animal-count').textContent = animalCount;
                    document.getElementById('assignment-info').classList.remove('hidden');
                    
                    // 케이지 그리드 로드
                    loadRackCageGrid();
                } else {
                    document.getElementById('assignment-info').classList.add('hidden');
                    document.getElementById('rack-cage-grid').innerHTML = '';
                    document.getElementById('selected-cages-info').classList.add('hidden');
                    selectedCages = [];
                }
            };

            // 랙별 케이지 그리드 로드
            function loadRackCageGrid() {
                const gridContainer = document.getElementById('rack-cage-grid');
                gridContainer.innerHTML = '';

                // 랙 데이터 (실제로는 서버에서 가져와야 함)
                const racks = [
                    { name: '개나리-1', building: 'L1', room: '203', rows: 4, cols: 9, occupied: ['1x1', '1x2', '2x1'] },
                    { name: '개나리-2', building: 'L1', room: '203', rows: 4, cols: 9, occupied: ['1x3', '2x2', '3x1'] },
                    { name: '개나리-3', building: 'L1', room: '203', rows: 4, cols: 9, occupied: ['1x1', '2x3', '4x2'] },
                    { name: '진달래-1', building: 'L1', room: '204', rows: 4, cols: 9, occupied: ['1x2', '3x1'] },
                    { name: '진달래-2', building: 'L1', room: '204', rows: 4, cols: 9, occupied: ['2x2', '3x3'] }
                ];

                racks.forEach(rack => {
                    const rackDiv = document.createElement('div');
                    rackDiv.className = 'border border-gray-200 rounded-lg p-4';
                    rackDiv.innerHTML = `
                        <h4 class="font-medium text-gray-900 mb-3">${rack.building} ${rack.room}호 ${rack.name} (${rack.rows}×${rack.cols})</h4>
                        <div class="grid gap-1" style="grid-template-columns: repeat(${rack.cols}, 1fr);">
                            ${generateCageGrid(rack.rows, rack.cols, rack.occupied, rack.name, rack.building, rack.room)}
                        </div>
                    `;
                    gridContainer.appendChild(rackDiv);
                });
            }

            // 케이지 그리드 생성
            function generateCageGrid(rows, cols, occupied, rackName, building, room) {
                let html = '';
                for (let row = 1; row <= rows; row++) {
                    for (let col = 1; col <= cols; col++) {
                        const position = `${row}×${col}`;
                        const isOccupied = occupied.includes(position);
                        const isSelected = selectedCages.some(cage => 
                            cage.position === position && cage.rack === rackName
                        );
                        
                        let classes = 'w-8 h-8 border rounded text-xs flex items-center justify-center cursor-pointer transition-colors';
                        if (isOccupied) {
                            classes += ' bg-red-100 border-red-300 text-red-600 cursor-not-allowed';
                        } else if (isSelected) {
                            classes += ' bg-green-500 text-white border-green-600';
                        } else {
                            classes += ' bg-white border-gray-300 hover:bg-gray-50';
                        }
                        
                        html += `
                            <div class="${classes}" 
                                 data-position="${position}" 
                                 data-rack="${rackName}" 
                                 data-building="${building}" 
                                 data-room="${room}"
                                 onclick="${isOccupied ? '' : 'toggleCageSelection(this)'}">
                                ${isOccupied ? '●' : position}
                            </div>
                        `;
                    }
                }
                return html;
            }

            // 케이지 선택 토글
            window.toggleCageSelection = function(cageElement) {
                const position = cageElement.dataset.position;
                const rack = cageElement.dataset.rack;
                const building = cageElement.dataset.building;
                const room = cageElement.dataset.room;
                
                const existingIndex = selectedCages.findIndex(cage => 
                    cage.position === position && cage.rack === rack
                );
                
                if (existingIndex > -1) {
                    // 이미 선택된 케이지면 제거
                    selectedCages.splice(existingIndex, 1);
                    cageElement.classList.remove('bg-green-500', 'text-white', 'border-green-600');
                    cageElement.classList.add('bg-white', 'border-gray-300');
                } else {
                    // 새로 선택
                    selectedCages.push({
                        position: position,
                        rack: rack,
                        building: building,
                        room: room
                    });
                    cageElement.classList.remove('bg-white', 'border-gray-300');
                    cageElement.classList.add('bg-green-500', 'text-white', 'border-green-600');
                }
                
                updateSelectedCagesList();
            };

            // 선택된 케이지 목록 업데이트
            function updateSelectedCagesList() {
                const selectedCagesInfo = document.getElementById('selected-cages-info');
                const selectedCagesList = document.getElementById('selected-cages-list');
                
                if (selectedCages.length > 0) {
                    selectedCagesInfo.classList.remove('hidden');
                    selectedCagesList.innerHTML = '';
                    
                    selectedCages.forEach((cage, index) => {
                        const div = document.createElement('div');
                        div.className = 'flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-lg';
                        div.innerHTML = `
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-cube text-green-500"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">${cage.building} ${cage.room}호 ${cage.rack}</p>
                                    <p class="text-xs text-gray-600">케이지 위치: ${cage.position}</p>
                                </div>
                            </div>
                            <button onclick="removeCageSelection(${index})" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                        selectedCagesList.appendChild(div);
                    });
                } else {
                    selectedCagesInfo.classList.add('hidden');
                }
            }

            // 케이지 선택 제거
            window.removeCageSelection = function(index) {
                const removedCage = selectedCages[index];
                selectedCages.splice(index, 1);
                
                // 그리드에서 해당 케이지 스타일 업데이트
                const cageElement = document.querySelector(`[data-position="${removedCage.position}"][data-rack="${removedCage.rack}"]`);
                if (cageElement) {
                    cageElement.classList.remove('bg-green-500', 'text-white', 'border-green-600');
                    cageElement.classList.add('bg-white', 'border-gray-300');
                }
                
                updateSelectedCagesList();
            };

            // 선택 초기화
            window.clearSelection = function() {
                selectedCages.forEach(cage => {
                    const cageElement = document.querySelector(`[data-position="${cage.position}"][data-rack="${cage.rack}"]`);
                    if (cageElement) {
                        cageElement.classList.remove('bg-green-500', 'text-white', 'border-green-600');
                        cageElement.classList.add('bg-white', 'border-gray-300');
                    }
                });
                selectedCages = [];
                updateSelectedCagesList();
            };

            // 케이지 할당 저장
            window.saveCageAssignment = function() {
                if (!currentApprovalNumber) {
                    alert('승인번호를 선택해주세요.');
                    return;
                }
                
                if (selectedCages.length === 0) {
                    alert('할당할 케이지를 선택해주세요.');
                    return;
                }
                
                // 실제 구현에서는 서버로 데이터 전송
                console.log('케이지 할당 저장:', {
                    approvalNumber: currentApprovalNumber,
                    cages: selectedCages
                });
                
                alert(`케이지 할당이 완료되었습니다!\n\n승인번호: ${currentApprovalNumber}\n할당된 케이지: ${selectedCages.length}개`);
                
                // 선택 초기화
                clearSelection();
            };

            // 사용자 목록 로드
            loadUserList();
            
            // 케이지 그리드 초기화
            setTimeout(() => {
                console.log('케이지 그리드 초기화 시작');
                initializeCageGrids();
            }, 1000);
        });

        // 선택된 사용자들을 저장하는 객체
        let selectedUsers = {
            principalInvestigator: null,
            experimentManager: null,
            participants: []
        };

        // 사용자 목록 로드
        function loadUserList() {
            console.log('사용자 목록 로드 시작');
            
            // 서버에서 전달받은 사용자 데이터 사용
            let users = @json($users ?? []);
            
            // 사용자 데이터가 없으면 샘플 데이터 사용
            if (!users || users.length === 0) {
                users = [
                    { id: 1, name: '홍호홍', role: '교수', department: '생명과학과' },
                    { id: 2, name: '김연구원', role: '연구원', department: '생명과학과' },
                    { id: 3, name: '이박사', role: '박사', department: '의학과' },
                    { id: 4, name: '박실험원', role: '실험원', department: '생명과학과' },
                    { id: 5, name: '최연구원', role: '연구원', department: '의학과' },
                    { id: 6, name: '정교수', role: '교수', department: '수의학과' },
                    { id: 7, name: '한실험원', role: '실험원', department: '수의학과' },
                    { id: 8, name: '오나리개', role: '연구원', department: '생명과학과' },
                    { id: 9, name: '구리', role: '실험원', department: '의학과' },
                    { id: 10, name: '나동물', role: '연구원', department: '수의학과' }
                ];
            }
            
            // 사용자 목록 렌더링
            renderUsersList(users);
            
            console.log('사용자 목록 로드 완료');
        }

        // 사용자 목록 렌더링
        function renderUsersList(users) {
            const usersList = document.getElementById('users-list');
            if (!usersList) return;
            
            usersList.innerHTML = '';
            
            users.forEach(user => {
                const userDiv = document.createElement('div');
                userDiv.className = 'flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50';
                
                userDiv.innerHTML = `
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">${user.name}</div>
                        <div class="text-sm text-gray-500">${user.role || '연구원'}, ${user.department || '기타'}</div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="principal-investigator-radio" value="${user.name}" class="mr-2" onchange="selectPrincipalInvestigator('${user.name}')">
                            <span class="text-sm text-blue-600">연구책임자</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="experiment-manager-radio" value="${user.name}" class="mr-2" onchange="selectExperimentManager('${user.name}')">
                            <span class="text-sm text-green-600">실험책임자</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="participant-checkbox" value="${user.name}" class="mr-2" onchange="toggleParticipant('${user.name}')">
                            <span class="text-sm text-purple-600">참여자</span>
                        </label>
                    </div>
                `;
                
                usersList.appendChild(userDiv);
            });
        }

        // 연구책임자 선택
        function selectPrincipalInvestigator(userName) {
            selectedUsers.principalInvestigator = userName;
            updateSelectedDisplay();
        }

        // 실험책임자 선택
        function selectExperimentManager(userName) {
            selectedUsers.experimentManager = userName;
            updateSelectedDisplay();
        }

        // 실험참여자 토글
        function toggleParticipant(userName) {
            const checkbox = document.querySelector(`input[name="participant-checkbox"][value="${userName}"]`);
            if (checkbox.checked) {
                if (!selectedUsers.participants.includes(userName)) {
                    selectedUsers.participants.push(userName);
                }
            } else {
                selectedUsers.participants = selectedUsers.participants.filter(name => name !== userName);
            }
            updateSelectedDisplay();
        }

        // 선택된 사용자 표시 업데이트
        function updateSelectedDisplay() {
            // 연구책임자 표시
            const principalDiv = document.getElementById('selected-principal-investigator');
            const principalInput = document.getElementById('principal-investigator');
            if (selectedUsers.principalInvestigator) {
                principalDiv.textContent = selectedUsers.principalInvestigator;
                principalDiv.className = 'min-h-[40px] p-2 border border-gray-300 rounded-lg bg-blue-50 text-sm text-blue-800';
                principalInput.value = selectedUsers.principalInvestigator;
            } else {
                principalDiv.textContent = '선택된 사용자가 없습니다';
                principalDiv.className = 'min-h-[40px] p-2 border border-gray-300 rounded-lg bg-white text-sm text-gray-500';
                principalInput.value = '';
            }

            // 실험책임자 표시
            const managerDiv = document.getElementById('selected-experiment-manager');
            const managerInput = document.getElementById('experiment-manager');
            if (selectedUsers.experimentManager) {
                managerDiv.textContent = selectedUsers.experimentManager;
                managerDiv.className = 'min-h-[40px] p-2 border border-gray-300 rounded-lg bg-green-50 text-sm text-green-800';
                managerInput.value = selectedUsers.experimentManager;
            } else {
                managerDiv.textContent = '선택된 사용자가 없습니다';
                managerDiv.className = 'min-h-[40px] p-2 border border-gray-300 rounded-lg bg-white text-sm text-gray-500';
                managerInput.value = '';
            }

            // 실험참여자 표시
            const participantsDiv = document.getElementById('selected-participants');
            const participantsInput = document.getElementById('participants');
            if (selectedUsers.participants.length > 0) {
                participantsDiv.textContent = selectedUsers.participants.join(', ');
                participantsDiv.className = 'min-h-[40px] p-2 border border-gray-300 rounded-lg bg-purple-50 text-sm text-purple-800';
                participantsInput.value = selectedUsers.participants.join(',');
            } else {
                participantsDiv.textContent = '선택된 사용자가 없습니다';
                participantsDiv.className = 'min-h-[40px] p-2 border border-gray-300 rounded-lg bg-white text-sm text-gray-500';
                participantsInput.value = '';
            }
        }

        // 승인번호 자동 생성
        function generateApprovalNumber() {
            const currentYear = new Date().getFullYear();
            const randomNumber = Math.floor(Math.random() * 999) + 1;
            const approvalNumber = `IACUC-${currentYear}-${randomNumber.toString().padStart(3, '0')}`;
            document.getElementById('approval-number').value = approvalNumber;
        }

        // 승인번호만 생성
        function saveApprovalOnly() {
            const form = document.getElementById('approval-create-form');
            const formData = new FormData(form);
            
            // 필수 필드 검증
            const requiredFields = ['approval_number', 'project_title', 'experiment_name', 'principal_investigator', 'experiment_manager', 'start_date', 'end_date', 'animal_species', 'expected_animal_count', 'required_cages'];
            let isValid = true;
            let missingFields = [];

            requiredFields.forEach(field => {
                const value = formData.get(field);
                if (!value || value.trim() === '') {
                    isValid = false;
                    missingFields.push(field);
                }
            });

            if (!isValid) {
                alert('모든 필수 필드를 입력해주세요.');
                return;
            }

            // 날짜 검증
            const startDate = new Date(formData.get('start_date'));
            const endDate = new Date(formData.get('end_date'));
            
            if (startDate >= endDate) {
                alert('종료일은 시작일보다 늦어야 합니다.');
                return;
            }

            // 승인번호 중복 검증 (실제로는 서버에서 확인)
            const approvalNumber = formData.get('approval_number');
            if (isApprovalNumberExists(approvalNumber)) {
                alert('이미 존재하는 승인번호입니다. 다른 번호를 입력해주세요.');
                return;
            }

            // 승인번호 생성
            const approvalData = {
                approval_number: approvalNumber,
                title: formData.get('project_title'),
                experiment_name: formData.get('experiment_name'),
                principal_investigator: formData.get('principal_investigator'),
                experiment_manager: formData.get('experiment_manager'),
                participants: formData.getAll('participants[]'),
                start_date: formData.get('start_date'),
                end_date: formData.get('end_date'),
                animal_species: formData.get('animal_species'),
                expected_animal_count: parseInt(formData.get('expected_animal_count')),
                required_cages: parseInt(formData.get('required_cages')),
                experiment_description: formData.get('experiment_description'),
                status: 'pending'
            };

            // 실제 구현에서는 서버로 데이터 전송
            console.log('승인번호 생성:', approvalData);
            
            alert(`승인번호가 생성되었습니다!\n\n승인번호: ${approvalNumber}\n과제명: ${approvalData.title}\n상태: 대기중`);
            
            // 폼 초기화
            form.reset();
            
            // 승인번호 현황 탭으로 이동
            switchTab('approval-status-tab');
        }

        // 승인번호 중복 검증 (임시 함수)
        function isApprovalNumberExists(approvalNumber) {
            // 실제로는 서버에서 확인
            const existingNumbers = ['IACUC-2024-001', 'IACUC-2024-002', 'IACUC-2024-003'];
            return existingNumbers.includes(approvalNumber);
        }

        // 폼 제출 처리
        document.getElementById('approval-create-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            // 필수 필드 검증
            const requiredFields = ['approval_number', 'project_title', 'experiment_name', 'principal_investigator', 'experiment_manager', 'start_date', 'end_date', 'animal_species', 'expected_animal_count', 'required_cages'];
            let isValid = true;
            let missingFields = [];

            requiredFields.forEach(field => {
                const value = formData.get(field);
                if (!value || value.trim() === '') {
                    isValid = false;
                    missingFields.push(field);
                }
            });

            if (!isValid) {
                alert('모든 필수 필드를 입력해주세요.');
                return;
            }

            // 승인번호 생성 및 케이지 할당
            const approvalData = {
                approval_number: formData.get('approval_number'),
                title: formData.get('project_title'),
                experiment_name: formData.get('experiment_name'),
                principal_investigator: formData.get('principal_investigator'),
                experiment_manager: formData.get('experiment_manager'),
                participants: formData.getAll('participants[]'),
                start_date: formData.get('start_date'),
                end_date: formData.get('end_date'),
                animal_species: formData.get('animal_species'),
                expected_animal_count: parseInt(formData.get('expected_animal_count')),
                required_cages: parseInt(formData.get('required_cages')),
                experiment_description: formData.get('experiment_description'),
                status: 'active'
            };

            // 실제 구현에서는 서버로 데이터 전송
            console.log('승인번호 생성 및 케이지 할당:', approvalData);
            
            alert(`승인번호가 생성되고 케이지 할당이 완료되었습니다!\n\n승인번호: ${approvalData.approval_number}\n과제명: ${approvalData.title}\n필요 케이지: ${approvalData.required_cages}개\n상태: 활성`);
            
            // 폼 초기화
            this.reset();
            
            // 승인번호 현황 탭으로 이동
            switchTab('approval-status-tab');
        });

        // 탭 전환 함수
        function switchTab(tabId) {
            // 모든 탭 버튼 비활성화
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
                btn.classList.add('inactive');
            });
            
            // 모든 탭 콘텐츠 숨기기
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
                content.classList.add('hidden');
            });
            
            // 선택된 탭 활성화
            document.getElementById(tabId).classList.remove('inactive');
            document.getElementById(tabId).classList.add('active');
            
            // 해당 탭 콘텐츠 표시
            const contentId = tabId.replace('-tab', '-content');
            const contentElement = document.getElementById(contentId);
            if (contentElement) {
                contentElement.classList.add('active');
                contentElement.classList.remove('hidden');
            }
        }

        // 승인번호 변경/폐기 관련 함수들
        function toggleOperationOptions() {
            const modifyOptions = document.getElementById('modify-options');
            const disposeOptions = document.getElementById('dispose-options');
            const operation = document.querySelector('input[name="operation"]:checked');
            
            // 모든 옵션 숨기기
            modifyOptions.classList.add('hidden');
            disposeOptions.classList.add('hidden');
            
            // 선택된 옵션 표시
            if (operation) {
                if (operation.value === 'modify') {
                    modifyOptions.classList.remove('hidden');
                } else if (operation.value === 'dispose') {
                    disposeOptions.classList.remove('hidden');
                }
            }
        }

        function updateApprovalPreview() {
            const select = document.getElementById('approval-select');
            const preview = document.getElementById('approval-preview');
            const previewContainer = document.getElementById('approval-preview-container');
            const selectedOption = select.options[select.selectedIndex];
            
            if (select.value === '') {
                previewContainer.classList.add('hidden');
                return;
            }
            
            // 미리보기 컨테이너 표시
            previewContainer.classList.remove('hidden');
            
            const animalCount = selectedOption.getAttribute('data-animals');
            const status = selectedOption.getAttribute('data-status');
            const statusText = {
                'active': '진행중',
                'pending': '대기중',
                'completed': '완료'
            }[status] || status;
            
            const statusColor = {
                'active': 'text-green-600',
                'pending': 'text-yellow-600',
                'completed': 'text-blue-600'
            }[status] || 'text-gray-600';
            
            preview.innerHTML = `
                <div class="space-y-2">
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">승인번호:</span> 
                        <span class="text-blue-600 font-mono">${select.value}</span>
                    </div>
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">연구제목:</span> 
                        <span class="text-gray-700">${selectedOption.textContent}</span>
                    </div>
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">동물 수:</span> 
                        <span class="text-gray-700">${animalCount}마리</span>
                    </div>
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">상태:</span> 
                        <span class="px-2 py-1 rounded text-xs ${
                            status === 'active' ? 'bg-green-100 text-green-800' :
                            status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                            'bg-gray-100 text-gray-800'
                        }">${statusText}</span>
                    </div>
                </div>
            `;
        }

        function executeApprovalOperation() {
            const select = document.getElementById('approval-select');
            const operation = document.querySelector('input[name="operation"]:checked');
            
            if (select.value === '') {
                alert('승인번호를 선택해주세요.');
                return;
            }
            
            if (!operation) {
                alert('작업 유형을 선택해주세요.');
                return;
            }
            
            if (operation.value === 'modify') {
                const changeReason = document.querySelector('#modify-options textarea').value;
                if (!changeReason.trim()) {
                    alert('변경 사유를 입력해주세요.');
                    return;
                }
                
                alert(`${select.value} 승인번호 정보변경이 완료되었습니다.`);
            } else if (operation.value === 'dispose') {
                const disposeReason = document.querySelector('#dispose-options select').value;
                const disposeDetail = document.querySelector('#dispose-options textarea').value;
                
                if (!disposeReason) {
                    alert('폐기 사유를 선택해주세요.');
                    return;
                }
                
                if (!disposeDetail.trim()) {
                    alert('상세 폐기 사유를 입력해주세요.');
                    return;
                }
                
                if (confirm(`${select.value} 승인번호를 폐기하시겠습니까?\n이 작업은 되돌릴 수 없습니다.`)) {
                    alert(`${select.value} 승인번호가 폐기되었습니다.`);
                }
            }
        }

        // 이벤트 리스너 등록
        document.addEventListener('DOMContentLoaded', function() {
            // 승인번호 선택 변경 이벤트
            document.getElementById('approval-select').addEventListener('change', updateApprovalPreview);
        });

        // 케이지 선택 관련 변수 (전역)
        window.selectedCages = [];
        window.allRacksData = {};
        window.rackStatusData = [];

        // 샘플 데이터 (실제로는 서버에서 가져옴)
        const sampleRackData = {
            'Rack-01': {
                layout: [4, 5],
                cages: {
                    'A-1-1': { status: 'occupied', project: 'IACUC-2024-001', animals: 5 },
                    'A-1-2': { status: 'occupied', project: 'IACUC-2024-001', animals: 3 },
                    'A-1-3': { status: 'empty', project: null, animals: 0 },
                    'A-1-4': { status: 'empty', project: null, animals: 0 },
                    'A-2-1': { status: 'empty', project: null, animals: 0 },
                    'A-2-2': { status: 'occupied', project: 'IACUC-2024-002', animals: 6 },
                    'A-2-3': { status: 'empty', project: null, animals: 0 },
                    'A-2-4': { status: 'empty', project: null, animals: 0 }
                }
            },
            'Rack-02': {
                layout: [4, 4],
                cages: {
                    'B-1-1': { status: 'occupied', project: 'IACUC-2024-003', animals: 4 },
                    'B-1-2': { status: 'empty', project: null, animals: 0 },
                    'B-1-3': { status: 'empty', project: null, animals: 0 },
                    'B-1-4': { status: 'empty', project: null, animals: 0 },
                    'B-2-1': { status: 'empty', project: null, animals: 0 },
                    'B-2-2': { status: 'empty', project: null, animals: 0 },
                    'B-2-3': { status: 'empty', project: null, animals: 0 },
                    'B-2-4': { status: 'empty', project: null, animals: 0 }
                }
            },
            'Rack-03': {
                layout: [3, 6],
                cages: {
                    'C-1-1': { status: 'empty', project: null, animals: 0 },
                    'C-1-2': { status: 'empty', project: null, animals: 0 },
                    'C-1-3': { status: 'empty', project: null, animals: 0 },
                    'C-2-1': { status: 'empty', project: null, animals: 0 },
                    'C-2-2': { status: 'empty', project: null, animals: 0 },
                    'C-2-3': { status: 'empty', project: null, animals: 0 }
                }
            }
        };

        const sampleRackStatus = [
            { rackName: 'Rack-01', building: '연구동 A', room: '101호', totalCageSpace: 20, operatingCages: 8, availableCages: 12 },
            { rackName: 'Rack-02', building: '연구동 A', room: '102호', totalCageSpace: 16, operatingCages: 4, availableCages: 12 },
            { rackName: 'Rack-03', building: '연구동 B', room: '201호', totalCageSpace: 18, operatingCages: 0, availableCages: 18 }
        ];

        // 케이지 그리드 초기화
        function initializeCageGrids() {
            console.log('케이지 그리드 초기화 시작');
            
            // 전역 변수 초기화
            window.selectedCages = [];
            
            console.log('전역 변수 초기화 완료');
            
            // 필요 케이지 수 업데이트
            updateRequiredCount();
            
            // 랙 그리드 생성
            generateCageGrids();
            
            console.log('케이지 그리드 초기화 완료');
        }

        // 필요 케이지 수 업데이트
        function updateRequiredCount() {
            const requiredCages = parseInt(document.getElementById('required-cages').value) || 0;
            document.getElementById('required-count').textContent = requiredCages;
            updateSelectionStatus();
        }

        // 케이지 그리드 생성
        function generateCageGrids() {
            console.log('케이지 그리드 생성 시작');
            
            // DOM이 완전히 로드될 때까지 기다림
            const checkContainer = () => {
                const container = document.getElementById('racks-container');
                if (!container) {
                    console.log('racks-container 요소를 찾을 수 없습니다. 100ms 후 다시 시도...');
                    setTimeout(checkContainer, 100);
                    return;
                }
                
                console.log('racks-container 찾음:', container);
                
                // 간단한 테스트 HTML 생성
                container.innerHTML = `
                    <div class="bg-white border border-gray-200 rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="text-lg font-medium text-gray-900">Rack-01</h4>
                            <div class="text-sm text-gray-600">
                                연구동 A - 101호 | 사용가능: 12개
                            </div>
                        </div>
                        <div class="cage-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 4px; max-height: 200px; overflow-y: auto;">
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-gray-300 text-gray-600 border-gray-400 cursor-not-allowed" title="사용중">A-1</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-gray-300 text-gray-600 border-gray-400 cursor-not-allowed" title="사용중">A-2</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-01', 1, 3, false)" title="선택가능">A-3</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-01', 2, 3, false)" title="선택가능">A-4</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-01', 1, 4, false)" title="선택가능">B-1</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-gray-300 text-gray-600 border-gray-400 cursor-not-allowed" title="사용중">B-2</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-01', 3, 4, false)" title="선택가능">B-3</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-01', 4, 4, false)" title="선택가능">B-4</div>
                        </div>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="text-lg font-medium text-gray-900">Rack-02</h4>
                            <div class="text-sm text-gray-600">
                                연구동 A - 102호 | 사용가능: 12개
                            </div>
                        </div>
                        <div class="cage-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 4px; max-height: 200px; overflow-y: auto;">
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-gray-300 text-gray-600 border-gray-400 cursor-not-allowed" title="사용중">B-1</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-02', 1, 2, false)" title="선택가능">B-2</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-02', 1, 3, false)" title="선택가능">B-3</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-02', 1, 4, false)" title="선택가능">B-4</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-02', 2, 1, false)" title="선택가능">C-1</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-02', 2, 2, false)" title="선택가능">C-2</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-02', 2, 3, false)" title="선택가능">C-3</div>
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400" onclick="toggleCageSelection('Rack-02', 2, 4, false)" title="선택가능">C-4</div>
                        </div>
                    </div>
                `;
                
                console.log('테스트 HTML 생성 완료');
                console.log('케이지 그리드 생성 완료');
            };
            
            checkContainer();
        }

        // 룸 필터 채우기
        function populateRoomFilter() {
            const roomSelect = document.getElementById('room-select');
            if (!roomSelect) {
                console.log('room-select 요소를 찾을 수 없습니다');
                return;
            }
            
            roomSelect.innerHTML = '<option value="">전체 룸</option>';
            roomSelect.innerHTML += '<option value="101호">101호</option>';
            roomSelect.innerHTML += '<option value="102호">102호</option>';
            roomSelect.innerHTML += '<option value="201호">201호</option>';
            
            console.log('룸 필터 채우기 완료');
        }

        // 전체 랙 보기
        function showAllRacks() {
            console.log('전체 랙 보기 시작');
            updateTabButtons('all');
            // 이미 generateCageGrids에서 HTML을 생성했으므로 추가 작업 불필요
            console.log('전체 랙 보기 완료');
        }

        // 필터된 랙 보기
        function showFilteredRacks() {
            updateTabButtons('filter');
            document.getElementById('room-filter').classList.remove('hidden');
            const roomSelect = document.getElementById('room-select');
            if (roomSelect.value) {
                filterRacksByRoom();
            } else {
                showAllRacks();
            }
        }

        // 탭 버튼 업데이트
        function updateTabButtons(activeTab) {
            const allTab = document.getElementById('all-racks-tab');
            const filterTab = document.getElementById('filter-tab');
            
            if (activeTab === 'all') {
                allTab.className = 'flex-1 px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-900 shadow-sm';
                filterTab.className = 'flex-1 px-3 py-2 text-sm font-medium rounded-md text-gray-500 hover:text-gray-700';
            } else {
                allTab.className = 'flex-1 px-3 py-2 text-sm font-medium rounded-md text-gray-500 hover:text-gray-700';
                filterTab.className = 'flex-1 px-3 py-2 text-sm font-medium rounded-md bg-white text-gray-900 shadow-sm';
            }
        }

        // 랙별 필터링
        function filterRacksByRoom() {
            const selectedRoom = document.getElementById('room-select').value;
            if (!selectedRoom) {
                showAllRacks();
                return;
            }
            
            const filteredRacks = window.rackStatusData
                .filter(rack => rack.room === selectedRoom)
                .map(rack => rack.rackName);
            
            renderRacks(filteredRacks);
        }

        // 랙 렌더링
        function renderRacks(rackNames) {
            console.log('랙 렌더링 시작', { rackNames });
            const container = document.getElementById('racks-container');
            if (!container) {
                console.error('racks-container 요소를 찾을 수 없습니다');
                return;
            }
            
            container.innerHTML = '';

            rackNames.forEach(rackName => {
                const rackInfo = window.rackStatusData.find(r => r.rackName === rackName);
                if (!rackInfo) {
                    console.warn('랙 정보를 찾을 수 없습니다:', rackName);
                    return;
                }

                const rackDiv = document.createElement('div');
                rackDiv.className = 'bg-white border border-gray-200 rounded-lg p-4';
                rackDiv.innerHTML = `
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="text-lg font-medium text-gray-900">${rackName}</h4>
                        <div class="text-sm text-gray-600">
                            ${rackInfo.building} - ${rackInfo.room} | 
                            사용가능: ${rackInfo.availableCages}개
                        </div>
                    </div>
                    <div class="cage-grid" style="display: grid; grid-template-columns: repeat(${window.allRacksData[rackName].layout[0]}, 1fr); gap: 4px; max-height: 200px; overflow-y: auto;">
                        ${generateRackGrid(window.allRacksData[rackName], rackName)}
                    </div>
                `;
                container.appendChild(rackDiv);
            });
            
            console.log('랙 렌더링 완료');
        }

        // 랙 그리드 생성
        function generateRackGrid(grid, rackName) {
            console.log('랙 그리드 생성 시작', { grid, rackName });
            let html = '';
            const [width, height] = grid.layout;
            
            for (let y = 1; y <= height; y++) {
                for (let x = 1; x <= width; x++) {
                    const position = `${String.fromCharCode(64 + y)}-${x}`;
                    const cage = grid.cages[position];
                    
                    if (cage) {
                        const isSelected = window.selectedCages.some(c => c.rack === rackName && c.x === x && c.y === y);
                        const isOccupied = cage.status === 'occupied';
                        
                        html += `
                            <div class="cage-cell w-12 h-12 border-2 rounded-lg flex items-center justify-center text-xs font-medium cursor-pointer transition-all ${
                                isSelected ? 'bg-blue-500 text-white border-blue-600' :
                                isOccupied ? 'bg-gray-300 text-gray-600 border-gray-400 cursor-not-allowed' :
                                'bg-white text-gray-700 border-gray-300 hover:bg-blue-50 hover:border-blue-400'
                            }" 
                            onclick="toggleCageSelection('${rackName}', ${x}, ${y}, ${isOccupied})"
                            title="${isOccupied ? '사용중' : isSelected ? '선택됨' : '선택가능'}">
                                ${isOccupied ? '사용중' : isSelected ? '✓' : position}
                            </div>
                        `;
                    }
                }
            }
            
            console.log('랙 그리드 생성 완료', { html });
            return html;
        }

        // 케이지 선택 토글 (전역 함수)
        window.toggleCageSelection = function(rackName, x, y, isOccupied) {
            console.log('케이지 선택 토글', { rackName, x, y, isOccupied });
            if (isOccupied) return;

            const existingIndex = window.selectedCages.findIndex(c => c.rack === rackName && c.x === x && c.y === y);
            
            if (existingIndex > -1) {
                window.selectedCages.splice(existingIndex, 1);
                console.log('케이지 선택 해제');
            } else {
                window.selectedCages.push({ rack: rackName, x: x, y: y });
                console.log('케이지 선택 추가');
            }
            
            updateSelectionStatus();
            console.log('현재 선택된 케이지:', window.selectedCages);
        }

        // 선택 상태 업데이트
        function updateSelectionStatus() {
            const selectedCount = window.selectedCages.length;
            const requiredCount = parseInt(document.getElementById('required-count').textContent) || 0;
            const progress = requiredCount > 0 ? (selectedCount / requiredCount) * 100 : 0;
            
            document.getElementById('selected-count').textContent = selectedCount;
            document.getElementById('progress-bar').style.width = `${Math.min(progress, 100)}%`;
            
            let statusText = '';
            if (selectedCount === 0) {
                statusText = '케이지를 선택해주세요.';
            } else if (selectedCount < requiredCount) {
                statusText = `${requiredCount - selectedCount}개 더 선택해주세요.`;
            } else if (selectedCount === requiredCount) {
                statusText = '필요한 케이지를 모두 선택했습니다.';
            } else {
                statusText = `${selectedCount - requiredCount}개 초과 선택되었습니다.`;
            }
            
            document.getElementById('selection-status').textContent = statusText;
            
            // 선택된 케이지 표시 업데이트
            updateSelectedCagesDisplay();
        }

        // 전체 선택 해제
        function clearAllSelections() {
            window.selectedCages = [];
            updateSelectionStatus();
            renderRacks(Object.keys(window.allRacksData));
        }

        // 선택된 케이지 표시 업데이트
        function updateSelectedCagesDisplay() {
            const display = document.getElementById('selected-cages-display');
            const list = document.getElementById('selected-cages-list');
            const count = document.getElementById('total-selected-cages');
            const createDisplay = document.getElementById('create-selected-cages');
            const createList = document.getElementById('create-selected-cages-list');
            
            if (window.selectedCages.length === 0) {
                display.classList.add('hidden');
                createDisplay.classList.add('hidden');
                return;
            }
            
            display.classList.remove('hidden');
            createDisplay.classList.remove('hidden');
            count.textContent = window.selectedCages.length;
            
            // 룸별로 그룹화
            const groupedByRoom = window.selectedCages.reduce((groups, cage) => {
                const rackInfo = window.rackStatusData.find(r => r.rackName === cage.rack);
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
                    <div class="border border-gray-200 rounded-lg p-3 bg-white">
                        <div class="flex items-center justify-between mb-2">
                            <h6 class="font-medium text-gray-900">${roomData.building} - ${room}</h6>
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
            
            list.innerHTML = html;
            createList.innerHTML = html;
        }

        // 개별 케이지 선택 해제
        function removeCageSelection(rackName, x, y) {
            const index = window.selectedCages.findIndex(c => c.rack === rackName && c.x === x && c.y === y);
            if (index > -1) {
                window.selectedCages.splice(index, 1);
                updateSelectionStatus();
                renderRacks(Object.keys(window.allRacksData));
            }
        }

        // 필요 케이지 수 변경 시 업데이트
        document.getElementById('required-cages').addEventListener('input', function() {
            updateRequiredCount();
        });

        // 윤리관리자 로그 관련 함수들
        function showLogTab(logType) {
            // 모든 탭 버튼 비활성화
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
                btn.classList.add('inactive');
            });
            
            // 모든 탭 콘텐츠 숨기기
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
                content.classList.add('hidden');
            });
            
            // 로그 탭 활성화
            const logTab = document.getElementById('log-tab');
            const logContent = document.getElementById('log-content');
            
            if (logTab && logContent) {
                logTab.classList.remove('inactive');
                logTab.classList.add('active');
                logContent.classList.add('active');
                logContent.classList.remove('hidden');
            }
            
            // 선택된 로그 타입에 따라 콘텐츠 업데이트
            loadLogData(logType);
        }

        function loadLogData(logType) {
            const logContent = document.getElementById('log-content');
            const logData = getLogData(logType);
            
            let html = `
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">${logData.title}</h3>
                        <p class="text-sm text-gray-600 mt-1">${logData.description}</p>
                    </div>
                    <div class="p-6">
                        <div class="mb-4">
                            <div class="flex justify-between items-center">
                                <div class="flex space-x-2">
                                    <input type="text" id="log-search" placeholder="로그 검색..." 
                                           class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <button onclick="searchLogs()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm">
                                        <i class="fas fa-search mr-1"></i>검색
                                    </button>
                                </div>
                                <div class="text-sm text-gray-500">
                                    총 ${logData.logs.length}개의 로그
                                </div>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">시간</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">사용자</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">액션</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상세내용</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
            `;
            
            logData.logs.forEach(log => {
                html += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${log.timestamp}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${log.user}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${log.actionClass}">
                                ${log.action}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">${log.details}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${log.ip}</td>
                    </tr>
                `;
            });
            
            html += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
            
            logContent.innerHTML = html;
        }

        function getLogData(logType) {
            const logTypes = {
                'system-log': {
                    title: '시스템 로그',
                    description: '시스템 전반의 활동 로그를 확인할 수 있습니다.',
                    logs: [
                        { timestamp: '2024-01-15 14:30:25', user: '시스템', action: '시스템 시작', actionClass: 'bg-green-100 text-green-800', details: '애플리케이션이 정상적으로 시작되었습니다.', ip: '127.0.0.1' },
                        { timestamp: '2024-01-15 14:25:10', user: '시스템', action: '백업 완료', actionClass: 'bg-blue-100 text-blue-800', details: '데이터베이스 백업이 성공적으로 완료되었습니다.', ip: '127.0.0.1' },
                        { timestamp: '2024-01-15 14:20:45', user: '시스템', action: '메모리 정리', actionClass: 'bg-yellow-100 text-yellow-800', details: '메모리 사용량이 높아 자동 정리되었습니다.', ip: '127.0.0.1' },
                        { timestamp: '2024-01-15 14:15:30', user: '시스템', action: '로그 로테이션', actionClass: 'bg-gray-100 text-gray-800', details: '로그 파일이 정상적으로 로테이션되었습니다.', ip: '127.0.0.1' },
                        { timestamp: '2024-01-15 14:10:15', user: '시스템', action: '연결 확인', actionClass: 'bg-green-100 text-green-800', details: '외부 API 연결 상태가 정상입니다.', ip: '127.0.0.1' }
                    ]
                },
                'user-log': {
                    title: '사용자 로그',
                    description: '사용자의 로그인, 로그아웃, 권한 변경 등의 활동을 확인할 수 있습니다.',
                    logs: [
                        { timestamp: '2024-01-15 14:35:20', user: '김철수', action: '로그인', actionClass: 'bg-green-100 text-green-800', details: '케이지 관리자 권한으로 로그인했습니다.', ip: '192.168.1.100' },
                        { timestamp: '2024-01-15 14:30:15', user: '이영희', action: '권한 변경', actionClass: 'bg-orange-100 text-orange-800', details: '사용자 권한이 일반 사용자에서 케이지 관리자로 변경되었습니다.', ip: '192.168.1.101' },
                        { timestamp: '2024-01-15 14:25:30', user: '박민수', action: '로그아웃', actionClass: 'bg-red-100 text-red-800', details: '정상적으로 로그아웃되었습니다.', ip: '192.168.1.102' },
                        { timestamp: '2024-01-15 14:20:45', user: '최지영', action: '비밀번호 변경', actionClass: 'bg-blue-100 text-blue-800', details: '비밀번호가 성공적으로 변경되었습니다.', ip: '192.168.1.103' },
                        { timestamp: '2024-01-15 14:15:10', user: '정수현', action: '로그인 실패', actionClass: 'bg-red-100 text-red-800', details: '잘못된 비밀번호로 로그인을 시도했습니다.', ip: '192.168.1.104' }
                    ]
                },
                'approval-log': {
                    title: '승인 로그',
                    description: '동물실험승인번호 생성, 변경, 폐기 등의 활동을 확인할 수 있습니다.',
                    logs: [
                        { timestamp: '2024-01-15 14:40:30', user: '양희재', action: '승인번호 생성', actionClass: 'bg-green-100 text-green-800', details: '새로운 동물실험승인번호 2024-001이 생성되었습니다.', ip: '192.168.1.105' },
                        { timestamp: '2024-01-15 14:35:45', user: '김연구', action: '승인번호 수정', actionClass: 'bg-yellow-100 text-yellow-800', details: '승인번호 2024-002의 실험 기간이 변경되었습니다.', ip: '192.168.1.106' },
                        { timestamp: '2024-01-15 14:30:20', user: '이실험', action: '승인번호 폐기', actionClass: 'bg-red-100 text-red-800', details: '승인번호 2024-003이 폐기되었습니다.', ip: '192.168.1.107' },
                        { timestamp: '2024-01-15 14:25:15', user: '박관리', action: '승인번호 조회', actionClass: 'bg-blue-100 text-blue-800', details: '승인번호 2024-004의 상세 정보를 조회했습니다.', ip: '192.168.1.108' },
                        { timestamp: '2024-01-15 14:20:30', user: '최승인', action: '승인번호 연장', actionClass: 'bg-purple-100 text-purple-800', details: '승인번호 2024-005의 유효기간이 연장되었습니다.', ip: '192.168.1.109' }
                    ]
                },
                'cage-log': {
                    title: '케이지 로그',
                    description: '케이지 할당, 해제, 이동 등의 활동을 확인할 수 있습니다.',
                    logs: [
                        { timestamp: '2024-01-15 14:45:20', user: '양희재', action: '케이지 할당', actionClass: 'bg-green-100 text-green-800', details: '랙 A-1의 케이지 (2,3)이 승인번호 2024-001에 할당되었습니다.', ip: '192.168.1.110' },
                        { timestamp: '2024-01-15 14:40:35', user: '김배분', action: '케이지 해제', actionClass: 'bg-red-100 text-red-800', details: '랙 B-2의 케이지 (1,4)가 승인번호 2024-002에서 해제되었습니다.', ip: '192.168.1.111' },
                        { timestamp: '2024-01-15 14:35:50', user: '이관리', action: '케이지 이동', actionClass: 'bg-blue-100 text-blue-800', details: '케이지가 랙 A-1에서 랙 C-3으로 이동되었습니다.', ip: '192.168.1.112' },
                        { timestamp: '2024-01-15 14:30:25', user: '박점검', action: '케이지 점검', actionClass: 'bg-yellow-100 text-yellow-800', details: '랙 D-1의 모든 케이지 상태를 점검했습니다.', ip: '192.168.1.113' },
                        { timestamp: '2024-01-15 14:25:40', user: '최정리', action: '케이지 정리', actionClass: 'bg-gray-100 text-gray-800', details: '사용하지 않는 케이지들을 정리했습니다.', ip: '192.168.1.114' }
                    ]
                },
                'animal-log': {
                    title: '동물 로그',
                    description: '동물 도입, 이동, 상태 변경 등의 활동을 확인할 수 있습니다.',
                    logs: [
                        { timestamp: '2024-01-15 14:50:15', user: '동물도입팀', action: '동물 도입', actionClass: 'bg-green-100 text-green-800', details: 'C57BL/6 마우스 20마리가 새로 도입되었습니다.', ip: '192.168.1.115' },
                        { timestamp: '2024-01-15 14:45:30', user: '실험팀', action: '동물 이동', actionClass: 'bg-blue-100 text-blue-800', details: '실험용 쥐 10마리가 케이지 A-1에서 B-2로 이동되었습니다.', ip: '192.168.1.116' },
                        { timestamp: '2024-01-15 14:40:45', user: '관리팀', action: '상태 변경', actionClass: 'bg-yellow-100 text-yellow-800', details: '동물 상태가 정상에서 관찰 중으로 변경되었습니다.', ip: '192.168.1.117' },
                        { timestamp: '2024-01-15 14:35:20', user: '의료팀', action: '건강검사', actionClass: 'bg-purple-100 text-purple-800', details: '전체 동물에 대한 정기 건강검사가 완료되었습니다.', ip: '192.168.1.118' },
                        { timestamp: '2024-01-15 14:30:35', user: '실험팀', action: '실험 시작', actionClass: 'bg-orange-100 text-orange-800', details: '새로운 실험 프로토콜이 시작되었습니다.', ip: '192.168.1.119' }
                    ]
                },
                'work-log': {
                    title: '작업 로그',
                    description: '시스템 내에서 수행된 모든 작업들의 기록을 확인할 수 있습니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:00:30', user: '김작업', action: '데이터 백업', actionClass: 'bg-blue-100 text-blue-800', details: '데이터베이스 전체 백업 작업이 완료되었습니다.', ip: '192.168.1.120' },
                        { timestamp: '2024-01-15 14:55:45', user: '이관리', action: '시스템 업데이트', actionClass: 'bg-green-100 text-green-800', details: '시스템 소프트웨어가 v2.1.3으로 업데이트되었습니다.', ip: '192.168.1.121' },
                        { timestamp: '2024-01-15 14:50:20', user: '박정비', action: '하드웨어 점검', actionClass: 'bg-yellow-100 text-yellow-800', details: '서버 랙의 하드웨어 상태를 점검했습니다.', ip: '192.168.1.122' },
                        { timestamp: '2024-01-15 14:45:15', user: '최보안', action: '보안 스캔', actionClass: 'bg-red-100 text-red-800', details: '전체 시스템에 대한 보안 취약점 스캔을 수행했습니다.', ip: '192.168.1.123' },
                        { timestamp: '2024-01-15 14:40:50', user: '정모니터', action: '성능 모니터링', actionClass: 'bg-purple-100 text-purple-800', details: '시스템 성능 지표를 모니터링하고 보고서를 생성했습니다.', ip: '192.168.1.124' }
                    ]
                },
                'message-log': {
                    title: '메시지 전송 로그',
                    description: '시스템 내에서 전송된 모든 메시지들의 기록을 확인할 수 있습니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:05:25', user: '알림시스템', action: '이메일 발송', actionClass: 'bg-blue-100 text-blue-800', details: '승인번호 만료 알림 이메일이 발송되었습니다.', ip: '192.168.1.125' },
                        { timestamp: '2024-01-15 15:00:40', user: '관리자', action: 'SMS 발송', actionClass: 'bg-green-100 text-green-800', details: '긴급 점검 알림 SMS가 모든 사용자에게 발송되었습니다.', ip: '192.168.1.126' },
                        { timestamp: '2024-01-15 14:55:30', user: '시스템', action: '푸시 알림', actionClass: 'bg-yellow-100 text-yellow-800', details: '새로운 승인번호 생성 알림이 모바일 앱으로 전송되었습니다.', ip: '192.168.1.127' },
                        { timestamp: '2024-01-15 14:50:15', user: '이벤트시스템', action: '웹훅 전송', actionClass: 'bg-purple-100 text-purple-800', details: '외부 시스템으로 케이지 상태 변경 웹훅이 전송되었습니다.', ip: '192.168.1.128' },
                        { timestamp: '2024-01-15 14:45:50', user: '알림봇', action: '슬랙 메시지', actionClass: 'bg-indigo-100 text-indigo-800', details: '팀 슬랙 채널에 일일 보고서가 전송되었습니다.', ip: '192.168.1.129' }
                    ]
                },
                'user-activity-log': {
                    title: '사용자 활동 로그',
                    description: '사용자들의 상세한 활동 내역을 확인할 수 있습니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:10:20', user: '김사용자', action: '페이지 방문', actionClass: 'bg-blue-100 text-blue-800', details: '동물실험승인번호 관리 페이지를 방문했습니다.', ip: '192.168.1.130' },
                        { timestamp: '2024-01-15 15:05:35', user: '이연구원', action: '데이터 조회', actionClass: 'bg-green-100 text-green-800', details: '승인번호 2024-001의 상세 정보를 조회했습니다.', ip: '192.168.1.131' },
                        { timestamp: '2024-01-15 15:00:50', user: '박관리자', action: '설정 변경', actionClass: 'bg-yellow-100 text-yellow-800', details: '시스템 설정에서 알림 옵션을 변경했습니다.', ip: '192.168.1.132' },
                        { timestamp: '2024-01-15 14:55:25', user: '최실험자', action: '파일 다운로드', actionClass: 'bg-purple-100 text-purple-800', details: '실험 보고서 PDF 파일을 다운로드했습니다.', ip: '192.168.1.133' },
                        { timestamp: '2024-01-15 14:50:40', user: '정분석가', action: '데이터 내보내기', actionClass: 'bg-orange-100 text-orange-800', details: '케이지 사용 현황 데이터를 Excel 파일로 내보냈습니다.', ip: '192.168.1.134' }
                    ]
                },
                'user-audit': {
                    title: '사용자 감사',
                    description: '사용자 계정 관련 보안 및 권한 변경 사항을 감사합니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:15:30', user: '보안관리자', action: '계정 생성', actionClass: 'bg-green-100 text-green-800', details: '새로운 사용자 계정이 생성되었습니다. (사용자ID: user_new_001)', ip: '192.168.1.135' },
                        { timestamp: '2024-01-15 15:10:45', user: '시스템관리자', action: '권한 변경', actionClass: 'bg-yellow-100 text-yellow-800', details: '사용자 권한이 일반 사용자에서 케이지 관리자로 승격되었습니다.', ip: '192.168.1.136' },
                        { timestamp: '2024-01-15 15:05:20', user: '보안시스템', action: '비정상 로그인', actionClass: 'bg-red-100 text-red-800', details: '비정상적인 로그인 시도가 감지되었습니다. (IP: 203.0.113.1)', ip: '192.168.1.137' },
                        { timestamp: '2024-01-15 15:00:35', user: '관리자', action: '계정 잠금', actionClass: 'bg-red-100 text-red-800', details: '5회 연속 로그인 실패로 계정이 잠겼습니다.', ip: '192.168.1.138' },
                        { timestamp: '2024-01-15 14:55:50', user: '보안관리자', action: '계정 해제', actionClass: 'bg-green-100 text-green-800', details: '관리자에 의해 계정 잠금이 해제되었습니다.', ip: '192.168.1.139' }
                    ]
                },
                'building-audit': {
                    title: '건물 감사',
                    description: '건물 내 시설물 및 보안 상태를 감사합니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:20:15', user: '시설관리팀', action: '출입문 점검', actionClass: 'bg-blue-100 text-blue-800', details: '건물 A동 출입문의 보안 시스템을 점검했습니다.', ip: '192.168.1.140' },
                        { timestamp: '2024-01-15 15:15:30', user: '보안팀', action: 'CCTV 확인', actionClass: 'bg-green-100 text-green-800', details: '건물 내 모든 CCTV 카메라의 작동 상태를 확인했습니다.', ip: '192.168.1.141' },
                        { timestamp: '2024-01-15 15:10:45', user: '전기팀', action: '전력 시스템', actionClass: 'bg-yellow-100 text-yellow-800', details: '비상전원 시스템의 정기 점검을 완료했습니다.', ip: '192.168.1.142' },
                        { timestamp: '2024-01-15 15:05:20', user: '환경팀', action: '환경 모니터링', actionClass: 'bg-purple-100 text-purple-800', details: '건물 내 온도, 습도, 공기질을 모니터링했습니다.', ip: '192.168.1.143' },
                        { timestamp: '2024-01-15 15:00:35', user: '소방팀', action: '소방시설 점검', actionClass: 'bg-red-100 text-red-800', details: '건물 내 소화기 및 화재 감지 시스템을 점검했습니다.', ip: '192.168.1.144' }
                    ]
                },
                'room-audit': {
                    title: '룸 감사',
                    description: '각 실험실 및 관리실의 상태를 감사합니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:25:40', user: '실험실관리자', action: '실험실 A-101 점검', actionClass: 'bg-blue-100 text-blue-800', details: '실험실 A-101의 장비 상태 및 청결도를 점검했습니다.', ip: '192.168.1.145' },
                        { timestamp: '2024-01-15 15:20:25', user: '환경관리팀', action: '환경 조건 확인', actionClass: 'bg-green-100 text-green-800', details: '실험실 B-205의 온도와 습도가 기준 범위 내에 있습니다.', ip: '192.168.1.146' },
                        { timestamp: '2024-01-15 15:15:50', user: '보안관리자', action: '접근 권한 확인', actionClass: 'bg-yellow-100 text-yellow-800', details: '실험실 C-301의 접근 권한 목록을 검토했습니다.', ip: '192.168.1.147' },
                        { timestamp: '2024-01-15 15:10:15', user: '장비관리팀', action: '장비 상태 점검', actionClass: 'bg-purple-100 text-purple-800', details: '실험실 D-102의 모든 장비가 정상 작동 중입니다.', ip: '192.168.1.148' },
                        { timestamp: '2024-01-15 15:05:30', user: '청소팀', action: '청소 완료', actionClass: 'bg-gray-100 text-gray-800', details: '실험실 E-203의 정기 청소가 완료되었습니다.', ip: '192.168.1.149' }
                    ]
                },
                'rack-audit': {
                    title: '랙 감사',
                    description: '랙 시스템의 상태 및 사용 현황을 감사합니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:30:25', user: '랙관리자', action: '랙 A-1 점검', actionClass: 'bg-blue-100 text-blue-800', details: '랙 A-1의 전원 및 통신 상태를 점검했습니다.', ip: '192.168.1.150' },
                        { timestamp: '2024-01-15 15:25:40', user: '기술팀', action: '센서 교정', actionClass: 'bg-green-100 text-green-800', details: '랙 B-2의 온도 센서를 교정했습니다.', ip: '192.168.1.151' },
                        { timestamp: '2024-01-15 15:20:15', user: '유지보수팀', action: '부품 교체', actionClass: 'bg-yellow-100 text-yellow-800', details: '랙 C-3의 고장난 팬을 새 부품으로 교체했습니다.', ip: '192.168.1.152' },
                        { timestamp: '2024-01-15 15:15:50', user: '모니터링팀', action: '성능 분석', actionClass: 'bg-purple-100 text-purple-800', details: '랙 D-4의 성능 데이터를 분석하고 최적화했습니다.', ip: '192.168.1.153' },
                        { timestamp: '2024-01-15 15:10:35', user: '보안팀', action: '접근 로그 검토', actionClass: 'bg-red-100 text-red-800', details: '랙 E-5의 접근 로그를 검토하여 이상 징후를 확인했습니다.', ip: '192.168.1.154' }
                    ]
                },
                'cage-audit': {
                    title: '케이지 감사',
                    description: '개별 케이지의 상태 및 사용 내역을 감사합니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:35:20', user: '케이지관리자', action: '케이지 A-1-1 점검', actionClass: 'bg-blue-100 text-blue-800', details: '케이지 A-1-1의 물 공급 및 배수 시스템을 점검했습니다.', ip: '192.168.1.155' },
                        { timestamp: '2024-01-15 15:30:45', user: '청결팀', action: '소독 완료', actionClass: 'bg-green-100 text-green-800', details: '케이지 B-2-3의 소독 작업이 완료되었습니다.', ip: '192.168.1.156' },
                        { timestamp: '2024-01-15 15:25:30', user: '환경팀', action: '환경 측정', actionClass: 'bg-yellow-100 text-yellow-800', details: '케이지 C-3-2의 온도와 습도를 측정했습니다.', ip: '192.168.1.157' },
                        { timestamp: '2024-01-15 15:20:15', user: '기술팀', action: '센서 교체', actionClass: 'bg-purple-100 text-purple-800', details: '케이지 D-4-1의 온도 센서를 새 것으로 교체했습니다.', ip: '192.168.1.158' },
                        { timestamp: '2024-01-15 15:15:50', user: '보안팀', action: '접근 기록 확인', actionClass: 'bg-red-100 text-red-800', details: '케이지 E-5-4의 접근 기록을 확인하여 정상 사용을 확인했습니다.', ip: '192.168.1.159' }
                    ]
                },
                'animal-audit': {
                    title: '동물 감사',
                    description: '동물들의 상태 및 복지 관련 사항을 감사합니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:40:35', user: '수의사', action: '건강검사', actionClass: 'bg-green-100 text-green-800', details: 'C57BL/6 마우스 20마리의 정기 건강검사를 완료했습니다.', ip: '192.168.1.160' },
                        { timestamp: '2024-01-15 15:35:20', user: '복지관리자', action: '복지 상태 확인', actionClass: 'bg-blue-100 text-blue-800', details: '모든 동물의 복지 상태가 양호함을 확인했습니다.', ip: '192.168.1.161' },
                        { timestamp: '2024-01-15 15:30:45', user: '실험관리자', action: '실험 진행 확인', actionClass: 'bg-yellow-100 text-yellow-800', details: '진행 중인 실험의 동물 상태를 점검했습니다.', ip: '192.168.1.162' },
                        { timestamp: '2024-01-15 15:25:30', user: '환경관리자', action: '환경 적합성', actionClass: 'bg-purple-100 text-purple-800', details: '동물 사육 환경이 기준에 적합한지 확인했습니다.', ip: '192.168.1.163' },
                        { timestamp: '2024-01-15 15:20:15', user: '기록관리자', action: '기록 검토', actionClass: 'bg-gray-100 text-gray-800', details: '동물 관련 모든 기록을 검토하여 완전성을 확인했습니다.', ip: '192.168.1.164' }
                    ]
                },
                'iacuc-audit': {
                    title: 'IACUC 감사',
                    description: 'IACUC(동물실험윤리위원회) 관련 승인 및 감사 사항을 확인합니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:45:50', user: 'IACUC위원장', action: '승인 검토', actionClass: 'bg-blue-100 text-blue-800', details: '새로운 실험 프로토콜의 IACUC 승인을 검토했습니다.', ip: '192.168.1.165' },
                        { timestamp: '2024-01-15 15:40:25', user: '윤리관리자', action: '준수 확인', actionClass: 'bg-green-100 text-green-800', details: '실험 진행이 IACUC 가이드라인을 준수하는지 확인했습니다.', ip: '192.168.1.166' },
                        { timestamp: '2024-01-15 15:35:40', user: '감사팀', action: '정기 감사', actionClass: 'bg-yellow-100 text-yellow-800', details: 'IACUC 정기 감사를 수행하여 모든 기준을 충족함을 확인했습니다.', ip: '192.168.1.167' },
                        { timestamp: '2024-01-15 15:30:15', user: '문서관리자', action: '문서 검토', actionClass: 'bg-purple-100 text-purple-800', details: 'IACUC 관련 모든 문서의 유효성을 검토했습니다.', ip: '192.168.1.168' },
                        { timestamp: '2024-01-15 15:25:30', user: '교육관리자', action: '교육 이수 확인', actionClass: 'bg-orange-100 text-orange-800', details: '실험 담당자들의 동물실험 윤리 교육 이수를 확인했습니다.', ip: '192.168.1.169' }
                    ]
                },
                'message-audit': {
                    title: '메시지 감사',
                    description: '시스템 내 메시지 전송 및 수신에 대한 감사 로그를 확인합니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:50:15', user: '메시지관리자', action: '전송 로그 검토', actionClass: 'bg-blue-100 text-blue-800', details: '지난 24시간 동안의 모든 메시지 전송 로그를 검토했습니다.', ip: '192.168.1.170' },
                        { timestamp: '2024-01-15 15:45:30', user: '보안팀', action: '스팸 감지', actionClass: 'bg-red-100 text-red-800', details: '의심스러운 메시지 패턴을 감지하여 차단했습니다.', ip: '192.168.1.171' },
                        { timestamp: '2024-01-15 15:40:45', user: '시스템관리자', action: '전송 실패 분석', actionClass: 'bg-yellow-100 text-yellow-800', details: '메시지 전송 실패 원인을 분석하고 해결했습니다.', ip: '192.168.1.172' },
                        { timestamp: '2024-01-15 15:35:20', user: '품질관리팀', action: '메시지 품질 확인', actionClass: 'bg-green-100 text-green-800', details: '전송된 메시지의 품질과 가독성을 확인했습니다.', ip: '192.168.1.173' },
                        { timestamp: '2024-01-15 15:30:35', user: '감사관리자', action: '접근 권한 검토', actionClass: 'bg-purple-100 text-purple-800', details: '메시지 시스템 접근 권한을 검토하고 업데이트했습니다.', ip: '192.168.1.174' }
                    ]
                },
                'work-log-audit': {
                    title: '작업 로그 감사',
                    description: '시스템 내 모든 작업 로그에 대한 감사 및 분석을 수행합니다.',
                    logs: [
                        { timestamp: '2024-01-15 15:55:40', user: '감사관리자', action: '작업 패턴 분석', actionClass: 'bg-blue-100 text-blue-800', details: '사용자들의 작업 패턴을 분석하여 이상 행위를 감지했습니다.', ip: '192.168.1.175' },
                        { timestamp: '2024-01-15 15:50:25', user: '보안관리자', action: '권한 남용 감지', actionClass: 'bg-red-100 text-red-800', details: '권한을 남용한 사용자의 활동을 감지하고 대응했습니다.', ip: '192.168.1.176' },
                        { timestamp: '2024-01-15 15:45:50', user: '품질관리팀', action: '작업 품질 평가', actionClass: 'bg-green-100 text-green-800', details: '수행된 작업들의 품질을 평가하고 개선점을 도출했습니다.', ip: '192.168.1.177' },
                        { timestamp: '2024-01-15 15:40:15', user: '성능관리자', action: '성능 영향 분석', actionClass: 'bg-yellow-100 text-yellow-800', details: '각 작업이 시스템 성능에 미치는 영향을 분석했습니다.', ip: '192.168.1.178' },
                        { timestamp: '2024-01-15 15:35:30', user: '감사팀', action: '규정 준수 확인', actionClass: 'bg-purple-100 text-purple-800', details: '모든 작업이 관련 규정과 정책을 준수하는지 확인했습니다.', ip: '192.168.1.179' }
                    ]
                }
            };
            
            return logTypes[logType] || logTypes['system-log'];
        }

        function searchLogs() {
            const searchTerm = document.getElementById('log-search').value.toLowerCase();
            const rows = document.querySelectorAll('#log-content tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }


        // 페이지 로드 시 사용자 권한 확인
        document.addEventListener('DOMContentLoaded', function() {
            checkUserRole();
        });

        // 윤리관리자 권한 확인 및 메뉴 표시
        function checkUserRole() {
            // 세션에서 사용자 정보 가져오기
            const userName = '{{ session("user_name", "사용자") }}';
            const userRole = '{{ session("user_role", "admin") }}';
            const isEthicsManager = userRole === 'ethics_manager';
            
            // 사용자 정보 표시 업데이트
            updateUserDisplay(userName, userRole);
            
            if (isEthicsManager) {
                const ethicsMenu = document.getElementById('ethics-manager-menu');
                const logTab = document.getElementById('log-tab');
                
                if (ethicsMenu) {
                    ethicsMenu.style.display = 'block';
                }
                if (logTab) {
                    logTab.style.display = 'block';
                }
            }
        }

        // 사용자 정보 표시 업데이트
        function updateUserDisplay(userName, userRole) {
            const roleNames = {
                'admin': '관리자',
                'cage_manager': '케이지 관리자',
                'ethics_manager': '윤리관리자',
                'user': '일반사용자'
            };
            
            const roleName = roleNames[userRole] || '사용자';
            
            // 헤더 사용자 정보 업데이트
            const headerUserName = document.getElementById('header-user-name');
            const headerUserRole = document.getElementById('header-user-role');
            
            if (headerUserName) headerUserName.textContent = userName;
            if (headerUserRole) {
                headerUserRole.textContent = roleName;
                // 역할에 따른 색상 변경
                headerUserRole.className = 'text-xs px-2 py-1 rounded-full';
                if (userRole === 'ethics_manager') {
                    headerUserRole.classList.add('bg-purple-100', 'text-purple-800');
                } else if (userRole === 'cage_manager') {
                    headerUserRole.classList.add('bg-blue-100', 'text-blue-800');
                } else if (userRole === 'admin') {
                    headerUserRole.classList.add('bg-green-100', 'text-green-800');
                } else {
                    headerUserRole.classList.add('bg-gray-100', 'text-gray-800');
                }
            }
            
            // 사이드바 사용자 정보 업데이트
            const sidebarUserName = document.getElementById('sidebar-user-name');
            const sidebarUserRole = document.getElementById('sidebar-user-role');
            
            if (sidebarUserName) sidebarUserName.textContent = userName;
            if (sidebarUserRole) sidebarUserRole.textContent = roleName;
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

    </script>
</body>
</html>


