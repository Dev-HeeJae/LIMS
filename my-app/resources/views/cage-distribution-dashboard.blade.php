<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>케이지 배분 현황 - 실험동물 자원 정보 관리 시스템</title>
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

        <div class="flex flex-1 overflow-hidden">
            <!-- 사이드바 -->
            <nav class="sidebar w-64 flex-shrink-0 overflow-y-auto">
                <div class="p-4">
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('cage-distribution-dashboard') }}" class="sidebar-link active">
                                <i class="fas fa-chart-pie mr-3"></i>
                                케이지 배분 현황
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('rack-management') }}" class="sidebar-link">
                                <i class="fas fa-layer-group mr-3"></i>
                                랙 관리
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('approval-number-management') }}" class="sidebar-link">
                                <i class="fas fa-file-alt mr-3"></i>
                                동물실험승인번호 관리
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('cage-distribution') }}" class="sidebar-link">
                                <i class="fas fa-plus-circle mr-3"></i>
                                케이지 배분
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- 메인 콘텐츠 -->
            <main class="flex-1 overflow-y-auto p-6">
                <div class="w-full">
                    <!-- 페이지 헤더 -->
                    <div class="mb-6">
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">케이지 배분 현황</h1>
                        <p class="text-gray-600 mt-2">전체 케이지 사용 현황 및 종별 배분 상태를 확인할 수 있습니다</p>
                    </div>

                    <!-- 통계 카드 -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                        <div class="bg-white rounded-lg shadow p-5">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                                    <i class="fas fa-cube"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">총 케이지</p>
                                    <p class="text-2xl font-semibold text-gray-900">500</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-5">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-green-100 text-green-600">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">사용 중</p>
                                    <p class="text-2xl font-semibold text-gray-900">320</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-5">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-gray-100 text-gray-600">
                                    <i class="fas fa-circle"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">사용 가능</p>
                                    <p class="text-2xl font-semibold text-gray-900">180</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-5">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                                    <i class="fas fa-percent"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">사용률</p>
                                    <p class="text-2xl font-semibold text-gray-900">64%</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 상단 2열: 도넛 차트 / 최근 활동 -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                        <!-- 도넛 차트 -->
                        <div class="bg-white rounded-lg shadow p-6 lg:col-span-2">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">종별 케이지 분포</h3>
                            <div class="h-72">
                                <canvas id="speciesChart"></canvas>
                            </div>
                            <div class="mt-4 flex items-center justify-center space-x-4 text-sm text-gray-600">
                                <span class="flex items-center"><span class="inline-block w-3 h-3 rounded-full mr-2" style="background:#3b82f6"></span>C57BL/6J</span>
                                <span class="flex items-center"><span class="inline-block w-3 h-3 rounded-full mr-2" style="background:#10b981"></span>BALB/c</span>
                                <span class="flex items-center"><span class="inline-block w-3 h-3 rounded-full mr-2" style="background:#f59e0b"></span>ICR</span>
                                <span class="flex items-center"><span class="inline-block w-3 h-3 rounded-full mr-2" style="background:#6b7280"></span>기타</span>
                            </div>
                        </div>

                        <!-- 최근 케이지 활동 -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">최근 케이지 활동</h3>
                            <ul class="space-y-4 text-sm">
                                <li class="flex items-start">
                                    <span class="mt-1 w-2 h-2 rounded-full bg-blue-500 mr-3"></span>
                                    <div>
                                        <p class="text-gray-800"><span class="font-medium">161 - 케이지 할당</span> · C57BL/6J 마우스 5마리 추가</p>
                                        <p class="text-gray-400 text-xs">2시간 전</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <span class="mt-1 w-2 h-2 rounded-full bg-green-500 mr-3"></span>
                                    <div>
                                        <p class="text-gray-800"><span class="font-medium">162 - 케이지 해제</span> · BALB/c 마우스 3마리 이동</p>
                                        <p class="text-gray-400 text-xs">4시간 전</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <span class="mt-1 w-2 h-2 rounded-full bg-purple-500 mr-3"></span>
                                    <div>
                                        <p class="text-gray-800"><span class="font-medium">210 - 케이지 할당</span> · 실험용 마우스 2마리 추가</p>
                                        <p class="text-gray-400 text-xs">6시간 전</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <span class="mt-1 w-2 h-2 rounded-full bg-gray-400 mr-3"></span>
                                    <div>
                                        <p class="text-gray-800"><span class="font-medium">163 - 케이지 정리</span> · ICR 마우스 8마리 정리 완료</p>
                                        <p class="text-gray-400 text-xs">1일 전</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- 케이지 배분 현황 테이블 -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">케이지 배분 현황</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">건물</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">룸</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">랙</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">케이지 위치</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물 수</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물실험승인번호</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">실험기간</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">실험책임자</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php 
                                    $rows = [
                                        ['L1','203','개나리-2','4x5','6','Xx000000','25.1.2~25.12.12','개나리'],
                                        ['L1','203','개나리-2','1x1','7','Xx000000','25.1.2~25.12.12','개나리'],
                                        ['L1','203','Just4','4x9','12','Xx000002','24.12.1~25.10.1','바둑이'],
                                        ['L1','204','개나리-3','2x3','8','Xx000001','25.2.1~25.11.30','개나리'],
                                        ['L1','204','Just4','1x4','5','Xx000003','25.1.15~25.8.15','바둑이'],
                                        ['L2','301','실험-1','3x2','10','Xx000004','25.3.1~25.12.31','김연구원'],
                                        ['L2','301','실험-1','4x1','4','Xx000005','25.2.15~25.9.15','이연구원'],
                                        ['L2','302','IVC-1','2x5','15','Xx000006','25.1.1~25.6.30','박연구원'],
                                    ];
                                    foreach ($rows as $r): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $r[0] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $r[1] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $r[2] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $r[3] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $r[4] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $r[5] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $r[6] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $r[7] ?></td>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('speciesChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['C57BL/6J', 'BALB/c', 'ICR', '기타'],
                datasets: [{
                    data: [320, 120, 45, 15],
                    backgroundColor: ['#3b82f6','#10b981','#f59e0b','#6b7280'],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '60%'
            }
        });
    </script>
</body>
</html>