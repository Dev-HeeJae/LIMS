<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '윤리관리자') - 실험동물 자원 정보 관리 시스템</title>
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
                <a href="{{ route('messages.index') }}" 
                   class="relative bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-envelope mr-2"></i>
                    메시지
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                </a>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user text-gray-500"></i>
                    <span class="text-sm text-gray-700">{{ session('user_name', '윤리관리자') }}</span>
                    <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">
                        윤리관리자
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
                    <!-- 윤리관리자 메뉴 -->
                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <i class="fas fa-chart-pie mr-2"></i>윤리관리자 대시보드
                    </a>
                    <a href="{{ route('ethics.audit.system-logs') }}" class="sidebar-link">
                        <i class="fas fa-server mr-2"></i>시스템 로그
                    </a>
                    <a href="{{ route('ethics.audit.user-activity') }}" class="sidebar-link">
                        <i class="fas fa-users mr-2"></i>사용자 활동 로그
                    </a>
                    <a href="{{ route('ethics.audit.message-logs') }}" class="sidebar-link">
                        <i class="fas fa-envelope mr-2"></i>메시지 전송 로그
                    </a>
                    <a href="{{ route('ethics.audit.work-logs') }}" class="sidebar-link">
                        <i class="fas fa-tasks mr-2"></i>작업 로그
                    </a>
                    <a href="{{ route('ethics.audit.users') }}" class="sidebar-link">
                        <i class="fas fa-user-shield mr-2"></i>사용자 감사
                    </a>
                    <a href="{{ route('ethics.audit.buildings') }}" class="sidebar-link">
                        <i class="fas fa-building mr-2"></i>건물 감사
                    </a>
                    <a href="{{ route('ethics.audit.animals') }}" class="sidebar-link">
                        <i class="fas fa-paw mr-2"></i>동물 감사
                    </a>
                    <a href="{{ route('general-user-dashboard') }}" class="sidebar-link">
                        <i class="fas fa-user mr-2"></i>일반사용자 대시보드
                    </a>
                    <a href="{{ route('ethics.audit.iacuc') }}" class="sidebar-link">
                        <i class="fas fa-file-medical mr-2"></i>IACUC 감사
                    </a>
                </nav>
                <div id="user-profile" class="p-3 border-t border-gray-600">
                    <p class="font-semibold text-lg">{{ session('user_name', '윤리관리자') }}</p>
                    <p class="text-sm text-gray-300">윤리관리자</p>
                </div>
            </aside>

            <!-- 메인 콘텐츠 -->
            <main class="flex-grow overflow-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // 현재 페이지에 따라 사이드바 메뉴 활성화
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            
            sidebarLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
