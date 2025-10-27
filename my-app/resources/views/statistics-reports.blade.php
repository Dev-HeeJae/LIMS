<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>통계 및 리포트 - 실험동물 자원 정보 관리 시스템</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .chart-container {
            position: relative;
            height: 400px;
        }
        .stat-card {
            background: #3b82f6;
            color: white;
        }
        .stat-card.success {
            background: #10b981;
        }
        .stat-card.warning {
            background: #f59e0b;
        }
        .stat-card.danger {
            background: #ef4444;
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
                    <a href="{{ route('statistics-reports') }}" class="sidebar-link active">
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
                            <h1 class="text-2xl font-bold text-gray-900">통계 및 리포트</h1>
                            <p class="text-gray-600 mt-1">재고 현황, 생산성, 손실률, 과제별 사용량 등을 확인할 수 있습니다</p>
                        </div>
                        <div class="flex gap-2">
                            <button id="refresh-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i>새로고침
                            </button>
                            <button id="export-btn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                                <i class="fas fa-download mr-2"></i>내보내기
                            </button>
                        </div>
                    </div>

                    <!-- 필터 및 기간 선택 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                        <div class="flex flex-wrap gap-4">
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">기간</label>
                                <select id="period-select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="7">최근 7일</option>
                                    <option value="30" selected>최근 30일</option>
                                    <option value="90">최근 90일</option>
                                    <option value="365">최근 1년</option>
                                    <option value="custom">사용자 정의</option>
                                </select>
                            </div>
                            <div class="min-w-48" id="custom-date-range" style="display: none;">
                                <label class="block text-sm font-medium text-gray-700 mb-1">시작일</label>
                                <input type="date" id="start-date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="min-w-48" id="custom-date-range-end" style="display: none;">
                                <label class="block text-sm font-medium text-gray-700 mb-1">종료일</label>
                                <input type="date" id="end-date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">건물</label>
                                <select id="building-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">전체</option>
                                </select>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">프로젝트</label>
                                <select id="project-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">전체</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button id="apply-filter-btn" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                                    <i class="fas fa-filter mr-2"></i>적용
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 주요 지표 카드 -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                        <div class="stat-card rounded-lg p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm opacity-75">총 동물 수</p>
                                    <p class="text-3xl font-bold" id="total-animals">1,234</p>
                                </div>
                                <i class="fas fa-paw text-4xl opacity-50"></i>
                            </div>
                            <div class="mt-4">
                                <span class="text-sm opacity-75">전월 대비</span>
                                <span class="text-sm font-semibold" id="total-animals-change">+12.5%</span>
                            </div>
                        </div>

                        <div class="stat-card success rounded-lg p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm opacity-75">활성 케이지</p>
                                    <p class="text-3xl font-bold" id="active-cages">456</p>
                                </div>
                                <i class="fas fa-home text-4xl opacity-50"></i>
                            </div>
                            <div class="mt-4">
                                <span class="text-sm opacity-75">사용률</span>
                                <span class="text-sm font-semibold" id="cage-usage">78.5%</span>
                            </div>
                        </div>

                        <div class="stat-card warning rounded-lg p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm opacity-75">월간 입고</p>
                                    <p class="text-3xl font-bold" id="monthly-intake">89</p>
                                </div>
                                <i class="fas fa-plus-circle text-4xl opacity-50"></i>
                            </div>
                            <div class="mt-4">
                                <span class="text-sm opacity-75">전월 대비</span>
                                <span class="text-sm font-semibold" id="intake-change">+8.2%</span>
                            </div>
                        </div>

                        <div class="stat-card danger rounded-lg p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm opacity-75">손실률</p>
                                    <p class="text-3xl font-bold" id="loss-rate">3.2%</p>
                                </div>
                                <i class="fas fa-exclamation-triangle text-4xl opacity-50"></i>
                            </div>
                            <div class="mt-4">
                                <span class="text-sm opacity-75">목표</span>
                                <span class="text-sm font-semibold">&lt; 5%</span>
                            </div>
                        </div>
                    </div>

                    <!-- 차트 영역 -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <!-- 동물 수량 변동 차트 -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">동물 수량 변동</h3>
                            <div class="chart-container">
                                <canvas id="animal-quantity-chart"></canvas>
                            </div>
                        </div>

                        <!-- 케이지 사용률 차트 -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">케이지 사용률</h3>
                            <div class="chart-container">
                                <canvas id="cage-usage-chart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- 프로젝트별 사용량 차트 -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">프로젝트별 동물 사용량</h3>
                            <div class="chart-container">
                                <canvas id="project-usage-chart"></canvas>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">활동 유형별 통계</h3>
                            <div class="chart-container">
                                <canvas id="activity-type-chart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- 상세 통계 테이블 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">상세 통계</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">프로젝트</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">총 동물</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">사용 케이지</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">입고</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">출생</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">폐사</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">반출</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">손실률</th>
                                    </tr>
                                </thead>
                                <tbody id="statistics-table-body" class="bg-white divide-y divide-gray-200">
                                    <!-- 통계 데이터는 JavaScript로 동적 생성 -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 샘플 데이터
            const statisticsData = {
                totalAnimals: 1234,
                activeCages: 456,
                monthlyIntake: 89,
                lossRate: 3.2,
                totalAnimalsChange: 12.5,
                cageUsage: 78.5,
                intakeChange: 8.2,
                
                animalQuantityData: {
                    labels: ['1월', '2월', '3월', '4월', '5월', '6월'],
                    datasets: [{
                        label: '총 동물 수',
                        data: [1200, 1250, 1180, 1300, 1280, 1234],
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4
                    }]
                },
                
                cageUsageData: {
                    labels: ['A동', 'B동', 'C동', 'D동'],
                    datasets: [{
                        data: [85, 78, 92, 65],
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ]
                    }]
                },
                
                projectUsageData: {
                    labels: ['PROJ-001', 'PROJ-002', 'PROJ-003', 'PROJ-004', 'PROJ-005'],
                    datasets: [{
                        label: '동물 수',
                        data: [320, 280, 190, 150, 120],
                        backgroundColor: 'rgba(59, 130, 246, 0.8)'
                    }]
                },
                
                activityTypeData: {
                    labels: ['입고', '출생', '폐사', '반출', '이동'],
                    datasets: [{
                        data: [45, 12, 8, 15, 5],
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(139, 92, 246, 0.8)'
                        ]
                    }]
                },
                
                detailedStats: [
                    { project: 'PROJ-001', totalAnimals: 320, usedCages: 45, intake: 25, birth: 8, death: 3, export: 5, lossRate: 2.5 },
                    { project: 'PROJ-002', totalAnimals: 280, usedCages: 38, intake: 20, birth: 5, death: 2, export: 3, lossRate: 1.8 },
                    { project: 'PROJ-003', totalAnimals: 190, usedCages: 28, intake: 15, birth: 3, death: 1, export: 2, lossRate: 1.1 },
                    { project: 'PROJ-004', totalAnimals: 150, usedCages: 22, intake: 12, birth: 2, death: 1, export: 1, lossRate: 0.7 },
                    { project: 'PROJ-005', totalAnimals: 120, usedCages: 18, intake: 10, birth: 1, death: 0, export: 1, lossRate: 0.0 }
                ]
            };

            // 이벤트 리스너
            document.getElementById('period-select').addEventListener('change', handlePeriodChange);
            document.getElementById('apply-filter-btn').addEventListener('click', applyFilters);
            document.getElementById('refresh-btn').addEventListener('click', refreshData);
            document.getElementById('export-btn').addEventListener('click', exportData);

            // 초기 로드
            loadStatistics();
            initializeCharts();

            function handlePeriodChange() {
                const period = document.getElementById('period-select').value;
                const customRange = document.getElementById('custom-date-range');
                const customRangeEnd = document.getElementById('custom-date-range-end');
                
                if (period === 'custom') {
                    customRange.style.display = 'block';
                    customRangeEnd.style.display = 'block';
                } else {
                    customRange.style.display = 'none';
                    customRangeEnd.style.display = 'none';
                }
            }

            function loadStatistics() {
                // 주요 지표 업데이트
                document.getElementById('total-animals').textContent = statisticsData.totalAnimals.toLocaleString();
                document.getElementById('active-cages').textContent = statisticsData.activeCages.toLocaleString();
                document.getElementById('monthly-intake').textContent = statisticsData.monthlyIntake.toLocaleString();
                document.getElementById('loss-rate').textContent = statisticsData.lossRate + '%';
                
                document.getElementById('total-animals-change').textContent = '+' + statisticsData.totalAnimalsChange + '%';
                document.getElementById('cage-usage').textContent = statisticsData.cageUsage + '%';
                document.getElementById('intake-change').textContent = '+' + statisticsData.intakeChange + '%';

                // 상세 통계 테이블 업데이트
                const tbody = document.getElementById('statistics-table-body');
                tbody.innerHTML = statisticsData.detailedStats.map(stat => `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${stat.project}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${stat.totalAnimals.toLocaleString()}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${stat.usedCages}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600">+${stat.intake}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600">+${stat.birth}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">-${stat.death}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-600">-${stat.export}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${stat.lossRate}%</td>
                    </tr>
                `).join('');
            }

            function initializeCharts() {
                // 동물 수량 변동 차트
                const animalQuantityCtx = document.getElementById('animal-quantity-chart').getContext('2d');
                new Chart(animalQuantityCtx, {
                    type: 'line',
                    data: statisticsData.animalQuantityData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });

                // 케이지 사용률 차트
                const cageUsageCtx = document.getElementById('cage-usage-chart').getContext('2d');
                new Chart(cageUsageCtx, {
                    type: 'doughnut',
                    data: statisticsData.cageUsageData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'bottom'
                            }
                        }
                    }
                });

                // 프로젝트별 사용량 차트
                const projectUsageCtx = document.getElementById('project-usage-chart').getContext('2d');
                new Chart(projectUsageCtx, {
                    type: 'bar',
                    data: statisticsData.projectUsageData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });

                // 활동 유형별 차트
                const activityTypeCtx = document.getElementById('activity-type-chart').getContext('2d');
                new Chart(activityTypeCtx, {
                    type: 'pie',
                    data: statisticsData.activityTypeData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'bottom'
                            }
                        }
                    }
                });
            }

            function applyFilters() {
                // 필터 적용 로직
                console.log('필터 적용');
                refreshData();
            }

            function refreshData() {
                // 데이터 새로고침
                console.log('데이터 새로고침');
                loadStatistics();
            }

            function exportData() {
                // 데이터 내보내기
                console.log('데이터 내보내기');
                alert('데이터가 Excel 파일로 내보내기되었습니다.');
            }
        });
    </script>
</body>
</html>
