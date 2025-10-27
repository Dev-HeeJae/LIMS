<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>케이지 관리 - 실험동물 자원 정보 관리 시스템</title>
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
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-active { background-color: #dcfce7; color: #166534; }
        .status-pending { background-color: #fef3c7; color: #92400e; }
        .status-completed { background-color: #dbeafe; color: #1e40af; }
        .status-cancelled { background-color: #fee2e2; color: #dc2626; }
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
                <div class="flex items-center gap-2">
                    <i class="fas fa-user-circle text-2xl text-gray-600"></i>
                    <span class="text-sm font-medium text-gray-700"><?= $currentUser->name ?></span>
                    <a href="{{ route('logout') }}" class="text-sm text-gray-500 hover:text-gray-700">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </header>

        <!-- 사이드바 및 콘텐츠 영역 컨테이너 -->
        <div class="flex flex-grow overflow-hidden" style="min-height: 0;">
            <!-- 사이드바 -->
            <aside class="sidebar text-white flex flex-col p-3" style="background-color: #253140; min-width: 256px; width: 256px;">
                <nav id="sidebar-nav" class="flex-grow flex flex-col gap-2">
                    <!-- 케이지 관리자 메뉴 -->
                    <a href="{{ route('dashboard') }}" class="sidebar-link active">
                        <i class="fas fa-tachometer-alt mr-2"></i>케이지 현황
                    </a>
                    <a href="{{ route('cage-distribution-dashboard') }}" class="sidebar-link">
                        <i class="fas fa-chart-pie mr-2"></i>케이지 배분 현황
                    </a>
                    <a href="{{ route('cage-distribution') }}" class="sidebar-link">
                        <i class="fas fa-plus-circle mr-2"></i>케이지 배분
                    </a>
                    <a href="{{ route('rack-management') }}" class="sidebar-link">
                        <i class="fas fa-layer-group mr-2"></i>랙 관리
                    </a>
                    <a href="{{ route('approval-number-management') }}" class="sidebar-link">
                        <i class="fas fa-file-alt mr-2"></i>동물실험승인번호 관리
                    </a>
                    <a href="{{ route('user-management') }}" class="sidebar-link">
                        <i class="fas fa-users mr-2"></i>사용자 관리
                    </a>
                    <a href="{{ route('statistics-reports') }}" class="sidebar-link">
                        <i class="fas fa-chart-bar mr-2"></i>통계 및 보고서
                    </a>
                    <a href="{{ route('animal-introduction-wizard') }}" class="sidebar-link">
                        <i class="fas fa-magic mr-2"></i>동물도입마법사
                    </a>
                </nav>
            </aside>

            <!-- 메인 콘텐츠 -->
            <main class="flex-1 overflow-y-auto p-6">
                <div class="max-w-7xl mx-auto">
                    <!-- 페이지 헤더 -->
                    <div class="mb-8">
                        <h1 class="text-3xl font-bold text-gray-900">케이지 관리</h1>
                        <p class="text-gray-600 mt-2">전체 케이지 현황과 사용 상태를 확인할 수 있습니다.</p>
                    </div>

                    <!-- 전체 현황 카드 -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-cube text-2xl text-blue-500"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">총 케이지</p>
                                    <p class="text-2xl font-semibold text-gray-900">120</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-2xl text-green-500"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">사용 중</p>
                                    <p class="text-2xl font-semibold text-gray-900">85</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-clock text-2xl text-yellow-500"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">사용 가능</p>
                                    <p class="text-2xl font-semibold text-gray-900">35</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-chart-pie text-2xl text-purple-500"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">사용률</p>
                                    <p class="text-2xl font-semibold text-gray-900">70.8%</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 케이지 상세 정보 -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">케이지 상세 정보</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">케이지 ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">위치</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">프로젝트</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물 수</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">작업</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">C-001</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 A 101호 Rack-01 A-1-1</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="status-badge status-active">사용 중</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">IACUC-2024-001</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5마리</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-indigo-600 hover:text-indigo-900 mr-3">수정</button>
                                            <button class="text-red-600 hover:text-red-900">삭제</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">C-002</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 A 101호 Rack-01 A-1-2</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="status-badge status-pending">사용 가능</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">0마리</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-indigo-600 hover:text-indigo-900 mr-3">수정</button>
                                            <button class="text-red-600 hover:text-red-900">삭제</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>