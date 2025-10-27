<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '실험동물 자원 정보 관리 시스템')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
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
                    <img src="{{ asset('image2.png') }}" alt="LARRc 로고" class="h-12">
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
                    <span class="text-sm text-gray-700">{{ auth()->user()->name ?? '' }}</span>
                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">
                        {{ auth()->user() ? auth()->user()->getRoleDisplayName() : '알 수 없는 역할' }}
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
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt mr-2"></i>대시보드
                    </a>
                    <a href="{{ route('user-management') }}" class="sidebar-link {{ request()->routeIs('user-management') ? 'active' : '' }}">
                        <i class="fas fa-users mr-2"></i>사용자 관리
                    </a>
                    <a href="{{ route('building-management') }}" class="sidebar-link {{ request()->routeIs('building-management') ? 'active' : '' }}">
                        <i class="fas fa-building mr-2"></i>건물 관리
                    </a>
                    <a href="{{ route('room-management') }}" class="sidebar-link {{ request()->routeIs('room-management') ? 'active' : '' }}">
                        <i class="fas fa-home mr-2"></i>룸 관리
                    </a>
                    <a href="{{ route('messages.index') }}" class="sidebar-link {{ request()->routeIs('messages.*') ? 'active' : '' }}">
                        <i class="fas fa-envelope mr-2"></i>메시지 관리
                    </a>
                </nav>
                <div id="user-profile" class="p-3 border-t border-gray-600">
                    <p class="font-semibold text-lg">{{ auth()->user()->name ?? '관리자' }}</p>
                    <p class="text-sm text-gray-300">{{ auth()->user() ? auth()->user()->getRoleDisplayName() : '관리자' }}</p>
                </div>
            </aside>

            <!-- 메인 콘텐츠 -->
            <main class="flex-grow overflow-auto">
                <div class="p-4">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
