@extends('dashboard')

@section('title', '윤리관리자 대시보드')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-shield-alt text-red-600 mr-2"></i>윤리관리자 감사 대시보드
            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full ml-2">읽기 전용</span>
        </h3>
    </div>
    <p class="text-sm text-red-600 mb-4">시스템 모니터링 및 감사 전용 - 모든 데이터는 읽기 전용입니다.</p>
    
    <!-- 로그 조회 바로가기 버튼들 -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <!-- 로그 조회 섹션 -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-lg p-6 text-center transition-all duration-300 transform hover:scale-105">
            <a href="{{ route('ethics.audit.system-logs') }}" class="block">
                <i class="fas fa-tasks text-3xl mb-3"></i>
                <h3 class="text-lg font-bold mb-2">작업 로그</h3>
                <p class="text-sm text-blue-100 mb-3">시스템 작업 기록 조회</p>
                <span class="inline-block bg-blue-400 text-blue-900 text-xs px-3 py-1 rounded-full">실시간 모니터링</span>
            </a>
        </div>
        
        <div class="bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-lg p-6 text-center transition-all duration-300 transform hover:scale-105">
            <a href="{{ route('ethics.audit.message-logs') }}" class="block">
                <i class="fas fa-paper-plane text-3xl mb-3"></i>
                <h3 class="text-lg font-bold mb-2">메시지 전송 로그</h3>
                <p class="text-sm text-green-100 mb-3">메시지 전송 기록 조회</p>
                <span class="inline-block bg-green-400 text-green-900 text-xs px-3 py-1 rounded-full">통신 추적</span>
            </a>
        </div>
        
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white rounded-lg p-6 text-center transition-all duration-300 transform hover:scale-105">
            <a href="{{ route('ethics.audit.user-activity') }}" class="block">
                <i class="fas fa-user-chart text-3xl mb-3"></i>
                <h3 class="text-lg font-bold mb-2">사용자 활동 분석</h3>
                <p class="text-sm text-purple-100 mb-3">사용자 활동 패턴 분석</p>
                <span class="inline-block bg-purple-400 text-purple-900 text-xs px-3 py-1 rounded-full">행동 분석</span>
            </a>
        </div>
        
        <!-- 데이터 감사 섹션 -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white rounded-lg p-6 text-center transition-all duration-300 transform hover:scale-105">
            <a href="{{ route('ethics.audit.users') }}" class="block">
                <i class="fas fa-users-cog text-3xl mb-3"></i>
                <h3 class="text-lg font-bold mb-2">사용자 관리 감사</h3>
                <p class="text-sm text-orange-100 mb-3">사용자 정보 및 권한 감사</p>
                <span class="inline-block bg-orange-400 text-orange-900 text-xs px-3 py-1 rounded-full">권한 검토</span>
            </a>
        </div>
        
        <div class="bg-gradient-to-br from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-lg p-6 text-center transition-all duration-300 transform hover:scale-105">
            <a href="{{ route('ethics.audit.animals') }}" class="block">
                <i class="fas fa-paw text-3xl mb-3"></i>
                <h3 class="text-lg font-bold mb-2">동물 관리 감사</h3>
                <p class="text-sm text-red-100 mb-3">동물 정보 및 관리 감사</p>
                <span class="inline-block bg-red-400 text-red-900 text-xs px-3 py-1 rounded-full">동물 복지</span>
            </a>
        </div>
        
        <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white rounded-lg p-6 text-center transition-all duration-300 transform hover:scale-105">
            <a href="{{ route('ethics.audit.messages') }}" class="block">
                <i class="fas fa-comments-alt text-3xl mb-3"></i>
                <h3 class="text-lg font-bold mb-2">메시지 내용 감사</h3>
                <p class="text-sm text-indigo-100 mb-3">메시지 내용 및 스레드 감사</p>
                <span class="inline-block bg-indigo-400 text-indigo-900 text-xs px-3 py-1 rounded-full">내용 검토</span>
            </a>
        </div>
    </div>
    
    <!-- 감사 통계 -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-blue-500 text-white rounded-lg p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h4 class="text-2xl font-bold">{{ $stats['total_work_logs'] }}</h4>
                    <p class="text-blue-100">총 작업 로그</p>
                    <small class="text-blue-200">오늘: {{ $stats['today_work_logs'] }}건</small>
                </div>
                <div class="text-3xl">
                    <i class="fas fa-clipboard-list"></i>
                </div>
            </div>
        </div>
        <div class="bg-green-500 text-white rounded-lg p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h4 class="text-2xl font-bold">{{ $stats['total_messages'] }}</h4>
                    <p class="text-green-100">총 메시지</p>
                    <small class="text-green-200">오늘: {{ $stats['today_messages'] }}건</small>
                </div>
                <div class="text-3xl">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
        </div>
        <div class="bg-blue-600 text-white rounded-lg p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h4 class="text-2xl font-bold">{{ $stats['active_users'] }}</h4>
                    <p class="text-blue-100">활성 사용자</p>
                    <small class="text-blue-200">최근 7일</small>
                </div>
                <div class="text-3xl">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        <div class="bg-yellow-500 text-white rounded-lg p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h4 class="text-2xl font-bold">{{ $stats['total_users'] }}</h4>
                    <p class="text-yellow-100">전체 사용자</p>
                    <small class="text-yellow-200">시스템 등록</small>
                </div>
                <div class="text-3xl">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 최근 로그 및 알림 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 최근 로그 -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-history text-blue-600 mr-2"></i>최근 시스템 활동
            </h4>
            <div class="space-y-3">
                @forelse($recentLogs as $log)
                <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                    <div class="flex-shrink-0">
                        <i class="fas fa-circle text-blue-500 text-xs mt-2"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">{{ $log['message'] }}</p>
                        <p class="text-sm text-gray-500">{{ $log['location'] ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-400">{{ $log['time']->format('Y-m-d H:i:s') }}</p>
                        @if(isset($log['user']))
                        <p class="text-xs text-gray-400">사용자: {{ $log['user'] }}</p>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-sm">최근 활동이 없습니다.</p>
                @endforelse
            </div>
        </div>

        <!-- 알림 및 경고 -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>감사 알림
            </h4>
            <div class="space-y-3">
                @forelse($alerts as $alert)
                <div class="flex items-start space-x-3 p-3 rounded-lg
                    @if($alert['type'] === 'error') bg-red-50 border border-red-200
                    @elseif($alert['type'] === 'warning') bg-yellow-50 border border-yellow-200
                    @else bg-blue-50 border border-blue-200
                    @endif">
                    <div class="flex-shrink-0">
                        @if($alert['type'] === 'error')
                            <i class="fas fa-exclamation-circle text-red-500"></i>
                        @elseif($alert['type'] === 'warning')
                            <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                        @else
                            <i class="fas fa-info-circle text-blue-500"></i>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">{{ $alert['title'] }}</p>
                        <p class="text-sm text-gray-600">{{ $alert['message'] }}</p>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-sm">현재 알림이 없습니다.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 메시지 통계 -->
    @if(isset($messageStats))
    <div class="mt-6 bg-white rounded-lg shadow p-6">
        <h4 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-chart-bar text-green-600 mr-2"></i>메시지 통계
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">{{ $messageStats['total_messages'] }}</div>
                <div class="text-sm text-gray-600">총 메시지</div>
            </div>
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">{{ $messageStats['threads'] }}</div>
                <div class="text-sm text-gray-600">메시지 스레드</div>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <div class="text-2xl font-bold text-purple-600">{{ $messageStats['unread'] }}</div>
                <div class="text-sm text-gray-600">미읽음 메시지</div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection