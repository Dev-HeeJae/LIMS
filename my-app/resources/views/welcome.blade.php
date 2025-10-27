<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LIMS 역할별 대시보드 - Tailwind CSS</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Noto Sans KR', sans-serif; }
        .sidebar { 
            flex-shrink: 0; 
            width: 256px; 
            min-width: 256px;
            display: flex !important;
            visibility: visible !important;
        }
        .sidebar-link {
            display: block; padding: 0.75rem 1.25rem; border-radius: 0.375rem;
            transition: background-color 0.2s; cursor: pointer; color: white; text-decoration: none;
        }
        .sidebar-link:hover { background-color: rgba(255, 255, 255, 0.1); color: white; }
        .sidebar-link.active { background-color: rgba(255, 255, 255, 0.2); color: white; font-weight: 500; }
        .page-section { display: none; }
        .page-section.active { display: block; }
        #admin-main { display: block !important; }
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
        
        /* 페이지 섹션 숨김/보임 스타일 */
        .page-section {
            display: none;
        }
        
        .page-section.active {
            display: block;
        }
        .room-overlay {
            position: absolute; 
            cursor: pointer; 
            transition: all 0.3s ease;
            border: 2px solid;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .room-overlay.full { 
            border-color: #3b82f6; 
            background-color: rgba(59, 130, 246, 0.15);
        }
        .room-overlay.full:hover { 
            background-color: rgba(59, 130, 246, 0.3);
            transform: scale(1.02);
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
        }
        .room-overlay.full.has-animals { 
            border-color: #10b981; 
            background-color: rgba(16, 185, 129, 0.15);
        }
        .room-overlay.full.has-animals:hover { 
            background-color: rgba(16, 185, 129, 0.3);
            transform: scale(1.02);
            box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
        }
        .room-overlay.selected { 
            background-color: rgba(245, 158, 11, 0.4); 
            border-color: #f59e0b;
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        }
        .room-overlay.disabled {
            background-color: rgba(107, 114, 128, 0.2);
            border: 3px solid rgba(107, 114, 128, 0.4);
            cursor: not-allowed;
            opacity: 0.6;
        }
        .room-label {
            position: absolute; 
            top: 50%; 
            left: 50%; 
            transform: translate(-50%, -50%);
            font-size: 10px; 
            font-weight: bold; 
            color: #1f2937; 
            background: rgba(255,255,255,0.9);
            padding: 3px 6px; 
            border-radius: 3px; 
            white-space: nowrap;
            box-shadow: 0 1px 2px rgba(0,0,0,0.15);
            border: 1px solid rgba(0,0,0,0.1);
        }

        /* 오버레이 보정 패널 */
        .overlay-calib { position: relative; max-width: 1000px; margin: 6px auto 0; }
        .overlay-calib-inner { display: none; gap: 6px; align-items: center; font-size: 12px; background: #fff; border: 1px solid #e5e7eb; border-radius: 6px; padding: 6px; }
        .overlay-calib-toggle { display: inline-block; font-size: 12px; color: #374151; background: #f3f4f6; border: 1px solid #e5e7eb; border-radius: 4px; padding: 4px 8px; cursor: pointer; }
        .overlay-input { width: 64px; border: 1px solid #d1d5db; border-radius: 4px; padding: 2px 6px; }

        /* (그리드 레이아웃 스타일 제거됨) */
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
                    <!-- 기본 메뉴 (JavaScript로 대체됨) -->
                    <a class="sidebar-link active" data-page="admin-main">메인 페이지</a>
                    <a class="sidebar-link" data-page="user-management">사용자 관리</a>
                    <a class="sidebar-link" data-page="building-management">건물 관리</a>
                    <a class="sidebar-link" data-page="room-management">룸 관리</a>
                </nav>
                <div id="user-profile" class="p-3 border-t border-gray-600">
                    <p class="font-semibold text-lg"><?= htmlspecialchars($controller->getCurrentUser()->name ?? '관리자') ?></p>
                    <p class="text-sm text-gray-300"><?= $controller->getCurrentUser() ? $controller->getCurrentUser()->getRoleDisplayName() : '관리자' ?></p>
                </div>
            </aside>

            <!-- 메인 콘텐츠 -->
            <main class="flex-grow overflow-auto">
                <div class="p-4">
        <?php 
        $user = $controller->getCurrentUser();
        $role = $user->role;
        ?>

        <?php if ($role === 'admin'): ?>
                        <!-- 관리자 메인 페이지 -->
                        <div id="admin-main" class="page-section">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-2xl font-bold text-gray-900">시설 현황 (이미지로 보기)</h3>
                                <div class="flex gap-2">
                                    <button id="toggle-image-btn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm">
                                        <i class="fas fa-image mr-2"></i>이미지 토글
                                    </button>
                                    <button id="toggle-overlay-btn" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm">
                                        <i class="fas fa-layer-group mr-2"></i>오버레이 토글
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
                            
                            <div id="floor-plan-container"></div>
                            <div class="overlay-calib">
                                <button id="btn-toggle-calib" class="overlay-calib-toggle">오버레이 보정 열기</button>
                                <div id="calib-panel" class="overlay-calib-inner">
                                    <span>오프셋 X%</span><input id="calib-offset-x" type="number" step="0.1" class="overlay-input">
                                    <span>오프셋 Y%</span><input id="calib-offset-y" type="number" step="0.1" class="overlay-input">
                                    <span>스케일 X%</span><input id="calib-scale-x" type="number" step="0.1" class="overlay-input">
                                    <span>스케일 Y%</span><input id="calib-scale-y" type="number" step="0.1" class="overlay-input">
                                    <button id="calib-apply" class="overlay-calib-toggle">적용</button>
                                    <button id="calib-reset" class="overlay-calib-toggle">초기화</button>
                                </div>
                            </div>
                            <!-- 좌표 보정 도구 (오버레이 모드에서만 표시) -->
                            <div id="coord-tools" class="mt-3" style="display:none;">
                                <div class="bg-white border rounded p-3 flex flex-wrap gap-3 items-end">
                                    <label class="flex items-center gap-2 text-sm">
                                        <input id="debug-toggle" type="checkbox" class="h-4 w-4">
                                        <span>좌표 보정 모드</span>
                                    </label>
                                    <div id="selected-room-id" class="text-sm text-gray-500">선택된 룸: 없음</div>
                                    <div class="flex gap-2 text-sm">
                                        <label class="flex flex-col">
                                            <span class="text-gray-500">top(%)</span>
                                            <input id="inp-top" type="number" step="0.1" class="border rounded px-2 py-1 w-28" />
                                        </label>
                                        <label class="flex flex-col">
                                            <span class="text-gray-500">left(%)</span>
                                            <input id="inp-left" type="number" step="0.1" class="border rounded px-2 py-1 w-28" />
                                        </label>
                                        <label class="flex flex-col">
                                            <span class="text-gray-500">width(%)</span>
                                            <input id="inp-width" type="number" step="0.1" class="border rounded px-2 py-1 w-28" />
                                        </label>
                                        <label class="flex flex-col">
                                            <span class="text-gray-500">height(%)</span>
                                            <input id="inp-height" type="number" step="0.1" class="border rounded px-2 py-1 w-28" />
                                        </label>
                                    </div>
                                    <button id="btn-copy-json" class="ml-auto bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-md text-sm">좌표 JSON 복사</button>
                                </div>
                            </div>
                            <div id="room-info-panel" class="mt-4"></div>
                        </div>
                        
                        <!-- 룸 상세 페이지 -->
                        <div id="room-detail" class="page-section">
                            <button class="back-to-main-btn bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-md text-sm font-medium mb-4">&larr; 메인으로 돌아가기</button>
                            <h3 id="room-detail-title" class="text-2xl font-bold mb-4 text-gray-900">룸 상세 정보</h3>
                            <div id="rack-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <!-- 랙 정보는 JavaScript로 동적 생성됩니다 -->
                            </div>
                        </div>

                        <!-- 사용자 관리 페이지 -->
                        <div id="user-management" class="page-section">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-2xl font-bold text-gray-900">
                                    <i class="fas fa-users text-blue-500 mr-2"></i>사용자 관리
                                </h3>
                                <button id="add-user-btn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">
                                    <i class="fas fa-plus mr-2"></i>사용자 추가
                                </button>
                            </div>

                            <!-- 검색 및 필터 -->
                            <div class="bg-white shadow rounded-lg mb-6">
                                <div class="px-6 py-4">
                                    <div class="flex flex-wrap gap-4 items-end">
                                        <div class="flex-1 min-w-64">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">검색</label>
                                            <input type="text" id="user-search" placeholder="이름, 이메일로 검색..." 
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        <div class="min-w-48">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">역할 필터</label>
                                            <select id="role-filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <option value="">모든 역할</option>
                                                <option value="admin">관리자</option>
                                                <option value="researcher">연구원</option>
                                                <option value="technician">기술자</option>
                                                <option value="student">학생</option>
                                            </select>
                                        </div>
                                        <div class="min-w-48">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">상태 필터</label>
                                            <select id="status-filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <option value="">모든 상태</option>
                                                <option value="active">활성</option>
                                                <option value="inactive">비활성</option>
                                                <option value="pending">대기중</option>
                                            </select>
                                        </div>
                                        <button id="search-btn" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm">
                                            <i class="fas fa-search mr-2"></i>검색
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- 사용자 목록 -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                                    <h4 class="text-lg font-medium text-gray-900">사용자 목록</h4>
                    </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    <input type="checkbox" id="select-all" class="h-4 w-4 text-blue-600 rounded">
                                                </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">이름</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">역할</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">이메일</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">전화번호</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">마지막 로그인</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">작업</th>
                                    </tr>
                                </thead>
                                        <tbody id="user-table-body" class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($controller->getUsers() as $user): ?>
                                                <tr class="user-row" data-role="<?= $user->role ?>" data-status="active">
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <input type="checkbox" class="user-checkbox h-4 w-4 text-blue-600 rounded" value="<?= $user->id ?>">
                                                    </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        <div class="flex items-center">
                                                            <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center text-sm font-medium text-gray-600">
                                                                <?= strtoupper(substr($user->name, 0, 1)) ?>
                                                            </div>
                                                            <div class="ml-3">
                                                                <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($user->name) ?></div>
                                                            </div>
                                                        </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                            <?= $user->role === 'admin' ? 'bg-red-100 text-red-800' : 
                                                                ($user->role === 'researcher' ? 'bg-blue-100 text-blue-800' : 
                                                                ($user->role === 'technician' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800')) ?>">
                                                <?= $user->getRoleDisplayName() ?>
                                                        </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        <?= $user->email ?? 'user@example.com' ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        <?= $user->phone ?? '010-0000-0000' ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    활성
                                                </span>
                                            </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        <?= date('Y-m-d H:i') ?>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                        <div class="flex space-x-2">
                                                            <button class="edit-user-btn text-blue-600 hover:text-blue-900" data-user-id="<?= $user->id ?>">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button class="delete-user-btn text-red-600 hover:text-red-900" data-user-id="<?= $user->id ?>">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                            <button class="reset-password-btn text-yellow-600 hover:text-yellow-900" data-user-id="<?= $user->id ?>">
                                                                <i class="fas fa-key"></i>
                                                            </button>
                                                        </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                                
                                <!-- 일괄 작업 버튼 -->
                                <div id="bulk-actions" class="px-6 py-4 bg-gray-50 border-t border-gray-200 hidden">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-700">
                                            <span id="selected-count">0</span>개 항목 선택됨
                                        </span>
                                        <div class="flex space-x-2">
                                            <button id="bulk-deactivate" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                                비활성화
                                            </button>
                                            <button id="bulk-delete" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                                삭제
                                            </button>
                                        </div>
                                    </div>
                        </div>
                    </div>
                </div>

                        <!-- 사용자 추가/수정 모달 -->
                        <div id="user-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                                <div class="mt-3">
                                    <div class="flex items-center justify-between mb-4">
                                        <h3 class="text-lg font-medium text-gray-900" id="modal-title">사용자 추가</h3>
                                        <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    
                                    <form id="user-form">
                                        <input type="hidden" id="user-id" name="id">
                                        
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">이름 *</label>
                                            <input type="text" id="user-name" name="name" required
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">이메일 *</label>
                                            <input type="email" id="user-email" name="email" required
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">전화번호</label>
                                            <input type="tel" id="user-phone" name="phone"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">역할 *</label>
                                            <select id="user-role" name="role" required
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <option value="">역할을 선택하세요</option>
                                                <option value="admin">관리자</option>
                                                <option value="researcher">연구원</option>
                                                <option value="technician">기술자</option>
                                                <option value="student">학생</option>
                                            </select>
                                        </div>
                                        
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">상태</label>
                                            <select id="user-status" name="status"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <option value="active">활성</option>
                                                <option value="inactive">비활성</option>
                                                <option value="pending">대기중</option>
                                            </select>
                                        </div>
                                        
                                        <div id="password-section" class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">비밀번호 *</label>
                                            <input type="password" id="user-password" name="password"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <p class="text-xs text-gray-500 mt-1">최소 8자 이상, 영문, 숫자, 특수문자 포함</p>
                                        </div>
                                        
                                        <div class="flex justify-end space-x-3">
                                            <button type="button" id="cancel-user" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md text-sm">
                                                취소
                                            </button>
                                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm">
                                                저장
                                            </button>
                                        </div>
                                    </form>
                        </div>
                    </div>
                </div>

                        <div id="building-management" class="page-section">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">건물 관리</h3>
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                                    <h4 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-building text-green-500 mr-2"></i>
                            건물 및 룸 관리
                                    </h4>
                    </div>
                    <div class="px-6 py-4">
                        <div class="space-y-4">
                            <?php foreach ($controller->getBuildings() as $building): ?>
                                <div class="border rounded-lg p-4">
                                                <h5 class="font-medium text-gray-900 mb-2">
                                        <?= htmlspecialchars($building->name) ?>
                                                </h5>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div class="text-sm text-gray-600">
                                            <span class="font-medium">룸 수:</span> <?= count($building->rooms) ?>개
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            <span class="font-medium">전체 케이지:</span> <?= $building->getTotalCages() ?>개
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            <span class="font-medium">사용중:</span> <?= $building->getUsedCages() ?>개
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

                        <div id="room-management" class="page-section">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">룸 관리</h3>
                            <div class="bg-white shadow rounded-lg">
                                <div class="px-6 py-4">
                                    <p class="text-gray-600">룸 관리 기능이 여기에 표시됩니다.</p>
                    </div>
                </div>
            </div>

        <?php elseif ($role === 'cage_manager'): ?>
            <!-- 케이지 관리자 대시보드 -->
                        <div id="cage-manager-main" class="page-section">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">케이지 배정 관리</h3>
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                                    <h4 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-home text-purple-500 mr-2"></i>
                                        케이지 현황
                                    </h4>
                    </div>
                    <div class="px-6 py-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <?php foreach ($controller->getBuildings() as $building): ?>
                                <?php foreach ($building->rooms as $room): ?>
                                    <div class="border rounded-lg p-4">
                                                    <h5 class="font-medium text-gray-900 mb-2">
                                            <?= htmlspecialchars($building->name) ?> - <?= htmlspecialchars($room->name) ?>
                                                    </h5>
                                        <div class="space-y-2 text-sm text-gray-600">
                                            <div>전체: <?= $room->getTotalCages() ?>개</div>
                                            <div>사용중: <?= $room->getUsedCages() ?>개</div>
                                            <div>사용가능: <?= $room->getAvailableCages() ?>개</div>
                                        </div>
                                        <div class="mt-3">
                                            <a href="?action=room&building_id=<?= $building->id ?>&room_id=<?= $room->id ?>" 
                                               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                상세보기 →
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($role === 'ethics_manager'): ?>
            <!-- 윤리 관리자 대시보드 -->
                        <div id="ethics-manager-main" class="page-section">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">IACUC 프로젝트 관리</h3>
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                                    <h4 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-clipboard-check text-red-500 mr-2"></i>
                                        프로젝트 목록
                                    </h4>
                    </div>
                    <div class="px-6 py-4">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">승인번호</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">제목</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">상태</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">기간</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">동물수</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($controller->getProjects() as $project): ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                <?= htmlspecialchars($project->approvalNumber) ?>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500">
                                                <?= htmlspecialchars($project->title) ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    <?= $project->isActive() ? 'bg-green-100 text-green-800' : 
                                                        ($project->isCompleted() ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') ?>">
                                                    <?= $project->getStatusDisplayName() ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= $project->startDate ?> ~ <?= $project->endDate ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?= $project->expectedAnimalCount ?>마리
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- 일반 사용자 대시보드 -->
                        <div id="general-user-main" class="page-section">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">내 대시보드</h3>
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                                    <h4 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-home text-blue-500 mr-2"></i>
                            내가 사용중인 케이지
                                    </h4>
                    </div>
                    <div class="px-6 py-4">
                        <div class="text-center py-8">
                            <i class="fas fa-home text-gray-400 text-4xl mb-4"></i>
                                        <h5 class="text-lg font-medium text-gray-900 mb-2">사용중인 케이지가 없습니다</h5>
                            <p class="text-gray-500">케이지 관리자에게 케이지 배정을 요청하세요.</p>
                        </div>
                    </div>
                </div>
                    </div>
                    <?php endif; ?>
                                    </div>
            </main>
                                    </div>
                                </div>

    <!-- JavaScript -->
    <script>
        console.log('JavaScript is loading...');
        const USE_OVERLAY = true; // 이미지와 동일하게 보이도록 오버레이 모드 활성화
        
        // 즉시 실행되는 테스트
        console.log('Sidebar element:', document.getElementById('sidebar-nav'));
        console.log('Pages elements:', document.querySelectorAll('.page-section'));
        
        const pages = document.querySelectorAll('.page-section');
        const sidebarNav = document.getElementById('sidebar-nav');
        const userProfile = document.getElementById('user-profile');
        const floorPlanContainer = document.getElementById('floor-plan-container');
        const roomInfoPanel = document.getElementById('room-info-panel');
        // 보정 패널 요소
        const calibToggleBtn = document.getElementById('btn-toggle-calib');
        const calibPanel = document.getElementById('calib-panel');
        const calibOffsetX = document.getElementById('calib-offset-x');
        const calibOffsetY = document.getElementById('calib-offset-y');
        const calibScaleX = document.getElementById('calib-scale-x');
        const calibScaleY = document.getElementById('calib-scale-y');
        const calibApply = document.getElementById('calib-apply');
        const calibReset = document.getElementById('calib-reset');
        
        console.log('Elements found:', {
            pages: pages.length,
            sidebarNav: !!sidebarNav,
            userProfile: !!userProfile,
            floorPlanContainer: !!floorPlanContainer,
            roomInfoPanel: !!roomInfoPanel
        });
        
        // --- START: 데이터베이스 모의 데이터 및 로직 (PHP 대체) ---

        // 1. 모의 데이터 정의
        const users = {
            'admin': { id: 1, name: '관리자', role: 'admin' },
            'cageManager': { id: 2, name: '김케이지', role: 'cage_manager', assignedProjects: ['Xx000000'] },
            'generalUser': { id: 3, name: '이나리', role: 'general_user', assignedProjects: ['Xx000002'] },
            'ethicsManager': { id: 4, name: '윤리관리자', role: 'ethics_manager' }
        };

        const buildingsData = [
            {
                'id': '1', 'name': '본관',
                'rooms': [
                    // 상단 행 (1층)
                    {'id': '161', 'name': '161호 동물실험실', 'racks': [{'id': 'R1', 'cages': [{'animals': [{'totalCount': 5}]}]}]},
                    {'id': '162', 'name': '162호 동물실험실', 'racks': [{'id': 'R2', 'cages': [{'animals': [{'totalCount': 8}]}]}]},
                    {'id': '163', 'name': '163호 동물실험실', 'racks': [{'id': 'R3', 'cages': [{'animals': [{'totalCount': 12}]}]}]},
                    {'id': '201', 'name': '201호 동물실험실', 'racks': [{'id': 'R4', 'cages': [{'animals': [{'totalCount': 7}]}]}]},
                    
                    // 중간 행 (2층)
                    {'id': '202', 'name': '202호 동물실험실', 'racks': [{'id': 'R5', 'cages': [{'animals': [{'totalCount': 9}]}]}]},
                    {'id': '203', 'name': '203호 동물실험실', 'racks': [{'id': 'R6', 'cages': [{'animals': []}]}]},
                    {'id': '204', 'name': '204호 동물실험실', 'racks': [{'id': 'R7', 'cages': [{'animals': [{'totalCount': 6}]}]}]},
                    {'id': '205', 'name': '205호 동물실험실', 'racks': [{'id': 'R8', 'cages': [{'animals': [{'totalCount': 4}]}]}]},
                    
                    // 하단 행 (3층)
                    {'id': '207', 'name': '207호 제작실', 'racks': [{'id': 'R9', 'cages': [{'animals': [{'totalCount': 2}]}]}]},
                    {'id': '208', 'name': '208호 격리실', 'racks': [{'id': 'R10', 'cages': [{'animals': []}]}]},
                    {'id': '209', 'name': '209호 수술실', 'racks': [{'id': 'R11', 'cages': [{'animals': [{'totalCount': 1}]}]}]},
                    {'id': '210', 'name': '210호 관찰실', 'racks': [{'id': 'R12', 'cages': [{'animals': [{'totalCount': 3}]}]}]},
                ]
            }
        ];

        // 2. 현재 로그인한 사용자 설정 (PHP에서 전달받은 데이터 사용)
        const currentUser = {
            id: <?= $controller->getCurrentUser()->id ?? 1 ?>,
            name: '<?= $controller->getCurrentUser()->name ?? "관리자" ?>',
            role: '<?= $controller->getCurrentUser()->role ?? "admin" ?>'
        };
        
        // 디버깅을 위한 콘솔 로그
        console.log('Current User:', currentUser);

        // 3. 룸 상태를 확인하는 JS 함수
        function getRoomStatus(roomId, currentUser, buildings) {
            let hasAnimals = false;
            let accessLevel = 'none';

            const room = buildings.flatMap(b => b.rooms).find(r => r.id === roomId);
            if (room) {
                hasAnimals = room.racks.some(rack => 
                    rack.cages.some(cage => cage.animals && cage.animals.length > 0 && cage.animals.some(a => a.totalCount > 0))
                );
            }

            if (['admin', 'ethics_manager'].includes(currentUser.role)) {
                accessLevel = 'full';
            } else {
                // 일반 사용자의 접근 권한 로직 (필요시 추가)
                accessLevel = 'full'; // 예시로 모든 룸에 접근 가능하다고 가정
            }
            
            return { hasAnimals, accessLevel };
        }

        // 4. 평면도에 표시될 클릭 가능 영역 데이터 생성
        // 실제 평면도 이미지의 레이아웃에 맞춘 좌표 (퍼센트 기반)
        const roomAreas = [
            // 상단 녹색 큰 사육실 라인 (좌→우) - 이미지에 맞게 조정
            { id: '161', name: '161', top: '7.0%', left: '36.0%', width: '5.5%', height: '12.0%' },
            { id: '162', name: '162', top: '7.0%', left: '42.0%', width: '5.5%', height: '12.0%' },
            { id: '163', name: '163', top: '7.0%', left: '48.0%', width: '5.5%', height: '12.0%' },
            { id: '164', name: '164', top: '7.0%', left: '54.0%', width: '5.5%', height: '12.0%' },
            { id: '165', name: '165', top: '7.0%', left: '60.0%', width: '5.5%', height: '12.0%' },
            { id: '166', name: '166', top: '7.0%', left: '66.0%', width: '5.5%', height: '12.0%' },
            { id: '167', name: '167', top: '7.0%', left: '72.0%', width: '5.5%', height: '12.0%' },
            { id: '168', name: '168', top: '7.0%', left: '78.0%', width: '5.5%', height: '12.0%' },
            { id: '169', name: '169', top: '7.0%', left: '84.0%', width: '5.5%', height: '12.0%' },
            { id: '170', name: '170', top: '7.0%', left: '90.0%', width: '5.5%', height: '12.0%' },

            // 중간 초록 라인 위쪽 1~10 블럭 (좌→우) - 이미지에 맞게 조정
            { id: 'r1', name: '1', top: '25.0%', left: '41.0%', width: '4.0%', height: '7.0%' },
            { id: 'r2', name: '2', top: '25.0%', left: '45.5%', width: '4.0%', height: '7.0%' },
            { id: 'r3', name: '3', top: '25.0%', left: '50.0%', width: '4.0%', height: '7.0%' },
            { id: 'r4', name: '4', top: '25.0%', left: '54.5%', width: '4.0%', height: '7.0%' },
            { id: 'r5', name: '5', top: '25.0%', left: '59.0%', width: '4.0%', height: '7.0%' },
            { id: 'r6', name: '6', top: '25.0%', left: '63.5%', width: '4.0%', height: '7.0%' },
            { id: 'r7', name: '7', top: '25.0%', left: '68.0%', width: '4.0%', height: '7.0%' },
            { id: 'r8', name: '8', top: '25.0%', left: '72.5%', width: '4.0%', height: '7.0%' },
            { id: 'r9', name: '9', top: '25.0%', left: '77.0%', width: '4.0%', height: '7.0%' },
            { id: 'r10', name: '10', top: '25.0%', left: '81.5%', width: '4.0%', height: '7.0%' },

            // 중간 초록 라인 아래 11~20 블럭 (좌→우) - 이미지에 맞게 조정
            { id: 'r11', name: '11', top: '45.0%', left: '47.0%', width: '4.0%', height: '7.0%' },
            { id: 'r12', name: '12', top: '45.0%', left: '51.5%', width: '4.0%', height: '7.0%' },
            { id: 'r13', name: '13', top: '45.0%', left: '56.0%', width: '4.0%', height: '7.0%' },
            { id: 'r14', name: '14', top: '45.0%', left: '60.5%', width: '4.0%', height: '7.0%' },
            { id: 'r15', name: '15', top: '45.0%', left: '65.0%', width: '4.0%', height: '7.0%' },
            { id: 'r16', name: '16', top: '45.0%', left: '69.5%', width: '4.0%', height: '7.0%' },
            { id: 'r17', name: '17', top: '45.0%', left: '74.0%', width: '4.0%', height: '7.0%' },
            { id: 'r18', name: '18', top: '45.0%', left: '78.5%', width: '4.0%', height: '7.0%' },
            { id: 'r19', name: '19', top: '45.0%', left: '83.0%', width: '4.0%', height: '7.0%' },
            { id: 'r20', name: '20', top: '45.0%', left: '87.5%', width: '4.0%', height: '7.0%' },

            // IVC rack (207~209) 및 210~211, Isolator 영역 (하단 넓은 영역) - 이미지에 맞게 조정
            { id: '207', name: '207 IVC', top: '68.0%', left: '39.0%', width: '7.0%', height: '9.0%' },
            { id: '208', name: '208 IVC', top: '68.0%', left: '48.0%', width: '7.0%', height: '9.0%' },
            { id: '209', name: '209 IVC', top: '68.0%', left: '57.0%', width: '7.0%', height: '9.0%' },
            { id: '210', name: '210 동물제작실', top: '78.0%', left: '43.0%', width: '11.0%', height: '11.0%' },
            { id: '211', name: '211 탈의실', top: '78.0%', left: '56.0%', width: '9.0%', height: '11.0%' },

            // 우측 별관 401~403 (미니맵 형태) - 이미지에 맞게 조정
            { id: '401', name: '401', top: '3%', left: '94%', width: '5%', height: '10%' },
            { id: '402', name: '402', top: '15%', left: '94%', width: '5%', height: '10%' },
            { id: '403', name: '403', top: '27%', left: '94%', width: '5%', height: '10%' },
        ];

        const roomData = roomAreas.map(room => {
            const status = getRoomStatus(room.id, currentUser, buildingsData);
            return { ...room, ...status };
        });
        
        // --- END: 데이터베이스 모의 데이터 및 로직 ---

        const menuConfig = {
            admin: {
                name: currentUser.name,
                roleText: "관리자 (Admin)",
                menus: [
                    { name: "메인 페이지", page: "admin-main" },
                    { name: "사용자 관리", page: "user-management" },
                    { name: "건물 관리", page: "building-management" },
                    { name: "룸 관리", page: "room-management" },
                ]
            },
            cage_manager: {
                name: currentUser.name,
                roleText: "케이지 관리자",
                menus: [
                    { name: "케이지 관리", page: "cage-manager-main" },
                ]
            },
            ethics_manager: {
                name: currentUser.name,
                roleText: "윤리 관리자",
                menus: [
                    { name: "프로젝트 관리", page: "ethics-manager-main" },
                ]
            },
            general_user: {
                name: currentUser.name,
                roleText: "일반 사용자",
                menus: [
                    { name: "내 대시보드", page: "general-user-main" },
                ]
            }
        };
        
        let activePage = '';
        let selectedRoomId = null;

        function showPage(pageId) {
            console.log('Showing page:', pageId);
            activePage = pageId;
            pages.forEach(p => {
                p.style.display = p.id === pageId ? 'block' : 'none';
                console.log('Page', p.id, 'display:', p.style.display);
            });
            updateSidebar();
        }

        function updateSidebar() {
            const config = menuConfig[currentUser.role];
            console.log('Updating sidebar with config:', config);
            if (!config) {
                console.error('No config found for role:', currentUser.role);
                return;
            }
            
            const menuHtml = config.menus.map(menu => 
                `<a class="sidebar-link ${menu.page === activePage ? 'active' : ''}" data-page="${menu.page}">${menu.name}</a>`
            ).join('');
            
            console.log('Menu HTML:', menuHtml);
            sidebarNav.innerHTML = menuHtml;
        }
        
        function updateProfile() {
            const config = menuConfig[currentUser.role];
            userProfile.innerHTML = `
                <p class="font-semibold text-lg">${config.name}</p>
                <p class="text-sm text-gray-300">${config.roleText}</p>
            `;
        }
        
        // 오버레이 전역 보정값
        function loadCalibration() {
            try {
                const saved = JSON.parse(localStorage.getItem('overlayCalibration') || '{}');
                return {
                    offsetX: Number(saved.offsetX) || 0,
                    offsetY: Number(saved.offsetY) || 0,
                    scaleX: Number(saved.scaleX) || 100,
                    scaleY: Number(saved.scaleY) || 100,
                };
            } catch { return { offsetX: 0, offsetY: 0, scaleX: 100, scaleY: 100 }; }
        }

        function saveCalibration(calib) {
            localStorage.setItem('overlayCalibration', JSON.stringify(calib));
        }

        function applyCalibrationTo(el, calib) {
            const left = parseFloat(el.style.left);
            const top = parseFloat(el.style.top);
            const width = parseFloat(el.style.width);
            const height = parseFloat(el.style.height);
            el.style.left = `calc(${left}% + ${calib.offsetX}%)`;
            el.style.top = `calc(${top}% + ${calib.offsetY}%)`;
            el.style.width = `${width * (calib.scaleX/100)}%`;
            el.style.height = `${height * (calib.scaleY/100)}%`;
        }

        function renderFloorPlan() {
            if (!floorPlanContainer) return;
            floorPlanContainer.innerHTML = ''; // Clear previous overlays
            const calib = loadCalibration();
            const debugToggle = document.getElementById('debug-toggle');
            const showGuide = debugToggle && debugToggle.checked;
            if (showGuide) {
                const h = document.createElement('div');
                h.style.position = 'absolute';
                h.style.left = '0';
                h.style.top = '0';
                h.style.right = '0';
                h.style.bottom = '0';
                h.style.backgroundImage = 'linear-gradient(transparent 24%, rgba(0,0,0,0.06) 25%), linear-gradient(90deg, transparent 24%, rgba(0,0,0,0.06) 25%)';
                h.style.backgroundSize = '4% 4%';
                floorPlanContainer.appendChild(h);
            }
            roomData.forEach(room => {
                const roomEl = document.createElement('div');
                const isAccessible = room.accessLevel === 'full';
                roomEl.className = `room-overlay ${isAccessible ? room.accessLevel : 'disabled'} ${room.hasAnimals ? 'has-animals' : ''} ${room.id === selectedRoomId ? 'selected' : ''}`;
                
                roomEl.style.top = room.top;
                roomEl.style.left = room.left;
                roomEl.style.width = room.width;
                roomEl.style.height = room.height;
                applyCalibrationTo(roomEl, calib);
                roomEl.dataset.roomId = room.id;
                roomEl.title = `${room.name} (${isAccessible ? '접근 가능' : '접근 불가'})`;
                
                const labelEl = document.createElement('div');
                labelEl.className = 'room-label';
                labelEl.textContent = room.name;
                roomEl.appendChild(labelEl);

                floorPlanContainer.appendChild(roomEl);
            });
        }
        
        function renderRoomInfoPanel(roomId) {
            if (!roomInfoPanel) return;
            const room = roomData.find(r => r.id === roomId);
            if (!room) {
                roomInfoPanel.innerHTML = '';
                return;
            }

            const building = buildingsData.find(b => b.rooms.some(r => r.id === roomId));
            let rackCount = 0;
            let buildingName = '등록되지 않음';
            if (building) {
                buildingName = building.name;
                const roomDetails = building.rooms.find(r => r.id === roomId);
                rackCount = roomDetails ? roomDetails.racks.length : 0;
            }

            roomInfoPanel.innerHTML = `
                <div class="bg-white border border-blue-200 rounded-lg shadow-sm">
                    <div class="p-4">
                        <div class="flex justify-between items-center">
                            <h5 class="font-bold text-lg mb-0">${room.name}</h5>
                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm" data-room-id="${room.id}" id="view-room-details-btn">상세보기</button>
                        </div>
                        <p class="text-gray-600 text-sm mb-1">건물: ${buildingName}</p>
                        <p class="text-sm">
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full ${room.hasAnimals ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">${room.hasAnimals ? '동물 있음' : '동물 없음'}</span>
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 ml-2">${rackCount}개 랙</span>
                        </p>
                    </div>
                </div>
            `;
        }
        
        function renderRoomDetailsPage(roomId) {
            const roomDetailTitle = document.getElementById('room-detail-title');
            const rackContainer = document.getElementById('rack-container');
            const room = buildingsData.flatMap(b => b.rooms).find(r => r.id === roomId);
            if (!room) return;

            roomDetailTitle.textContent = `${room.name} 상세 정보`;
            const racks = room.racks || [];
            rackContainer.innerHTML = racks.map(rack => `
                <div class="col-span-1">
                    <div class="bg-white shadow-sm rounded-lg h-full">
                        <div class="p-4">
                            <h5 class="font-bold text-lg">${rack.id}</h5>
                            <button class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm mt-2">케이지 현황 보기</button>
            </div>
                    </div>
                </div>
            `).join('');
             if (racks.length === 0) {
                rackContainer.innerHTML = `<p class="text-gray-500 col-span-full">이 룸에는 등록된 랙이 없습니다.</p>`;
            }
        }

        function initializeDashboard() {
            console.log('Initializing dashboard for role:', currentUser.role);
            const config = menuConfig[currentUser.role];
            console.log('Menu config:', config);
            
            if (config) {
                const mainPageId = config.menus[0].page;
                console.log('Main page ID:', mainPageId);
                showPage(mainPageId);
                updateProfile();
                if (currentUser.role === 'admin' && USE_OVERLAY) {
                    renderFloorPlan();
                }
            } else {
                console.error('No menu config found for role:', currentUser.role);
            }
        }

        // 이벤트 리스너 설정
        if (sidebarNav) {
            sidebarNav.addEventListener('click', (e) => {
                if (e.target.matches('.sidebar-link')) {
                    e.preventDefault();
                    const pageId = e.target.dataset.page;
                    showPage(pageId);
                }
            });
        }

        // 페이지 전환 함수
        function showPage(pageId) {
            // 모든 페이지 섹션에서 active 클래스 제거
            const pageSections = document.querySelectorAll('.page-section');
            pageSections.forEach(section => section.classList.remove('active'));
            
            // 해당 페이지 섹션에 active 클래스 추가
            const targetSection = document.getElementById(pageId);
            if (targetSection) {
                targetSection.classList.add('active');
                
                // 특정 페이지에 따라 추가 초기화 작업 수행
                if (pageId === 'admin-main') {
                    // 메인 페이지일 때 평면도 렌더링
                    if (currentUser.role === 'admin' && USE_OVERLAY) {
                        renderFloorPlan();
                    }
                } else if (pageId === 'user-management') {
                    // 사용자 관리 페이지일 때 사용자 목록 새로고침
                    refreshUserTable();
                } else if (pageId === 'building-management') {
                    // 건물 관리 페이지일 때 건물 목록 새로고침
                    refreshBuildingTable();
                } else if (pageId === 'room-management') {
                    // 룸 관리 페이지일 때 룸 목록 새로고침
                    refreshRoomTable();
                }
            }
        }

        // 사용자 관리 기능 초기화
        initUserManagement();

        // 이미지/오버레이 토글 기능 초기화
        initToggleFeatures();

        // 전역 함수로 refreshUserTable 노출
        window.refreshUserTable = function() {
            console.log('사용자 테이블 새로고침');
            // 실제로는 서버에서 최신 데이터를 가져와야 함
        };

        // 건물 관리 테이블 새로고침 함수
        function refreshBuildingTable() {
            console.log('건물 테이블 새로고침');
            // 실제로는 서버에서 최신 데이터를 가져와야 함
        }

        // 룸 관리 테이블 새로고침 함수
        function refreshRoomTable() {
            console.log('룸 테이블 새로고침');
            // 실제로는 서버에서 최신 데이터를 가져와야 함
        }

        // 사용자 관리 기능
        function initUserManagement() {
            const userModal = document.getElementById('user-modal');
            const addUserBtn = document.getElementById('add-user-btn');
            const closeModal = document.getElementById('close-modal');
            const cancelUser = document.getElementById('cancel-user');
            const userForm = document.getElementById('user-form');
            const selectAllCheckbox = document.getElementById('select-all');
            const userCheckboxes = document.querySelectorAll('.user-checkbox');
            const bulkActions = document.getElementById('bulk-actions');
            const selectedCount = document.getElementById('selected-count');
            const searchBtn = document.getElementById('search-btn');
            const userSearch = document.getElementById('user-search');
            const roleFilter = document.getElementById('role-filter');
            const statusFilter = document.getElementById('status-filter');

            if (!userModal) return; // 모달이 없으면 종료

            // 모달 열기/닫기
            if (addUserBtn) addUserBtn.addEventListener('click', () => openUserModal());
            if (closeModal) closeModal.addEventListener('click', () => closeUserModal());
            if (cancelUser) cancelUser.addEventListener('click', () => closeUserModal());

            // 모달 외부 클릭시 닫기
            userModal.addEventListener('click', (e) => {
                if (e.target === userModal) {
                    closeUserModal();
                }
            });

            // 사용자 추가 모달 열기
            function openUserModal(userId = null) {
                const modalTitle = document.getElementById('modal-title');
                const passwordSection = document.getElementById('password-section');
                
                if (userId) {
                    modalTitle.textContent = '사용자 수정';
                    passwordSection.style.display = 'none';
                    // 기존 사용자 데이터 로드
                    loadUserData(userId);
                } else {
                    modalTitle.textContent = '사용자 추가';
                    passwordSection.style.display = 'block';
                    userForm.reset();
                }
                
                userModal.classList.remove('hidden');
            }

            // 사용자 모달 닫기
            function closeUserModal() {
                userModal.classList.add('hidden');
                userForm.reset();
            }

            // 사용자 데이터 로드 (수정시)
            function loadUserData(userId) {
                // 실제로는 서버에서 데이터를 가져와야 함
                const userRow = document.querySelector(`tr[data-user-id="${userId}"]`);
                if (userRow) {
                    const name = userRow.querySelector('.text-sm.font-medium.text-gray-900').textContent;
                    const role = userRow.getAttribute('data-role');
                    const status = userRow.getAttribute('data-status');
                    
                    document.getElementById('user-id').value = userId;
                    document.getElementById('user-name').value = name;
                    document.getElementById('user-email').value = 'user@example.com';
                    document.getElementById('user-phone').value = '010-0000-0000';
                    document.getElementById('user-role').value = role;
                    document.getElementById('user-status').value = status;
                }
            }

            // 폼 제출
            if (userForm) {
                userForm.addEventListener('submit', (e) => {
                    e.preventDefault();
                    const formData = new FormData(userForm);
                    const userId = formData.get('id');
                    
                    if (userId) {
                        updateUser(formData);
                    } else {
                        addUser(formData);
                    }
                });
            }

            // 사용자 추가
            function addUser(formData) {
                // 실제로는 서버에 POST 요청을 보내야 함
                console.log('사용자 추가:', Object.fromEntries(formData));
                alert('사용자가 추가되었습니다.');
                closeUserModal();
                // 테이블 새로고침
                refreshUserTableInternal();
            }

            // 사용자 수정
            function updateUser(formData) {
                // 실제로는 서버에 PUT 요청을 보내야 함
                console.log('사용자 수정:', Object.fromEntries(formData));
                alert('사용자 정보가 수정되었습니다.');
                closeUserModal();
                // 테이블 새로고침
                refreshUserTableInternal();
            }

            // 테이블 새로고침 (내부 함수)
            function refreshUserTableInternal() {
                // 실제로는 서버에서 최신 데이터를 가져와야 함
                console.log('사용자 테이블 새로고침');
                // location.reload(); // 전체 페이지 새로고침 대신 필요한 부분만 업데이트
            }

            // 전체 선택/해제
            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', (e) => {
                    userCheckboxes.forEach(checkbox => {
                        checkbox.checked = e.target.checked;
                    });
                    updateBulkActions();
                });
            }

            // 개별 체크박스 변경
            userCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateBulkActions);
            });

            // 일괄 작업 버튼 업데이트
            function updateBulkActions() {
                const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
                const count = checkedBoxes.length;
                
                if (selectedCount) selectedCount.textContent = count;
                
                if (count > 0 && bulkActions) {
                    bulkActions.classList.remove('hidden');
                } else if (bulkActions) {
                    bulkActions.classList.add('hidden');
                }
            }

            // 일괄 작업 버튼 이벤트
            const bulkDeactivate = document.getElementById('bulk-deactivate');
            const bulkDelete = document.getElementById('bulk-delete');
            
            if (bulkDeactivate) {
                bulkDeactivate.addEventListener('click', () => {
                    const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
                    if (checkedBoxes.length > 0) {
                        if (confirm(`${checkedBoxes.length}명의 사용자를 비활성화하시겠습니까?`)) {
                            // 실제로는 서버에 요청을 보내야 함
                            alert('선택된 사용자들이 비활성화되었습니다.');
                            refreshUserTable();
                        }
                    }
                });
            }

            if (bulkDelete) {
                bulkDelete.addEventListener('click', () => {
                    const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
                    if (checkedBoxes.length > 0) {
                        if (confirm(`${checkedBoxes.length}명의 사용자를 삭제하시겠습니까? 이 작업은 되돌릴 수 없습니다.`)) {
                            // 실제로는 서버에 요청을 보내야 함
                            alert('선택된 사용자들이 삭제되었습니다.');
                            refreshUserTable();
                        }
                    }
                });
            }

            // 개별 작업 버튼 이벤트
            document.addEventListener('click', (e) => {
                if (e.target.closest('.edit-user-btn')) {
                    const userId = e.target.closest('.edit-user-btn').getAttribute('data-user-id');
                    openUserModal(userId);
                } else if (e.target.closest('.delete-user-btn')) {
                    const userId = e.target.closest('.delete-user-btn').getAttribute('data-user-id');
                    if (confirm('이 사용자를 삭제하시겠습니까?')) {
                        // 실제로는 서버에 요청을 보내야 함
                        alert('사용자가 삭제되었습니다.');
                        refreshUserTable();
                    }
                } else if (e.target.closest('.reset-password-btn')) {
                    const userId = e.target.closest('.reset-password-btn').getAttribute('data-user-id');
                    if (confirm('이 사용자의 비밀번호를 초기화하시겠습니까?')) {
                        // 실제로는 서버에 요청을 보내야 함
                        alert('비밀번호가 초기화되었습니다. 새 비밀번호는 "password123"입니다.');
                    }
                }
            });

            // 검색 기능
            if (searchBtn) searchBtn.addEventListener('click', filterUsers);
            if (userSearch) {
                userSearch.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        filterUsers();
                    }
                });
            }

            // 사용자 필터링
            function filterUsers() {
                const searchTerm = userSearch ? userSearch.value.toLowerCase() : '';
                const roleFilterValue = roleFilter ? roleFilter.value : '';
                const statusFilterValue = statusFilter ? statusFilter.value : '';
                const userRows = document.querySelectorAll('.user-row');

                userRows.forEach(row => {
                    const name = row.querySelector('.text-sm.font-medium.text-gray-900').textContent.toLowerCase();
                    const email = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                    const role = row.getAttribute('data-role');
                    const status = row.getAttribute('data-status');

                    const matchesSearch = searchTerm === '' || name.includes(searchTerm) || email.includes(searchTerm);
                    const matchesRole = roleFilterValue === '' || role === roleFilterValue;
                    const matchesStatus = statusFilterValue === '' || status === statusFilterValue;

                    if (matchesSearch && matchesRole && matchesStatus) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
        }

        // 이미지/오버레이 토글 기능
        function initToggleFeatures() {
            const toggleImageBtn = document.getElementById('toggle-image-btn');
            const toggleOverlayBtn = document.getElementById('toggle-overlay-btn');
            const floorPlanContainer = document.getElementById('floor-plan-container');
            
            let imageVisible = true;
            let overlayVisible = true;

            // 이미지 토글 기능
            if (toggleImageBtn) {
                toggleImageBtn.addEventListener('click', () => {
                    imageVisible = !imageVisible;
                    if (imageVisible) {
                        floorPlanContainer.style.backgroundImage = "url('image3.png')";
                        toggleImageBtn.innerHTML = '<i class="fas fa-image mr-2"></i>이미지 토글';
                        toggleImageBtn.classList.remove('bg-gray-500');
                        toggleImageBtn.classList.add('bg-blue-500');
                    } else {
                        floorPlanContainer.style.backgroundImage = "none";
                        toggleImageBtn.innerHTML = '<i class="fas fa-eye-slash mr-2"></i>이미지 토글';
                        toggleImageBtn.classList.remove('bg-blue-500');
                        toggleImageBtn.classList.add('bg-gray-500');
                    }
                });
            }

            // 오버레이 토글 기능
            if (toggleOverlayBtn) {
                toggleOverlayBtn.addEventListener('click', () => {
                    overlayVisible = !overlayVisible;
                    const overlays = document.querySelectorAll('.room-overlay');
                    
                    overlays.forEach(overlay => {
                        overlay.style.display = overlayVisible ? 'block' : 'none';
                    });
                    
                    if (overlayVisible) {
                        toggleOverlayBtn.innerHTML = '<i class="fas fa-layer-group mr-2"></i>오버레이 토글';
                        toggleOverlayBtn.classList.remove('bg-gray-500');
                        toggleOverlayBtn.classList.add('bg-green-500');
                    } else {
                        toggleOverlayBtn.innerHTML = '<i class="fas fa-eye-slash mr-2"></i>오버레이 토글';
                        toggleOverlayBtn.classList.remove('bg-green-500');
                        toggleOverlayBtn.classList.add('bg-gray-500');
                    }
                });
            }
        }

        document.body.addEventListener('click', (e) => {
             if (e.target.matches('.back-to-main-btn')) {
                initializeDashboard();
            }
            if (e.target.matches('.room-overlay:not(.disabled)')) {
                selectedRoomId = e.target.dataset.roomId;
                renderFloorPlan(); // Re-render to show selection
                renderRoomInfoPanel(selectedRoomId);
            }
            if (e.target.id === 'view-room-details-btn') {
                const roomId = e.target.dataset.roomId;
                renderRoomDetailsPage(roomId);
                showPage('room-detail');
            }
        });

        // 좌표 보정 입력값 → 실시간 반영 및 복사 기능
        document.addEventListener('DOMContentLoaded', () => {
            const inputs = ['inp-top','inp-left','inp-width','inp-height'].map(id => document.getElementById(id));
            const debugToggle = document.getElementById('debug-toggle');
            const copyBtn = document.getElementById('btn-copy-json');
            const selectedIdEl = document.getElementById('selected-room-id');

            if (debugToggle) {
                debugToggle.addEventListener('change', () => {
                    renderFloorPlan();
                });
            }

            document.body.addEventListener('click', (ev) => {
                const t = ev.target;
                if (t.classList && t.classList.contains('room-overlay')) {
                    const rid = t.dataset.roomId;
                    selectedIdEl.textContent = `선택된 룸: ${rid}`;
                    const r = roomData.find(x => x.id === rid);
                    if (!r) return;
                    inputs[0].value = parseFloat(r.top);
                    inputs[1].value = parseFloat(r.left);
                    inputs[2].value = parseFloat(r.width);
                    inputs[3].value = parseFloat(r.height);
                }
            });

            inputs.forEach((input, idx) => {
                if (!input) return;
                input.addEventListener('input', () => {
                    if (!selectedRoomId) return;
                    const r = roomData.find(x => x.id === selectedRoomId);
                    if (!r) return;
                    const val = parseFloat(input.value) || 0;
                    if (idx === 0) r.top = `${val}%`;
                    if (idx === 1) r.left = `${val}%`;
                    if (idx === 2) r.width = `${val}%`;
                    if (idx === 3) r.height = `${val}%`;
                    renderFloorPlan();
                });
            });

            if (copyBtn) {
                copyBtn.addEventListener('click', async () => {
                    const minimal = roomData.map(({id,name,top,left,width,height}) => ({id,name,top,left,width,height}));
                    const text = JSON.stringify(minimal, null, 2);
                    try { await navigator.clipboard.writeText(text); } catch {}
                    alert('좌표 JSON이 복사되었습니다.');
                });
            }
        });

        // 좌표 보정 패널 로직
        (function initCalibrationPanel(){
            if (!calibToggleBtn || !calibPanel) return;
            const c = loadCalibration();
            calibOffsetX.value = c.offsetX;
            calibOffsetY.value = c.offsetY;
            calibScaleX.value = c.scaleX;
            calibScaleY.value = c.scaleY;
            calibToggleBtn.addEventListener('click', () => {
                calibPanel.style.display = calibPanel.style.display === 'flex' ? 'none' : 'flex';
            });
            calibApply.addEventListener('click', () => {
                const calib = {
                    offsetX: Number(calibOffsetX.value) || 0,
                    offsetY: Number(calibOffsetY.value) || 0,
                    scaleX: Math.max(50, Math.min(150, Number(calibScaleX.value) || 100)),
                    scaleY: Math.max(50, Math.min(150, Number(calibScaleY.value) || 100)),
                };
                saveCalibration(calib);
                renderFloorPlan();
            });
            calibReset.addEventListener('click', () => {
                const calib = { offsetX: 0, offsetY: 0, scaleX: 100, scaleY: 100 };
                saveCalibration(calib);
                calibOffsetX.value = calib.offsetX;
                calibOffsetY.value = calib.offsetY;
                calibScaleX.value = calib.scaleX;
                calibScaleY.value = calib.scaleY;
                renderFloorPlan();
            });
        })();

        // 즉시 초기화 시도
        console.log('Attempting to initialize dashboard...');
        try {
            initializeDashboard();
            console.log('Dashboard initialized successfully');
        } catch (error) {
            console.error('Error initializing dashboard:', error);
        }
        
        // DOM이 로드된 후에도 초기화 (안전장치)
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, re-initializing dashboard...');
            try {
                initializeDashboard();
                console.log('Dashboard re-initialized successfully');
            } catch (error) {
                console.error('Error re-initializing dashboard:', error);
            }
        });
    </script>
</body>
</html>
