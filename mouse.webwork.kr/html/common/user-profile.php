<?php
require_once dirname(__DIR__) . '/config/init_global.inc.php';
require_once dirname(__DIR__) . '/config/database_meekro.php';
if (function_exists('initDB')) { initDB(); }

// 로그인 체크 (통일)
if (!function_exists('isLoggedIn') || !isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

$page_title = '회원정보 수정';
// 세션에서 UID 확보 (없으면 MU_ID로 보강 조회)
$current_user_id = (int)($_SESSION['user_uid'] ?? 0);
if ($current_user_id === 0) {
    $sessionUserId = $_SESSION['user_id'] ?? '';
    if ($sessionUserId !== '') {
        try {
            $userRow = DB::queryFirstRow("SELECT MU_UID FROM MOUSE_USERS WHERE MU_ID = %s", $sessionUserId);
            if ($userRow && !empty($userRow['MU_UID'])) {
                $current_user_id = (int)$userRow['MU_UID'];
                $_SESSION['user_uid'] = $current_user_id;
            }
        } catch (Exception $e) {
            // 무시하고 아래서 로그인 페이지로 이동
        }
    }
}
if ($current_user_id === 0) {
    header('Location: ../auth/login.php');
    exit;
}

// 현재 사용자 정보 조회
try {
    $user_info = DB::queryFirstRow("
        SELECT 
            MU_UID,
            MU_ID,
            MU_NAME,
            MU_EMAIl AS MU_EMAIL,
            MU_MP AS MU_PHONE,
            MU_REG_DT
        FROM MOUSE_USERS 
        WHERE MU_UID = %d
    ", $current_user_id);

    if (!$user_info) {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="ko"><head><meta charset="utf-8"><title>접근 오류</title>';
        echo '<link href="../assets/css/vendor.min.css" rel="stylesheet" type="text/css" />';
        echo '<link href="../assets/css/app.min.css" rel="stylesheet" type="text/css" />';
        echo '</head><body><div class="container py-5">';
        echo '<div class="alert alert-danger">사용자 정보를 찾을 수 없습니다. 다시 로그인 해주세요. '; 
        echo '<a href="../auth/login.php" class="alert-link">로그인 페이지로 이동</a></div></div></body></html>';
        exit;
    }
} catch (Exception $e) {
    error_log("User Profile Error: " . $e->getMessage());
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="ko"><head><meta charset="utf-8"><title>오류</title>';
    echo '<link href="../assets/css/vendor.min.css" rel="stylesheet" type="text/css" />';
    echo '<link href="../assets/css/app.min.css" rel="stylesheet" type="text/css" />';
    echo '</head><body><div class="container py-5">';
    echo '<div class="alert alert-danger">오류가 발생했습니다. 잠시 후 다시 시도해 주세요. '; 
    echo '<a href="../auth/login.php" class="alert-link">로그인 페이지</a></div></div></body></html>';
    exit;
}
?>

<?php $embed = isset($_GET['embed']) ? (int)$_GET['embed'] : 0; ?>
<?php if (!$embed): ?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="../assets/css/vendor.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/css/remixicon/remixicon.css" rel="stylesheet" type="text/css" />
    <style type="text/css">
        /* 강제 스타일 적용을 위한 최고 우선순위 - 모든 스타일에 !important 추가 */
        * {
            box-sizing: border-box;
        }
        .profile-card {
            max-width: 700px !important;
            margin: 0 auto !important;
            background: #fff !important;
            border-radius: 12px !important;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08) !important;
            overflow: hidden !important;
        }
        .profile-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%) !important;
            color: white !important;
            padding: 2.5rem 2rem !important;
            text-align: center !important;
            position: relative !important;
        }
        .profile-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        .profile-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.2rem;
            border: 2px solid rgba(255,255,255,0.2);
            position: relative;
            z-index: 1;
        }
        .profile-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
            position: relative;
            z-index: 1;
        }
        .profile-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            margin: 0;
            position: relative;
            z-index: 1;
        }
        .form-section {
            padding: 2rem;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-control {
            border: 2px solid #e5e7eb !important;
            border-radius: 8px !important;
            padding: 0.875rem 1rem !important;
            font-size: 0.95rem !important;
            transition: all 0.2s ease !important;
            background: #fafbfc !important;
        }
        .form-control:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
            background: #fff !important;
            outline: none !important;
        }
        .form-control:not(:focus) {
            background: #fafbfc !important;
        }
        .readonly-field {
            background-color: #f3f4f6 !important;
            color: #6b7280;
            cursor: not-allowed;
        }
        .btn-save {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
            border: none !important;
            color: white !important;
            padding: 1rem 2.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            min-width: 140px;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.2);
        }
        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(5, 150, 105, 0.4);
            background: linear-gradient(135deg, #047857 0%, #059669 100%) !important;
            color: white !important;
        }
        .btn-save:active {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(5, 150, 105, 0.3);
        }
        .btn-save:focus {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
            color: white !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.3);
        }
        .btn-outline-secondary {
            border: 2px solid #e5e7eb !important;
            color: #6b7280 !important;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: #f8fafc !important;
            min-width: 120px;
        }
        .btn-outline-secondary:hover {
            background: #f1f5f9 !important;
            border-color: #cbd5e1 !important;
            color: #475569 !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        .btn-outline-secondary:active {
            transform: translateY(0);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .btn-outline-secondary:focus {
            background: #f8fafc !important;
            border-color: #e5e7eb !important;
            color: #6b7280 !important;
            box-shadow: 0 0 0 3px rgba(229, 231, 235, 0.3);
        }
        .section-divider {
            border: none;
            height: 1px;
            background: linear-gradient(90deg, transparent, #e5e7eb, transparent);
            margin: 2rem 0;
        }
        .input-group-text {
            background: #f3f4f6;
            border: 2px solid #e5e7eb;
            border-right: none;
            color: #6b7280;
            font-weight: 500;
        }
        .input-group .form-control {
            border-left: none;
        }
        .input-group .form-control:focus {
            border-left: 2px solid #4f46e5;
        }
        .input-group .form-control:focus + .input-group-text {
            border-color: #4f46e5;
        }
        .modal-embed {
            padding: 0;
        }
        .modal-embed .profile-header {
            padding: 1.5rem 1.5rem 1rem 1.5rem;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: #1e293b;
        }
        .modal-embed .profile-avatar {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
            background: #4f46e5;
            color: white;
            margin-bottom: 1rem;
        }
        .modal-embed .profile-title {
            font-size: 1.25rem;
            color: #1e293b;
        }
        .modal-embed .profile-subtitle {
            font-size: 0.875rem;
            color: #64748b;
        }
        .modal-embed .form-section {
            padding: 1.5rem;
        }
    </style>
<?php endif; ?>
<?php if (!$embed): ?><body><?php endif; ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="profile-card <?php echo $embed ? 'modal-embed' : ''; ?>">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <i class="ri-user-line"></i>
                        </div>
                        <h4 class="profile-title">회원정보 수정</h4>
                        <p class="profile-subtitle">개인정보를 안전하게 관리하세요</p>
                    </div>
                    
                    <div class="form-section">
                        <form id="profileForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">사용자 ID</label>
                                        <input type="text" class="form-control readonly-field" value="<?php echo htmlspecialchars($user_info['MU_ID']); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">이름 *</label>
                                        <input type="text" class="form-control" id="user_name" name="user_name" value="<?php echo htmlspecialchars($user_info['MU_NAME']); ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">이메일</label>
                                        <input type="email" class="form-control" id="user_email" name="user_email" value="<?php echo htmlspecialchars($user_info['MU_EMAIL'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">전화번호</label>
                                        <input type="tel" class="form-control" id="user_phone" name="user_phone" value="<?php echo htmlspecialchars($user_info['MU_PHONE'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">부서</label>
                                        <input type="text" class="form-control" id="user_dept" name="user_dept" value="<?php echo htmlspecialchars($user_info['MU_DEPT'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">직책</label>
                                        <input type="text" class="form-control" id="user_position" name="user_position" value="<?php echo htmlspecialchars($user_info['MU_POSITION'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">권한</label>
                                        <input type="text" class="form-control readonly-field" value="<?php echo htmlspecialchars($_SESSION['role_name'] ?? ($user_info['MU_ROLE'] ?? '')); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">가입일</label>
                                        <input type="text" class="form-control readonly-field" value="<?php $d=$user_info['MU_REG_DT']??''; $v=''; if (preg_match('/^\d{14}$/',$d)) { $dt=DateTime::createFromFormat('YmdHis',$d); if ($dt) { $v=$dt->format('Y-m-d H:i'); } } echo $v; ?>" readonly>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="section-divider">
                            
                            <div class="form-group">
                                <label class="form-label">현재 비밀번호 (변경 시 필요)</label>
                                <input type="password" class="form-control" id="current_password" name="current_password" placeholder="현재 비밀번호를 입력하세요">
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">새 비밀번호</label>
                                        <input type="password" class="form-control" id="new_password" name="new_password" placeholder="새 비밀번호를 입력하세요">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">새 비밀번호 확인</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="새 비밀번호를 다시 입력하세요">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-4 mt-5">
                                <button type="button" class="btn btn-outline-secondary" onclick="history.back()">
                                    <i class="ri-arrow-left-line me-2"></i>뒤로가기
                                </button>
                                <button type="submit" class="btn btn-save">
                                    <i class="ri-save-line me-2"></i>정보 수정
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php if (!$embed): ?>
    <script src="../assets/js/vendor.min.js"></script>
    <script src="../assets/js/app.min.js"></script>
<?php endif; ?>
    <script>
        $(document).ready(function() {
            // 폼 제출 처리
            $('#profileForm').on('submit', function(e) {
                e.preventDefault();
                
                const formData = {
                    user_name: $('#user_name').val(),
                    user_email: $('#user_email').val(),
                    user_phone: $('#user_phone').val(),
                    user_dept: $('#user_dept').val(),
                    user_position: $('#user_position').val(),
                    current_password: $('#current_password').val(),
                    new_password: $('#new_password').val(),
                    confirm_password: $('#confirm_password').val()
                };
                
                // 비밀번호 확인
                if (formData.new_password && formData.new_password !== formData.confirm_password) {
                    alert('새 비밀번호가 일치하지 않습니다.');
                    return;
                }
                
                // 비밀번호 변경 시 현재 비밀번호 확인
                if (formData.new_password && !formData.current_password) {
                    alert('비밀번호를 변경하려면 현재 비밀번호를 입력해주세요.');
                    return;
                }
                
                $.ajax({
                    url: 'ajax/update-profile.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert('회원정보가 성공적으로 수정되었습니다.');
                            location.reload();
                        } else {
                            alert('오류: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                    }
                });
            });
            
            // 비밀번호 필드 초기화
            $('#new_password, #confirm_password').on('input', function() {
                if ($(this).val() === '') {
                    $('#current_password').val('');
                }
            });
        });
    </script>
<?php if (!$embed): ?></body></html><?php endif; ?>
