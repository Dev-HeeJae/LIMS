<?php
/**
 * 동물실험승인번호 관리 페이지
 */

// 공통 함수 포함 (다른 케이지 페이지와 동일한 경로 패턴)
require_once dirname(__DIR__) . '/config/functions.php';
// DB 초기화 보장 (직접 접근 시에도 메뉴/데이터 로딩 위해 필요)
require_once dirname(__DIR__) . '/config/database_meekro.php';
if (function_exists('initDB')) { initDB(); }

// master.php를 통해 로드되는지 확인
$isMasterLoad = isset($_GET['src']) && basename($_SERVER['PHP_SELF']) === 'master.php';

// 직접 접근할 때만 로그인 확인
if (!$isMasterLoad) {
    requireLogin('../auth/login.php');
}

// 권한 확인: 케이지관리자 또는 관리자 허용 (대시보드와 동일 정책)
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
    <!-- jQuery 로드 -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        .lacuc-card {
            transition: all 0.3s ease;
        }
        .lacuc-card:hover {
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
                        $page_tit_data = array("subtitle"=>"케이지관리자", "title"=>"동물실험승인번호 관리");
                        include_once(dirname(__DIR__) . '/partials/inc/page-title.php'); 
                    ?>
                    
                    <!-- 동물실험승인번호 관리 내용 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#lacucModal">
                                        <i class="fas fa-plus"></i> 승인번호 추가
                                    </button>
                                </div>
                                <h4 class="page-title">
                                    <i class="fas fa-clipboard-list"></i> 동물실험승인번호 목록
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
                    
                    <!-- 동물실험승인번호 목록 -->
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
                                                    <th style="width: 120px;">승인번호</th>
                                                    <th style="width: 150px;">과제명</th>
                                                    <th style="width: 150px;">실험명</th>
                                                    <th style="width: 80px;">건물</th>
                                                    <th style="width: 80px;">방</th>
                                                    <th style="width: 80px;">랙</th>
                                                    <th style="width: 100px;">케이지위치</th>
                                                    <th class="text-center" style="width: 80px;">동물수</th>
                                                    <th style="width: 100px;">동물명</th>
                                                    <th class="text-center" style="width: 100px;">실험기간</th>
                                                    <th style="width: 100px;">실험책임자</th>
                                                    <th style="width: 100px;">실험참여자</th>
                                                    <th class="text-center" style="width: 100px;">작업</th>
                                                </tr>
                                            </thead>
                                            <tbody id="lacuc-list">
                                                <tr>
                                                    <td colspan="14" class="text-center text-muted">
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
            
            <?php include_once(dirname(__DIR__) . '/partials/inc/footer.php'); ?>
        </div>
    </div>
    
    <!-- 동물실험승인번호 추가/수정 모달 -->
    <div class="modal fade" id="lacucModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">동물실험승인번호 추가</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="lacucForm">
                    <div class="modal-body">
                        <!-- 기본 정보 -->
                        <h6 class="mb-3 text-primary">기본 정보</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="approvalNumber" class="form-label">동물실험승인번호 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="approvalNumber" name="approval_number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lacucTitle" class="form-label">과제명 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="lacucTitle" name="title" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="lacucDescription" class="form-label">실험명 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="lacucDescription" name="description" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="startDate" class="form-label">실험기간 시작일 <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="startDate" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="endDate" class="form-label">실험기간 종료일 <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="endDate" name="end_date" required>
                                </div>
                            </div>
                        </div>
                        
                        <!-- 동물 정보 -->
                        <h6 class="mb-3 text-primary mt-4">동물 정보</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="animalName" class="form-label">동물명 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="animalName" name="animal_name" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="expectedAnimalCount" class="form-label">예상 동물수 <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="expectedAnimalCount" name="expected_animal_count" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="requiredCages" class="form-label">필요 케이지 개수 <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="requiredCages" name="required_cages" min="0" required>
                                </div>
                            </div>
                        </div>
                        
                        <!-- 케이지 위치 정보 -->
                        <h6 class="mb-3 text-primary mt-4">케이지 위치 정보</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="buildingSelect" class="form-label">건물</label>
                                    <select class="form-select" id="buildingSelect" name="building_id">
                                        <option value="">건물 선택</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="roomSelect" class="form-label">방</label>
                                    <select class="form-select" id="roomSelect" name="room_id">
                                        <option value="">방 선택</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="rackSelect" class="form-label">랙</label>
                                    <select class="form-select" id="rackSelect" name="rack_id">
                                        <option value="">랙 선택</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="cagePosition" class="form-label">케이지 위치</label>
                                    <input type="text" class="form-control" id="cagePosition" name="cage_position" placeholder="예: 4x5">
                                </div>
                            </div>
                        </div>
                        
                        <!-- 실험 관련자 정보 -->
                        <h6 class="mb-3 text-primary mt-4">실험 관련자 정보</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="principalInvestigator" class="form-label">연구책임자 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="principalInvestigator" name="principal_investigator" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="experimentManager" class="form-label">실험책임자 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="experimentManager" name="experiment_manager" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">실험참여자</label>
                                    <div id="experimentParticipants" class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                        <div class="text-muted text-center">사용자 목록을 불러오는 중...</div>
                                    </div>
                                    <small class="form-text text-muted">여러 명을 선택할 수 있습니다.</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- 관리 기록 -->
                        <h6 class="mb-3 text-primary mt-4">관리 기록</h6>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="experimentContent" class="form-label">주요 실험내용</label>
                                    <textarea class="form-control" id="experimentContent" name="experiment_content" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cageChanges" class="form-label">케이지변동사항</label>
                                    <textarea class="form-control" id="cageChanges" name="cage_changes" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="animalChanges" class="form-label">동물변동사항</label>
                                    <textarea class="form-control" id="animalChanges" name="animal_changes" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="experimentNotes" class="form-label">실험관리기록</label>
                                    <textarea class="form-control" id="experimentNotes" name="experiment_notes" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- 상태 -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lacucStatus" class="form-label">상태 <span class="text-danger">*</span></label>
                                    <select class="form-select" id="lacucStatus" name="status" required>
                                        <option value="pending">대기중</option>
                                        <option value="active">진행중</option>
                                        <option value="completed">완료</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                        <button type="submit" class="btn btn-primary">저장</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
    // 전역 변수 선언
    let currentLacucId = null;
    let userIdToName = {};
    
    $(document).ready(function() {
        
        // 페이지 로드 시 데이터 불러오기 (사용자 -> 목록 순서)
        loadBuildingOptions();
        loadUserOptions(function() {
            loadLacucs();
        });
        
        // 프로젝트 목록 불러오기
        function loadLacucs() {
            var searchData = {
                search_term: $('#search-approval').val(),
                status: $('#status-filter').val(),
                start_date: $('#filter-start-date').val(),
                end_date: $('#filter-end-date').val()
            };
            
            $.ajax({
                url: 'ajax/lacuc-list.php',
                type: 'GET',
                data: searchData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        renderLacucList(response.data);
                    } else {
                        alert('오류: ' + (response.message || '프로젝트 목록을 불러오는데 실패했습니다.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        }
        
        
        // 프로젝트 목록 렌더링
        function renderLacucList(lacucs) {
            const tbody = $('#lacuc-list');
            tbody.empty();
            
            if (lacucs.length === 0) {
                tbody.html(`
                    <tr>
                        <td colspan="14" class="text-center text-muted">
                            <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                            <p>등록된 승인번호가 없습니다.</p>
                        </td>
                    </tr>
                `);
                return;
            }
            
            lacucs.forEach(function(lacuc) {
                const statusBadge = getStatusBadge(lacuc.status);
                const startDate = lacuc.start_date ? formatDate(lacuc.start_date) : '-';
                const endDate = lacuc.end_date ? formatDate(lacuc.end_date) : '-';
                
                tbody.append(`
                    <tr data-lacuc-id="${lacuc.id}" data-approval-number="${lacuc.approval_number}">
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input lacuc-checkbox" value="${lacuc.id}">
                        </td>
                        <td>
                            <div>
                                <h6 class="mb-1">${lacuc.approval_number || '-'}</h6>
                            </div>
                        </td>
                        <td>
                            <div>
                                <h6 class="mb-1">${lacuc.title || '-'}</h6>
                            </div>
                        </td>
                        <td>
                            <div>
                                <h6 class="mb-1">${lacuc.description || '-'}</h6>
                            </div>
                        </td>
                        <td>${lacuc.building_name || '-'}</td>
                        <td>${lacuc.room_name || '-'}</td>
                        <td>${lacuc.rack_name || '-'}</td>
                        <td>${lacuc.cage_position || '-'}</td>
                        <td class="text-center">${lacuc.expected_animal_count || '-'}</td>
                        <td>${lacuc.animal_name || '-'}</td>
                        <td class="text-center">${formatDateRange(lacuc.start_date, lacuc.end_date)}</td>
                        <td>${lacuc.experiment_manager || '-'}</td>
                        <td>${renderParticipants(lacuc.experiment_participants)}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="editLacuc(${lacuc.id}, '${lacuc.approval_number || ''}')" title="수정">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteLacuc(${lacuc.id})" title="삭제">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `);
            });
        }
        
        // 건물 옵션 로드
        function loadBuildingOptions() {
            $.ajax({
                url: '../admin/ajax/building.php',
                type: 'POST',
                data: { action: 'list' },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const buildingSelect = $('#buildingSelect');
                        buildingSelect.empty().append('<option value="">건물 선택</option>');
                        response.data.forEach(function(building) {
                            buildingSelect.append(`<option value="${building.id}">${building.name}</option>`);
                        });
                    }
                },
                error: function() {
                    console.error('건물 목록을 불러오는데 실패했습니다.');
                }
            });
        }
        
        // 방 옵션 로드
        function loadRoomOptions(buildingId) {
            return new Promise((resolve, reject) => {
                if (!buildingId) {
                    $('#roomSelect').empty().append('<option value="">방 선택</option>');
                    $('#rackSelect').empty().append('<option value="">랙 선택</option>');
                    resolve();
                    return;
                }
                
                $.ajax({
                    url: '../admin/ajax/room.php',
                    type: 'POST',
                    data: { action: 'list', building_id: buildingId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            const roomSelect = $('#roomSelect');
                            roomSelect.empty().append('<option value="">방 선택</option>');
                            response.data.forEach(function(room) {
                                roomSelect.append(`<option value="${room.id}">${room.name}</option>`);
                            });
                            resolve();
                        } else {
                            reject(response.message);
                        }
                    },
                    error: function() {
                        console.error('방 목록을 불러오는데 실패했습니다.');
                        reject('방 목록 로드 실패');
                    }
                });
            });
        }
        
        // 랙 옵션 로드
        function loadRackOptions(roomId) {
            return new Promise((resolve, reject) => {
                if (!roomId) {
                    $('#rackSelect').empty().append('<option value="">랙 선택</option>');
                    resolve();
                    return;
                }
                
                $.ajax({
                    url: 'ajax/rack.php',
                    type: 'POST',
                    data: { action: 'list_all', room_id: roomId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            const rackSelect = $('#rackSelect');
                            rackSelect.empty().append('<option value="">랙 선택</option>');
                            response.data.forEach(function(rack) {
                                rackSelect.append(`<option value="${rack.id}">${rack.name}</option>`);
                            });
                            resolve();
                        } else {
                            reject(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        reject('랙 목록 로드 실패');
                    }
                });
            });
        }
        
        // 건물 변경 시 방 옵션 업데이트
        $('#buildingSelect').change(function() {
            const buildingId = $(this).val();
            loadRoomOptions(buildingId);
        });
        
        // 방 변경 시 랙 옵션 업데이트
        $('#roomSelect').change(function() {
            const roomId = $(this).val();
            loadRackOptions(roomId);
        });
        
        // 사용자 옵션 로드
        function loadUserOptions(done) {
            $.ajax({
                url: 'ajax/user-list.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    console.log('사용자 목록 응답:', response);
                    if (response.success) {
                        const userContainer = $('#experimentParticipants');
                        userContainer.empty();
                        
                        if (response.data && response.data.length > 0) {
                            response.data.forEach(function(user) {
                                userIdToName[String(user.id)] = user.name;
                                userContainer.append(`
                                    <div class="form-check">
                                        <input class="form-check-input experiment-participant-checkbox" type="checkbox" value="${user.id}" id="participant_${user.id}">
                                        <label class="form-check-label" for="participant_${user.id}">
                                            ${user.name} (${user.user_id})
                                        </label>
                                    </div>
                                `);
                            });
                        } else {
                            userContainer.html('<div class="text-muted text-center">사용자 데이터가 없습니다.</div>');
                        }
                        if (typeof done === 'function') done();
                    } else {
                        console.error('사용자 목록 로드 실패:', response.message);
                        $('#experimentParticipants').html('<div class="text-danger text-center">사용자 목록을 불러올 수 없습니다.</div>');
                        if (typeof done === 'function') done();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('사용자 목록을 불러오는데 실패했습니다:', error);
                    console.error('응답:', xhr.responseText);
                    $('#experimentParticipants').html('<div class="text-danger text-center">사용자 목록을 불러올 수 없습니다.</div>');
                    if (typeof done === 'function') done();
                }
            });
        }
        
        // 선택된 실험참여자 가져오기
        function getSelectedParticipants() {
            const selectedParticipants = [];
            $('.experiment-participant-checkbox:checked').each(function() {
                selectedParticipants.push($(this).val());
            });
            return selectedParticipants;
        }
        
        // 상태 배지 생성
        function getStatusBadge(status) {
            const badges = {
                'active': '<span class="badge bg-success status-badge">진행중</span>',
                'completed': '<span class="badge bg-primary status-badge">완료</span>',
                'pending': '<span class="badge bg-warning status-badge">대기중</span>'
            };
            return badges[status] || '<span class="badge bg-secondary status-badge">알 수 없음</span>';
        }
        
        // 실험참여자 렌더링 (이름, 여러 명이면 콤마로 연결)
        function renderParticipants(value) {
            if (!value) return '-';
            let ids = [];
            try {
                let parsed = typeof value === 'string' ? JSON.parse(value) : value;
                if (typeof parsed === 'string') {
                    // 이중 인코딩된 경우 한 번 더 파싱
                    parsed = JSON.parse(parsed);
                }
                if (Array.isArray(parsed)) ids = parsed;
            } catch (e) { return '-'; }
            if (ids.length === 0) return '-';
            const names = ids.map(function(id){
                return userIdToName[String(id)] || ('#' + id);
            });
            return names.join(', ');
        }
        
        // 날짜 포맷팅 (25.10.1 형식)
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            const year = date.getFullYear().toString().slice(-2); // 뒤 2자리만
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
        
        // 프로젝트 추가 버튼 클릭
        $('#add-lacuc-btn').click(function() {
            currentLacucId = null;
            $('#modalTitle').text('승인번호 추가');
            $('#lacucForm')[0].reset();
            // 사용자 체크박스는 비동기 로드되므로, 로드 완료 후 선택 적용
            $('#lacucModal').modal('show');
            setTimeout(function(){
                $('.experiment-participant-checkbox').prop('checked', false);
                if (lacuc.experiment_participants) {
                    try {
                        const participants = JSON.parse(lacuc.experiment_participants);
                        participants.forEach(function(pid){
                            $('#participant_' + pid).prop('checked', true);
                        });
                    } catch(e) {}
                }
            }, 300);
        });
        
        // 프로젝트 폼 제출
        $('#lacucForm').submit(function(e) {
            e.preventDefault();
            
            var formData = {
                approval_number: $('#approvalNumber').val(),
                title: $('#lacucTitle').val(),
                description: $('#lacucDescription').val(),
                start_date: $('#startDate').val(),
                end_date: $('#endDate').val(),
                expected_animal_count: $('#expectedAnimalCount').val(),
                status: $('#lacucStatus').val(),
                required_cages: $('#requiredCages').val(),
                animal_name: $('#animalName').val(),
                building_id: $('#buildingSelect').val(),
                room_id: $('#roomSelect').val(),
                rack_id: $('#rackSelect').val(),
                cage_position: $('#cagePosition').val(),
                principal_investigator: $('#principalInvestigator').val(),
                experiment_manager: $('#experimentManager').val(),
                experiment_participants: JSON.stringify(getSelectedParticipants()),
                experiment_content: $('#experimentContent').val(),
                cage_changes: $('#cageChanges').val(),
                animal_changes: $('#animalChanges').val(),
                experiment_notes: $('#experimentNotes').val()
            };
            
            if (currentLacucId) {
                formData.action = 'update';
                formData.id = currentLacucId;
            } else {
                formData.action = 'add';
            }
            
            $.ajax({
                url: 'ajax/lacuc.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(currentLacucId ? '프로젝트가 성공적으로 수정되었습니다.' : '프로젝트가 성공적으로 추가되었습니다.');
                        $('#lacucModal').modal('hide');
                        loadLacucs();
                    } else {
                        alert('오류: ' + (response.message || '작업에 실패했습니다.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        });
        
        // 전체 선택
        $('#selectAll').change(function() {
            $('.lacuc-checkbox').prop('checked', this.checked);
            updateBulkActions();
        });
        
        // 개별 체크박스 변경
        $(document).on('change', '.lacuc-checkbox', function() {
            updateBulkActions();
        });
        
        // 일괄 작업 업데이트
        function updateBulkActions() {
            const selectedCount = $('.lacuc-checkbox:checked').length;
            const bulkActions = $('#bulk-actions');
            
            if (selectedCount > 0) {
                bulkActions.removeClass('d-none');
                $('#selected-count').text(selectedCount);
            } else {
                bulkActions.addClass('d-none');
            }
        }
        
        // 일괄 엑셀 내보내기
        $('#bulk-export').click(function() {
            const selectedIds = $('.lacuc-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            
            if (selectedIds.length === 0) {
                alert('내보낼 항목을 선택하세요.');
                return;
            }
            
            // 선택된 ID들을 쿼리 파라미터로 전달
            const queryString = 'ids=' + selectedIds.join(',');
            window.open('cage/ajax/export-lacuc.php?' + queryString, '_blank');
        });
        
        // 일괄 삭제
        $('#bulk-delete').click(function() {
            const selectedIds = $('.lacuc-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            
            if (selectedIds.length === 0) {
                alert('삭제할 항목을 선택하세요.');
                return;
            }
            
            if (confirm(`선택한 ${selectedIds.length}개의 프로젝트를 삭제하시겠습니까?`)) {
                $.ajax({
                    url: 'ajax/delete-lacuc.php',
                    type: 'POST',
                    data: { ids: selectedIds },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert('선택한 프로젝트가 삭제되었습니다.');
                            loadLacucs();
                        } else {
                            alert('오류: ' + (response.message || '삭제에 실패했습니다.'));
                        }
                    },
                    error: function() {
                        alert('서버 오류가 발생했습니다.');
                    }
                });
            }
        });
        
        // 검색
        $('#search-btn').click(function() {
            loadLacucs();
        });
        
        // Enter 키로 검색
        $('#search-approval').keypress(function(e) {
            if (e.which === 13) {
                loadLacucs();
            }
        });
        
        // 상태 필터 변경 시 자동 검색
        $('#status-filter').change(function() {
            loadLacucs();
        });
        
        // 날짜 필터 변경 시 자동 검색
        $('#filter-start-date, #filter-end-date').change(function() {
            loadLacucs();
        });
        
        // 필터 초기화
        $('#clear-date-filter').click(function() {
            $('#filter-start-date').val('');
            $('#filter-end-date').val('');
            loadLacucs();
        });
        
        // 전역 바인딩 (master.php에서 호출 가능하도록)
        window.editLacuc = editLacuc;
        window.loadRoomOptions = loadRoomOptions;
        window.loadRackOptions = loadRackOptions;
    });
    
    // 프로젝트 수정 함수
    function editLacuc(lacucId) {
        // 행에서 승인번호 읽기 (DOM 데이터 속성 이용)
        var row = $('tr[data-lacuc-id="' + lacucId + '"]');
        var approvalNumber = row.data('approval-number') || '';
        $.ajax({
            url: 'ajax/lacuc.php',
            type: 'POST',
            data: { 
                action: 'get',
                id: lacucId,
                approval_number: approvalNumber
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var lacuc = response.data;
                    
                    // 모달 폼에 데이터 채우기
                    currentLacucId = lacucId;
                    $('#modalTitle').text('승인번호 수정');
                    $('#approvalNumber').val(lacuc.approval_number || '');
                    $('#lacucTitle').val(lacuc.title || '');
                    $('#lacucDescription').val(lacuc.description || '');
                    $('#startDate').val(lacuc.start_date || '');
                    $('#endDate').val(lacuc.end_date || '');
                    $('#expectedAnimalCount').val(lacuc.expected_animal_count || '');
                    $('#lacucStatus').val(lacuc.status || 'pending');
                    $('#requiredCages').val(lacuc.required_cages || '');
                    $('#animalName').val(lacuc.animal_name || '');
                    $('#buildingSelect').val(lacuc.building_id || '');
                    $('#roomSelect').val(lacuc.room_id || '');
                    $('#rackSelect').val(lacuc.rack_id || '');
                    $('#cagePosition').val(lacuc.cage_position || '');
                    $('#principalInvestigator').val(lacuc.principal_investigator || '');
                    $('#experimentManager').val(lacuc.experiment_manager || '');
                    $('#experimentContent').val(lacuc.experiment_content || '');
                    $('#cageChanges').val(lacuc.cage_changes || '');
                    $('#animalChanges').val(lacuc.animal_changes || '');
                    $('#experimentNotes').val(lacuc.experiment_notes || '');
                    
                    // 실험참여자 처리 (JSON 배열)
                    if (lacuc.experiment_participants) {
                        try {
                            let participants = lacuc.experiment_participants;
                            if (typeof participants === 'string') participants = JSON.parse(participants);
                            if (typeof participants === 'string') participants = JSON.parse(participants);
                            $('.experiment-participant-checkbox').prop('checked', false);
                            (participants || []).forEach(function(participantId) {
                                $(`#participant_${participantId}`).prop('checked', true);
                            });
                        } catch (e) {
                            console.error('실험참여자 데이터 파싱 오류:', e);
                            $('.experiment-participant-checkbox').prop('checked', false);
                        }
                    } else {
                        $('.experiment-participant-checkbox').prop('checked', false);
                    }
                    
                    // 건물, 방, 랙 옵션 로드
                    if (lacuc.building_id) {
                        loadRoomOptions(lacuc.building_id).then(() => {
                            $('#roomSelect').val(lacuc.room_id);
                            if (lacuc.room_id) {
                                loadRackOptions(lacuc.room_id).then(() => {
                                    $('#rackSelect').val(lacuc.rack_id);
                                }).catch(err => {
                                    console.error('랙 옵션 로드 실패:', err);
                                });
                            }
                        }).catch(err => {
                            console.error('방 옵션 로드 실패:', err);
                        });
                    } else {
                        // 건물이 없는 경우 기본 옵션 로드
                        loadRoomOptions();
                        loadRackOptions();
                    }
                    
                    // 수정 모달 열기
                    $('#lacucModal').modal('show');
                } else {
                    alert('오류: ' + (response.message || '프로젝트 정보를 불러오는데 실패했습니다.'));
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
            }
        });
    }
    
    // 프로젝트 삭제 함수
    function deleteLacuc(lacucId) {
        if (confirm('정말로 이 프로젝트를 삭제하시겠습니까?')) {
            $.ajax({
                url: 'ajax/delete-lacuc.php',
                type: 'POST',
                data: { ids: [lacucId] },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('프로젝트가 성공적으로 삭제되었습니다.');
                        loadLacucs();
                    } else {
                        alert('오류: ' + (response.message || '프로젝트 삭제에 실패했습니다.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        }
    }
    
    // 모달이 열릴 때 폼 초기화
    $('#lacucModal').on('show.bs.modal', function() {
        if (!currentLacucId) {
            $('#lacucForm')[0].reset();
            $('#modalTitle').text('동물실험승인번호 추가');
            // 건물, 방, 랙 옵션 초기화
            $('#roomSelect').empty().append('<option value="">방 선택</option>');
            $('#rackSelect').empty().append('<option value="">랙 선택</option>');
            // 실험참여자 옵션 다시 로드
            loadUserOptions();
        } else {
            // 편집 모드일 때는 체크박스만 초기화
            $('.experiment-participant-checkbox').prop('checked', false);
        }
    });
    </script>
    
</div>
<!-- end page content-->

</div>
<!-- END wrapper -->

<?php include_once(dirname(__DIR__) . '/partials/inc/right-sidebar.php'); ?>

<?php include_once(dirname(__DIR__) . '/partials/inc/footer-scripts.php'); ?>

</body>
</html>

