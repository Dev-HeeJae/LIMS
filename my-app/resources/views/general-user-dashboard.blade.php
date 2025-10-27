<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>일반사용자 대시보드 - 실험동물 자원 정보 관리 시스템</title>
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
        
        /* 카트 패널 제거됨: 관련 스타일 삭제 */
        .cage-card {
            transition: all 0.3s ease;
        }
        .cage-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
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
                <div class="flex items-center space-x-2 cursor-pointer hover:bg-gray-100 px-2 py-1 rounded-md" id="user-profile-header">
                    <i class="fas fa-user text-gray-500"></i>
                    <span class="text-sm text-gray-700" id="header-user-name">일반사용자</span>
                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                        일반사용자
                    </span>
                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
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
                    <a href="{{ route('general-user-dashboard') }}" class="sidebar-link active">
                        <i class="fas fa-tachometer-alt mr-2"></i>내 케이지 관리
                    </a>
                    <a href="#" onclick="showMyExperiments()" class="sidebar-link">
                        <i class="fas fa-flask mr-2"></i>내 실험 현황
                    </a>
                    <a href="{{ route('animal-introduction-wizard') }}" class="sidebar-link">
                        <i class="fas fa-magic mr-2"></i>동물도입마법사
                    </a>
                    <a href="#" onclick="showMessages()" class="sidebar-link">
                        <i class="fas fa-envelope mr-2"></i>메시지
                        <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-2" id="message-count">3</span>
                    </a>
                    <a href="#" onclick="showCageList()" class="sidebar-link">
                        <i class="fas fa-list mr-2"></i>관리케이지목록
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
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">내 케이지 관리</h1>
                            <p class="text-gray-600 mt-1">참여하고 있는 IACUC별로 그룹화된 관리 케이지 목록입니다</p>
                        </div>
                            </div>


                    <!-- 메시지 섹션 -->
                    <div id="messages-section" class="mb-8 hidden">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">메시지</h1>
                                <p class="text-gray-600 mt-1">동물실험승인번호별 사용자와의 소통</p>
                        </div>
                            <button onclick="showNewMessageModal()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center">
                                <i class="fas fa-plus mr-2"></i>새 메시지
                            </button>
                    </div>

                        <!-- 메시지 필터 -->
                        <div class="bg-white rounded-lg shadow p-4 mb-6">
                            <div class="flex space-x-4">
                                <select id="message-filter" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="all">전체 메시지</option>
                                    <option value="IACUC-2024-001">IACUC-2024-001: 알츠하이머 치료제 개발 연구</option>
                                    <option value="IACUC-2024-002">IACUC-2024-002: 당뇨병 치료제 효능 평가</option>
                                    <option value="IACUC-2024-003">IACUC-2024-003: 암 치료제 개발 연구</option>
                                    <option value="IACUC-2024-004">IACUC-2024-004: 신경퇴행성 질환 연구</option>
                                    <option value="IACUC-2024-005">IACUC-2024-005: 면역치료제 연구</option>
                                    <option value="IACUC-2024-006">IACUC-2024-006: 심혈관 질환 연구</option>
                                </select>
                                <select id="user-filter" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="all">전체 사용자</option>
                                    <option value="user1">사용자1</option>
                                    <option value="user2">사용자2</option>
                                    <option value="user3">사용자3</option>
                                    <option value="user4">사용자4</option>
                                </select>
                                <button onclick="filterMessages()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                                    필터 적용
                                </button>
                                </div>
                                </div>

                        <!-- 메시지 목록 -->
                        <div class="space-y-4">
                            <!-- 메시지 스레드 1 -->
                            <div class="bg-white rounded-lg shadow p-4 message-thread" data-iacuc="IACUC-2024-001">
                                <div class="flex justify-between items-start mb-3">
                                                <div>
                                        <h3 class="text-lg font-semibold text-gray-900">IACUC-2024-001: 알츠하이머 치료제 개발 연구</h3>
                                        <p class="text-sm text-gray-600">참여자: 사용자1, 사용자2, 사용자3</p>
                            </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">진행중</span>
                                        <span class="text-xs text-gray-500">2시간 전</span>
                                        <button class="text-gray-500 hover:text-gray-700 text-sm" onclick="toggleThread(this)">
                                            <i class="fas fa-chevron-up"></i>
                                        </button>
                        </div>
                                </div>
                                <div class="thread-content border-l-4 border-blue-500 pl-4 mb-3">
                                    <div class="bg-gray-50 p-3 rounded-lg">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자1</span>
                                            <span class="text-xs text-gray-500">2024-01-15 14:30</span>
                                </div>
                                        <p class="text-gray-700">실험 진행 상황에 대해 논의하고 싶습니다. 동물 상태가 예상과 다르게 나타나고 있어요.</p>
                                        <div class="mt-2">
                                            <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">첨부파일: 실험데이터.xlsx</span>
                            </div>
                        </div>
                                </div>
                                    <div class="thread-content border-l-4 border-gray-300 pl-4 mb-3">
                                    <div class="bg-white p-3 rounded-lg border">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자2</span>
                                            <span class="text-xs text-gray-500">2024-01-15 15:45</span>
                                </div>
                                        <p class="text-gray-700">데이터를 확인해보니 정상 범위 내에 있는 것 같습니다. 추가 모니터링이 필요할 것 같아요.</p>
                            </div>
                        </div>
                                <div class="thread-content border-l-4 border-gray-300 pl-4 mb-3">
                                    <div class="bg-white p-3 rounded-lg border">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자3</span>
                                            <span class="text-xs text-gray-500">2024-01-15 16:20</span>
                                </div>
                                        <p class="text-gray-700">동의합니다. 다음 주까지 계속 관찰해보겠습니다. 추가 데이터가 필요하면 말씀해주세요.</p>
                                </div>
                            </div>
                                <div class="flex space-x-2">
                                    <button onclick="replyToMessage('IACUC-2024-001')" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-reply mr-1"></i>답장
                                    </button>
                                    <button onclick="viewMessageThread('IACUC-2024-001')" class="text-green-600 hover:text-green-800 text-sm">
                                        <i class="fas fa-eye mr-1"></i>전체 보기
                                    </button>
                        </div>
                    </div>

                            <!-- 메시지 스레드 2 -->
                            <div class="bg-white rounded-lg shadow p-4 message-thread" data-iacuc="IACUC-2024-002">
                                <div class="flex justify-between items-start mb-3">
                                                <div>
                                        <h3 class="text-lg font-semibold text-gray-900">IACUC-2024-002: 당뇨병 치료제 효능 평가</h3>
                                        <p class="text-sm text-gray-600">참여자: 사용자2, 사용자4</p>
                            </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">완료</span>
                                        <span class="text-xs text-gray-500">1일 전</span>
                                        <button class="text-gray-500 hover:text-gray-700 text-sm" onclick="toggleThread(this)">
                                            <i class="fas fa-chevron-up"></i>
                                        </button>
                                                </div>
                                                </div>
                                <div class="thread-content border-l-4 border-green-500 pl-4 mb-3">
                                    <div class="bg-gray-50 p-3 rounded-lg">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자2</span>
                                            <span class="text-xs text-gray-500">2024-01-14 09:15</span>
                                            </div>
                                        <p class="text-gray-700">실험 결과 보고서를 첨부했습니다. 검토 부탁드립니다.</p>
                                        <div class="mt-2">
                                            <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded">첨부파일: 실험결과보고서.pdf</span>
                                            </div>
                                        </div>
                                    </div>
                                <div class="thread-content border-l-4 border-gray-300 pl-4 mb-3">
                                    <div class="bg-white p-3 rounded-lg border">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자4</span>
                                            <span class="text-xs text-gray-500">2024-01-14 11:30</span>
                                </div>
                                        <p class="text-gray-700">보고서 검토 완료했습니다. 결과가 매우 인상적이네요. 다음 단계 진행해도 될 것 같습니다.</p>
                                                </div>
                                                </div>
                                <div class="flex space-x-2">
                                    <button onclick="replyToMessage('IACUC-2024-002')" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-reply mr-1"></i>답장
                                    </button>
                                    <button onclick="viewMessageThread('IACUC-2024-002')" class="text-green-600 hover:text-green-800 text-sm">
                                        <i class="fas fa-eye mr-1"></i>전체 보기
                                    </button>
                                </div>
                            </div>

                            <!-- 메시지 스레드 3 -->
                            <div class="bg-white rounded-lg shadow p-4 message-thread" data-iacuc="IACUC-2024-003">
                                <div class="flex justify-between items-start mb-3">
                                                <div>
                                        <h3 class="text-lg font-semibold text-gray-900">IACUC-2024-003: 암 치료제 개발 연구</h3>
                                        <p class="text-sm text-gray-600">참여자: 사용자3, 사용자1</p>
                                                </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">대기중</span>
                                        <span class="text-xs text-gray-500">3일 전</span>
                                        <button class="text-gray-500 hover:text-gray-700 text-sm" onclick="toggleThread(this)">
                                            <i class="fas fa-chevron-up"></i>
                                        </button>
                                            </div>
                                            </div>
                                <div class="thread-content border-l-4 border-yellow-500 pl-4 mb-3">
                                    <div class="bg-gray-50 p-3 rounded-lg">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자3</span>
                                            <span class="text-xs text-gray-500">2024-01-12 16:20</span>
                                        </div>
                                        <p class="text-gray-700">새로운 실험 프로토콜에 대한 승인이 필요합니다. 검토해주세요.</p>
                                        <div class="mt-2">
                                            <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">첨부파일: 프로토콜수정안.docx</span>
                                    </div>
                                </div>
                                                </div>
                                <div class="thread-content border-l-4 border-gray-300 pl-4 mb-3">
                                    <div class="bg-white p-3 rounded-lg border">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자1</span>
                                            <span class="text-xs text-gray-500">2024-01-13 10:15</span>
                                                </div>
                                        <p class="text-gray-700">프로토콜을 검토했습니다. 몇 가지 수정사항이 있어서 피드백을 첨부했습니다.</p>
                                        <div class="mt-2">
                                            <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">첨부파일: 피드백_프로토콜.pdf</span>
                                            </div>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <button onclick="replyToMessage('IACUC-2024-003')" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-reply mr-1"></i>답장
                                    </button>
                                    <button onclick="viewMessageThread('IACUC-2024-003')" class="text-green-600 hover:text-green-800 text-sm">
                                        <i class="fas fa-eye mr-1"></i>전체 보기
                                                </button>
                                            </div>
                                        </div>
                                
                            <!-- 메시지 스레드 4 -->
                            <div class="bg-white rounded-lg shadow p-4 message-thread" data-iacuc="IACUC-2024-004">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">IACUC-2024-004: 신경퇴행성 질환 연구</h3>
                                        <p class="text-sm text-gray-600">참여자: 사용자4, 사용자2, 사용자1</p>
                                    </div>
                                    <div class="flex space-x-2">
                                        <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">검토중</span>
                                        <span class="text-xs text-gray-500">5시간 전</span>
                                </div>
                            </div>
                                <div class="border-l-4 border-purple-500 pl-4 mb-3">
                                    <div class="bg-gray-50 p-3 rounded-lg">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자4</span>
                                            <span class="text-xs text-gray-500">2024-01-15 10:30</span>
                        </div>
                                        <p class="text-gray-700">윤리위원회 심사 결과가 나왔습니다. 몇 가지 보완사항이 있어서 공유드립니다.</p>
                                        <div class="mt-2">
                                            <span class="inline-block bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded">첨부파일: 윤리위원회심사결과.pdf</span>
                            </div>
                                                </div>
                                                </div>
                                <div class="border-l-4 border-gray-300 pl-4 mb-3">
                                    <div class="bg-white p-3 rounded-lg border">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자2</span>
                                            <span class="text-xs text-gray-500">2024-01-15 12:45</span>
                                            </div>
                                        <p class="text-gray-700">검토해보겠습니다. 보완사항에 대해 논의가 필요할 것 같습니다.</p>
                                            </div>
                                        </div>
                                <div class="flex space-x-2">
                                    <button onclick="replyToMessage('IACUC-2024-004')" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-reply mr-1"></i>답장
                                    </button>
                                    <button onclick="viewMessageThread('IACUC-2024-004')" class="text-green-600 hover:text-green-800 text-sm">
                                        <i class="fas fa-eye mr-1"></i>전체 보기
                                    </button>
                                    </div>
                                </div>
                                
                            <!-- 메시지 스레드 5 -->
                            <div class="bg-white rounded-lg shadow p-4 message-thread" data-iacuc="IACUC-2024-005">
                                <div class="flex justify-between items-start mb-3">
                                                <div>
                                        <h3 class="text-lg font-semibold text-gray-900">IACUC-2024-005: 면역치료제 연구</h3>
                                        <p class="text-sm text-gray-600">참여자: 사용자1, 사용자3, 사용자4</p>
                                                </div>
                                    <div class="flex space-x-2">
                                        <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">긴급</span>
                                        <span class="text-xs text-gray-500">30분 전</span>
                                            </div>
                                </div>
                                <div class="border-l-4 border-red-500 pl-4 mb-3">
                                    <div class="bg-gray-50 p-3 rounded-lg">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자1</span>
                                            <span class="text-xs text-gray-500">2024-01-15 16:30</span>
                                        </div>
                                        <p class="text-gray-700">긴급상황입니다. 실험 중 예상치 못한 부작용이 발생했습니다. 즉시 대응이 필요합니다.</p>
                                        <div class="mt-2">
                                            <span class="inline-block bg-red-100 text-red-800 text-xs px-2 py-1 rounded">첨부파일: 긴급상황보고서.pdf</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="border-l-4 border-gray-300 pl-4 mb-3">
                                    <div class="bg-white p-3 rounded-lg border">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자3</span>
                                            <span class="text-xs text-gray-500">2024-01-15 16:45</span>
                                        </div>
                                        <p class="text-gray-700">상황을 파악했습니다. 즉시 동물을 격리하고 추가 모니터링을 시작하겠습니다.</p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <button onclick="replyToMessage('IACUC-2024-005')" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-reply mr-1"></i>답장
                                    </button>
                                    <button onclick="viewMessageThread('IACUC-2024-005')" class="text-green-600 hover:text-green-800 text-sm">
                                        <i class="fas fa-eye mr-1"></i>전체 보기
                                                </button>
                                            </div>
                                        </div>

                            <!-- 메시지 스레드 6 -->
                            <div class="bg-white rounded-lg shadow p-4 message-thread" data-iacuc="IACUC-2024-006">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">IACUC-2024-006: 심혈관 질환 연구</h3>
                                        <p class="text-sm text-gray-600">참여자: 사용자2, 사용자4</p>
                                    </div>
                                    <div class="flex space-x-2">
                                        <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded-full">계획중</span>
                                        <span class="text-xs text-gray-500">1주 전</span>
                                    </div>
                                </div>
                                <div class="border-l-4 border-indigo-500 pl-4 mb-3">
                                    <div class="bg-gray-50 p-3 rounded-lg">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자2</span>
                                            <span class="text-xs text-gray-500">2024-01-08 14:20</span>
                                        </div>
                                        <p class="text-gray-700">새로운 연구 프로젝트 계획을 공유합니다. 피드백 부탁드립니다.</p>
                                        <div class="mt-2">
                                            <span class="inline-block bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">첨부파일: 연구계획서.docx</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="border-l-4 border-gray-300 pl-4 mb-3">
                                    <div class="bg-white p-3 rounded-lg border">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="font-medium text-gray-900">사용자4</span>
                                            <span class="text-xs text-gray-500">2024-01-09 09:30</span>
                                        </div>
                                        <p class="text-gray-700">계획서를 검토했습니다. 전반적으로 잘 구성되어 있지만 예산 부분에서 조정이 필요할 것 같습니다.</p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <button onclick="replyToMessage('IACUC-2024-006')" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-reply mr-1"></i>답장
                                    </button>
                                    <button onclick="viewMessageThread('IACUC-2024-006')" class="text-green-600 hover:text-green-800 text-sm">
                                        <i class="fas fa-eye mr-1"></i>전체 보기
                                    </button>
                                </div>
                                </div>
                            </div>
                        </div>

                    <!-- 내 실험 현황 섹션 -->
                    <div id="my-experiments-section" class="mb-8 hidden">
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h2 class="text-xl font-bold text-gray-900">
                                    <i class="fas fa-flask text-blue-500 mr-2"></i>내 실험 현황
                                </h2>
                                <button onclick="hideMyExperiments()" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                            </div>
                            
                            <!-- 실험 통계 -->
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                                <div class="bg-blue-50 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-play-circle text-blue-500 text-2xl mr-3"></i>
                                                <div>
                                            <p class="text-sm text-blue-600">진행중인 실험</p>
                                            <p class="text-2xl font-bold text-blue-800">3</p>
                                                </div>
                                            </div>
                                            </div>
                                <div class="bg-green-50 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-green-500 text-2xl mr-3"></i>
                                                <div>
                                            <p class="text-sm text-green-600">완료된 실험</p>
                                            <p class="text-2xl font-bold text-green-800">5</p>
                                                </div>
                                            </div>
                                </div>
                                <div class="bg-yellow-50 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-clock text-yellow-500 text-2xl mr-3"></i>
                                                <div>
                                            <p class="text-sm text-yellow-600">대기중인 실험</p>
                                            <p class="text-2xl font-bold text-yellow-800">1</p>
                            </div>
                        </div>
                                </div>
                                <div class="bg-purple-50 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-paw text-purple-500 text-2xl mr-3"></i>
                                        <div>
                                            <p class="text-sm text-purple-600">총 동물 수</p>
                                            <p class="text-2xl font-bold text-purple-800">45</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            <!-- 실험 목록 -->
                            <div class="space-y-4">
                                <!-- 진행중인 실험 -->
                                <div class="border border-gray-200 rounded-lg overflow-hidden">
                                    <div class="bg-blue-50 px-4 py-3 border-b border-blue-200">
                                        <h3 class="text-lg font-semibold text-blue-800">
                                            <i class="fas fa-play-circle mr-2"></i>진행중인 실험
                                        </h3>
                                    </div>
                                    <div class="p-4 space-y-3">
                                        <div class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                        <div class="flex items-center justify-between">
                                                <div class="flex-1">
                                                    <h4 class="text-lg font-medium text-gray-900">IACUC-2024-001: 알츠하이머 치료제 개발 연구</h4>
                                                    <p class="text-sm text-gray-600 mt-1">연구책임자: 사용자1 | 시작일: 2024-01-15 | 예상종료: 2024-06-15</p>
                                                    <div class="flex items-center mt-2 space-x-4">
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-home mr-1"></i>케이지 3개
                                                        </span>
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-paw mr-1"></i>동물 15마리
                                                        </span>
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-calendar mr-1"></i>진행률 60%
                                                        </span>
                                                </div>
                                                </div>
                                                <div class="flex space-x-2">
                                                    <button onclick="viewExperimentDetail('IACUC-2024-001')" 
                                                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                                                        <i class="fas fa-eye mr-1"></i>상세보기
                                                </button>
                                        </div>
                                    </div>
                                </div>
                                
                                        <div class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                        <div class="flex items-center justify-between">
                                                <div class="flex-1">
                                                    <h4 class="text-lg font-medium text-gray-900">IACUC-2024-002: 당뇨병 치료제 효능 평가</h4>
                                                    <p class="text-sm text-gray-600 mt-1">연구책임자: 사용자2 | 시작일: 2024-02-01 | 예상종료: 2024-07-01</p>
                                                    <div class="flex items-center mt-2 space-x-4">
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-home mr-1"></i>케이지 2개
                                                        </span>
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-paw mr-1"></i>동물 10마리
                                                        </span>
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-calendar mr-1"></i>진행률 40%
                                                        </span>
                                                </div>
                                                </div>
                                                <div class="flex space-x-2">
                                                    <button onclick="viewExperimentDetail('IACUC-2024-002')" 
                                                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                                                        <i class="fas fa-eye mr-1"></i>상세보기
                                                    </button>
                                            </div>
                                    </div>
                                </div>
                                
                                        <div class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                        <div class="flex items-center justify-between">
                                                <div class="flex-1">
                                                    <h4 class="text-lg font-medium text-gray-900">IACUC-2024-003: 암 치료제 개발 연구</h4>
                                                    <p class="text-sm text-gray-600 mt-1">연구책임자: 사용자3 | 시작일: 2024-01-20 | 예상종료: 2024-08-20</p>
                                                    <div class="flex items-center mt-2 space-x-4">
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-home mr-1"></i>케이지 4개
                                                        </span>
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-paw mr-1"></i>동물 20마리
                                                        </span>
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-calendar mr-1"></i>진행률 25%
                                                        </span>
                                                </div>
                                                </div>
                                                <div class="flex space-x-2">
                                                    <button onclick="viewExperimentDetail('IACUC-2024-003')" 
                                                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                                                        <i class="fas fa-eye mr-1"></i>상세보기
                                                </button>
                                        </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- 대기중인 실험 -->
                                <div class="border border-gray-200 rounded-lg overflow-hidden">
                                    <div class="bg-yellow-50 px-4 py-3 border-b border-yellow-200">
                                        <h3 class="text-lg font-semibold text-yellow-800">
                                            <i class="fas fa-clock mr-2"></i>대기중인 실험
                                        </h3>
                            </div>
                                    <div class="p-4">
                                        <div class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                        <div class="flex items-center justify-between">
                                                <div class="flex-1">
                                                    <h4 class="text-lg font-medium text-gray-900">IACUC-2024-004: 신경퇴행성 질환 연구</h4>
                                                    <p class="text-sm text-gray-600 mt-1">연구책임자: 사용자4 | 승인대기 | 예상시작: 2024-03-01</p>
                                                    <div class="flex items-center mt-2 space-x-4">
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-home mr-1"></i>예정 케이지 2개
                                                        </span>
                                                        <span class="text-sm text-gray-500">
                                                            <i class="fas fa-paw mr-1"></i>예정 동물 10마리
                                                        </span>
                                                        <span class="text-sm text-yellow-600">
                                                            <i class="fas fa-hourglass-half mr-1"></i>승인대기중
                                                        </span>
                                                </div>
                                                </div>
                                                <div class="flex space-x-2">
                                                    <button onclick="viewExperimentDetail('IACUC-2024-004')" 
                                                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                                                        <i class="fas fa-eye mr-1"></i>상세보기
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                
                    <!-- 관리케이지목록 섹션 -->
                    <div id="cage-list-section" class="mb-8 hidden">
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h2 class="text-xl font-bold text-gray-900">
                                    <i class="fas fa-list text-blue-500 mr-2"></i>관리케이지목록
                                </h2>
                                <button onclick="hideCageList()" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                                </div>
                                
                    <!-- 관리케이지 목록 테이블 -->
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
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">액션</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200" id="cage-list-table-body">
                                        <!-- 케이지 데이터가 여기에 동적으로 로드됩니다 -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                                
                    <!-- 관리케이지 목록 테이블 (기본 표시) -->
                    <div id="cage-list-container">
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900">관리케이지 목록</h3>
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
                                        <!-- IACUC-2024-001 그룹 -->
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" rowspan="3">
                                                IACUC-2024-001<br>
                                                <span class="text-xs text-gray-500">알츠하이머 치료제 개발 연구</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">신규</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 A</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">101호</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rack-01</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1x3</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5마리 (3/2)</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">C57BL/6J</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">사용자1</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <button onclick="openCageManagement('A101-R001-A1')" 
                                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                                    기록작성/변경
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">신규</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 A</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">101호</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rack-01</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2x3</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5마리 (2/3)</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">C57BL/6J</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">사용자1</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <button onclick="openCageManagement('A101-R001-A2')" 
                                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                                    기록작성/변경
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">신규</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 A</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">101호</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rack-01</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">3x3</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5마리 (4/1)</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">C57BL/6J</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">사용자1</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <button onclick="openCageManagement('A101-R001-A3')" 
                                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                                    기록작성/변경
                                                </button>
                                            </td>
                                        </tr>
                                        
                                        <!-- IACUC-2024-002 그룹 -->
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" rowspan="2">
                                                IACUC-2024-002<br>
                                                <span class="text-xs text-gray-500">당뇨병 치료제 효능 평가</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">신규</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 A</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">102호</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rack-02</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1x2</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5마리 (3/2)</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">BALB/c</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">사용자2</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <button onclick="openCageManagement('A102-R002-B1')" 
                                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                                    기록작성/변경
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">신규</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 A</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">102호</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rack-02</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2x2</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5마리 (2/3)</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">BALB/c</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">사용자2</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <button onclick="openCageManagement('A102-R002-B2')" 
                                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                                    기록작성/변경
                                                </button>
                                            </td>
                                        </tr>
                                        
                                        <!-- IACUC-2024-003 그룹 -->
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" rowspan="4">
                                                IACUC-2024-003<br>
                                                <span class="text-xs text-gray-500">암 치료제 개발 연구</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">신규</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 B</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">101호</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rack-03</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1x4</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5마리 (3/2)</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">NOD/SCID</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">사용자3</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <button onclick="openCageManagement('B101-R003-C1')" 
                                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                                    기록작성/변경
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- 토글 콘텐츠 행 -->
                                        <tr id="cage-management-content-B101-R003-C1" class="hidden">
                                            <td colspan="9" class="px-6 py-4">
                                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                                    <div class="flex justify-between items-center mb-4">
                                                        <h5 class="text-lg font-semibold text-gray-800">관리기록 보기/입력 - B101-R003-C1</h5>
                                                        <button onclick="toggleCageManagement('B101-R003-C1')" class="text-gray-500 hover:text-gray-700">
                                                            <i class="fas fa-times text-xl"></i>
                                                        </button>
                                                    </div>
                                                    <div id="cage-management-form-B101-R003-C1">
                                                        <!-- 관리 폼이 여기에 동적으로 로드됩니다 -->
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">신규</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 B</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">101호</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rack-03</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2x4</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5마리 (2/3)</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">NOD/SCID</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">사용자3</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <button onclick="toggleCageManagement('B101-R003-C2')" 
                                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                                    기록작성/변경
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- 토글 콘텐츠 행 -->
                                        <tr id="cage-management-content-B101-R003-C2" class="hidden">
                                            <td colspan="9" class="px-6 py-4">
                                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                                    <div class="flex justify-between items-center mb-4">
                                                        <h5 class="text-lg font-semibold text-gray-800">관리기록 보기/입력 - B101-R003-C2</h5>
                                                        <button onclick="toggleCageManagement('B101-R003-C2')" class="text-gray-500 hover:text-gray-700">
                                                            <i class="fas fa-times text-xl"></i>
                                                        </button>
                                                    </div>
                                                    <div id="cage-management-form-B101-R003-C2">
                                                        <!-- 관리 폼이 여기에 동적으로 로드됩니다 -->
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- 토글 콘텐츠 행 -->
                                        <tr id="cage-management-content-B101-R003-C3" class="hidden">
                                            <td colspan="9" class="px-6 py-4">
                                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                                    <div class="flex justify-between items-center mb-4">
                                                        <h5 class="text-lg font-semibold text-gray-800">관리기록 보기/입력 - B101-R003-C3</h5>
                                                        <button onclick="toggleCageManagement('B101-R003-C3')" class="text-gray-500 hover:text-gray-700">
                                                            <i class="fas fa-times text-xl"></i>
                                                        </button>
                                                    </div>
                                                    <div id="cage-management-form-B101-R003-C3">
                                                        <!-- 관리 폼이 여기에 동적으로 로드됩니다 -->
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">신규</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 B</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">101호</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rack-03</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">3x4</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5마리 (4/1)</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">NOD/SCID</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">사용자3</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <button onclick="toggleCageManagement('B101-R003-C3')" 
                                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                                    기록작성/변경
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- 토글 콘텐츠 행 -->
                                        <tr id="cage-management-content-B101-R003-C4" class="hidden">
                                            <td colspan="9" class="px-6 py-4">
                                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                                    <div class="flex justify-between items-center mb-4">
                                                        <h5 class="text-lg font-semibold text-gray-800">관리기록 보기/입력 - B101-R003-C4</h5>
                                                        <button onclick="toggleCageManagement('B101-R003-C4')" class="text-gray-500 hover:text-gray-700">
                                                            <i class="fas fa-times text-xl"></i>
                                                        </button>
                                                    </div>
                                                    <div id="cage-management-form-B101-R003-C4">
                                                        <!-- 관리 폼이 여기에 동적으로 로드됩니다 -->
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">신규</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">연구동 B</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">101호</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rack-03</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">4x4</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5마리 (3/2)</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">NOD/SCID</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">사용자3</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <button onclick="toggleCageManagement('B101-R003-C4')" 
                                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                                    기록작성/변경
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- 케이지 관리 모달 -->
    <div id="cage-management-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 overflow-y-auto">
        <div class="flex items-start justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-7xl w-full max-h-[90vh] my-8 overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">관리기록 보기/입력</h3>
                    <p class="text-sm text-gray-600 mt-1">승인번호: <span id="cage-iacuc-number">IACUC-2024-001</span></p>
                </div>
                <div class="p-6">
                    <!-- 케이지 기본 정보 -->
                    <div class="mb-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">케이지 기본 정보</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">동물실험승인번호</label>
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <span id="cage-iacuc" class="text-sm text-gray-900">IACUC-2024-001</span>
                            </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">건물</label>
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <span class="text-sm text-gray-900">L1</span>
                                            </div>
                                        </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">방</label>
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <span class="text-sm text-gray-900">203</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">랙</label>
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <span class="text-sm text-gray-900">사용자1-2</span>
                                    </div>
                            </div>
                        </div>
                    </div>

                    <!-- 동물 추가 폼 (토글) -->
                    <div id="animal-add-form" class="hidden mb-6">
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center mb-4">
                                <h5 class="text-lg font-semibold text-gray-800">동물 추가</h5>
                                <button onclick="toggleAnimalAddForm()" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                            </div>
                            <form id="animal-add-form-content" onsubmit="handleAnimalAdd(event)">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">동물 종류 *</label>
                                        <input type="text" name="animal_type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="동물 종류를 입력하세요">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">총 수 *</label>
                                        <input type="number" name="total_count" required min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">암컷 수</label>
                                        <input type="number" name="female_count" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">수컷 수</label>
                                        <input type="number" name="male_count" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">생년월일 (DOB)</label>
                                        <input type="date" name="dob" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">유전형</label>
                                        <select name="genotype" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                            <option value="">선택하세요</option>
                                            <option value="wild">와일드</option>
                                            <option value="hetero">헤테로</option>
                                            <option value="homo">호모</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="flex justify-end space-x-3 mt-6">
                                    <button type="button" onclick="toggleAnimalAddForm()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                        취소
                                    </button>
                                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-md">
                                        추가
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 이동 대기목록 폼 (토글) -->
                    <div id="cart-form" class="hidden mb-6">
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center mb-4">
                                <h5 class="text-lg font-semibold text-gray-800">동물 이동 대기목록</h5>
                                <button onclick="toggleCartForm()" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                            </div>
                            <div id="cart-content">
                                <!-- 대기목록 내용이 여기에 동적으로 로드됩니다 -->
                            </div>
                        </div>
                    </div>

                    <!-- 유지 동물 현황 -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-md font-medium text-gray-900">유지 동물 현황</h4>
                            <div class="flex space-x-2">
                                <button onclick="toggleCartForm()" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm flex items-center">
                                    <i class="fas fa-list mr-2"></i>이동 대기목록 (<span id="cart-count">0</span>)
                                </button>
                            <button onclick="toggleAnimalAddForm()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm flex items-center">
                                <i class="fas fa-plus mr-2"></i>동물 추가
                            </button>
                            </div>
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
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">대기목록</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">C57BL/6NTac</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">9</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">5</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">4</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">25.1.15</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">hetero</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">25.1.2</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">유지중</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <button onclick="toggleStatusChangeForm('C57BL/6NTac-1')" class="text-blue-600 hover:text-blue-800 text-sm">상태변경</button>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <button onclick="toggleAnimalMoveForm('C57BL/6NTac-1')" class="text-blue-600 hover:text-blue-800 text-sm">이동</button>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <button onclick="addToCart('C57BL/6NTac-1')" class="text-green-600 hover:text-green-800 text-sm">
                                                <i class="fas fa-plus-circle"></i>
                                                </button>
                                        </td>
                                    </tr>
                                    <!-- 상태변경 폼 (토글) -->
                                    <tr id="status-change-form-C57BL/6NTac-1" class="hidden">
                                        <td colspan="10" class="px-4 py-4">
                                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                                <div class="flex justify-between items-center mb-4">
                                                    <h5 class="text-lg font-semibold text-gray-800">상태 변경 (C57BL/6NTac-1)</h5>
                                                    <button onclick="toggleStatusChangeForm('C57BL/6NTac-1')" class="text-gray-500 hover:text-gray-700">
                                                        <i class="fas fa-times text-xl"></i>
                                                    </button>
                                                </div>
                                                <form onsubmit="handleStatusChange(event, 'C57BL/6NTac-1')">
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-2">새로운 상태</label>
                                                            <select name="new_status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="">선택하세요</option>
                                                                <option value="healthy">건강</option>
                                                                <option value="sick">질병</option>
                                                                <option value="dead">폐사</option>
                                                                <option value="sacrificed">희생</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-2">수량</label>
                                                            <input type="number" name="quantity" required min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                        </div>
                                                    </div>
                                                    <div class="mt-4">
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">변경 사유</label>
                                                        <textarea name="reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="상태 변경 사유를 입력하세요"></textarea>
                                                    </div>
                                                    <div class="flex justify-end space-x-3 mt-6">
                                                        <button type="button" onclick="toggleStatusChangeForm('C57BL/6NTac-1')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                                            취소
                                                        </button>
                                                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md">
                                                            변경
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- 동물 이동 폼 (토글) -->
                                    <tr id="animal-move-form-C57BL/6NTac-1" class="hidden">
                                        <td colspan="10" class="px-4 py-4">
                                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                                <div class="flex justify-between items-center mb-4">
                                                    <h5 class="text-lg font-semibold text-gray-800">동물 이동 (C57BL/6NTac-1)</h5>
                                                    <button onclick="toggleAnimalMoveForm('C57BL/6NTac-1')" class="text-gray-500 hover:text-gray-700">
                                                        <i class="fas fa-times text-xl"></i>
                                                    </button>
                                                </div>
                                                <form onsubmit="handleAnimalMove(event, 'C57BL/6NTac-1')">
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-2">동물명</label>
                                                            <input type="text" name="animal_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-2">유전형</label>
                                                            <select name="genotype" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="">선택하세요</option>
                                                                <option value="wild">와일드</option>
                                                                <option value="hetero">헤테로</option>
                                                                <option value="homo">호모</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-2">총 수량</label>
                                                            <input type="number" name="total_quantity" required min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-2">암컷 수량</label>
                                                            <input type="number" name="female_quantity" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-2">수컷 수량</label>
                                                            <input type="number" name="male_quantity" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                        </div>
                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-2">이동할 케이지</label>
                                                            <select name="target_cage" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="">선택하세요</option>
                                                                <option value="B101-R003-C5">B101-R003-C5</option>
                                                                <option value="B101-R003-C6">B101-R003-C6</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="mt-4">
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">이동 사유</label>
                                                        <textarea name="move_reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="이동 사유를 입력하세요"></textarea>
                                                    </div>
                                                    <div class="flex justify-end space-x-3 mt-6">
                                                        <button type="button" onclick="toggleAnimalMoveForm('C57BL/6NTac-1')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                                            취소
                                                        </button>
                                                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-orange-600 hover:bg-orange-700 rounded-md">
                                                            이동
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">C57BL/6NTac</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">6</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">3</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">3</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">25.2.10</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">homo</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">25.2.1</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">유지중</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <button onclick="changeAnimalStatus('C57BL/6NTac-2')" class="text-blue-600 hover:text-blue-800 text-sm">상태변경</button>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <button onclick="moveAnimal('C57BL/6NTac-2')" class="text-blue-600 hover:text-blue-800 text-sm">이동</button>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <button onclick="addToCart('C57BL/6NTac-2')" class="text-green-600 hover:text-green-800 text-sm">
                                                <i class="fas fa-plus-circle"></i>
                                                </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">신규</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">-</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">-</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">-</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">-</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">-</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">-</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">-</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <button class="text-blue-600 hover:text-blue-800 text-sm">-</button>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <button class="text-blue-600 hover:text-blue-800 text-sm">-</button>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <button class="text-gray-400 text-sm">-</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                            </div>
                            
                    <!-- 기존 케이지 관리 기록 -->
                    <div class="mb-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">기존 케이지 관리 기록</h4>
                        <div class="bg-gray-50 p-4 rounded-lg mb-4">
                            <p class="text-sm text-gray-700 mb-2">
                                <strong>동물명:</strong> C57BL/6NTac | 
                                <strong>동물수:</strong> 9 | 
                                <strong>건물:</strong> L1 | 
                                <strong>방:</strong> 203 | 
                                <strong>랙:</strong> 사용자1-2 | 
                                <strong>케이지위치:</strong> 1x3 | 
                                <strong>연관 동물실험승인번호:</strong> Xx009999
                            </p>
                                                </div>
                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                            <h5 class="text-sm font-medium text-gray-900 mb-3">관리기록</h5>
                            <div class="space-y-2 text-sm text-gray-700">
                                <div>25.3.4: 2마리 실험 xxx를 위해 반출, by 사용자1</div>
                                <div>25.2.2: 2마리 폐사, by 사용자1</div>
                                <div>25.1.2: 임사, 9마리, by 사용자1</div>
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
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                    <button onclick="closeCageManagement()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        닫기
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
    <!-- 실험 상세 정보 모달 -->
    <div id="experiment-detail-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 id="experiment-modal-title" class="text-lg font-medium text-gray-900">실험 상세 정보</h3>
                                                </div>
                <div class="p-6">
                    <!-- 실험 기본 정보 테이블 -->
                    <div class="mb-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">실험 기본 정보</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">구분</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">내용</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">IACUC 번호</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" id="experiment-iacuc">IACUC-2024-001</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">실험 제목</td>
                                        <td class="px-6 py-4 text-sm text-gray-900" id="experiment-title">알츠하이머 치료제 개발 연구</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">연구책임자</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" id="experiment-pi">사용자1</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">실험 상태</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" id="experiment-status">진행중</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">시작일</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" id="experiment-start-date">2024-01-15</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">예상종료일</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" id="experiment-end-date">2024-06-15</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- 실험 참여자 테이블 -->
                    <div class="mb-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">실험 참여자</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">역할</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">이름</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">이메일</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">
                                            <i class="fas fa-user-tie text-blue-500 mr-2"></i>연구책임자
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">사용자1</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">kim@university.ac.kr</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">
                                            <i class="fas fa-user text-green-500 mr-2"></i>공동연구자
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">사용자2</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">lee@university.ac.kr</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">
                                            <i class="fas fa-user text-green-500 mr-2"></i>공동연구자
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">사용자3</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">park@university.ac.kr</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                        </div>

                    <!-- 동물 정보 테이블 -->
                    <div class="mb-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">동물 정보</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">구분</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">내용</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">동물 종류</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">C57BL/6J 마우스</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">총 동물 수</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15마리</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">사용 케이지</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">3개</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                            </div>
                            
                    <!-- 실험 진행 상황 -->
                    <div class="mb-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">실험 진행 상황</h4>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700">전체 진행률</span>
                                <span class="text-sm text-gray-600">60%</span>
                                                </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: 60%"></div>
                                                </div>
                                    </div>
                                </div>
                                
                    <!-- 최근 활동 -->
                    <div class="mb-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">최근 활동</h4>
                        <div class="space-y-3">
                            <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                                <i class="fas fa-check-circle text-green-500 mt-1"></i>
                                                <div>
                                    <p class="text-sm font-medium text-gray-900">동물 상태 점검 완료</p>
                                    <p class="text-xs text-gray-500">2024-01-20 14:30 | 사용자1</p>
                                                </div>
                                            </div>
                            <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                                <i class="fas fa-pills text-blue-500 mt-1"></i>
                                                <div>
                                    <p class="text-sm font-medium text-gray-900">약물 투여 완료</p>
                                    <p class="text-xs text-gray-500">2024-01-19 09:15 | 사용자2</p>
                                                </div>
                                            </div>
                            <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                                <i class="fas fa-home text-orange-500 mt-1"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">케이지 청소 완료</p>
                                    <p class="text-xs text-gray-500">2024-01-18 16:45 | 사용자3</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button onclick="closeExperimentDetail()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                            닫기
                        </button>
                        <button onclick="viewExperimentCagesFromDetail()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <i class="fas fa-home mr-2"></i>케이지 보기
                                                </button>
                    </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
    <!-- 동물 추가 모달 -->
    <div id="animal-add-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">동물 추가</h3>
                                                </div>
                <form id="animal-add-form" class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">동물 종류 *</label>
                            <input type="text" name="animal_type" required placeholder="동물 종류를 입력하세요" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">총 수 *</label>
                            <input type="number" name="total_count" required min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                            </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">암컷 수</label>
                            <input type="number" name="female_count" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                            </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">수컷 수</label>
                            <input type="number" name="male_count" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">생년월일 (DOB)</label>
                            <input type="date" name="dob" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">유전형</label>
                            <select name="genotype" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">선택하세요</option>
                                <option value="wild">wild</option>
                                <option value="hetero">hetero</option>
                                <option value="homo">homo</option>
                            </select>
                                </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">도입일</label>
                            <input type="date" name="introduction_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                </div>
                                                <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">상태</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="유지중">유지중</option>
                                <option value="실험중">실험중</option>
                                <option value="완료">완료</option>
                            </select>
                                                </div>
                                            </div>
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">비고</label>
                        <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="추가 정보를 입력하세요"></textarea>
                </div>
                </form>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button onclick="closeAnimalAddModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                        취소
                    </button>
                    <button onclick="saveNewAnimal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        저장
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
    <!-- 상태 변경 모달 -->
    <div id="status-change-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">동물 상태 변경</h3>
                    <p class="text-sm text-gray-600 mt-1">동물 ID: <span id="status-animal-id"></span></p>
                            </div>
                <form id="status-change-form" class="p-6">
                    <div class="space-y-4">
                                                <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">현재 상태</label>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <span class="text-sm text-gray-900">유지중</span>
                        </div>
                    </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">새 상태 *</label>
                            <select name="new_status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">선택하세요</option>
                                <option value="유지중">유지중</option>
                                <option value="실험중">실험중</option>
                                <option value="완료">완료</option>
                                <option value="폐사">폐사</option>
                                <option value="반출">반출</option>
                            </select>
                </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">변경 사유</label>
                            <textarea name="reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="상태 변경 사유를 입력하세요"></textarea>
                        </div>
                    </div>
                </form>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button onclick="closeStatusChangeModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                        취소
                            </button>
                    <button onclick="saveStatusChange()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        변경
                                                </button>
                                            </div>
                                        </div>
        </div>
    </div>

    <!-- 동물 이동 모달 -->
    <div id="animal-move-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">동물 이동</h3>
                            <p class="text-sm text-gray-600 mt-1">동물 ID: <span id="move-animal-id"></span></p>
                </div>
                        <div class="flex space-x-3">
                            <button onclick="addToCart(document.getElementById('move-animal-id').textContent)" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-lg text-sm flex items-center font-medium">
                                <i class="fas fa-plus-circle mr-2"></i>대기목록 추가
                            </button>
                            <button onclick="showCart()" class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2.5 rounded-lg text-sm flex items-center font-medium">
                                <i class="fas fa-list mr-2"></i>대기목록 보기
                            </button>
                        </div>
                    </div>
                </div>
                <form id="animal-move-form" class="p-6">
                    <div class="space-y-6">
                        <!-- 현재 케이지 정보 -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">현재 케이지</label>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <span class="text-sm text-gray-900">A동 A101 R001-A1 (1x3)</span>
                            </div>
                        </div>

                        <!-- 이동할 케이지 선택 -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">건물 *</label>
                                <select id="building-select" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" onchange="updateRackOptions()">
                                    <option value="">건물을 선택하세요</option>
                                    <option value="A동">A동</option>
                                    <option value="B동">B동</option>
                                    <option value="C동">C동</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">랙 *</label>
                                <select id="rack-select" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" onchange="updateCageOptions()" disabled>
                                    <option value="">먼저 건물을 선택하세요</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">케이지 *</label>
                                <select id="cage-select" name="new_cage" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" disabled>
                                    <option value="">먼저 랙을 선택하세요</option>
                                </select>
                            </div>
                        </div>

                        <!-- 동물 수량 정보 -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">이동할 동물 수량</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">총 수량 *</label>
                                    <input type="number" name="total_count" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="0">
                            </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">암컷 수량 *</label>
                                    <input type="number" name="female_count" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="0">
                            </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">수컷 수량 *</label>
                                    <input type="number" name="male_count" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="0">
                            </div>
                        </div>
                            <div class="mt-3">
                                <label class="block text-sm font-medium text-gray-700 mb-2">동물명 *</label>
                                <input type="text" name="animal_type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="예: C57BL/6NTac, BALB/c, ICR 등">
                        </div>
                    </div>

                        <!-- 이동 사유 -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">이동 사유</label>
                            <textarea name="move_reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="이동 사유를 입력하세요"></textarea>
                        </div>
                                            </div>
                </form>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-4">
                    <button onclick="closeAnimalMoveModal()" class="px-6 py-3 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 font-medium">
                        취소
                                            </button>
                    <button onclick="saveAnimalMove()" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        이동
                                                </button>
                                            </div>
            </div>
                        </div>
                    </div>


    <!-- 새 메시지 작성 모달 -->
    <div id="new-message-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">새 메시지 작성</h3>
                </div>
                <form id="new-message-form" class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">수신자 선택 *</label>
                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <input type="radio" name="recipient_type" value="iacuc" id="recipient_iacuc" class="mr-2" checked>
                                    <label for="recipient_iacuc" class="text-sm text-gray-700">특정 동물실험승인번호 참여자</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" name="recipient_type" value="individual" id="recipient_individual" class="mr-2">
                                    <label for="recipient_individual" class="text-sm text-gray-700">개별 사용자</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" name="recipient_type" value="all" id="recipient_all" class="mr-2">
                                    <label for="recipient_all" class="text-sm text-gray-700">전체 사용자</label>
                                </div>
                            </div>
                        </div>

                        <div id="iacuc-selection" class="recipient-option">
                            <label class="block text-sm font-medium text-gray-700 mb-2">동물실험승인번호 선택 *</label>
                            <select name="iacuc_number" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">선택하세요</option>
                                <option value="IACUC-2024-001">IACUC-2024-001: 알츠하이머 치료제 개발 연구</option>
                                <option value="IACUC-2024-002">IACUC-2024-002: 당뇨병 치료제 효능 평가</option>
                                <option value="IACUC-2024-003">IACUC-2024-003: 암 치료제 개발 연구</option>
                                <option value="IACUC-2024-004">IACUC-2024-004: 신경퇴행성 질환 연구</option>
                            </select>
                        </div>

                        <div id="individual-selection" class="recipient-option hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">사용자 선택 *</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="recipients[]" value="user1" class="mr-2">
                                    <span class="text-sm text-gray-700">사용자1</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="recipients[]" value="user2" class="mr-2">
                                    <span class="text-sm text-gray-700">사용자2</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="recipients[]" value="user3" class="mr-2">
                                    <span class="text-sm text-gray-700">사용자3</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="recipients[]" value="user4" class="mr-2">
                                    <span class="text-sm text-gray-700">사용자4</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">제목 *</label>
                            <input type="text" name="subject" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="메시지 제목을 입력하세요">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">메시지 내용 *</label>
                            <textarea name="message" required rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="메시지 내용을 입력하세요"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">첨부파일</label>
                            <input type="file" name="attachments[]" multiple class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">여러 파일을 선택할 수 있습니다. (최대 10MB)</p>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="send_email" id="send_email" class="mr-2">
                            <label for="send_email" class="text-sm text-gray-700">이메일로도 전송</label>
                        </div>
                    </div>
                </form>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button onclick="closeNewMessageModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                        취소
                    </button>
                    <button onclick="sendMessage()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-paper-plane mr-2"></i>전송
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 메시지 스레드 보기 모달 -->
    <div id="message-thread-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900" id="thread-title">메시지 스레드</h3>
                        <button onclick="closeMessageThreadModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <div id="thread-messages" class="space-y-4">
                        <!-- 메시지들이 여기에 동적으로 로드됩니다 -->
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center space-x-2">
                        <input type="text" id="reply-message" placeholder="답장을 입력하세요..." class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <input type="file" id="reply-attachments" class="hidden" multiple onchange="handleReplyAttachmentsChange()">
                        <button onclick="openReplyAttachmentPicker()" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200" title="파일 첨부">
                            <i class="fas fa-paperclip"></i>
                        </button>
                        <button onclick="sendReply()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                    <div id="reply-attachments-summary" class="mt-1 text-xs text-gray-500"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 이동 대기목록: 모달 내 동적 섹션 렌더링 전용 컨테이너 (동적으로 채워짐) -->
    <!-- 패널 제거: 카트는 관리 모달의 동적 섹션으로 렌더링됩니다 -->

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
                                   value="일반사용자">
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
                            <label class="block text-sm font-medium text-gray-700 mb-1">소속</label>
                            <input type="text" id="profile-department" name="department"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="예: 생명과학과">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">직책</label>
                            <input type="text" id="profile-position" name="position"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="예: 연구원, 교수">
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 장바구니 상태 초기화
            updateCartDisplay();
            
            // 개인정보 수정 모달 이벤트 (상단 헤더 클릭)
            const userProfileHeader = document.getElementById('user-profile-header');
            if (userProfileHeader) {
                userProfileHeader.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('사용자 프로필 헤더 클릭됨');
                    const modal = document.getElementById('profile-edit-modal');
                    if (modal) {
                        modal.classList.remove('hidden');
                        console.log('모달 열림');
                    } else {
                        console.log('모달을 찾을 수 없음');
                    }
                });
            } else {
                console.log('사용자 프로필 헤더를 찾을 수 없음');
            }

            document.getElementById('cancel-profile-btn').addEventListener('click', function() {
                document.getElementById('profile-edit-modal').classList.add('hidden');
            });

            document.getElementById('profile-edit-form').addEventListener('submit', function(e) {
                e.preventDefault();
                updateProfile();
            });




            // 전역 함수로 등록
            window.openCageManagement = function(cageId) {
                console.log('openCageManagement 호출됨:', cageId);
                const modal = document.getElementById('cage-management-modal');
                if (modal) {
                    modal.classList.remove('hidden');
                    // 케이지 정보 업데이트
                    const iacucNumber = document.getElementById('cage-iacuc-number');
                    const iacuc = document.getElementById('cage-iacuc');
                    if (iacucNumber) iacucNumber.textContent = cageId;
                    if (iacuc) iacuc.textContent = cageId;
                    console.log('모달 열림 완료');
                } else {
                    console.error('케이지 관리 모달을 찾을 수 없습니다');
                }
            };

            window.closeCageManagement = function() {
                document.getElementById('cage-management-modal').classList.add('hidden');
            };

            // 동적 콘텐츠 섹션 관련 함수들
            function showDynamicContent(title, content) {
                document.getElementById('dynamic-content-title').textContent = title;
                document.getElementById('dynamic-content-body').innerHTML = content;
                document.getElementById('dynamic-content-section').classList.remove('hidden');
            }

            function closeDynamicContent() {
                document.getElementById('dynamic-content-section').classList.add('hidden');
            }

            // 토글 함수들
            window.toggleAnimalAddForm = function() {
                const formElement = document.getElementById('animal-add-form');
                if (formElement) {
                    formElement.classList.toggle('hidden');
                }
            }

            window.toggleCartForm = function() {
                const formElement = document.getElementById('cart-form');
                if (formElement) {
                    formElement.classList.toggle('hidden');
                    if (!formElement.classList.contains('hidden')) {
                        showCart();
                    }
                }
            }

            window.toggleStatusChangeForm = function(animalId) {
                const formElement = document.getElementById('status-change-form-' + animalId);
                if (formElement) {
                    formElement.classList.toggle('hidden');
                }
            }

            window.toggleAnimalMoveForm = function(animalId) {
                const formElement = document.getElementById('animal-move-form-' + animalId);
                if (formElement) {
                    formElement.classList.toggle('hidden');
                }
            }

            window.toggleAnimalEditForm = function(animalId) {
                const formElement = document.getElementById('animal-edit-form-' + animalId);
                if (formElement) {
                    formElement.classList.toggle('hidden');
                }
            }

            // 동적 콘텐츠 표시 함수
            function showDynamicContent(title, content) {
                const titleElement = document.getElementById('dynamic-content-title');
                const contentElement = document.getElementById('dynamic-content-section');
                
                if (titleElement) titleElement.textContent = title;
                if (contentElement) {
                    contentElement.innerHTML = content;
                    contentElement.classList.remove('hidden');
                }
            }

            function closeDynamicContent() {
                const contentElement = document.getElementById('dynamic-content-section');
                if (contentElement) {
                    contentElement.classList.add('hidden');
                }
            }


            window.addNewAnimal = function() {
                const content = `
                    <form id="animal-add-form" onsubmit="handleAnimalAdd(event)">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">동물 종류 *</label>
                                <input type="text" name="animal_type" required placeholder="동물 종류를 입력하세요" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">총 수 *</label>
                                <input type="number" name="total_count" required min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">암컷 수</label>
                                <input type="number" name="female_count" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">수컷 수</label>
                                <input type="number" name="male_count" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">생년월일 (DOB)</label>
                                <input type="date" name="dob" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">유전형</label>
                                <select name="genotype" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">선택하세요</option>
                                    <option value="wild">와일드</option>
                                    <option value="hetero">헤테로</option>
                                    <option value="homo">호모</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeDynamicContent()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                취소
                            </button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-md">
                                추가
                            </button>
                        </div>
                    </form>
                `;
                showDynamicContent('동물 추가', content);
            };

            window.changeAnimalStatus = function(animalId) {
                const content = `
                    <form id="status-change-form" onsubmit="handleStatusChange(event)">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">변경할 상태</label>
                            <select id="new-status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">상태를 선택하세요</option>
                                <option value="maintenance">유지중</option>
                                <option value="production">생산</option>
                                <option value="distribution">분양</option>
                                <option value="self-use">자체사용</option>
                                <option value="disposal">폐기</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">수량</label>
                            <input type="number" id="status-quantity" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">변경 사유</label>
                            <textarea id="status-reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="상태 변경 사유를 입력하세요"></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeDynamicContent()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                취소
                            </button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md">
                                변경
                            </button>
                        </div>
                    </form>
                `;
                showDynamicContent('동물 상태 변경 (ID: ' + animalId + ')', content);
            };

            window.moveAnimal = function(animalId) {
                const content = `
                    <form id="animal-move-form" onsubmit="handleAnimalMove(event)">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">동물명</label>
                                <input type="text" id="move-animal-name" placeholder="예: C57BL/6NTac" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">유전형</label>
                                <select id="move-genotype" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">선택</option>
                                    <option value="wild">와일드</option>
                                    <option value="hetero">헤테로</option>
                                    <option value="homo">호모</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">이동할 건물</label>
                                <select id="move-building" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">건물을 선택하세요</option>
                                    <option value="L1">L1</option>
                                    <option value="L2">L2</option>
                                    <option value="L3">L3</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">이동할 방</label>
                                <select id="move-room" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">방을 선택하세요</option>
                                    <option value="201">201</option>
                                    <option value="202">202</option>
                                    <option value="203">203</option>
                                    <option value="204">204</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">이동할 랙</label>
                                <select id="move-rack" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">랙을 선택하세요</option>
                                    <option value="사용자1-1">사용자1-1</option>
                                    <option value="사용자1-2">사용자1-2</option>
                                    <option value="사용자1-3">사용자1-3</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">케이지 위치</label>
                                <div class="flex space-x-2">
                                    <input type="number" id="move-cage-row" min="1" max="10" placeholder="행" class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <span class="flex items-center text-gray-500">×</span>
                                    <input type="number" id="move-cage-col" min="1" max="10" placeholder="열" class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">총 수</label>
                                <input type="number" id="move-quantity" min="1" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">암컷 수</label>
                                <input type="number" id="move-quantity-female" min="0" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">수컷 수</label>
                                <input type="number" id="move-quantity-male" min="0" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">이동 사유</label>
                            <textarea id="move-reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="이동 사유를 입력하세요"></textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeDynamicContent()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                취소
                            </button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md">
                                이동
                            </button>
                        </div>
                    </form>
                `;
                showDynamicContent('동물 이동 (ID: ' + animalId + ')', content);
            };

            // 폼 제출 핸들러 함수들
            window.handleAnimalAdd = function(event) {
                event.preventDefault();
                const formData = new FormData(event.target);
                const animalData = Object.fromEntries(formData.entries());
                
                // 암컷 + 수컷 = 총 수량 검증
                const female = parseInt(animalData.female_count) || 0;
                const male = parseInt(animalData.male_count) || 0;
                const total = parseInt(animalData.total_count) || 0;
                
                if (female + male !== total) {
                    alert('암컷 수량과 수컷 수량의 합이 총 수량과 일치하지 않습니다.');
                    return;
                }
                
                console.log('동물 추가:', animalData);
                alert('동물이 성공적으로 추가되었습니다!');
                
                // 폼 리셋 및 닫기
                event.target.reset();
                toggleAnimalAddForm();
            }

            window.handleAnimalEdit = function(event) {
                event.preventDefault();
                const formData = new FormData(event.target);
                const animalData = Object.fromEntries(formData.entries());
                
                console.log('동물 편집:', animalData);
                alert('동물이 성공적으로 편집되었습니다!');
                
                // 폼 리셋 및 닫기
                event.target.reset();
                toggleAnimalEditForm();
            }

            window.handleStatusChange = function(event, animalId) {
                event.preventDefault();
                const formData = new FormData(event.target);
                const data = Object.fromEntries(formData.entries());
                
                if (!data.new_status || !data.quantity) {
                    alert('상태와 수량을 모두 입력해주세요.');
                    return;
                }
                
                console.log('상태 변경:', data, 'Animal ID:', animalId);
                alert('동물 상태가 성공적으로 변경되었습니다!');
                
                // 폼 리셋 및 닫기
                event.target.reset();
                toggleStatusChangeForm(animalId);
            }

            window.handleAnimalMove = function(event, animalId) {
                event.preventDefault();
                const formData = new FormData(event.target);
                const moveData = Object.fromEntries(formData.entries());
                
                // 암컷 + 수컷 = 총 수량 검증
                const female = parseInt(moveData.female_quantity) || 0;
                const male = parseInt(moveData.male_quantity) || 0;
                const total = parseInt(moveData.total_quantity) || 0;
                
                if (female + male !== total) {
                    alert('암컷 수량과 수컷 수량의 합이 총 수량과 일치해야 합니다.');
                    return;
                }
                
                console.log('동물 이동:', moveData, 'Animal ID:', animalId);
                alert('동물이 성공적으로 이동되었습니다!');
                
                // 폼 리셋 및 닫기
                event.target.reset();
                toggleAnimalMoveForm(animalId);
            }

            window.addToCart = function(animalId) {
                // 대기목록에 동물 추가
                const cart = JSON.parse(localStorage.getItem('animalCart') || '[]');
                
                // 중복 확인
                if (cart.find(item => item.id === animalId)) {
                    alert('이미 대기목록에 있는 동물입니다.');
                    return;
                }
                
                // 상세 정보 입력을 위한 프롬프트
                const animalType = prompt('동물명을 입력하세요:', 'C57BL/6NTac');
                if (!animalType) {
                    alert('동물명을 입력해주세요.');
                    return;
                }
                
                const totalCount = prompt('총 수량을 입력하세요:', '1');
                if (!totalCount || totalCount < 1) {
                    alert('총 수량을 1마리 이상 입력해주세요.');
                    return;
                }
                
                const femaleCount = prompt('암컷 수량을 입력하세요:', '0');
                if (femaleCount === null) return;
                
                const maleCount = prompt('수컷 수량을 입력하세요:', '0');
                if (maleCount === null) return;
                
                const total = parseInt(totalCount);
                const female = parseInt(femaleCount || 0);
                const male = parseInt(maleCount || 0);
                
                if (female + male !== total) {
                    alert('암컷 수량과 수컷 수량의 합이 총 수량과 일치해야 합니다.');
                    return;
                }
                
                const animalData = {
                    id: animalId,
                    type: animalType,
                    currentCage: 'A동 A101 R001-A1 (1x3)',
                    totalCount: total,
                    femaleCount: female,
                    maleCount: male,
                    addedAt: new Date().toLocaleString()
                };
                
                cart.push(animalData);
                localStorage.setItem('animalCart', JSON.stringify(cart));
                updateCartDisplay();
                alert(`${animalId} 동물이 이동 대기목록에 추가되었습니다.\n총 ${total}마리 (암컷 ${female}마리, 수컷 ${male}마리)`);
            };

            window.showCart = function() {
                const cart = JSON.parse(localStorage.getItem('animalCart') || '[]');
                const itemsHtml = cart.length === 0
                    ? '<div class="text-center text-gray-500 py-8">대기목록이 비어있습니다.</div>'
                    : cart.map(animal => `
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex-1 grid grid-cols-1 md:grid-cols-5 gap-3">
                                <div>
                                    <div class="font-medium text-gray-900 text-sm">${animal.id}</div>
                                    <div class="text-xs text-gray-500">${animal.type}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-600">현재 위치</div>
                                    <div class="text-sm font-medium text-gray-900">${animal.currentCage}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-600">총 수량</div>
                                    <div class="text-sm text-blue-600 font-medium">${animal.totalCount || 1}마리</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-600">성별</div>
                                    <div class="text-sm text-gray-700">${animal.femaleCount !== undefined ? `암컷 ${animal.femaleCount}마리, 수컷 ${animal.maleCount || 0}마리` : '미분류'}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-600">추가 시간</div>
                                    <div class="text-xs text-gray-400">${animal.addedAt}</div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-1 ml-3">
                                <button onclick="editCartItem('${animal.id}')" class="text-blue-600 hover:text-blue-800 p-1" title="편집">
                                    <i class="fas fa-edit text-sm"></i>
                                </button>
                                <button onclick="removeFromCart('${animal.id}')" class="text-red-600 hover:text-red-800 p-1" title="삭제">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </div>
                        </div>
                    `).join('');

                const content = `
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-semibold text-gray-800">동물 이동 대기목록</h4>
                        <div class="text-sm text-gray-600">총 <span id="cart-total-count">${cart.length}</span>마리 선택됨</div>
                    </div>
                    <div class="space-y-2" id="cart-list">${itemsHtml}</div>
                    <div class="flex justify-end space-x-3 mt-4">
                        <button onclick="clearCart(); showCart();" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                            전체 삭제
                        </button>
                        <button onclick="processCart(); toggleCartForm();" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            일괄 처리
                        </button>
                    </div>
                `;
                // cart-content div에 내용 표시
                const cartContent = document.getElementById('cart-content');
                if (cartContent) {
                    cartContent.innerHTML = content;
                }
                updateCartDisplay();
            };

            window.removeFromCart = function(animalId) {
                const cart = JSON.parse(localStorage.getItem('animalCart') || '[]');
                const updatedCart = cart.filter(item => item.id !== animalId);
                localStorage.setItem('animalCart', JSON.stringify(updatedCart));
                updateCartDisplay();
            };

            window.clearCart = function() {
                if (confirm('대기목록을 비우시겠습니까?')) {
                    localStorage.removeItem('animalCart');
                    updateCartDisplay();
                }
            };

            // 패널 제거로 더 이상 사용하지 않음
            window.closeCartPanel = function() { closeDynamicContent(); };

            // 패널 토글 제거
            window.toggleCartPanel = function() {};

            window.processCart = function() {
                const cart = JSON.parse(localStorage.getItem('animalCart') || '[]');
                if (cart.length === 0) {
                    alert('대기목록이 비어있습니다.');
                    return;
                }
                
                // 실제로는 서버에 전송해야 함
                alert(`${cart.length}마리의 동물이 일괄 처리되었습니다.`);
                localStorage.removeItem('animalCart');
                updateCartDisplay();
                closeDynamicContent();
            };

            window.editCartItem = function(animalId) {
                const cart = JSON.parse(localStorage.getItem('animalCart') || '[]');
                const animal = cart.find(item => item.id === animalId);
                if (!animal) return;
                
                const newTotalCount = prompt('총 수량을 입력하세요:', animal.totalCount || 1);
                if (newTotalCount === null) return;
                
                const newFemaleCount = prompt('암컷 수량을 입력하세요:', animal.femaleCount || 0);
                if (newFemaleCount === null) return;
                
                const newMaleCount = prompt('수컷 수량을 입력하세요:', animal.maleCount || 0);
                if (newMaleCount === null) return;
                
                // 업데이트
                animal.totalCount = parseInt(newTotalCount) || 1;
                animal.femaleCount = parseInt(newFemaleCount) || 0;
                animal.maleCount = parseInt(newMaleCount) || 0;
                
                localStorage.setItem('animalCart', JSON.stringify(cart));
                updateCartDisplay();
                alert('동물 정보가 수정되었습니다.');
            };

            // 메시지 스레드 토글
            window.toggleThread = function(buttonEl) {
                const thread = buttonEl.closest('.message-thread');
                if (!thread) return;
                const sections = Array.from(thread.querySelectorAll('.thread-content'));
                if (sections.length === 0) return;

                const icon = buttonEl.querySelector('i');
                const isExpanded = icon && icon.classList.contains('fa-chevron-up');

                if (isExpanded) {
                    // Collapse: show only the first message section
                    sections.forEach((section, idx) => {
                        if (idx === 0) section.classList.remove('hidden');
                        else section.classList.add('hidden');
                    });
                    if (icon) {
                        icon.classList.remove('fa-chevron-up');
                        icon.classList.add('fa-chevron-down');
                    }
                } else {
                    // Expand: show all sections
                    sections.forEach(section => section.classList.remove('hidden'));
                    if (icon) {
                        icon.classList.remove('fa-chevron-down');
                        icon.classList.add('fa-chevron-up');
                    }
                }
            }

            function updateCartDisplay() {
                const cart = JSON.parse(localStorage.getItem('animalCart') || '[]');
                const cartList = document.getElementById('cart-list');
                const cartCount = document.getElementById('cart-count');
                const cartTotalCount = document.getElementById('cart-total-count');
                
                if (cartCount) cartCount.textContent = cart.length;
                if (cartTotalCount) cartTotalCount.textContent = cart.length;
                
                if (cart.length === 0) {
                    if (cartList) cartList.innerHTML = '<div class="text-center text-gray-500 py-8">대기목록이 비어있습니다.</div>';
                    return;
                }
                
                if (!cartList) return;
                cartList.innerHTML = cart.map(animal => `
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200 hover:bg-gray-100 transition-colors">
                        <div class="flex-1 grid grid-cols-1 md:grid-cols-5 gap-3">
                            <div>
                                <div class="font-medium text-gray-900 text-sm">${animal.id}</div>
                                <div class="text-xs text-gray-500">${animal.type}</div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-600">현재 위치</div>
                                <div class="text-sm font-medium text-gray-900">${animal.currentCage}</div>
                        </div>
                            <div>
                                <div class="text-xs text-gray-600">총 수량</div>
                                <div class="text-sm text-blue-600 font-medium">${animal.totalCount || 1}마리</div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-600">성별</div>
                                <div class="text-sm text-gray-700">
                                    ${animal.femaleCount !== undefined ? `암컷 ${animal.femaleCount}마리, 수컷 ${animal.maleCount || 0}마리` : '미분류'}
                                </div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-600">추가 시간</div>
                                <div class="text-xs text-gray-400">${animal.addedAt}</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-1 ml-3">
                            <button onclick="editCartItem('${animal.id}')" class="text-blue-600 hover:text-blue-800 p-1" title="편집">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <button onclick="removeFromCart('${animal.id}')" class="text-red-600 hover:text-red-800 p-1" title="삭제">
                                <i class="fas fa-trash text-sm"></i>
                        </button>
                        </div>
                    </div>
                `).join('');
            }


            window.editAnimal = function(animalId) {
                alert(`${animalId} 동물 편집 기능을 구현합니다.`);
            };

            window.deleteAnimal = function(animalId) {
                if (confirm(`정말로 ${animalId} 동물을 삭제하시겠습니까?`)) {
                    alert(`${animalId} 동물이 삭제되었습니다.`);
                }
            };

            // 건물 → 랙 → 케이지 선택 함수들
            window.updateRackOptions = function() {
                const buildingSelect = document.getElementById('building-select');
                const rackSelect = document.getElementById('rack-select');
                const cageSelect = document.getElementById('cage-select');
                
                // 랙과 케이지 선택 초기화
                rackSelect.innerHTML = '<option value="">먼저 건물을 선택하세요</option>';
                cageSelect.innerHTML = '<option value="">먼저 랙을 선택하세요</option>';
                rackSelect.disabled = true;
                cageSelect.disabled = true;
                
                if (buildingSelect.value) {
                    rackSelect.disabled = false;
                    rackSelect.innerHTML = '<option value="">랙을 선택하세요</option>';
                    
                    // 건물별 랙 옵션 추가
                    const rackOptions = {
                        'A동': [
                            { value: 'A101-R001', text: 'A101 R001' },
                            { value: 'A101-R002', text: 'A101 R002' },
                            { value: 'A102-R001', text: 'A102 R001' },
                            { value: 'A102-R002', text: 'A102 R002' }
                        ],
                        'B동': [
                            { value: 'B101-R001', text: 'B101 R001' },
                            { value: 'B101-R002', text: 'B101 R002' },
                            { value: 'B102-R001', text: 'B102 R001' }
                        ],
                        'C동': [
                            { value: 'C101-R001', text: 'C101 R001' },
                            { value: 'C101-R002', text: 'C101 R002' }
                        ]
                    };
                    
                    const options = rackOptions[buildingSelect.value] || [];
                    options.forEach(option => {
                        const optionElement = document.createElement('option');
                        optionElement.value = option.value;
                        optionElement.textContent = option.text;
                        rackSelect.appendChild(optionElement);
                    });
                }
            };
            
            window.updateCageOptions = function() {
                const rackSelect = document.getElementById('rack-select');
                const cageSelect = document.getElementById('cage-select');
                
                // 케이지 선택 초기화
                cageSelect.innerHTML = '<option value="">먼저 랙을 선택하세요</option>';
                cageSelect.disabled = true;
                
                if (rackSelect.value) {
                    cageSelect.disabled = false;
                    cageSelect.innerHTML = '<option value="">케이지를 선택하세요</option>';
                    
                    // 랙별 케이지 옵션 추가
                    const cageOptions = {
                        'A101-R001': [
                            { value: 'A101-R001-A1', text: 'A101 R001-A1 (1x3)' },
                            { value: 'A101-R001-A2', text: 'A101 R001-A2 (2x3)' },
                            { value: 'A101-R001-A3', text: 'A101 R001-A3 (3x3)' }
                        ],
                        'A101-R002': [
                            { value: 'A101-R002-B1', text: 'A101 R002-B1 (1x2)' },
                            { value: 'A101-R002-B2', text: 'A101 R002-B2 (2x2)' }
                        ],
                        'A102-R001': [
                            { value: 'A102-R001-C1', text: 'A102 R001-C1 (1x4)' },
                            { value: 'A102-R001-C2', text: 'A102 R001-C2 (2x4)' }
                        ],
                        'A102-R002': [
                            { value: 'A102-R002-D1', text: 'A102 R002-D1 (1x3)' },
                            { value: 'A102-R002-D2', text: 'A102 R002-D2 (2x3)' }
                        ],
                        'B101-R001': [
                            { value: 'B101-R001-E1', text: 'B101 R001-E1 (1x5)' },
                            { value: 'B101-R001-E2', text: 'B101 R001-E2 (2x5)' }
                        ],
                        'B101-R002': [
                            { value: 'B101-R002-F1', text: 'B101 R002-F1 (1x4)' },
                            { value: 'B101-R002-F2', text: 'B101 R002-F2 (2x4)' }
                        ],
                        'B102-R001': [
                            { value: 'B102-R001-G1', text: 'B102 R001-G1 (1x3)' },
                            { value: 'B102-R001-G2', text: 'B102 R001-G2 (2x3)' }
                        ],
                        'C101-R001': [
                            { value: 'C101-R001-H1', text: 'C101 R001-H1 (1x6)' },
                            { value: 'C101-R001-H2', text: 'C101 R001-H2 (2x6)' }
                        ],
                        'C101-R002': [
                            { value: 'C101-R002-I1', text: 'C101 R002-I1 (1x4)' },
                            { value: 'C101-R002-I2', text: 'C101 R002-I2 (2x4)' }
                        ]
                    };
                    
                    const options = cageOptions[rackSelect.value] || [];
                    options.forEach(option => {
                        const optionElement = document.createElement('option');
                        optionElement.value = option.value;
                        optionElement.textContent = option.text;
                        cageSelect.appendChild(optionElement);
                    });
                }
            };

            // 동물 이동 함수
            window.saveAnimalMove = function() {
                const form = document.getElementById('animal-move-form');
                const formData = new FormData(form);
                
                // 필수 필드 검증
                if (!formData.get('new_cage')) {
                    alert('이동할 케이지를 선택해주세요.');
                    return;
                }
                
                if (!formData.get('total_count') || formData.get('total_count') < 1) {
                    alert('총 수량을 1마리 이상 입력해주세요.');
                    return;
                }
                
                if (!formData.get('animal_type')) {
                    alert('동물명을 입력해주세요.');
                    return;
                }
                
                const totalCount = parseInt(formData.get('total_count'));
                const femaleCount = parseInt(formData.get('female_count') || 0);
                const maleCount = parseInt(formData.get('male_count') || 0);
                
                // 암컷 + 수컷 수량이 총 수량과 일치하는지 확인
                if (femaleCount + maleCount !== totalCount) {
                    alert('암컷 수량과 수컷 수량의 합이 총 수량과 일치해야 합니다.');
                    return;
                }
                
                // 이동 정보 표시
                const moveInfo = `
                    동물 이동 완료:
                    - 동물 종류: ${formData.get('animal_type')}
                    - 총 수량: ${totalCount}마리
                    - 암컷: ${femaleCount}마리, 수컷: ${maleCount}마리
                    - 이동할 케이지: ${formData.get('new_cage')}
                    - 이동 사유: ${formData.get('move_reason') || '없음'}
                `;
                
                alert(moveInfo);
                closeAnimalMoveModal();
                form.reset();
            };


            // 메시지 관련 함수들
            window.showMessages = function() {
                document.getElementById('messages-section').classList.remove('hidden');
                document.getElementById('cage-list-container').classList.add('hidden');
                document.getElementById('my-experiments-section').classList.add('hidden');
                
                // 사이드바 활성화
                document.querySelectorAll('.sidebar-link').forEach(link => {
                    link.classList.remove('active');
                });
                event.target.classList.add('active');
            };

            window.showNewMessageModal = function() {
                document.getElementById('new-message-modal').classList.remove('hidden');
            };

            window.closeNewMessageModal = function() {
                document.getElementById('new-message-modal').classList.add('hidden');
                document.getElementById('new-message-form').reset();
            };

            window.replyToMessage = function(iacucNumber) {
                document.getElementById('new-message-modal').classList.remove('hidden');
                document.getElementById('recipient_iacuc').checked = true;
                document.querySelector('select[name="iacuc_number"]').value = iacucNumber;
                updateRecipientOptions();
            };

            window.viewMessageThread = function(iacucNumber) {
                document.getElementById('message-thread-modal').classList.remove('hidden');
                document.getElementById('thread-title').textContent = `${iacucNumber} 메시지 스레드`;
                loadMessageThread(iacucNumber);
            };

            window.closeMessageThreadModal = function() {
                document.getElementById('message-thread-modal').classList.add('hidden');
            };

            window.sendMessage = function() {
                const form = document.getElementById('new-message-form');
                const formData = new FormData(form);
                
                // 유효성 검사
                if (!formData.get('subject') || !formData.get('message')) {
                    alert('제목과 메시지 내용을 입력해주세요.');
                    return;
                }
                
                const recipientType = formData.get('recipient_type');
                if (recipientType === 'iacuc' && !formData.get('iacuc_number')) {
                    alert('동물실험승인번호를 선택해주세요.');
                    return;
                }
                
                if (recipientType === 'individual') {
                    const recipients = formData.getAll('recipients[]');
                    if (recipients.length === 0) {
                        alert('최소 한 명의 사용자를 선택해주세요.');
                        return;
                    }
                }
                
                // 메시지 전송 시뮬레이션
                const messageInfo = {
                    recipientType: recipientType,
                    iacucNumber: formData.get('iacuc_number'),
                    recipients: formData.getAll('recipients[]'),
                    subject: formData.get('subject'),
                    message: formData.get('message'),
                    sendEmail: formData.get('send_email') === 'on'
                };
                
                console.log('메시지 전송:', messageInfo);
                alert('메시지가 전송되었습니다.');
                closeNewMessageModal();
            };

            window.sendReply = function() {
                const replyText = document.getElementById('reply-message').value;
                if (!replyText.trim()) {
                    alert('답장 내용을 입력해주세요.');
                    return;
                }
                
                // 답장 전송 시뮬레이션
                const files = Array.from((document.getElementById('reply-attachments') || { files: [] }).files || []);
                console.log('답장 전송:', replyText, '첨부파일:', files.map(f => f.name));
                alert('답장이 전송되었습니다.');
                document.getElementById('reply-message').value = '';
                const input = document.getElementById('reply-attachments');
                if (input) input.value = '';
                const sum = document.getElementById('reply-attachments-summary');
                if (sum) sum.textContent = '';
            };

            window.openReplyAttachmentPicker = function() {
                const input = document.getElementById('reply-attachments');
                if (input) input.click();
            }

            window.handleReplyAttachmentsChange = function() {
                const input = document.getElementById('reply-attachments');
                const summary = document.getElementById('reply-attachments-summary');
                if (!input || !summary) return;
                const files = Array.from(input.files || []);
                if (files.length === 0) {
                    summary.textContent = '';
                    return;
                }
                const names = files.map(f => `${f.name} (${Math.round(f.size/1024)}KB)`).join(', ');
                summary.textContent = `첨부: ${names}`;
            }

            window.filterMessages = function() {
                const iacucFilter = document.getElementById('message-filter').value;
                const userFilter = document.getElementById('user-filter').value;
                
                const messageThreads = document.querySelectorAll('.message-thread');
                messageThreads.forEach(thread => {
                    let show = true;
                    
                    if (iacucFilter !== 'all') {
                        const threadIacuc = thread.getAttribute('data-iacuc');
                        if (threadIacuc !== iacucFilter) {
                            show = false;
                        }
                    }
                    
                    if (userFilter !== 'all') {
                        const participants = thread.querySelector('p.text-sm.text-gray-600').textContent;
                        if (!participants.includes(userFilter.replace('user', '사용자'))) {
                            show = false;
                        }
                    }
                    
                    thread.style.display = show ? 'block' : 'none';
                });
            };





            function updateRecipientOptions() {
                const recipientType = document.querySelector('input[name="recipient_type"]:checked').value;
                const iacucSelection = document.getElementById('iacuc-selection');
                const individualSelection = document.getElementById('individual-selection');
                
                if (recipientType === 'iacuc') {
                    iacucSelection.classList.remove('hidden');
                    individualSelection.classList.add('hidden');
                } else if (recipientType === 'individual') {
                    iacucSelection.classList.add('hidden');
                    individualSelection.classList.remove('hidden');
                } else {
                    iacucSelection.classList.add('hidden');
                    individualSelection.classList.add('hidden');
                }
            }

            function loadMessageThread(iacucNumber) {
                const threadMessages = document.getElementById('thread-messages');
                
                // 샘플 메시지 데이터
                const sampleMessages = {
                    'IACUC-2024-001': [
                        {
                            sender: '사용자1',
                            time: '2024-01-15 14:30',
                            content: '실험 진행 상황에 대해 논의하고 싶습니다. 동물 상태가 예상과 다르게 나타나고 있어요.',
                            attachments: ['실험데이터.xlsx']
                        },
                        {
                            sender: '사용자2',
                            time: '2024-01-15 15:45',
                            content: '데이터를 확인해보니 정상 범위 내에 있는 것 같습니다. 추가 모니터링이 필요할 것 같아요.',
                            attachments: []
                        },
                        {
                            sender: '사용자3',
                            time: '2024-01-15 16:20',
                            content: '동의합니다. 다음 주까지 계속 관찰해보겠습니다. 추가 데이터가 필요하면 말씀해주세요.',
                            attachments: []
                        },
                        {
                            sender: '사용자1',
                            time: '2024-01-15 17:10',
                            content: '감사합니다. 그럼 매일 오전 9시에 상태 보고를 드리겠습니다.',
                            attachments: []
                        }
                    ],
                    'IACUC-2024-002': [
                        {
                            sender: '사용자2',
                            time: '2024-01-14 09:15',
                            content: '실험 결과 보고서를 첨부했습니다. 검토 부탁드립니다.',
                            attachments: ['실험결과보고서.pdf']
                        },
                        {
                            sender: '사용자4',
                            time: '2024-01-14 11:30',
                            content: '보고서 검토 완료했습니다. 결과가 매우 인상적이네요. 다음 단계 진행해도 될 것 같습니다.',
                            attachments: []
                        },
                        {
                            sender: '사용자2',
                            time: '2024-01-14 14:20',
                            content: '감사합니다. 그럼 다음 주부터 2단계 실험을 시작하겠습니다.',
                            attachments: ['2단계실험계획서.docx']
                        }
                    ],
                    'IACUC-2024-003': [
                        {
                            sender: '사용자3',
                            time: '2024-01-12 16:20',
                            content: '새로운 실험 프로토콜에 대한 승인이 필요합니다. 검토해주세요.',
                            attachments: ['프로토콜수정안.docx']
                        },
                        {
                            sender: '사용자1',
                            time: '2024-01-13 10:15',
                            content: '프로토콜을 검토했습니다. 몇 가지 수정사항이 있어서 피드백을 첨부했습니다.',
                            attachments: ['피드백_프로토콜.pdf']
                        },
                        {
                            sender: '사용자3',
                            time: '2024-01-13 15:30',
                            content: '피드백 감사합니다. 수정된 프로토콜을 다시 제출하겠습니다.',
                            attachments: []
                        },
                        {
                            sender: '사용자1',
                            time: '2024-01-14 09:45',
                            content: '수정된 프로토콜을 검토했습니다. 이제 승인 가능합니다.',
                            attachments: ['승인서.pdf']
                        }
                    ],
                    'IACUC-2024-004': [
                        {
                            sender: '사용자4',
                            time: '2024-01-15 10:30',
                            content: '윤리위원회 심사 결과가 나왔습니다. 몇 가지 보완사항이 있어서 공유드립니다.',
                            attachments: ['윤리위원회심사결과.pdf']
                        },
                        {
                            sender: '사용자2',
                            time: '2024-01-15 12:45',
                            content: '검토해보겠습니다. 보완사항에 대해 논의가 필요할 것 같습니다.',
                            attachments: []
                        },
                        {
                            sender: '사용자1',
                            time: '2024-01-15 14:20',
                            content: '보완사항을 확인했습니다. 다음 주까지 수정하여 재제출하겠습니다.',
                            attachments: []
                        }
                    ],
                    'IACUC-2024-005': [
                        {
                            sender: '사용자1',
                            time: '2024-01-15 16:30',
                            content: '긴급상황입니다. 실험 중 예상치 못한 부작용이 발생했습니다. 즉시 대응이 필요합니다.',
                            attachments: ['긴급상황보고서.pdf']
                        },
                        {
                            sender: '사용자3',
                            time: '2024-01-15 16:45',
                            content: '상황을 파악했습니다. 즉시 동물을 격리하고 추가 모니터링을 시작하겠습니다.',
                            attachments: []
                        },
                        {
                            sender: '사용자4',
                            time: '2024-01-15 17:00',
                            content: '의료진과 상담하여 적절한 치료를 시작했습니다. 상황이 안정화되고 있습니다.',
                            attachments: ['응급처치보고서.pdf']
                        },
                        {
                            sender: '사용자1',
                            time: '2024-01-15 17:30',
                            content: '상황이 안정화되어 다행입니다. 향후 재발 방지를 위한 대책을 논의해야겠습니다.',
                            attachments: []
                        }
                    ],
                    'IACUC-2024-006': [
                        {
                            sender: '사용자2',
                            time: '2024-01-08 14:20',
                            content: '새로운 연구 프로젝트 계획을 공유합니다. 피드백 부탁드립니다.',
                            attachments: ['연구계획서.docx']
                        },
                        {
                            sender: '사용자4',
                            time: '2024-01-09 09:30',
                            content: '계획서를 검토했습니다. 전반적으로 잘 구성되어 있지만 예산 부분에서 조정이 필요할 것 같습니다.',
                            attachments: []
                        },
                        {
                            sender: '사용자2',
                            time: '2024-01-09 15:45',
                            content: '예산 부분을 수정하여 재제출하겠습니다. 다른 의견 있으시면 말씀해주세요.',
                            attachments: ['수정된연구계획서.docx']
                        },
                        {
                            sender: '사용자4',
                            time: '2024-01-10 11:20',
                            content: '수정된 계획서가 훨씬 좋아졌습니다. 승인하겠습니다.',
                            attachments: []
                        }
                    ]
                };
                
                const messages = sampleMessages[iacucNumber] || [];
                threadMessages.innerHTML = messages.map(msg => `
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-medium text-gray-900">${msg.sender}</span>
                            <span class="text-xs text-gray-500">${msg.time}</span>
                        </div>
                        <p class="text-gray-700 mb-2">${msg.content}</p>
                        ${msg.attachments.length > 0 ? `
                            <div class="mt-2">
                                ${msg.attachments.map(file => `
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-2">${file}</span>
                                `).join('')}
                            </div>
                        ` : ''}
                    </div>
                `).join('');
            }

            // 수신자 선택 변경 이벤트
            document.addEventListener('change', function(e) {
                if (e.target.name === 'recipient_type') {
                    updateRecipientOptions();
                }
            });

            // 실험 현황 관련 함수들
            window.showMyExperiments = function() {
                document.getElementById('my-experiments-section').classList.remove('hidden');
                // 케이지 목록은 숨기지 않고 그대로 유지
                
                // 사이드바 메뉴 활성화 상태 변경
                document.querySelectorAll('.sidebar-link').forEach(link => {
                    link.classList.remove('active');
                });
                event.target.classList.add('active');
            };

            window.hideMyExperiments = function() {
                document.getElementById('my-experiments-section').classList.add('hidden');
                // 케이지 목록은 항상 보이도록 유지
                
                // 사이드바 메뉴 활성화 상태 변경
                document.querySelectorAll('.sidebar-link').forEach(link => {
                    link.classList.remove('active');
                });
                document.querySelector('a[href="{{ route("general-user-dashboard") }}"]').classList.add('active');
            };

            // 관리케이지목록 관련 함수들
            window.showCageList = function() {
                document.getElementById('cage-list-section').classList.remove('hidden');
                document.getElementById('cage-list-container').classList.add('hidden');
                
                // 사이드바 메뉴 활성화 상태 변경
                document.querySelectorAll('.sidebar-link').forEach(link => {
                    link.classList.remove('active');
                });
                event.target.classList.add('active');
                
                // 케이지 목록 데이터 로드
                loadCageListData();
            };

            window.hideCageList = function() {
                document.getElementById('cage-list-section').classList.add('hidden');
                document.getElementById('cage-list-container').classList.remove('hidden');
                
                // 사이드바 메뉴 활성화 상태 변경
                document.querySelectorAll('.sidebar-link').forEach(link => {
                    link.classList.remove('active');
                });
                document.querySelector('a[href="{{ route("general-user-dashboard") }}"]').classList.add('active');
            };

            // 케이지 목록 데이터 로드
            function loadCageListData() {
                const cageData = [
                    {
                        iacuc: 'IACUC-2024-001',
                        newAllocation: 'Y',
                        building: 'L1',
                        room: '203',
                        rack: '개나리-2',
                        position: 'A-1',
                        animals: '5/2/3',
                        animalName: 'C57BL/6J',
                        pi: '사용자1'
                    },
                    {
                        iacuc: 'IACUC-2024-001',
                        newAllocation: 'N',
                        building: 'L1',
                        room: '203',
                        rack: '개나리-2',
                        position: 'A-2',
                        animals: '6/3/3',
                        animalName: 'C57BL/6J',
                        pi: '사용자1'
                    },
                    {
                        iacuc: 'IACUC-2024-002',
                        newAllocation: 'Y',
                        building: 'L1',
                        room: '204',
                        rack: '개나리-5',
                        position: 'B-1',
                        animals: '4/2/2',
                        animalName: 'BALB/c',
                        pi: '사용자2'
                    }
                ];

                const tbody = document.getElementById('cage-list-table-body');
                tbody.innerHTML = cageData.map(cage => `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            ${cage.iacuc}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${cage.newAllocation === 'Y' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">
                                ${cage.newAllocation === 'Y' ? '신규' : '기존'}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${cage.building}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${cage.room}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${cage.rack}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${cage.position}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${cage.animals}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${cage.animalName}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${cage.pi}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="openCageManagement('${cage.iacuc}', '${cage.position}')" 
                                    class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-cog mr-1"></i>관리
                            </button>
                        </td>
                    </tr>
                `).join('');
            }

            window.viewExperimentDetail = function(iacucNumber) {
                const modal = document.getElementById('experiment-detail-modal');
                const title = document.getElementById('experiment-modal-title');
                
                // 실험 데이터 설정 (실제로는 서버에서 가져와야 함)
                const experimentData = {
                    'IACUC-2024-001': {
                        title: '알츠하이머 치료제 개발 연구',
                        pi: '사용자1',
                        status: '진행중',
                        startDate: '2024-01-15',
                        endDate: '2024-06-15'
                    },
                    'IACUC-2024-002': {
                        title: '당뇨병 치료제 효능 평가',
                        pi: '사용자2',
                        status: '진행중',
                        startDate: '2024-02-01',
                        endDate: '2024-07-01'
                    },
                    'IACUC-2024-003': {
                        title: '암 치료제 개발 연구',
                        pi: '사용자3',
                        status: '진행중',
                        startDate: '2024-01-20',
                        endDate: '2024-08-20'
                    },
                    'IACUC-2024-004': {
                        title: '신경퇴행성 질환 연구',
                        pi: '사용자4',
                        status: '승인대기',
                        startDate: '2024-03-01',
                        endDate: '2024-09-01'
                    }
                };

                const data = experimentData[iacucNumber];
                if (data) {
                    title.textContent = `실험 상세 정보 - ${iacucNumber}`;
                    document.getElementById('experiment-iacuc').textContent = iacucNumber;
                    document.getElementById('experiment-title').textContent = data.title;
                    document.getElementById('experiment-pi').textContent = data.pi;
                    document.getElementById('experiment-status').textContent = data.status;
                    document.getElementById('experiment-start-date').textContent = data.startDate;
                    document.getElementById('experiment-end-date').textContent = data.endDate;
                    
                    modal.classList.remove('hidden');
                }
            };

            window.closeExperimentDetail = function() {
                document.getElementById('experiment-detail-modal').classList.add('hidden');
            };

            window.viewExperimentCages = function(iacucNumber) {
                // 실험 현황 섹션 숨기기
                document.getElementById('my-experiments-section').classList.add('hidden');
                
                // 케이지 목록이 보이도록 보장
                document.getElementById('cage-list-container').classList.remove('hidden');
                
                // 해당 IACUC 케이지로 스크롤
                const targetElement = document.querySelector(`[data-iacuc="${iacucNumber}"]`);
                if (targetElement) {
                    targetElement.scrollIntoView({ behavior: 'smooth' });
                }
            };

            window.viewExperimentCagesFromDetail = function() {
                closeExperimentDetail();
                const iacucNumber = document.getElementById('experiment-iacuc').textContent;
                viewExperimentCages(iacucNumber);
            };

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
                    const response = await fetch('{{ route("profile.update") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify({
                            name: formData.get('name'),
                            email: formData.get('email'),
                            phone: formData.get('phone'),
                            department: formData.get('department'),
                            position: formData.get('position'),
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
                        document.getElementById('header-user-name').textContent = result.user.name;
                        document.querySelector('#user-profile p').textContent = result.user.name;
                    } else {
                        alert(result.error || '개인정보 수정에 실패했습니다.');
                    }
                } catch (error) {
                    console.error('개인정보 수정 오류:', error);
                    alert('개인정보 수정 중 오류가 발생했습니다.');
                }
            }
        });
    </script>
</body>
</html>
