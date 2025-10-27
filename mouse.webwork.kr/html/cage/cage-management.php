<?php
/**
 * IACUC_CAGE 케이지 분배 관리 페이지
 */

// 공통 함수 포함
require_once dirname(__DIR__) . '/config/functions.php';
require_once dirname(__DIR__) . '/config/database_meekro.php';
if (function_exists('initDB')) { initDB(); }

// master.php를 통해 로드되는지 확인
$isMasterLoad = isset($_GET['src']) && basename($_SERVER['PHP_SELF']) === 'master.php';

// 직접 접근할 때만 로그인 확인
if (!$isMasterLoad) {
requireLogin('../auth/login.php');
}

// 권한 확인: 케이지관리자 또는 관리자 허용
if (!isAdmin() && !isCageManager()) {
    header('Location: ' . getDashboardUrl());
    exit;
}

include_once(dirname(__DIR__) . '/partials/inc/html.php');
?>

<head>
    <?php include_once(dirname(__DIR__) . '/partials/inc/title-meta.php'); ?>
    <?php include_once(dirname(__DIR__) . '/partials/inc/head-css.php'); ?>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        .cage-card {
            transition: all 0.3s ease;
        }
        .cage-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>
    <?php include_once(dirname(__DIR__) . '/partials/inc/preloader.php'); ?>
    
    <!-- Begin page -->
    <div class="wrapper">
        <?php include_once(dirname(__DIR__) . '/partials/inc/menu.php'); ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    <?php 
                        $page_tit_data = array("subtitle"=>"케이지관리자", "title"=>"케이지 할당 관리");
                        include_once(dirname(__DIR__) . '/partials/inc/page-title.php'); 
                    ?>
                    
                    <!-- 케이지 분배 관리 내용 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">
                                    <i class="fas fa-cube"></i> 케이지 할당 관리
                                </h4>
                            </div>
                        </div>
                    </div>

                    <!-- 검색 및 필터 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">검색</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                                    <input type="text" id="search-approval" class="form-control" placeholder="승인번호, 과제명, 동물명 검색...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">상태</label>
                                                <select id="status-filter" class="form-select">
                                                    <option value="">전체</option>
                                                    <option value="active">진행중</option>
                                                    <option value="completed">완료</option>
                                                    <option value="pending">대기중</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">실험기간</label>
                                                <div class="input-group">
                                                    <input type="date" id="filter-start-date" class="form-control" placeholder="시작일">
                                                    <span class="input-group-text">~</span>
                                                    <input type="date" id="filter-end-date" class="form-control" placeholder="종료일">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">&nbsp;</label>
                                                <button id="search-btn" class="btn btn-primary w-100">
                                                    <i class="fas fa-search"></i> 검색
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">&nbsp;</label>
                                                <button id="clear-date-filter" class="btn btn-secondary w-100">
                                                    <i class="fas fa-times"></i> 초기화
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 케이지 분배 목록 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    
                                    <div class="table-responsive">
                                        <table class="table table-centered table-nowrap mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="text-center" style="width: 50px;">
                                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                                    </th>
                                                    <th style="width: 120px;">동물실험승인번호</th>
                                                    <th style="width: 200px;">과제명</th>
                                                    <th style="width: 100px;">연구책임자</th>
                                                    <th style="width: 100px;">실험책임자</th>
                                                    <th class="text-center" style="width: 120px;">실험기간</th>
                                                    <th style="width: 100px;">동물명</th>
                                                    <th class="text-center" style="width: 80px;">필요케이지 갯수</th>
                                                    <th class="text-center" style="width: 100px;">케이지할당/변경</th>
                                                </tr>
                                            </thead>
                                            <tbody id="approval-list">
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted">
                                                        <i class="fas fa-spinner fa-spin fa-2x mb-3"></i>
                                                        <p>데이터를 불러오는 중...</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- 일괄 작업 -->
                                    <div id="bulk-actions" class="d-flex justify-content-between align-items-center mt-3 p-3 bg-light rounded d-none">
                                        <span class="text-muted">
                                            <span id="selected-count">0</span>개 항목 선택됨
                                        </span>
                                        <div>
                                            <button id="bulk-export" class="btn btn-success btn-sm me-2">
                                                <i class="fas fa-file-excel me-1"></i>엑셀 내보내기
                                            </button>
                                            <button id="bulk-delete" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash me-1"></i>일괄 삭제
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <?php include_once(dirname(__DIR__) . '/partials/inc/footer-scripts.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        let currentApprovalId = null;
        let approvalData = [];
        let filteredApprovalData = [];

        $(document).ready(function() {
            loadApprovals();
            
            // 검색 버튼
            $('#search-btn').click(function() {
                applyFilters();
            });

            // 초기화 버튼
            $('#clear-date-filter').click(function() {
                $('#search-approval').val('');
                $('#status-filter').val('');
                $('#filter-start-date').val('');
                $('#filter-end-date').val('');
                loadApprovals();
            });

            // 전체 선택 체크박스
            $('#selectAll').change(function() {
                $('.approval-checkbox').prop('checked', $(this).prop('checked'));
                updateBulkActions();
            });
        });

        // 동물실험승인번호 목록 로드
        function loadApprovals() {
            $.ajax({
                url: 'ajax/lacuc-list.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        approvalData = response.data;
                        filteredApprovalData = [...approvalData];
                        renderApprovals();
                    } else {
                        alert('데이터를 불러오는데 실패했습니다: ' + response.message);
                    }
                },
                error: function() {
                    alert('서버와의 통신 중 오류가 발생했습니다.');
                }
            });
        }

        // 필터 적용
        function applyFilters() {
            const searchTerm = $('#search-approval').val().toLowerCase();
            const status = $('#status-filter').val();
            const startDate = $('#filter-start-date').val();
            const endDate = $('#filter-end-date').val();

            filteredApprovalData = approvalData.filter(function(item) {
                let matches = true;

                // 검색어 필터
                if (searchTerm) {
                    matches = matches && (
                        item.approval_number.toLowerCase().includes(searchTerm) ||
                        item.title.toLowerCase().includes(searchTerm) ||
                        item.animal_name.toLowerCase().includes(searchTerm)
                    );
                }

                // 상태 필터
                if (status) {
                    matches = matches && item.status === status;
                }

                // 날짜 필터
                if (startDate && item.start_date) {
                    matches = matches && item.start_date >= startDate;
                }
                if (endDate && item.end_date) {
                    matches = matches && item.end_date <= endDate;
                }

                return matches;
            });

            renderApprovals();
        }

        // 동물실험승인번호 목록 렌더링
        function renderApprovals() {
            const tbody = $('#approval-list');
            tbody.empty();

            if (filteredApprovalData.length === 0) {
                tbody.html('<tr><td colspan="9" class="text-center text-muted">데이터가 없습니다.</td></tr>');
                return;
            }

            filteredApprovalData.forEach(function(approval) {
                const row = `
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input approval-checkbox" value="${approval.id}">
                        </td>
                        <td>${approval.approval_number || '-'}</td>
                        <td>${approval.title || '-'}</td>
                        <td>${approval.research_manager || '-'}</td>
                        <td>${approval.experiment_manager || '-'}</td>
                        <td class="text-center">${formatDateRange(approval.start_date, approval.end_date)}</td>
                        <td>${approval.animal_name || '-'}</td>
                        <td class="text-center">${formatCageCount(approval.required_cages, approval.assigned_cages)}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-primary me-1" onclick="assignCage(${approval.id})">
                                <i class="fas fa-cube me-1"></i>케이지할당/변경
                            </button>
                            ${approval.assigned_cages > 0 ? `
                                <button type="button" class="btn btn-sm btn-danger" onclick="cancelCageAssignment(${approval.id})">
                                    <i class="fas fa-times me-1"></i>할당취소
                                </button>
                            ` : ''}
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });

            // 체크박스 이벤트 리스너 추가
            $('.approval-checkbox').change(function() {
                updateBulkActions();
            });
        }

        // 케이지 할당/변경
        function assignCage(approvalId) {
            // 메뉴 ID 조회 후 master.php 라우팅으로 숨김 이동, 실패 시 절대경로 폴백
            $.getJSON('ajax/get-menu-id.php', { url: '/cage/cage-assignment.php' })
             .done(function(res){
                 if(res && res.success && res.data && res.data.menu_id){
                     window.location.href = `/master.php?src=${res.data.menu_id}&approval_id=${approvalId}`;
                 } else {
                     window.location.href = `/cage/cage-assignment.php?approval_id=${approvalId}`;
                 }
             })
             .fail(function(){
                 window.location.href = `/cage/cage-assignment.php?approval_id=${approvalId}`;
             });
        }

        // 케이지 할당 취소
        function cancelCageAssignment(approvalId) {
            if (!confirm('케이지 할당을 취소하시겠습니까? 이 작업은 되돌릴 수 없습니다.')) {
                return;
            }

            $.ajax({
                url: 'ajax/cancel-cage-assignment.php',
                type: 'POST',
                data: { approval_id: approvalId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('케이지 할당이 취소되었습니다.');
                        loadApprovals(); // 목록 새로고침
                    } else {
                        alert('취소에 실패했습니다: ' + response.message);
                    }
                },
                error: function() {
                    alert('서버와의 통신 중 오류가 발생했습니다.');
                }
            });
        }

        // 일괄 작업 업데이트
        function updateBulkActions() {
            const selectedCount = $('.approval-checkbox:checked').length;
            const bulkActions = $('#bulk-actions');
            
            if (selectedCount > 0) {
                bulkActions.removeClass('d-none');
                $('#selected-count').text(selectedCount);
            } else {
                bulkActions.addClass('d-none');
            }
        }

        // 날짜 포맷팅
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            const year = date.getFullYear().toString().slice(-2);
            const month = date.getMonth() + 1;
            const day = date.getDate();
            return `${year}.${month}.${day}`;
        }

        // 날짜 범위 포맷팅
        function formatDateRange(startDate, endDate) {
            const start = formatDate(startDate);
            const end = formatDate(endDate);
            return `${start} ~ ${end}`;
        }

        // 케이지 수 포맷팅 (증감 표시)
        function formatCageCount(required, assigned) {
            if (!required) return '-';
            
            const requiredNum = parseInt(required) || 0;
            const assignedNum = parseInt(assigned) || 0;
            
            if (assignedNum === 0) {
                return requiredNum;
            } else if (assignedNum !== requiredNum) {
                return `${requiredNum}→${assignedNum}`;
            } else {
                return requiredNum;
            }
        }
    </script>
</body>
</html>