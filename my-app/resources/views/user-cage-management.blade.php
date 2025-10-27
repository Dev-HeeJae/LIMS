<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>관리 케이지 목록 - 실험동물 자원 정보 관리 시스템</title>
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
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        일반사용자
                    </span>
                </div>
                <a href="#" id="update-profile-btn" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-user-edit mr-2"></i>Update Profile
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-sign-out-alt mr-2"></i>Log Out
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
                    <a href="{{ route('user-cage-management') }}" class="sidebar-link active">
                        <i class="fas fa-list mr-2"></i>관리 케이지 목록
                    </a>
                </nav>
                <div id="user-profile" class="p-3 border-t border-gray-600">
                    <p class="font-semibold text-lg">양희재</p>
                    <p class="text-sm text-gray-300">일반사용자</p>
                </div>
            </aside>

            <!-- 메인 콘텐츠 -->
            <main class="flex-grow overflow-auto">
                <div class="p-6">
                    <!-- 페이지 헤더 -->
                    <div class="mb-6 flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">관리 케이지 목록</h1>
                        </div>
                        <button onclick="toggleView()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-image mr-2"></i>이미지로 보기
                        </button>
                    </div>


                    <?php 
                    $userCageData = $controller->getUserCageManagementData();
                    ?>

                    <!-- 이미지 뷰 (숨김) -->
                    <div id="image-view" class="hidden">
                        <div class="bg-white rounded-lg shadow mb-6">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-medium text-gray-900">관리 케이지 목록 - 이미지로 보기</h3>
                            </div>
                            <div class="p-6">
                                <!-- 개나리-2 랙 -->
                                <div class="mb-8">
                                    <h4 class="text-lg font-semibold text-gray-800 mb-4">-랙 개나리-2</h4>
                                    <div class="grid grid-cols-4 gap-2 max-w-2xl">
                                        <div class="bg-gray-100 p-3 rounded border text-xs">
                                            <div class="font-medium">C57BL/6NTac, 6마리, 암</div>
                                            <div class="text-gray-600">연결과제: Xx000000</div>
                                            <div class="mt-1 text-blue-600">1/3, 입력</div>
                                        </div>
                                        <div class="bg-gray-100 p-3 rounded border text-xs">
                                            <div class="font-medium">C57BL/6NTac, 6마리, 수</div>
                                            <div class="text-gray-600">연결과제: Xx000000</div>
                                            <div class="mt-1 text-blue-600">1/4, 입력</div>
                                        </div>
                                        <div class="bg-gray-100 p-3 rounded border text-xs">
                                            <div class="font-medium">C57BL/6NTac, 5마리, 암</div>
                                            <div class="text-gray-600">연결과제: Xx000000</div>
                                            <div class="mt-1 text-blue-600">2/3, 암컷총수, 와일드, 호모, 헤터로</div>
                                        </div>
                                        <div class="bg-gray-100 p-3 rounded border text-xs">
                                            <div class="font-medium">C57BL/6NTac, 8마리, 수</div>
                                            <div class="text-gray-600">연결과제: Xx000000</div>
                                            <div class="mt-1 text-blue-600">수컷총수, 와일드, 호모, 헤테로</div>
                                        </div>
                                        <div class="bg-gray-200 p-3 rounded border text-xs text-gray-500">
                                            <div>빈 케이지</div>
                                        </div>
                                        <div class="bg-gray-200 p-3 rounded border text-xs text-gray-500">
                                            <div>빈 케이지</div>
                                        </div>
                                        <div class="bg-gray-200 p-3 rounded border text-xs text-gray-500">
                                            <div>빈 케이지</div>
                                        </div>
                                        <div class="bg-gray-200 p-3 rounded border text-xs text-gray-500">
                                            <div>빈 케이지</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 개나리-3 랙 -->
                                <div class="mb-8">
                                    <h4 class="text-lg font-semibold text-gray-800 mb-4">-랙 개나리-3</h4>
                                    <div class="grid grid-cols-3 gap-2 max-w-xl">
                                        <div class="bg-gray-100 p-3 rounded border text-xs">
                                            <div class="font-medium">BALB/c, 10마리, 암</div>
                                            <div class="text-gray-600">연결과제: Xx000001</div>
                                            <div class="mt-1 text-blue-600">입력</div>
                                        </div>
                                        <div class="bg-gray-200 p-3 rounded border text-xs text-gray-500">
                                            <div>빈 케이지</div>
                                        </div>
                                        <div class="bg-gray-200 p-3 rounded border text-xs text-gray-500">
                                            <div>빈 케이지</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 관리 케이지 목록 테이블 -->
                    <div id="table-view" class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">관리 케이지 목록</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물실험승인번호</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">신규할당</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">건물</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">방</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">랙</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">케이지 위치</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물수(총/암/수)</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물명</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">실험책임자</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">관리기록</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($userCageData['userCages'] as $cage): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $cage['approvalNumber'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $cage['newAssignment'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $cage['building'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $cage['room'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $cage['rack'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $cage['cageLocation'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $cage['animalCount'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $cage['animalName'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $cage['experimentLeader'] ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <button onclick="openManagementRecord('<?= $cage['approvalNumber'] ?>')" 
                                                    class="text-blue-600 hover:text-blue-800 underline">
                                                <?= $cage['managementRecord'] ?>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- 페이지네이션 -->
                    <div class="mt-6 flex justify-center">
                        <nav class="flex items-center space-x-2">
                            <button class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md">1</button>
                            <button class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">2</button>
                            <button class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">3</button>
                            <span class="px-3 py-2 text-sm text-gray-500">...</span>
                            <button class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">28</button>
                            <button class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </nav>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- 개인정보 수정 모달 -->
    <div id="profile-edit-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">개인정보 수정</h3>
                </div>
                <form id="profile-edit-form" class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">이름 *</label>
                            <input type="text" id="profile-name" name="name" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   value="양희재">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">이메일 *</label>
                            <input type="email" id="profile-email" name="email" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   value="user@example.com">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">전화번호</label>
                            <input type="tel" id="profile-phone" name="phone"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="010-1234-5678">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">현재 비밀번호 *</label>
                            <input type="password" id="current-password" name="current_password" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="현재 비밀번호를 입력하세요">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">새 비밀번호</label>
                            <input type="password" id="new-password" name="new_password"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="새 비밀번호를 입력하세요">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">새 비밀번호 확인</label>
                            <input type="password" id="confirm-password" name="confirm_password"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="새 비밀번호를 다시 입력하세요">
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="cancel-profile-btn" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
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

    <!-- 동물 이동 모달 -->
    <div id="transfer-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">동물 이동</h3>
                    <p class="text-sm text-gray-600" id="transfer-animal-info"></p>
                </div>
                <div class="p-6">
                    <form id="transfer-form">
                        <!-- 현재 위치 정보 -->
                        <div class="mb-6">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">현재 위치</h4>
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="font-medium text-gray-700">건물:</span>
                                        <span id="current-building" class="ml-2 text-gray-900">L1</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">방:</span>
                                        <span id="current-room" class="ml-2 text-gray-900">203</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">랙:</span>
                                        <span id="current-rack" class="ml-2 text-gray-900">개나리-2</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">케이지 위치:</span>
                                        <span id="current-position" class="ml-2 text-gray-900">1×3</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 이동할 위치 선택 -->
                        <div class="mb-6">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">이동할 위치</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">건물 *</label>
                                    <select id="transfer-building" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="">건물을 선택하세요</option>
                                        <option value="L1">L1</option>
                                        <option value="L2">L2</option>
                                        <option value="L3">L3</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">방 *</label>
                                    <select id="transfer-room" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="">방을 선택하세요</option>
                                        <option value="201">201</option>
                                        <option value="202">202</option>
                                        <option value="203">203</option>
                                        <option value="204">204</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">랙 *</label>
                                    <select id="transfer-rack" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="">랙을 선택하세요</option>
                                        <option value="개나리-1">개나리-1</option>
                                        <option value="개나리-2">개나리-2</option>
                                        <option value="개나리-3">개나리-3</option>
                                        <option value="진달래-1">진달래-1</option>
                                        <option value="진달래-2">진달래-2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">케이지 위치 *</label>
                                <div class="flex space-x-2 items-center">
                                    <input type="number" id="transfer-cage-row" min="1" max="10" placeholder="행" class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <span class="text-gray-500">×</span>
                                    <input type="number" id="transfer-cage-col" min="1" max="10" placeholder="열" class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>
                        </div>

                        <!-- 이동 정보 -->
                        <div class="mb-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">이동할 수량 *</label>
                                    <input type="number" id="transfer-quantity" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="이동할 동물 수량">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">이동일</label>
                                    <input type="date" id="transfer-date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>
                        </div>

                        <!-- 이동 사유 -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">이동 사유 *</label>
                            <textarea id="transfer-reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="이동 사유를 입력하세요"></textarea>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeTransferModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                취소
                            </button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-md">
                                <i class="fas fa-exchange-alt mr-1"></i>이동 실행
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 관리기록 모달 -->
    <div id="management-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-7xl w-full max-h-[95vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">관리기록 보기/입력</h3>
                    <p class="text-sm text-gray-600" id="modal-approval-number"></p>
                </div>
                <div class="p-6">
                    <!-- 케이지 기본 정보 -->
                    <div class="mb-8 bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">케이지 기본 정보</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">동물실험승인번호</label>
                                <p class="mt-1 text-sm text-gray-900" id="cage-approval-number">-</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">건물</label>
                                <p class="mt-1 text-sm text-gray-900" id="cage-building">-</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">방</label>
                                <p class="mt-1 text-sm text-gray-900" id="cage-room">-</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">랙</label>
                                <p class="mt-1 text-sm text-gray-900" id="cage-rack">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- 유지 동물 현황 -->
                    <div class="mb-8">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-lg font-semibold text-gray-800">유지 동물 현황</h4>
                            <button onclick="addNewAnimal()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                                <i class="fas fa-plus mr-2"></i>동물 추가
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">종류</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">총수</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">암</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">수</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DOB</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">유전형</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">도입일</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태 변경</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">이동</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">관리</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900">C57BL/6NTac</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">9</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">5</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">4</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">25.1.15</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">hetero</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">25.1.2</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                유지중
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900">
                                            <button onclick="openStatusChangeModal(1)" class="text-blue-600 hover:text-blue-800 text-xs">
                                                상태변경
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900">
                                            <button onclick="openTransferModal(1)" class="text-purple-600 hover:text-purple-800 text-xs">
                                                <i class="fas fa-exchange-alt mr-1"></i>이동
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900">
                                            <button onclick="editAnimal(1)" class="text-green-600 hover:text-green-800 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button onclick="deleteAnimal(1)" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900">C57BL/6NTac</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">6</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">3</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">3</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">25.2.10</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">homo</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">25.2.1</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                유지중
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900">
                                            <button onclick="openStatusChangeModal(2)" class="text-blue-600 hover:text-blue-800 text-xs">
                                                상태변경
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900">
                                            <button onclick="openTransferModal(2)" class="text-purple-600 hover:text-purple-800 text-xs">
                                                <i class="fas fa-exchange-alt mr-1"></i>이동
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900">
                                            <button onclick="editAnimal(2)" class="text-green-600 hover:text-green-800 mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button onclick="deleteAnimal(2)" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="bg-blue-50">
                                        <td class="px-4 py-3 text-sm text-gray-900 font-medium">신규</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">-</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">-</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">-</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">-</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">-</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">-</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">-</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">-</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- 기존 케이지 관리 기록 -->
                    <div class="mb-8">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">기존 케이지 관리 기록</h4>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="mb-4">
                                <div class="text-sm text-gray-600 mb-2">
                                    <strong>동물명:</strong> C57BL/6NTac | 
                                    <strong>동물수:</strong> 9 | 
                                    <strong>건물:</strong> L1 | 
                                    <strong>방:</strong> 203 | 
                                    <strong>랙:</strong> 개나리-2 | 
                                    <strong>케이지위치:</strong> 1x3 | 
                                    <strong>연관 동물실험승인번호:</strong> Xx009999
                                </div>
                            </div>
                            <div class="bg-white p-4 rounded border">
                                <h5 class="font-medium text-gray-800 mb-2">관리기록</h5>
                                <div class="text-sm text-gray-700 space-y-1">
                                    <div>25.3.4: 2마리 실험 xxx를 위해 반출, by 개나리</div>
                                    <div>25.2.2: 2마리 폐사, by 개나리</div>
                                    <div>25.1.2: 임사, 9마리, by 개나리</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 신규 케이지 관리 기록 입력 -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">신규 케이지 관리 기록 입력</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">년.월.일: 사건 기록</label>
                                <textarea id="management-record-textarea" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                          rows="3" placeholder="예: 25.3.6: 부검 5마리"></textarea>
                            </div>
                            <div class="flex justify-end">
                                <button onclick="saveManagementRecord()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                    저장
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 동적 콘텐츠 섹션 (상태변경, 이동, 동물 추가/편집 등) -->
                    <div id="dynamic-content-section" class="mt-8 hidden">
                        <div class="border-t border-gray-200 pt-6">
                            <div class="flex justify-between items-center mb-4">
                                <h4 id="dynamic-content-title" class="text-lg font-semibold text-gray-800">동적 콘텐츠</h4>
                                <button onclick="closeDynamicContent()" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                            </div>
                            <div id="dynamic-content-body">
                                <!-- 여기에 동적으로 콘텐츠가 로드됩니다 -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                    <button onclick="closeManagementModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        닫기
                    </button>
                </div>
            </div>
        </div>
    </div>


    <script>
        function toggleView() {
            const tableView = document.getElementById('table-view');
            const imageView = document.getElementById('image-view');
            const toggleBtn = document.querySelector('button[onclick="toggleView()"]');
            
            if (tableView.classList.contains('hidden')) {
                // 테이블 뷰로 전환
                tableView.classList.remove('hidden');
                imageView.classList.add('hidden');
                toggleBtn.innerHTML = '<i class="fas fa-image mr-2"></i>이미지로 보기';
            } else {
                // 이미지 뷰로 전환
                tableView.classList.add('hidden');
                imageView.classList.remove('hidden');
                toggleBtn.innerHTML = '<i class="fas fa-list mr-2"></i>리스트로 보기';
            }
        }

        function openManagementRecord(approvalNumber) {
            document.getElementById('modal-approval-number').textContent = '승인번호: ' + approvalNumber;
            
            // 케이지 정보 업데이트 (실제 구현에서는 서버에서 데이터를 가져옴)
            updateCageInfo(approvalNumber, 'L1', '203', '개나리-2');
            
            document.getElementById('management-modal').classList.remove('hidden');
        }

        function closeManagementModal() {
            document.getElementById('management-modal').classList.add('hidden');
        }

        function saveManagementRecord() {
            const textarea = document.getElementById('management-record-textarea');
            const record = textarea.value.trim();
            
            if (!record) {
                alert('관리기록을 입력해주세요.');
                return;
            }
            
            // 실제 구현에서는 서버로 데이터를 전송
            console.log('저장할 관리기록:', record);
            alert('관리기록이 저장되었습니다.');
            
            // 텍스트 영역 초기화
            textarea.value = '';
        }

        // 모달 외부 클릭 시 닫기
        document.getElementById('management-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeManagementModal();
            }
        });

        // 동적 콘텐츠 섹션 관련 함수들
        function showDynamicContent(title, content) {
            document.getElementById('dynamic-content-title').textContent = title;
            document.getElementById('dynamic-content-body').innerHTML = content;
            document.getElementById('dynamic-content-section').classList.remove('hidden');
        }

        function closeDynamicContent() {
            document.getElementById('dynamic-content-section').classList.add('hidden');
        }

        // 동물 상태 변경 관련 함수들
        function openStatusChangeModal(animalId) {
            const content = `
                <form id="status-change-form" onsubmit="handleStatusChange(event)">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">변경할 상태</label>
                                <select id="new-status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="toggleStatusOptions()">
                                    <option value="">상태를 선택하세요</option>
                                    <option value="maintenance">유지중</option>
                                    <option value="production">생산</option>
                                    <option value="distribution">분양</option>
                                    <option value="self-use">자체사용</option>
                                    <option value="disposal">폐기</option>
                                    <option value="transfer">이동</option>
                                    <option value="cage-change">케이지 변경</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">수량</label>
                                <input type="number" id="status-quantity" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">변경 사유</label>
                            <textarea id="status-reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="상태 변경 사유를 입력하세요"></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeDynamicContent()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                취소
                            </button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md">
                                상태 변경
                            </button>
                        </div>
                    </form>
            `;
            showDynamicContent('동물 상태 변경 (ID: ' + animalId + ')', content);
        }

        // 동물 추가/편집 관련 함수들
        function addNewAnimal() {
            const content = `
                <form id="animal-edit-form" onsubmit="handleAnimalEdit(event)">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">동물 종류 *</label>
                                <input type="text" id="animal-species" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="예: C57BL/6NTac">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">총 수량 *</label>
                                <input type="number" id="animal-total" required min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">암컷 수량</label>
                                <input type="number" id="animal-female" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">수컷 수량</label>
                                <input type="number" id="animal-male" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">생년월일 (DOB)</label>
                                <input type="date" id="animal-dob" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">유전형</label>
                                <select id="animal-genotype" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">선택하세요</option>
                                    <option value="wild">와일드</option>
                                    <option value="hetero">헤테로</option>
                                    <option value="homo">호모</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">도입일</label>
                                <input type="date" id="animal-introduction-date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">공급업체</label>
                                <input type="text" id="animal-supplier" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="공급업체명">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">비고</label>
                                <input type="text" id="animal-notes" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="기타 사항">
                            </div>
                        </div>
                        <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeDynamicContent()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                취소
                            </button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-md">
                                저장
                            </button>
                        </div>
                    </form>
            `;
            showDynamicContent('동물 추가', content);
        }

        function editAnimal(animalId) {
            const content = `
                <form id="animal-edit-form" onsubmit="handleAnimalEdit(event)">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">동물 종류 *</label>
                            <input type="text" id="animal-species" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="예: C57BL/6NTac" value="C57BL/6NTac">
                </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">총 수량 *</label>
                            <input type="number" id="animal-total" required min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="9">
            </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">암컷 수량</label>
                            <input type="number" id="animal-female" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="5">
        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">수컷 수량</label>
                            <input type="number" id="animal-male" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="4">
    </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">생년월일 (DOB)</label>
                            <input type="date" id="animal-dob" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="2025-01-15">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">유전형</label>
                            <select id="animal-genotype" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">선택하세요</option>
                                <option value="wild">와일드</option>
                                <option value="hetero" selected>헤테로</option>
                                <option value="homo">호모</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">도입일</label>
                            <input type="date" id="animal-introduction-date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" value="2025-01-02">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">공급업체</label>
                            <input type="text" id="animal-supplier" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="공급업체명" value="ABC Company">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">비고</label>
                            <input type="text" id="animal-notes" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="기타 사항">
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeDynamicContent()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                            취소
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-md">
                            저장
                        </button>
                    </div>
                </form>
            `;
            showDynamicContent('동물 편집 (ID: ' + animalId + ')', content);
        }

        function deleteAnimal(animalId) {
            if (confirm('정말로 이 동물을 삭제하시겠습니까?')) {
                // 실제 구현에서는 서버로 삭제 요청을 보냄
                console.log('동물 삭제:', animalId);
                alert('동물이 삭제되었습니다.');
                // 테이블에서 해당 행 제거
                location.reload(); // 임시로 페이지 새로고침
            }
        }

        // 폼 제출 핸들러 함수들
        function handleStatusChange(event) {
            event.preventDefault();
            
            const newStatus = document.getElementById('new-status').value;
            const quantity = document.getElementById('status-quantity').value;
            const reason = document.getElementById('status-reason').value;
            
            if (!newStatus || !quantity) {
                alert('상태와 수량을 모두 입력해주세요.');
                return;
            }
            
            // 실제 구현에서는 서버로 데이터를 전송
                console.log('상태 변경:', { newStatus, quantity, reason });
                alert('동물 상태가 변경되었습니다.');
            
            closeDynamicContent();
        }

        function handleAnimalEdit(event) {
            event.preventDefault();
            
            const species = document.getElementById('animal-species').value;
            const total = document.getElementById('animal-total').value;
            
            if (!species || !total) {
                alert('동물 종류와 총 수량을 입력해주세요.');
                return;
            }
            
            // 실제 구현에서는 서버로 데이터를 전송
            console.log('동물 정보 저장:', {
                species, total,
                female: document.getElementById('animal-female').value,
                male: document.getElementById('animal-male').value,
                dob: document.getElementById('animal-dob').value,
                genotype: document.getElementById('animal-genotype').value,
                introductionDate: document.getElementById('animal-introduction-date').value,
                supplier: document.getElementById('animal-supplier').value,
                notes: document.getElementById('animal-notes').value
            });
            alert('동물 정보가 저장되었습니다.');
            closeDynamicContent();
        }


        // 케이지 정보 업데이트 함수
        function updateCageInfo(approvalNumber, building, room, rack) {
            document.getElementById('cage-approval-number').textContent = approvalNumber;
            document.getElementById('cage-building').textContent = building;
            document.getElementById('cage-room').textContent = room;
            document.getElementById('cage-rack').textContent = rack;
        }

        // 상태 옵션 토글 함수
        function toggleStatusOptions() {
            const statusSelect = document.getElementById('new-status');
            const transferOptions = document.getElementById('transfer-options');
            const cageChangeOptions = document.getElementById('cage-change-options');
            
            // 모든 옵션 섹션 숨기기
            transferOptions.classList.add('hidden');
            cageChangeOptions.classList.add('hidden');
            
            // 선택된 상태에 따라 해당 섹션 표시
            if (statusSelect.value === 'transfer') {
                transferOptions.classList.remove('hidden');
            } else if (statusSelect.value === 'cage-change') {
                cageChangeOptions.classList.remove('hidden');
            }
        }

        // 동물 이동 관련 함수들
        function openTransferModal(animalId) {
            const content = `
                <form id="transfer-form" onsubmit="handleTransfer(event)">
                    <div class="mb-6">
                        <h4 class="text-sm font-medium text-gray-900 mb-3">현재 위치</h4>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="font-medium text-gray-700">건물:</span>
                                    <span class="ml-2 text-gray-900">L1</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">방:</span>
                                    <span class="ml-2 text-gray-900">203</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">랙:</span>
                                    <span class="ml-2 text-gray-900">개나리-2</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-700">케이지 위치:</span>
                                    <span class="ml-2 text-gray-900">1×3</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-sm font-medium text-gray-900 mb-3">이동할 위치</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">건물 *</label>
                                <select id="transfer-building" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <option value="">건물을 선택하세요</option>
                                    <option value="L1">L1</option>
                                    <option value="L2">L2</option>
                                    <option value="L3">L3</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">방 *</label>
                                <select id="transfer-room" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <option value="">방을 선택하세요</option>
                                    <option value="201">201</option>
                                    <option value="202">202</option>
                                    <option value="203">203</option>
                                    <option value="204">204</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">랙 *</label>
                                <select id="transfer-rack" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <option value="">랙을 선택하세요</option>
                                    <option value="개나리-1">개나리-1</option>
                                    <option value="개나리-2">개나리-2</option>
                                    <option value="개나리-3">개나리-3</option>
                                    <option value="진달래-1">진달래-1</option>
                                    <option value="진달래-2">진달래-2</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">케이지 위치 *</label>
                            <div class="flex space-x-2 items-center">
                                <input type="number" id="transfer-cage-row" min="1" max="10" placeholder="행" class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <span class="text-gray-500">×</span>
                                <input type="number" id="transfer-cage-col" min="1" max="10" placeholder="열" class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">이동할 수량 *</label>
                                <input type="number" id="transfer-quantity" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="이동할 동물 수량">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">이동일</label>
                                <input type="date" id="transfer-date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">이동 사유 *</label>
                        <textarea id="transfer-reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="이동 사유를 입력하세요"></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeDynamicContent()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                            취소
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-md">
                            <i class="fas fa-exchange-alt mr-1"></i>이동 실행
                        </button>
                    </div>
                </form>
            `;
            showDynamicContent('동물 이동 (ID: ' + animalId + ')', content);
            
            // 현재 날짜를 기본값으로 설정
            setTimeout(() => {
            const today = new Date().toISOString().split('T')[0];
                const dateInput = document.getElementById('transfer-date');
                if (dateInput) {
                    dateInput.value = today;
                }
            }, 100);
        }

        function handleTransfer(event) {
            event.preventDefault();
            
            const building = document.getElementById('transfer-building').value;
            const room = document.getElementById('transfer-room').value;
            const rack = document.getElementById('transfer-rack').value;
            const cageRow = document.getElementById('transfer-cage-row').value;
            const cageCol = document.getElementById('transfer-cage-col').value;
            const quantity = document.getElementById('transfer-quantity').value;
            const transferDate = document.getElementById('transfer-date').value;
            const reason = document.getElementById('transfer-reason').value;
            
            // 유효성 검사
            if (!building || !room || !rack || !cageRow || !cageCol || !quantity || !reason) {
                alert('모든 필수 항목을 입력해주세요.');
                return;
            }
            
            // 수량 유효성 검사
            if (parseInt(quantity) < 1) {
                alert('이동할 수량은 1 이상이어야 합니다.');
                return;
            }
            
            // 이동 정보 로깅
            console.log('동물 이동 처리:', {
                from: {
                    building: 'L1',
                    room: '203',
                    rack: '개나리-2',
                    position: '1×3'
                },
                to: {
                    building,
                    room,
                    rack,
                    position: `${cageRow}×${cageCol}`
                },
                quantity: parseInt(quantity),
                transferDate,
                reason
            });
            
            // 성공 메시지
            alert(`동물이 성공적으로 이동되었습니다!\n\n이동 정보:\n- 목적지: ${building} ${room}호 ${rack} 랙 ${cageRow}×${cageCol}\n- 수량: ${quantity}마리\n- 이동일: ${transferDate}\n- 사유: ${reason}`);
            
            closeDynamicContent();
        }

        // 개인정보 수정 모달 이벤트
        document.getElementById('update-profile-btn').addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Update Profile 버튼 클릭됨');
            document.getElementById('profile-edit-modal').classList.remove('hidden');
        });

        document.getElementById('cancel-profile-btn').addEventListener('click', function() {
            document.getElementById('profile-edit-modal').classList.add('hidden');
        });

        document.getElementById('profile-edit-form').addEventListener('submit', function(e) {
            e.preventDefault();
            updateProfile();
        });


        // 개인정보 수정 함수
        async function updateProfile() {
            const formData = new FormData(document.getElementById('profile-edit-form'));
            const newPassword = formData.get('new_password');
            const confirmPassword = formData.get('confirm_password');
            
            // 비밀번호 확인
            if (newPassword && newPassword !== confirmPassword) {
                alert('새 비밀번호와 확인 비밀번호가 일치하지 않습니다.');
                return;
            }
            
            // 비밀번호 길이 확인
            if (newPassword && newPassword.length < 6) {
                alert('새 비밀번호는 6자 이상이어야 합니다.');
                return;
            }
            
            try {
                const response = await fetch('/profile/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        name: formData.get('name'),
                        email: formData.get('email'),
                        phone: formData.get('phone'),
                        current_password: formData.get('current_password'),
                        new_password: newPassword,
                        confirm_password: confirmPassword
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('개인정보가 성공적으로 수정되었습니다.');
                    document.getElementById('profile-edit-modal').classList.add('hidden');
                    
                    // 헤더의 사용자 이름 업데이트
                    document.querySelector('.text-sm.text-gray-700').textContent = result.user.name;
                } else {
                    alert(result.error || '개인정보 수정에 실패했습니다.');
                }
            } catch (error) {
                console.error('개인정보 수정 오류:', error);
                alert('개인정보 수정 중 오류가 발생했습니다.');
            }
        }

    </script>
</body>
</html>
