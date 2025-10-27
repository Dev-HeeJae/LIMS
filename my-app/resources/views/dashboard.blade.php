<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>실험동물 자원 정보 관리 시스템 - 대시보드</title>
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
        #floor-plan-container {
            position: relative; 
            max-width: 1000px; 
            margin: auto;
            background-image: url('image3.png');
            background-size: 100% 100%;
            background-repeat: no-repeat;
            background-position: center;
            width: 100%;
            padding-top: 50%; 
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background-color: #ffffff; 
        }
        .room-overlay {
            position: absolute; 
            cursor: pointer; 
            transition: all 0.3s ease;
            border: 2px solid;
            border-radius: 4px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        .room-label {
            font-size: 10px;
            padding: 3px 6px;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .overlay-calib { position: fixed; bottom: 20px; right: 20px; z-index: 50; }
        .overlay-calib-inner { display: none; gap: 6px; align-items: center; font-size: 12px; background: #fff; border: 1px solid #e5e7eb; border-radius: 6px; padding: 6px; }
        .overlay-calib-toggle { display: inline-block; font-size: 12px; color: #374151; background: #f3f4f6; border: 1px solid #e5e7eb; border-radius: 4px; padding: 4px 8px; cursor: pointer; }
        .overlay-input { width: 64px; border: 1px solid #d1d5db; border-radius: 4px; padding: 2px 6px; }
        .view-section { display: block; }
        .view-section.hidden { display: none; }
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
                    <span class="text-sm text-gray-700">사용자</span>
                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">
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
                    <!-- 기본 메뉴 -->
                    <a href="{{ route('dashboard') }}" class="sidebar-link active">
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
                    <a href="{{ route('messages.index') }}" class="sidebar-link">
                        <i class="fas fa-envelope mr-2"></i>메시지 관리
                    </a>
                    <a href="{{ route('general-user-dashboard') }}" class="sidebar-link">
                        <i class="fas fa-user mr-2"></i>일반사용자 대시보드
                    </a>
                    @if(auth()->check() && auth()->user()->role === 'ethics_manager')
                    <div class="border-t border-gray-600 my-2"></div>
                    <h6 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">📋 로그 조회</h6>
                    
                    <!-- 로그 메뉴들 -->
                    <a href="{{ route('ethics.audit.system-logs') }}" class="sidebar-link {{ request()->routeIs('ethics.audit.system-logs') ? 'active' : '' }}">
                        <i class="fas fa-tasks mr-2"></i>작업 로그
                    </a>
                    <a href="{{ route('ethics.audit.message-logs') }}" class="sidebar-link {{ request()->routeIs('ethics.audit.message-logs') ? 'active' : '' }}">
                        <i class="fas fa-paper-plane mr-2"></i>메시지 전송 로그
                    </a>
                    <a href="{{ route('ethics.audit.user-activity') }}" class="sidebar-link {{ request()->routeIs('ethics.audit.user-activity') ? 'active' : '' }}">
                        <i class="fas fa-user-chart mr-2"></i>사용자 활동 분석
                    </a>
                    
                    <div class="border-t border-gray-600 my-2"></div>
                    <h6 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">👥 데이터 감사</h6>
                    
                    <!-- 데이터 감사 메뉴들 -->
                    <a href="{{ route('ethics.audit.users') }}" class="sidebar-link {{ request()->routeIs('ethics.audit.users') ? 'active' : '' }}">
                        <i class="fas fa-users-cog mr-2"></i>사용자 관리 감사
                    </a>
                    <a href="{{ route('ethics.audit.animals') }}" class="sidebar-link {{ request()->routeIs('ethics.audit.animals') ? 'active' : '' }}">
                        <i class="fas fa-paw mr-2"></i>동물 관리 감사
                    </a>
                    <a href="{{ route('ethics.audit.messages') }}" class="sidebar-link {{ request()->routeIs('ethics.audit.messages') ? 'active' : '' }}">
                        <i class="fas fa-comments-alt mr-2"></i>메시지 내용 감사
                    </a>
                    
                    @endif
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
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">관리자 대시보드</h1>
                    <p class="text-gray-600">전체 시스템 현황을 한눈에 확인하고 관리할 수 있습니다.</p>
                </div>

                <!-- 시스템 현황 카드들 -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                    <!-- 건물 현황 -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                                    <i class="fas fa-building text-white text-sm"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">건물</p>
                                <p class="text-2xl font-semibold text-gray-900" id="building-count">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- 룸 현황 -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                                    <i class="fas fa-home text-white text-sm"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">룸</p>
                                <p class="text-2xl font-semibold text-gray-900" id="room-count">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- 랙 현황 -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                                    <i class="fas fa-th text-white text-sm"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">랙</p>
                                <p class="text-2xl font-semibold text-gray-900" id="rack-count">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- 케이지 현황 -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                                    <i class="fas fa-cube text-white text-sm"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">케이지</p>
                                <p class="text-2xl font-semibold text-gray-900" id="cage-count">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- 동물 현황 -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-red-500 rounded-md flex items-center justify-center">
                                    <i class="fas fa-paw text-white text-sm"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">동물</p>
                                <p class="text-2xl font-semibold text-gray-900" id="animal-count">-</p>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- 방 목록 하이차트 -->
                <div class="mb-8">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">방 목록 현황</h2>
                        
                        <!-- 범례 -->
                        <div class="mb-4 flex flex-wrap gap-4 text-sm">
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-red-500 rounded"></div>
                                <span>사용률 80% 이상 (포화)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-yellow-500 rounded"></div>
                                <span>사용률 1-79% (부분 사용)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-green-500 rounded"></div>
                                <span>사용률 0% (사용 가능)</span>
                            </div>
                        </div>
                        
                        <div id="room-list-chart" style="height: 400px;"></div>
                    </div>
                </div>

                <!-- 시설 현황 상세 -->
                <div class="mb-8">
                <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-900">시설 현황 상세</h2>
                    <div class="flex gap-2">
                        <button id="view-treemap-btn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm">
                            <i class="fas fa-th mr-2"></i>트리맵으로 보기
                        </button>
                        <button id="view-image-btn" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm">
                            <i class="fas fa-image mr-2"></i>이미지로 보기
                        </button>
                        <button id="view-list-btn" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm">
                            <i class="fas fa-list mr-2"></i>리스트로 보기
                        </button>
                    </div>
                </div>
                
                <!-- 범례 -->
                <div class="mb-4 flex flex-wrap gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 border-2 border-blue-500 bg-blue-100 rounded"></div>
                        <span>사용 가능한 룸</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 border-2 border-green-500 bg-green-100 rounded"></div>
                        <span>동물이 있는 룸</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 border-2 border-yellow-500 bg-yellow-100 rounded"></div>
                        <span>선택된 룸</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 border-2 border-gray-400 bg-gray-200 rounded opacity-60"></div>
                        <span>접근 불가</span>
                    </div>
                </div>
                
                <!-- 트리맵 뷰 -->
                <div id="treemap-view" class="view-section">
                    <div class="bg-white shadow rounded-lg p-6">
                        <div class="flex items-center justify-between mb-3">
                            <div class="text-sm text-gray-600">트리맵</div>
                            <div class="space-x-2">
                                <button id="btn-add-labels" class="px-3 py-1.5 rounded-md text-xs bg-blue-100 hover:bg-blue-200 text-blue-800 border border-blue-300">라벨 추가</button>
                                <button id="btn-clear-labels" class="px-3 py-1.5 rounded-md text-xs bg-gray-100 hover:bg-gray-200 text-gray-800 border">라벨 초기화</button>
                            </div>
                        </div>
                        <div id="facility-treemap" style="height: 600px;"></div>
                        <div id="room-info-panel" class="mt-4"></div>
                    </div>
                </div>

                <!-- 이미지 뷰 -->
                <div id="image-view" class="view-section hidden">
                    <div class="bg-white shadow rounded-lg p-6">
                        <div id="floor-plan-container"></div>
                        <div id="image-room-info-panel" class="mt-4"></div>
                    </div>
                </div>

                <!-- 리스트 뷰 -->
                <div id="list-view" class="view-section hidden">
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h4 class="text-lg font-medium text-gray-900">룸 목록</h4>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">룸 ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">룸명</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">랙 수</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">총 케이지</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">사용 중</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">사용률</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태</th>
                                    </tr>
                                </thead>
                                <tbody id="room-list-body" class="bg-white divide-y divide-gray-200">
                                    <!-- 룸 목록은 JavaScript로 동적 생성 -->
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
        document.addEventListener('DOMContentLoaded', function() {
            // 시스템 현황 데이터 로드
            loadSystemStats();
            
            // 방 목록 하이차트 초기화
            initRoomListChart();
            
            // 뷰 전환 기능
            initViewToggle();
            
            // 트리맵 초기화 (기본 뷰)
            initFacilityTreemap();
            // 이미지 초기화는 버튼 클릭 시 수행
        });

        function loadSystemStats() {
            // 서버에서 받은 데이터로 카드 업데이트
            const stats = @json($systemStats ?? []);
            
            document.getElementById('building-count').textContent = stats.buildings || 0;
            document.getElementById('room-count').textContent = stats.rooms || 0;
            document.getElementById('rack-count').textContent = stats.racks || 0;
            document.getElementById('cage-count').textContent = stats.cages || 0;
            document.getElementById('animal-count').textContent = stats.animals || 0;
        }

        function initRoomListChart() {
            const roomData = @json($roomListData ?? []);
            
            // 차트 데이터 준비
            const chartData = roomData.map(room => ({
                name: room.name,
                y: room.usage_rate,
                totalCages: room.total_cages,
                usedCages: room.used_cages,
                availableCages: room.available_cages,
                animalCount: room.animal_count,
                buildingName: room.building_name,
                status: room.status
            }));

            // 상태별 색상 설정
            const getColorByStatus = (status) => {
                switch(status) {
                    case 'occupied': return '#ef4444'; // 빨간색
                    case 'partial': return '#f59e0b';  // 주황색
                    case 'available': return '#10b981'; // 초록색
                    default: return '#6b7280'; // 회색
                }
            };

            // 차트 생성
            Highcharts.chart('room-list-chart', {
                chart: {
                    type: 'column',
                    backgroundColor: 'transparent'
                },
                title: {
                    text: '방별 케이지 사용률 현황'
                },
                subtitle: {
                    text: '각 방의 케이지 사용률을 시각화합니다'
                },
                xAxis: {
                    categories: roomData.map(room => room.name),
                    title: {
                        text: '방 번호'
                    }
                },
                yAxis: {
                    min: 0,
                    max: 100,
                    title: {
                        text: '사용률 (%)'
                    },
                    labels: {
                        format: '{value}%'
                    }
                },
                tooltip: {
                    formatter: function() {
                        const room = roomData[this.point.index];
                        return `
                            <b>${room.name}</b><br/>
                            건물: ${room.building_name}<br/>
                            총 케이지: ${room.total_cages}개<br/>
                            사용 중: ${room.used_cages}개<br/>
                            사용 가능: ${room.available_cages}개<br/>
                            사용률: ${room.usage_rate}%<br/>
                            동물 수: ${room.animal_count}마리
                        `;
                    }
                },
                plotOptions: {
                    column: {
                        dataLabels: {
                            enabled: true,
                            format: '{y}%',
                            style: {
                                fontWeight: 'bold',
                                textOutline: '1px contrast'
                            }
                        },
                        colorByPoint: true,
                        colors: roomData.map(room => getColorByStatus(room.status))
                    }
                },
                series: [{
                    name: '사용률',
                    data: chartData,
                    showInLegend: false
                }],
                credits: {
                    enabled: false
                },
                legend: {
                    enabled: false
                }
            });
        }

        function initViewToggle() {
            const viewTreemapBtn = document.getElementById('view-treemap-btn');
            const viewImageBtn = document.getElementById('view-image-btn');
            const viewListBtn = document.getElementById('view-list-btn');
            const treemapView = document.getElementById('treemap-view');
            const imageView = document.getElementById('image-view');
            const listView = document.getElementById('list-view');

            // 트리맵으로 보기 버튼
            viewTreemapBtn.addEventListener('click', function() {
                treemapView.classList.remove('hidden');
                imageView.classList.add('hidden');
                listView.classList.add('hidden');
                
                // 버튼 스타일 변경
                viewTreemapBtn.classList.remove('bg-gray-500');
                viewTreemapBtn.classList.add('bg-blue-500');
                viewImageBtn.classList.remove('bg-blue-500');
                viewImageBtn.classList.add('bg-gray-500');
                viewListBtn.classList.remove('bg-blue-500');
                viewListBtn.classList.add('bg-gray-500');
                
                // 트리맵 초기화
                initFacilityTreemap();
            });

            // 이미지로 보기 버튼
            viewImageBtn.addEventListener('click', function() {
                treemapView.classList.add('hidden');
                imageView.classList.remove('hidden');
                listView.classList.add('hidden');

                viewTreemapBtn.classList.remove('bg-blue-500');
                viewTreemapBtn.classList.add('bg-gray-500');
                viewImageBtn.classList.remove('bg-gray-500');
                viewImageBtn.classList.add('bg-blue-500');
                viewListBtn.classList.remove('bg-blue-500');
                viewListBtn.classList.add('bg-gray-500');

                initFloorPlanOverlay();
            });

            // 리스트로 보기 버튼
            viewListBtn.addEventListener('click', function() {
                treemapView.classList.add('hidden');
                imageView.classList.add('hidden');
                listView.classList.remove('hidden');
                
                // 버튼 스타일 변경
                viewListBtn.classList.remove('bg-gray-500');
                viewListBtn.classList.add('bg-blue-500');
                viewTreemapBtn.classList.remove('bg-blue-500');
                viewTreemapBtn.classList.add('bg-gray-500');
                viewImageBtn.classList.remove('bg-blue-500');
                viewImageBtn.classList.add('bg-gray-500');
                
                // 리스트 데이터 로드
                loadRoomList();
            });
        }

        // 시설 트리맵 초기화
        let currentTreemapData = null;
        let treemapChart = null;
        let facilityLabels = [];

        function initFacilityTreemap() {
            // 서버에서 받은 방 데이터 사용
            const roomData = @json($roomListData ?? []);
            
            // 방 데이터를 트리맵 형식으로 변환
            const roomTreemapData = roomData.map(room => {
                // 사용률에 따른 색상 결정
                let color = '#f3f4f6'; // 기본 회색
                if (room.usage_rate >= 80) {
                    color = '#fecaca'; // 빨간색 계열 (포화)
                } else if (room.usage_rate > 0) {
                    color = '#fef3c7'; // 주황색 계열 (부분 사용)
                } else {
                    color = '#dcfce7'; // 초록색 계열 (사용 가능)
                }

                return {
                    id: `room-${room.id}`,
                    name: room.name,
                    value: room.total_cages || 20, // 케이지 수를 크기로 사용
                    color: color,
                    custom: {
                        roomId: room.id,
                        roomName: room.name,
                        buildingName: room.building_name,
                        rackCount: Math.ceil((room.total_cages || 20) / 10), // 추정 랙 수
                        totalCages: room.total_cages || 20,
                        usedCages: room.used_cages || 0,
                        usageRate: room.usage_rate || 0,
                        status: room.status,
                        animals: room.animal_count || 0
                    }
                };
            });

            // 전체 데이터 구조 저장 (모든 룸을 직접 표시)
            currentTreemapData = roomTreemapData;

            // 초기에는 모든 룸을 직접 표시
            const initialData = roomTreemapData;

            treemapChart = Highcharts.chart('facility-treemap', {
                chart: {
                    type: 'treemap',
                    backgroundColor: 'transparent'
                },
                title: {
                    text: '전체 룸 현황 트리맵'
                },
                credits: {
                    enabled: false
                },
                accessibility: {
                    enabled: false
                },
                navigation: {
                    buttonOptions: {
                        theme: {
                            fill: '#fff9e6',
                            style: {
                                color: 'black'
                            }
                        }
                    }
                },
                plotOptions: {
                    treemap: {
                        layoutAlgorithm: 'squarified',
                        allowTraversingTree: true,
                        allowDrillToNode: true,
                        dataLabels: {
                            enabled: true,
                            style: {
                                fontSize: '12px',
                                fontWeight: 'bold',
                                textOutline: '1px contrast'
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
                                    fontSize: '14px',
                                    fontWeight: 'bold'
                                }
                            },
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }, {
                            level: 2,
                            dataLabels: {
                                enabled: true,
                                style: {
                                    fontSize: '10px',
                                    fontWeight: 'bold'
                                }
                            },
                            borderWidth: 1,
                            borderColor: '#ffffff'
                        }],
                        breadcrumbs: {
                            buttonTheme: {
                                fill: '#fff9e6',
                                style: {
                                    color: 'black'
                                },
                                states: {
                                    hover: {
                                        fill: '#fff'
                                    },
                                    select: {
                                        fill: '#fff'
                                    }
                                }
                            }
                        }
                    }
                },
                series: [{
                    name: '시설',
                    data: initialData,
                    point: {
                        events: {
                            click: function() {
                                console.log('클릭된 포인트:', this);
                                console.log('포인트 이름:', this.name);
                                console.log('커스텀 데이터:', this.custom);
                                
                                // 룸 클릭 시 상세 정보 표시
                                if (this.custom) {
                                    showRoomInfo(this.custom);
                                }
                            }
                        }
                    }
                }],
                tooltip: {
                    formatter: function() {
                        if (this.point.custom) {
                            const custom = this.point.custom;
                            return `<b>${custom.roomName}</b><br/>
                                    건물: ${custom.buildingName}<br/>
                                    랙 수: ${custom.rackCount}개<br/>
                                    총 케이지: ${custom.totalCages}개<br/>
                                    사용 중: ${custom.usedCages}개<br/>
                                    사용률: ${custom.usageRate}%<br/>
                                    동물 수: ${custom.animals}마리`;
                        }
                        return `<b>${this.point.name}</b><br/>룸`;
                    }
                }
            });

            // 라벨 추가/초기화 버튼 이벤트
            const addLabelsBtn = document.getElementById('btn-add-labels');
            const clearLabelsBtn = document.getElementById('btn-clear-labels');
            
            if (addLabelsBtn) {
                addLabelsBtn.addEventListener('click', addDefaultLabels);
            }
            
            if (clearLabelsBtn) {
                clearLabelsBtn.addEventListener('click', clearLabels);
            }
        }

        // 기본 라벨 추가
        function addDefaultLabels() {
            const labelsText = `출입카드키
301
302
303
화장실
143
P.R
401
Pass Box
(미생물)
(실험동물)
(PK)
142
전실
검역실
161
162
163
164
165
166
16
168
169
170
171
준비실
P.R
Pass Room
- 샤워실-
304
141
동
물
실
실
험
Air shower
305
전실
(영장류)
화장실
13'
176
출입구
샤워심
172
173
174
175
P.R
134
402
사육실-1
멸균기
Racl
133
5
7
wash
P.R
1
2
4
6
8
9
10
154
멸균기
206
계
통
보
실
403
창고
멸균기
사육실-2
+ cage washer
198
129
닫의실
197
199
200
128
→ Eo Gas 멸균기
샤워심
205
A/S
124
197
198
199
200
L2 옥상
148
233
달의실 132
149
11
12
12
14
15
16
17
18
19
20
150
오염동물실
127
158
전실
휴게실
저온창고
창고
123
전실
검역실
계
통
보
존
실
동결자원
L2-P11
121
P.R
보관실
20
208
209
동결자원
(표현형 동물 사육실)
120
IVC rack
IVC rack
IVC rack
UV
보관실 1
152
P.R
UV
210
Isolator room
211
L2-P08
L2-P09
L1 213
L2-P10
동물 제작실
탈의실
탈의실
타의
102
A/S
160
사이식
109
108
107
106
105
104
103
L2-P07
L2-P06
L2-P05
L2-P02
101
화장실
사무실
사무실
시료
부검실
사무실
사무실
L2-P04 L2-P03
L2-P01
조제실`;

            const labels = labelsText.split('\n').filter(line => line.trim() !== '');
            facilityLabels = labels.map((label, index) => ({
                text: label.trim(),
                x: 2 + (index % 3) * 30, // 3열로 배치
                y: 5 + Math.floor(index / 3) * 3 // 세로로 배치
            }));
            
            renderLabels();
        }

        // 라벨 렌더링
        function renderLabels() {
            if (!treemapChart || !treemapChart.container) return;
            
            // 기존 라벨 제거
            clearLabels();
            
            // 새 라벨 추가
            facilityLabels.forEach(label => {
                const labelElement = document.createElement('div');
                labelElement.className = 'facility-label';
                labelElement.style.position = 'absolute';
                labelElement.style.left = label.x + '%';
                labelElement.style.top = label.y + '%';
                labelElement.style.background = 'rgba(255, 255, 255, 0.9)';
                labelElement.style.border = '1px solid #e5e7eb';
                labelElement.style.borderRadius = '4px';
                labelElement.style.padding = '2px 6px';
                labelElement.style.fontSize = '10px';
                labelElement.style.fontWeight = '500';
                labelElement.style.color = '#374151';
                labelElement.style.pointerEvents = 'none';
                labelElement.style.whiteSpace = 'nowrap';
                labelElement.style.zIndex = '1000';
                labelElement.textContent = label.text;
                
                treemapChart.container.parentNode.appendChild(labelElement);
            });
        }

        // 라벨 초기화
        function clearLabels() {
            if (!treemapChart || !treemapChart.container) return;
            
            const existingLabels = treemapChart.container.parentNode.querySelectorAll('.facility-label');
            existingLabels.forEach(label => label.remove());
            facilityLabels = [];
        }


        // 룸 정보 표시
        function showRoomInfo(roomData) {
            const panel = document.getElementById('room-info-panel');
            panel.innerHTML = `
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">${roomData.roomName} 상세 정보</h4>
                    <div class="mb-2">
                        <p class="text-sm text-gray-500">건물</p>
                        <p class="text-base font-medium">${roomData.buildingName}</p>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">랙 수</p>
                            <p class="text-lg font-semibold">${roomData.rackCount}개</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">총 케이지</p>
                            <p class="text-lg font-semibold">${roomData.totalCages}개</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">사용 중</p>
                            <p class="text-lg font-semibold">${roomData.usedCages}개</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">사용률</p>
                            <p class="text-lg font-semibold">${roomData.usageRate}%</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: ${roomData.usageRate}%"></div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <p class="text-sm text-gray-500">동물 수</p>
                        <p class="text-base font-medium">${roomData.animals}마리</p>
                    </div>
                </div>
            `;
        }

        function loadRoomList() {
            const roomListBody = document.getElementById('room-list-body');
            
            // 샘플 룸 데이터
            const rooms = [
                { id: '161', name: '161 (C57BL/6J 사육실)', racks: 4, total: 20, used: 8, status: '사용 가능' },
                { id: '162', name: '162 (BALB/c 사육실)', racks: 4, total: 20, used: 8, status: '사용 가능' },
                { id: '163', name: '163 (ICR 사육실)', racks: 4, total: 20, used: 0, status: '사용 가능' },
                { id: '172', name: '172 (C57BL/6J 사육실-2)', racks: 4, total: 20, used: 8, status: '사용 가능' },
                { id: '173', name: '173 (BALB/c 사육실-2)', racks: 4, total: 20, used: 0, status: '사용 가능' },
                { id: '174', name: '174 (ICR 사육실-2)', racks: 4, total: 20, used: 0, status: '사용 가능' },
                { id: '175', name: '175 (혼합 사육실)', racks: 4, total: 20, used: 0, status: '사용 가능' },
                { id: '207', name: '207 (IVC rack)', racks: 3, total: 18, used: 0, status: '사용 가능' },
                { id: '208', name: '208 (IVC rack)', racks: 3, total: 18, used: 0, status: '사용 가능' },
                { id: '209', name: '209 (IVC rack)', racks: 3, total: 18, used: 0, status: '사용 가능' },
                { id: '210', name: '210 (동물제작실)', racks: 3, total: 15, used: 5, status: '사용 중' },
                { id: '211', name: '211 (탈의실)', racks: 0, total: 0, used: 0, status: '준비실' }
            ];

            roomListBody.innerHTML = rooms.map(room => {
                const usageRate = room.total > 0 ? Math.round((room.used / room.total) * 100) : 0;
                const statusColor = room.status === '사용 중' ? 'bg-red-100 text-red-800' : 
                                  room.status === '사용 가능' ? 'bg-green-100 text-green-800' : 
                                  'bg-gray-100 text-gray-800';
                
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${room.id}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${room.name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${room.racks}개</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${room.total}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${room.used}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${usageRate}%</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusColor}">
                                ${room.status}
                            </span>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // 이미지 평면도 오버레이 렌더링
        function initFloorPlanOverlay() {
            const container = document.getElementById('floor-plan-container');
            if (container.dataset.initialized) return;
            container.dataset.initialized = 'true';

            // 배경 이미지 컨테이너 스타일
            container.style.position = 'relative';
            container.style.maxWidth = '1200px';
            container.style.margin = '0 auto';
            container.style.width = '100%';
            container.style.border = '1px solid #e5e7eb';
            container.style.borderRadius = '8px';

            // 반응형 비율 유지를 위한 래퍼 + SVG 오버레이
            const wrapper = document.createElement('div');
            wrapper.style.position = 'relative';
            wrapper.style.width = '100%';
            wrapper.style.paddingTop = '60%';
            wrapper.style.backgroundImage = "url('image3.png')";
            wrapper.style.backgroundSize = '100% 100%';
            wrapper.style.backgroundRepeat = 'no-repeat';
            wrapper.style.backgroundPosition = 'center';

            // SVG 캔버스 (뷰박스 고정, 1000x600 기준)
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('viewBox', '0 0 1000 600');
            svg.style.position = 'absolute';
            svg.style.left = '0';
            svg.style.top = '0';
            svg.style.width = '100%';
            svg.style.height = '100%';

            // 스타일 프리셋
            const styles = {
                available: { fill: 'rgba(59,130,246,0.25)', stroke: '#1f2937' },
                occupied: { fill: 'rgba(16,185,129,0.25)', stroke: '#1f2937' },
                selected: { fill: 'rgba(234,179,8,0.25)', stroke: '#1f2937' },
                disabled: { fill: 'rgba(107,114,128,0.25)', stroke: '#1f2937' }
            };

            // 영역 정의 (샘플: 좌표는 이미지 비율 기준 픽셀)
            const areas = [
                { id: 'room-201', name: '201호', type: 'rect', x: 510, y: 280, w: 370, h: 55, style: 'available' },
                { id: 'room-202', name: '202호', type: 'rect', x: 510, y: 220, w: 370, h: 55, style: 'occupied' },
                { id: 'room-203', name: '203호', type: 'rect', x: 510, y: 160, w: 370, h: 55, style: 'selected' },
                { id: 'room-204', name: '204호', type: 'rect', x: 905, y: 40, w: 70, h: 75, style: 'disabled' },
                // 필요 시 아래에 다각형(poly) 예시 추가
                // { id: 'hall-101', name: '복도', type: 'poly', points: '100,500 300,500 320,560 80,560', style: 'disabled' }
            ];

            areas.forEach(a => addSvgArea(svg, a, styles));

            wrapper.appendChild(svg);
            container.appendChild(wrapper);
        }

        function addSvgArea(svg, area, styles) {
            let shape;
            const s = styles[area.style] || styles.available;
            if (area.type === 'poly') {
                shape = document.createElementNS('http://www.w3.org/2000/svg', 'polygon');
                shape.setAttribute('points', area.points);
            } else {
                shape = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
                shape.setAttribute('x', area.x);
                shape.setAttribute('y', area.y);
                shape.setAttribute('width', area.w);
                shape.setAttribute('height', area.h);
                shape.setAttribute('rx', 6);
                shape.setAttribute('ry', 6);
            }
            shape.setAttribute('fill', s.fill);
            shape.setAttribute('stroke', s.stroke);
            shape.setAttribute('stroke-width', 2);
            shape.style.cursor = 'pointer';
            shape.addEventListener('click', () => {
                showRoomInfo({ roomName: area.name, rackCount: '-', totalCages: '-', usedCages: '-', usageRate: '-' });
            });
            svg.appendChild(shape);

            // 라벨
            const label = document.createElementNS('http://www.w3.org/2000/svg', 'text');
            const cx = area.type === 'poly' ? centroidFromPoints(area.points) : { x: area.x + area.w / 2, y: area.y + area.h / 2 };
            label.setAttribute('x', cx.x);
            label.setAttribute('y', cx.y);
            label.setAttribute('text-anchor', 'middle');
            label.setAttribute('dominant-baseline', 'middle');
            label.setAttribute('font-size', '12');
            label.setAttribute('font-weight', '600');
            label.setAttribute('fill', '#111827');
            label.textContent = area.name;
            svg.appendChild(label);
        }

        function centroidFromPoints(pointsStr) {
            const pts = pointsStr.split(/\s+/).map(p => p.split(',').map(Number));
            const n = pts.length;
            const sum = pts.reduce((acc, [x,y]) => ({ x: acc.x + x, y: acc.y + y }), { x:0, y:0 });
            return { x: sum.x / n, y: sum.y / n };
        }
    </script>
</body>
</html>
