<?php

// 전역 초기화(세션 시작 포함)
require_once dirname(__DIR__) . '/config/init_global.inc.php';

// 이미 로그인된 사용자는 대시보드로 리다이렉트
if (isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
    header('Location: ../index.php');
    exit;
}

// DB 설정 파일 포함 (init_global에서 포함되더라도 require_once로 중복 방지)
try {
    require_once dirname(__DIR__) . '/config/database_meekro.php';
    initDB();
} catch (Exception $e) {
    die("데이터베이스 연결 오류: " . $e->getMessage());
}

$error_message = '';
$success_message = '';

// 로그인 처리
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($user_id) || empty($password)) {
        $error_message = '사용자 ID와 비밀번호를 모두 입력해주세요.';
    } else {
        try {
            // 사용자 인증
            $user = authenticateUserMeekro($user_id, $password);
            
            if ($user) {
                // 세션에 사용자 정보 저장
                $_SESSION['authenticated'] = true;
                $_SESSION['user_id'] = $user['MU_ID'];
                $_SESSION['user_name'] = $user['MU_NAME'];
                $_SESSION['user_email'] = $user['MU_EMAIl'];
                $_SESSION['user_phone'] = $user['MU_MP'];
                $_SESSION['user_uid'] = $user['MU_UID'];
                $_SESSION['user_role'] = $user['ML_UID']; // 직책 ID
                
                // 사용자 역할 정보 가져오기
                $roles = getUserRolesMeekro($user['MU_UID']);
                if ($roles) {
                    $_SESSION['role_name'] = $roles['ROLE_NAME'];
                    $_SESSION['is_admin'] = $roles['MU_ADMIN'];
                    $_SESSION['is_cage'] = $roles['MU_CAGE'];
                    $_SESSION['is_ethics'] = $roles['MU_ETHICS'];
                    $_SESSION['is_general'] = $roles['MU_GENERAL'];
                } else {
                    // MU_* 플래그 기반으로 역할 결정 (ADMIN 고정 금지)
                    $isAdmin  = (int)($user['MU_ADMIN'] ?? 0);
                    $isCage   = (int)($user['MU_CAGE'] ?? 0);
                    $isEthics = (int)($user['MU_ETHICS'] ?? 0);
                    $isGeneral= (int)($user['MU_GENERAL'] ?? 0);
                    if ($isAdmin === 1) {
                        $_SESSION['role_name'] = 'ADMIN';
                    } elseif ($isCage === 1) {
                        $_SESSION['role_name'] = '케이지관리자';
                    } elseif ($isEthics === 1) {
                        $_SESSION['role_name'] = '윤리관리자';
                    } else {
                        $_SESSION['role_name'] = '일반사용자';
                        $isGeneral = 1;
                    }
                    $_SESSION['is_admin'] = $isAdmin;
                    $_SESSION['is_cage'] = $isCage;
                    $_SESSION['is_ethics'] = $isEthics;
                    $_SESSION['is_general'] = $isGeneral;
                }
                
                // 마지막 로그인 시간 업데이트
                try {
                    DB::query("UPDATE MOUSE_USERS SET MU_LAST_LOGIN = DATE_FORMAT(NOW(), '%Y%m%d%H%i%s') WHERE MU_UID = %i", $user['MU_UID']);
                } catch (Exception $e) {
                    // 로그인 시간 업데이트 실패해도 로그인은 성공으로 처리
                    error_log("마지막 로그인 시간 업데이트 실패: " . $e->getMessage());
                }
                
                // 역할에 따른 리다이렉트 (중앙 라우터 사용)
                $redirect_url = '../master.php?src=10';
                
                header('Location: ' . $redirect_url);
                exit;
            } else {
                $error_message = '사용자 ID 또는 비밀번호가 올바르지 않습니다.';
            }
        } catch (Exception $e) {
            $error_message = '로그인 중 오류가 발생했습니다.';
        }
    }
}

// 비밀번호 재설정 처리
if (isset($_POST['reset_password'])) {
    $reset_user_id = $_POST['reset_user_id'] ?? '';
    $reset_email = $_POST['reset_email'] ?? '';
    
    if (empty($reset_user_id) || empty($reset_email)) {
        $error_message = '사용자 ID와 이메일을 모두 입력해주세요.';
    } else {
        try {
            initDB();
            
            // 사용자 확인
            $user = DB::queryFirstRow(
                "SELECT * FROM MOUSE_USERS WHERE MU_ID = %s AND MU_EMAIl = %s AND MU_STTS = 1",
                $reset_user_id, $reset_email
            );
            
            if ($user) {
                $success_message = '비밀번호 재설정 링크가 이메일로 전송되었습니다.';
                // 실제 구현에서는 이메일 발송 기능 추가
            } else {
                $error_message = '사용자 ID와 이메일이 일치하지 않습니다.';
            }
        } catch (Exception $e) {
            $error_message = '비밀번호 재설정 중 오류가 발생했습니다: ' . $e->getMessage();
        }
    }
}
?>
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
        body { 
            font-family: 'Noto Sans KR', sans-serif;
            background-image: url('../assets/images/mm_01.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .login-container {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full space-y-8">
        <div class="login-container p-8 rounded-lg shadow-md">
            <!-- 로고 및 제목 -->
            <div class="text-center mb-8">
                <div class="mx-auto mb-4">
                    <img src="../assets/images/logo.jpg" alt="LARRc 로고" class="h-20 mx-auto">
                </div>
                <h2 class="text-2xl font-bold text-gray-900">실험동물 관리 시스템</h2>
                <p class="mt-2 text-sm text-gray-600">LIMS (Laboratory Information Management System)</p>
            </div>

            <!-- 에러/성공 메시지 -->
            <?php if (!empty($error_message)): ?>
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-md text-sm mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
                <div class="bg-green-50 border border-green-200 text-green-600 px-4 py-3 rounded-md text-sm mb-4">
                    <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($success_message) ?>
                </div>
            <?php endif; ?>

            <!-- 로그인 폼 -->
            <form method="POST" action="" class="space-y-6">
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
                               value="<?= htmlspecialchars($_POST['user_id'] ?? '') ?>"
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
        </div>

        <!-- 비밀번호 찾기 모달 -->
        <div id="password-reset-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">비밀번호 찾기</h3>
                    </div>
                    <div class="p-6">
                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">사용자 ID</label>
                                <input type="text" name="reset_user_id" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="사용자 ID를 입력하세요">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">이메일</label>
                                <input type="email" name="reset_email" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="등록된 이메일을 입력하세요">
                            </div>
                            <div class="flex justify-end space-x-3">
                                <button type="button" onclick="closePasswordReset()" 
                                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md">
                                    취소
                                </button>
                                <button type="submit" name="reset_password"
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
        <div class="mt-12 text-center text-sm text-gray-500">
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
        }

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
