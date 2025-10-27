<!-- Vendor js -->
<script src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/js/vendor.min.js"></script>

<!-- App js -->
<script src="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/cage/') !== false || strpos($_SERVER['REQUEST_URI'], '/ethics/') !== false || strpos($_SERVER['REQUEST_URI'], '/general/') !== false) ? '../' : ''; ?>assets/js/app.js"></script>

<!-- Layout sync: enable switching between vertical and horizontal from settings -->
<script>
(function(){
  var html = document.documentElement;

  function readConfig(){
    try {
      var raw = sessionStorage.getItem('__HYPER_CONFIG__');
      return raw ? JSON.parse(raw) : {};
    } catch(e){ return {}; }
  }

  function writeConfig(cfg){
    try { sessionStorage.setItem('__HYPER_CONFIG__', JSON.stringify(cfg)); } catch(e){}
  }

  function applyFromConfig(){
    var cfg = readConfig();
    if (cfg.nav === 'horizontal') {
      html.setAttribute('data-layout','topnav');
    } else {
      html.removeAttribute('data-layout');
    }
  }

  document.addEventListener('DOMContentLoaded', function(){
    applyFromConfig();

    var radios = document.querySelectorAll('input[name="data-layout"]');
    radios.forEach(function(r){
      // 캡처 단계에서 가로/세로 변경을 가로채어 app.js의 페이지 이동을 막음
      r.addEventListener('change', function(e){
        e.preventDefault();
        if (e.stopImmediatePropagation) e.stopImmediatePropagation();
        var cfg = readConfig();
        if (this.value === 'horizontal') {
          html.setAttribute('data-layout','topnav');
          cfg.nav = 'horizontal';
        } else {
          html.removeAttribute('data-layout');
          cfg.nav = 'vertical';
        }
        writeConfig(cfg);
        // 체크 상태 유지
        radios.forEach(function(x){ x.checked = (x === r); });
      }, true); // useCapture=true
    });
  });
       })();

       // 사용자 역할별 메뉴 표시/숨김 처리
       (function(){
         // 세션에서 역할 파악
         <?php
            $roleName = $_SESSION['role_name'] ?? '';
            $roleJs = 'general_user';
            if ($roleName === 'ADMIN' || (!empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1)) {
                $roleJs = 'admin';
            } elseif ($roleName === '케이지관리자' || (!empty($_SESSION['is_cage']) && $_SESSION['is_cage'] == 1)) {
                $roleJs = 'cage_manager';
            } elseif ($roleName === '윤리관리자' || (!empty($_SESSION['is_ethics']) && $_SESSION['is_ethics'] == 1)) {
                $roleJs = 'ethics_manager';
            } elseif ($roleName === '일반사용자' || (!empty($_SESSION['is_general']) && $_SESSION['is_general'] == 1)) {
                $roleJs = 'general_user';
            }
         ?>
         var currentUserRole = '<?php echo $roleJs; ?>';
         
         // body에 사용자 역할 속성 추가 (정보성)
        document.addEventListener('DOMContentLoaded', function() {
          document.body.setAttribute('data-user-role', currentUserRole);
        });
         
         // 간단한 클라이언트 접근 제어 (서버 보안 보조)
         function enforceRouteAccess(role) {
           var path = location.pathname;
           // 관리자 전용 페이지 목록
           var adminOnly = [/\/admin\/user-management\.php$/, /\/admin\/building-management\.php$/, /\/admin\/menu-manager\.php$/];
           if (role !== 'admin') {
             for (var i = 0; i < adminOnly.length; i++) {
               if (adminOnly[i].test(path)) {
                 alert('접근 권한이 없습니다.');
                 location.href = (path.indexOf('/admin/') !== -1) ? '../master.php?src=10' : 'master.php?src=10';
                 return;
               }
             }
           }
         }
         
         // 페이지 로드 시 접근 제어만 수행 (표시/숨김은 서버에서 처리)
         document.addEventListener('DOMContentLoaded', function() {
           enforceRouteAccess(currentUserRole);
         });
       })();

<?php
  // 메뉴 URL → MENU_ID 매핑 (활성 메뉴만)
  $urlToSrc = [];
  try {
      require_once __DIR__ . '/../../config/database_meekro.php';
      if (function_exists('initDB')) { initDB(); }
      $rows = DB::query("SELECT MENU_ID, MENU_URL FROM MENU_ITEMS WHERE IS_ACTIVE = 1");
      foreach ($rows as $r) {
          $u = trim((string)($r['MENU_URL'] ?? ''));
          if ($u !== '') {
              // 통일: 소문자, 선행 '/' 제거, 상위 경로 제거
              $u = strtolower(ltrim(str_replace('..','', $u), '/'));
              $urlToSrc[$u] = (int)$r['MENU_ID'];
          }
      }
  } catch (Exception $e) {
      // 매핑 실패는 무시 (기존 링크 동작)
  }
?>
  const urlToSrc = <?php echo json_encode($urlToSrc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;

  function normalizePath(href) {
    try {
      if (!href) return null;
      // javascript:, hash 링크 제외
      if (/^(javascript:|#)/i.test(href)) return null;
      // 절대/상대 모든 경우 현재 문서 기준으로 정규화
      const u = new URL(href, window.location.href);
      // 동일 오리진만 처리
      if (u.origin !== window.location.origin) return null;
      return u.pathname.replace(/^\//,'').toLowerCase();
    } catch (e) { return null; }
  }

  // 내부 링크를 master.php?src=MENU_ID로 리라이트
  document.addEventListener('click', function(e) {
    const a = e.target.closest('a');
    if (!a) return;
    const href = a.getAttribute('href');
    if (!href) return;
    // 이미 master.php?src= 인 경우 패스
    if (/master\.php\?src=/.test(href)) return;

    const path = normalizePath(href);
    if (!path) return;

    // admin|cage|ethics|general 하위만 리라이트 대상
    if (!/^(admin|cage|ethics|general)\//i.test(path)) return;

    const key = path.toLowerCase();
    if (urlToSrc && urlToSrc[key]) {
      e.preventDefault();
      window.location.href = (window.location.pathname.indexOf('/admin/') !== -1 
        || window.location.pathname.indexOf('/cage/') !== -1 
        || window.location.pathname.indexOf('/ethics/') !== -1 
        || window.location.pathname.indexOf('/general/') !== -1) 
        ? '../master.php?src=' + urlToSrc[key]
        : 'master.php?src=' + urlToSrc[key];
    }
  });
</script>