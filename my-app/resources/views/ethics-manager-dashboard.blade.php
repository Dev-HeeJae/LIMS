@extends('layouts.ethics')

@section('title', '메시지 기록')
@section('subtitle', '주고받은 모든 메시지 기록을 확인하고 관리할 수 있습니다.')

@section('content')
<div class="p-6">
                    <!-- 신규 메시지 작성 버튼 -->
                    <div class="mb-6">
                        <button onclick="openNewMessage()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-plus mr-2"></i>신규 메시지 작성
                        </button>
                    </div>

                    <!-- 통계 카드 -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-envelope text-blue-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">총 메시지</p>
                                    <p class="text-2xl font-semibold text-gray-900">156</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-envelope-open text-orange-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">읽지 않음</p>
                                    <p class="text-2xl font-semibold text-gray-900">3</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-reply text-green-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">답장 완료</p>
                                    <p class="text-2xl font-semibold text-gray-900">142</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">긴급 메시지</p>
                                    <p class="text-2xl font-semibold text-gray-900">2</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 검색 및 필터 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                        <div class="flex flex-wrap gap-4">
                            <div class="flex-1 min-w-64">
                                <label class="block text-sm font-medium text-gray-700 mb-1">검색</label>
                                <div class="relative">
                                    <input type="text" id="search-input" placeholder="제목, 내용, 발신자로 검색..." 
                                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                </div>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">상태</label>
                                <select id="status-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">전체</option>
                                    <option value="unread">읽지 않음</option>
                                    <option value="read">읽음</option>
                                    <option value="replied">답장 완료</option>
                                    <option value="urgent">긴급</option>
                                </select>
                            </div>
                            <div class="min-w-48">
                                <label class="block text-sm font-medium text-gray-700 mb-1">기간</label>
                                <select id="period-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">전체</option>
                                    <option value="today">오늘</option>
                                    <option value="week">최근 1주</option>
                                    <option value="month">최근 1개월</option>
                                    <option value="year">최근 1년</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button id="search-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                    <i class="fas fa-search mr-2"></i>검색
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 메시지 목록 -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">메시지 목록</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <!-- 메시지 항목들 -->
                            <div class="message-item p-6 hover:bg-gray-50 cursor-pointer" onclick="openMessage(1)">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <span class="status-badge status-urgent">긴급</span>
                                            <h4 class="text-lg font-medium text-gray-900">IACUC 승인 관련 긴급 문의</h4>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">김연구원님이 IACUC-2024-005 승인 관련하여 긴급 문의를 보내셨습니다.</p>
                                        <div class="flex items-center space-x-4 mt-2">
                                            <span class="text-sm text-gray-500">발신자: 김연구원</span>
                                            <span class="text-sm text-gray-500">수신일: 2024-01-20 14:30</span>
                                            <span class="text-sm text-gray-500">첨부파일: 2개</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-paperclip text-gray-400"></i>
                                        <i class="fas fa-chevron-right text-gray-400"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="message-item p-6 hover:bg-gray-50 cursor-pointer" onclick="openMessage(2)">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <span class="status-badge status-unread">읽지 않음</span>
                                            <h4 class="text-lg font-medium text-gray-900">실험 동물 관리 현황 보고</h4>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">이실험원님이 주간 실험 동물 관리 현황을 보고드립니다.</p>
                                        <div class="flex items-center space-x-4 mt-2">
                                            <span class="text-sm text-gray-500">발신자: 이실험원</span>
                                            <span class="text-sm text-gray-500">수신일: 2024-01-19 09:15</span>
                                            <span class="text-sm text-gray-500">첨부파일: 1개</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-paperclip text-gray-400"></i>
                                        <i class="fas fa-chevron-right text-gray-400"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="message-item p-6 hover:bg-gray-50 cursor-pointer" onclick="openMessage(3)">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <span class="status-badge status-replied">답장 완료</span>
                                            <h4 class="text-lg font-medium text-gray-900">윤리위원회 회의 일정 안내</h4>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">다음 주 윤리위원회 회의 일정을 안내드립니다.</p>
                                        <div class="flex items-center space-x-4 mt-2">
                                            <span class="text-sm text-gray-500">발신자: 박관리자</span>
                                            <span class="text-sm text-gray-500">수신일: 2024-01-18 16:45</span>
                                            <span class="text-sm text-gray-500">첨부파일: 0개</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-chevron-right text-gray-400"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="message-item p-6 hover:bg-gray-50 cursor-pointer" onclick="openMessage(4)">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <span class="status-badge status-urgent">긴급</span>
                                            <h4 class="text-lg font-medium text-gray-900">동물 복지 관련 신고</h4>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">최연구원님이 동물 복지 관련 신고를 접수하셨습니다.</p>
                                        <div class="flex items-center space-x-4 mt-2">
                                            <span class="text-sm text-gray-500">발신자: 최연구원</span>
                                            <span class="text-sm text-gray-500">수신일: 2024-01-17 11:20</span>
                                            <span class="text-sm text-gray-500">첨부파일: 3개</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-paperclip text-gray-400"></i>
                                        <i class="fas fa-chevron-right text-gray-400"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="message-item p-6 hover:bg-gray-50 cursor-pointer" onclick="openMessage(5)">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <span class="status-badge status-read">읽음</span>
                                            <h4 class="text-lg font-medium text-gray-900">월간 감사 보고서</h4>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">정감사원님이 1월 월간 감사 보고서를 제출하셨습니다.</p>
                                        <div class="flex items-center space-x-4 mt-2">
                                            <span class="text-sm text-gray-500">발신자: 정감사원</span>
                                            <span class="text-sm text-gray-500">수신일: 2024-01-16 14:00</span>
                                            <span class="text-sm text-gray-500">첨부파일: 1개</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-paperclip text-gray-400"></i>
                                        <i class="fas fa-chevron-right text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 검색 기능
            document.getElementById('search-btn').addEventListener('click', function() {
                const searchTerm = document.getElementById('search-input').value;
                const statusFilter = document.getElementById('status-filter').value;
                const periodFilter = document.getElementById('period-filter').value;
                
                // 실제로는 서버에 검색 요청을 보내고 결과를 업데이트
                alert(`검색어: ${searchTerm}, 상태: ${statusFilter}, 기간: ${periodFilter}`);
            });

            // 검색 입력 필드에서 엔터키 처리
            document.getElementById('search-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    document.getElementById('search-btn').click();
                }
            });
        });

        function openMessage(messageId) {
            // 실제로는 메시지 상세 페이지로 이동
            alert(`메시지 ${messageId}를 열었습니다.`);
        }

        function openNewMessage() {
            // 실제로는 신규 메시지 작성 페이지로 이동
            alert('신규 메시지 작성 페이지로 이동합니다.');
        }
    </script>
@endsection