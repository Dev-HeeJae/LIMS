<?php

/***************************
	# $_site['css'][] 
***************************/

	
?>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Theme Config Js -->
    <script src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/js/hyper-config.js"></script>

    <!-- Apply saved layout early (before CSS) -->
    <script>
    (function(){
      try{
        var cfg = JSON.parse(sessionStorage.getItem('__HYPER_CONFIG__')||'{}');
        if (cfg && cfg.nav === 'horizontal') {
          document.documentElement.setAttribute('data-layout','topnav');
        } else {
          document.documentElement.removeAttribute('data-layout');
        }
      }catch(e){}
    })();
    </script>

    <!-- Vendor css -->
    <link href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/css/vendor.min.css" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons css -->
    <link href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/css/unicons/css/unicons.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/css/remixicon/remixicon.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/css/mdi/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />

    <!-- Dual Menu Layout CSS (vertical + topnav 지원) -->
    <style>
        html[data-layout="topnav"] .topnav,
        html[data-layout="horizontal"] .topnav { display:block; background:#f8f9fa; border-bottom:1px solid #e9ecef; }
        html:not([data-layout="topnav"]):not([data-layout="horizontal"]) .topnav { display:none; }

        html[data-layout="topnav"] .leftside-menu,
        html[data-layout="horizontal"] .leftside-menu { display:none !important; }
        
        .topnav .navbar-nav .nav-link {
            color: #495057;
            font-weight: 500;
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
            border-radius: 4px;
            margin: 0 2px;
        }
        
        .topnav .navbar-nav .nav-link:hover {
            color: #007bff;
            background-color: rgba(0, 123, 255, 0.1);
        }
        
        .topnav .navbar-nav .dropdown-menu {
            border: 1px solid #e9ecef;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            border-radius: 6px;
        }
        
        .topnav .navbar-nav .nav-link i {
            margin-right: 6px;
        }

        .topnav .container-fluid {
            padding: 0 15px;
        }
        
        .topnav .navbar {
            padding: 0;
        }
        
        .topnav .navbar-nav { flex-direction: row; }

        .content-page { margin-left:256px; }
        html[data-layout="topnav"] .content-page,
        html[data-layout="horizontal"] .content-page { margin-left:0; }

        @media (max-width: 768px) {
            .topnav { display: none !important; }
            .content-page { margin-left: 0 !important; }
        }

        .side-nav-item[data-role],
        .side-nav-title[data-role],
        .nav-item[data-role] {
            display: none;
        }

        body[data-user-role="admin"] .side-nav-item[data-role],
        body[data-user-role="admin"] .side-nav-title[data-role],
        body[data-user-role="admin"] .nav-item[data-role] {
            display: block;
        }

        body[data-user-role="cage_manager"] .side-nav-item[data-role="cage_manager"],
        body[data-user-role="cage_manager"] .side-nav-title[data-role="cage_manager"],
        body[data-user-role="cage_manager"] .nav-item[data-role="cage_manager"],
        body[data-user-role="ethics_manager"] .side-nav-item[data-role="ethics_manager"],
        body[data-user-role="ethics_manager"] .side-nav-title[data-role="ethics_manager"],
        body[data-user-role="ethics_manager"] .nav-item[data-role="ethics_manager"],
        body[data-user-role="general_user"] .side-nav-item[data-role="general_user"],
        body[data-user-role="general_user"] .side-nav-title[data-role="general_user"],
        body[data-user-role="general_user"] .nav-item[data-role="general_user"],
        .side-nav-item[data-role="common"],
        .side-nav-title[data-role="common"],
        .nav-item[data-role="common"] {
            display: block;
        }

        .side-nav-item[data-role="common"],
        .side-nav-title[data-role="common"],
        .nav-item[data-role="common"] {
            display: block !important;
        }

        body.read-only-mode .btn-primary,
        body.read-only-mode .btn-success,
        body.read-only-mode .btn-warning,
        body.read-only-mode .btn-danger,
        body.read-only-mode .btn-info {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        body.read-only-mode input[type="text"],
        body.read-only-mode input[type="email"],
        body.read-only-mode input[type="password"],
        body.read-only-mode input[type="number"],
        body.read-only-mode textarea,
        body.read-only-mode select {
            background-color: #f8f9fa;
            border-color: #e9ecef;
            cursor: not-allowed;
            pointer-events: none;
        }

        body.read-only-mode .form-control:focus {
            box-shadow: none;
            border-color: #e9ecef;
        }

        body.read-only-mode::before {
            content: "읽기 전용 모드";
            position: fixed;
            top: 10px;
            right: 10px;
            background: #ffc107;
            color: #000;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            z-index: 9999;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        body.read-only-mode [data-role="ethics_manager"] .btn,
        body.read-only-mode [data-role="common"] .btn {
            opacity: 1;
            pointer-events: auto;
        }

        .nav-link {
            position: relative;
        }
        
        .noti-icon-badge {
            position: absolute;
            top: 2px;
            right: -5px;
            font-size: 10px;
            min-width: 18px;
            height: 18px;
            line-height: 18px;
            padding: 0 6px;
            border-radius: 9px;
            animation: pulse 2s infinite;
            z-index: 10;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .notification-list {
            max-height: 300px;
            overflow-y: auto;
        }

        .notification-list .notify-item {
            padding: 12px 20px;
            border-bottom: 1px solid #f1f3f4;
            transition: background-color 0.2s ease;
        }

        .notification-list .notify-item:hover {
            background-color: #f8f9fa;
        }

        .notification-list .notify-item:last-child {
            border-bottom: none;
        }

        .dropdown-footer {
            padding: 10px 20px;
            border-top: 1px solid #f1f3f4;
            background-color: #f8f9fa;
        }

        .nav-link[data-bs-toggle="dropdown"] {
            padding: 8px 12px;
            margin: 0 4px;
        }

        .nav-user {
            min-width: 120px;
            padding: 8px 16px !important;
        }

        .nav-user .d-lg-flex {
            text-align: center;
        }

        .nav-user h5 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .nav-user h6 {
            font-size: 12px;
            font-weight: 500;
            color: #6c757d;
        }

        .brand-text {
            font-size: 18px;
            font-weight: 700;
            color: #495057;
            white-space: nowrap;
            letter-spacing: 0.5px;
        }

        .logo-dark .brand-text {
            color: #ffffff;
        }

        .logo-topbar .brand-text {
            font-size: 20px;
        }

        @media (max-width: 768px) {
            .brand-text {
                font-size: 14px;
            }
        }

        /* 사이드바 접었을 때 제목들 완전히 숨기기 */
        html[data-sidenav-size=condensed]:not([data-layout=topnav]) .wrapper .leftside-menu .side-nav .side-nav-title {
            display: none !important;
        }
    </style>

    <!-- 파비콘 강제 새로고침 -->
    <script>
        // 파비콘 강제 새로고침
        function refreshFavicon() {
            var favicon = document.querySelector('link[rel="shortcut icon"]');
            if (favicon) {
                var href = favicon.href.split('?')[0];
                favicon.href = href + '?v=' + new Date().getTime();
            }
        }
        
        // 페이지 로드 시 파비콘 새로고침
        document.addEventListener('DOMContentLoaded', function() {
            refreshFavicon();
        });
    </script>