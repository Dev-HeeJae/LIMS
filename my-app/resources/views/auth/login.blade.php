<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>실험동물 관리 시스템 - 로그인</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Noto Sans KR', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full space-y-8">
        <div class="bg-white p-8 rounded-lg shadow-md">
            <!-- 로고 및 제목 -->
            <div class="text-center mb-8">
                <div class="mx-auto mb-4">
                    <img src="{{ asset('image2.png') }}" alt="LARRc 로고" class="h-20 mx-auto">
                </div>
                <h2 class="text-2xl font-bold text-gray-900">실험동물 관리 시스템</h2>
                <p class="mt-2 text-sm text-gray-600">LIMS (Laboratory Information Management System)</p>
            </div>

            <!-- 로그인 폼 -->
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-md text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                        사용자 ID
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input id="user_id" 
                               name="user_id" 
                               type="text" 
                               required 
                               value="{{ old('user_id') }}"
                               class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="사용자 ID를 입력하세요">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        비밀번호
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="password" 
                               name="password" 
                               type="password" 
                               required 
                               class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="비밀번호를 입력하세요">
                    </div>
                </div>

                <div>
                    <button type="submit" 
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-sign-in-alt text-blue-500 group-hover:text-blue-400"></i>
                        </span>
                        로그인
                    </button>
                </div>
            </form>

            <!-- 비밀번호 찾기 -->
            <div class="mt-6 text-center">
                <a href="#" onclick="showPasswordReset()" class="text-sm text-blue-600 hover:text-blue-500 hover:underline">
                    <i class="fas fa-key mr-1"></i>비밀번호를 잊으셨나요?
                </a>
            </div>

            <!-- 테스트 계정 정보 -->
            <div class="mt-8 p-4 bg-gray-50 rounded-md">
                <h3 class="text-sm font-medium text-gray-700 mb-3">테스트 계정</h3>
                <div class="space-y-2 text-xs text-gray-600">
                    <div class="flex justify-between">
                        <span>관리자:</span>
                        <span class="font-mono">admin / admin</span>
                    </div>
                    <div class="flex justify-between">
                        <span>케이지 관리자:</span>
                        <span class="font-mono">cage_manager / cage_manager</span>
                    </div>
                    <div class="flex justify-between">
                        <span>윤리 관리자:</span>
                        <span class="font-mono">ethics_manager / ethics_manager</span>
                    </div>
                    <div class="flex justify-between">
                        <span>일반사용자:</span>
                        <span class="font-mono">user / user</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 비밀번호 찾기 모달 -->
        <div id="password-reset-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">비밀번호 찾기</h3>
                    </div>
                    <div class="p-6">
                        <form id="password-reset-form">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">사용자 ID</label>
                                <input type="text" id="reset-user-id" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="사용자 ID를 입력하세요">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">이메일</label>
                                <input type="email" id="reset-email" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="등록된 이메일을 입력하세요">
                            </div>
                            <div class="flex justify-end space-x-3">
                                <button type="button" onclick="closePasswordReset()" 
                                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                    취소
                                </button>
                                <button type="submit" 
                                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md">
                                    비밀번호 재설정
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- 푸터 -->
        <div class="text-center text-sm text-gray-500">
            <p>&copy; 2025 실험동물 관리 시스템. All rights reserved.</p>
        </div>
    </div>

    <script>
        // 비밀번호 찾기 모달 표시
        function showPasswordReset() {
            document.getElementById('password-reset-modal').classList.remove('hidden');
        }

        // 비밀번호 찾기 모달 닫기
        function closePasswordReset() {
            document.getElementById('password-reset-modal').classList.add('hidden');
            document.getElementById('password-reset-form').reset();
        }

        // 비밀번호 재설정 폼 제출
        document.getElementById('password-reset-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const userId = document.getElementById('reset-user-id').value;
            const email = document.getElementById('reset-email').value;
            
            if (!userId || !email) {
                alert('사용자 ID와 이메일을 모두 입력해주세요.');
                return;
            }
            
            // 실제 구현에서는 서버로 비밀번호 재설정 요청을 보냄
            console.log('비밀번호 재설정 요청:', { userId, email });
            
            alert('비밀번호 재설정 링크가 이메일로 전송되었습니다.\n\n(실제 구현에서는 이메일 발송 기능이 필요합니다)');
            
            closePasswordReset();
        });

        // 모달 외부 클릭 시 닫기
        document.getElementById('password-reset-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePasswordReset();
            }
        });

        // ESC 키로 모달 닫기
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePasswordReset();
            }
        });
    </script>
</body>
</html>
