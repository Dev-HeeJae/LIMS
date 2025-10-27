<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>동물 상세 정보 - 실험동물 자원 정보 관리 시스템</title>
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
        .log-entry {
            border-left: 4px solid #3b82f6;
            padding-left: 16px;
            margin-bottom: 16px;
        }
        .log-entry.death {
            border-left-color: #ef4444;
        }
        .log-entry.export {
            border-left-color: #f59e0b;
        }
        .log-entry.birth {
            border-left-color: #10b981;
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
                    <span class="text-sm text-gray-700"><?= htmlspecialchars($controller->getCurrentUser()->name ?? '') ?></span>
                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">
                        <?= $controller->getCurrentUser() ? $controller->getCurrentUser()->getRoleDisplayName() : '알 수 없는 역할' ?>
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
                    <a href="{{ route('animal-intake') }}" class="sidebar-link">
                        <i class="fas fa-plus-circle mr-2"></i>동물 입고
                    </a>
                    <a href="{{ route('statistics-reports') }}" class="sidebar-link">
                        <i class="fas fa-chart-bar mr-2"></i>통계 및 리포트
                    </a>
                </nav>
                <div id="user-profile" class="p-3 border-t border-gray-600">
                    <p class="font-semibold text-lg"><?= htmlspecialchars($controller->getCurrentUser()->name ?? '관리자') ?></p>
                    <p class="text-sm text-gray-300"><?= $controller->getCurrentUser() ? $controller->getCurrentUser()->getRoleDisplayName() : '관리자' ?></p>
                </div>
            </aside>

            <!-- 메인 콘텐츠 -->
            <main class="flex-grow overflow-auto">
                <div class="p-6">
                    <!-- 페이지 헤더 -->
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">동물 상세 정보</h1>
                            <p class="text-gray-600 mt-1">동물의 상세 정보와 관리 기록을 확인할 수 있습니다</p>
                        </div>
                        <div class="flex gap-2">
                            <button id="add-log-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                                <i class="fas fa-plus mr-2"></i>기록 추가
                            </button>
                            <button id="edit-animal-btn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                                <i class="fas fa-edit mr-2"></i>정보 수정
                            </button>
                        </div>
                    </div>

                    <!-- 동물 기본 정보 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">기본 정보</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">동물명</label>
                                <p class="text-lg font-semibold text-gray-900" id="animal-name">C57BL/6NTac</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">동물수</label>
                                <p class="text-lg font-semibold text-gray-900" id="animal-count">9</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">건물</label>
                                <p class="text-lg font-semibold text-gray-900" id="building">L1</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">방</label>
                                <p class="text-lg font-semibold text-gray-900" id="room">203</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">랙</label>
                                <p class="text-lg font-semibold text-gray-900" id="rack">개나리-2</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">케이지위치</label>
                                <p class="text-lg font-semibold text-gray-900" id="cage-location">1x3</p>
                            </div>
                            <div class="md:col-span-2 lg:col-span-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">연관 동물실험승인번호</label>
                                <p class="text-lg font-semibold text-gray-900" id="approval-number">Xx009999</p>
                            </div>
                        </div>
                    </div>

                    <!-- 관리기록 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">관리기록</h3>
                        <div id="management-logs">
                            <!-- 샘플 관리기록 -->
                            <div class="log-entry">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-sm font-medium text-gray-900">25.3.4</span>
                                    <span class="text-xs text-gray-500">by 개나리</span>
                                </div>
                                <p class="text-sm text-gray-700">2마리 실험 xxxx를 위해 반출</p>
                            </div>
                            
                            <div class="log-entry death">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-sm font-medium text-gray-900">25.2.2</span>
                                    <span class="text-xs text-gray-500">by 개나리</span>
                                </div>
                                <p class="text-sm text-gray-700">2마리 폐사</p>
                            </div>
                            
                            <div class="log-entry">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-sm font-medium text-gray-900">25.1.2</span>
                                    <span class="text-xs text-gray-500">by 개나리</span>
                                </div>
                                <p class="text-sm text-gray-700">입사, 9마리</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- 기록 추가 모달 -->
    <div id="add-log-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">기록 추가</h3>
                </div>
                <form id="add-log-form" class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">기록 유형 *</label>
                            <select id="log-type" name="log_type" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">선택하세요</option>
                                <option value="intake">입고</option>
                                <option value="birth">출생</option>
                                <option value="death">폐사</option>
                                <option value="export">반출</option>
                                <option value="transfer">이동</option>
                                <option value="update">정보 수정</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">수량 *</label>
                            <input type="number" id="log-quantity" name="quantity" required min="1"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">사유/내용 *</label>
                            <textarea id="log-reason" name="reason" required rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                      placeholder="예: 실험 xxxx를 위해 반출"></textarea>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="cancel-log-btn" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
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
            // 이벤트 리스너
            document.getElementById('add-log-btn').addEventListener('click', openAddLogModal);
            document.getElementById('cancel-log-btn').addEventListener('click', closeAddLogModal);
            document.getElementById('add-log-form').addEventListener('submit', addLog);

            function openAddLogModal() {
                document.getElementById('add-log-modal').classList.remove('hidden');
            }

            function closeAddLogModal() {
                document.getElementById('add-log-modal').classList.add('hidden');
                document.getElementById('add-log-form').reset();
            }

            function addLog(e) {
                e.preventDefault();
                
                const formData = new FormData(e.target);
                const logData = {
                    type: formData.get('log_type'),
                    quantity: formData.get('quantity'),
                    reason: formData.get('reason')
                };

                // 새 기록 추가
                addLogEntry(logData);
                closeAddLogModal();
            }

            function addLogEntry(logData) {
                const logsContainer = document.getElementById('management-logs');
                const today = new Date();
                const dateStr = `${today.getFullYear().toString().slice(-2)}.${(today.getMonth() + 1).toString().padStart(2, '0')}.${today.getDate().toString().padStart(2, '0')}`;
                
                const logEntry = document.createElement('div');
                logEntry.className = `log-entry ${logData.type === 'death' ? 'death' : logData.type === 'export' ? 'export' : logData.type === 'birth' ? 'birth' : ''}`;
                
                logEntry.innerHTML = `
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-sm font-medium text-gray-900">${dateStr}</span>
                        <span class="text-xs text-gray-500">by ${getCurrentUserName()}</span>
                    </div>
                    <p class="text-sm text-gray-700">${logData.quantity}마리 ${getLogTypeText(logData.type)} - ${logData.reason}</p>
                `;
                
                logsContainer.insertBefore(logEntry, logsContainer.firstChild);
            }

            function getLogTypeText(type) {
                const types = {
                    'intake': '입고',
                    'birth': '출생',
                    'death': '폐사',
                    'export': '반출',
                    'transfer': '이동',
                    'update': '정보 수정'
                };
                return types[type] || type;
            }

            function getCurrentUserName() {
                // 실제로는 서버에서 현재 사용자 이름을 가져와야 함
                return '<?= htmlspecialchars($controller->getCurrentUser()->name ?? '사용자') ?>';
            }
        });
    </script>
</body>
</html>
