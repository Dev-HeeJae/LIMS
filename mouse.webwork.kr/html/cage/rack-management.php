<?php
/**
 * 랙 관리 페이지
 */

// 공통 함수 포함 (다른 케이지 페이지와 동일한 경로 패턴)
require_once dirname(__DIR__) . '/config/functions.php';
// DB 초기화 보장 (직접 접근 시에도 메뉴/데이터 로딩 위해 필요)
require_once dirname(__DIR__) . '/config/database_meekro.php';
if (function_exists('initDB')) { initDB(); }

// 로그인 확인 (다른 케이지 페이지와 동일)
requireLogin('../auth/login.php');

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
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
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
                        $page_tit_data = array("subtitle"=>"케이지관리자", "title"=>"랙 관리");
                        include_once(dirname(__DIR__) . '/partials/inc/page-title.php'); 
                    ?>
                    
                    <!-- 랙 관리 내용 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRackModal">
                                        <i class="fas fa-plus"></i> 랙 추가
                                    </button>
                                </div>
                                <h4 class="page-title">
                                    <i class="fas fa-layer-group"></i> 랙 목록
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
                                                    <input type="text" id="search-input" class="form-control" placeholder="랙명으로 검색...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">건물</label>
                                                <select id="building-filter" class="form-select">
                                                    <option value="">전체 건물</option>
                                                    <?php
                                                    try {
                                                        $buildings = DB::query("SELECT CB_UID, CB_NAME FROM CATE_BUILDING WHERE CB_USE = 'Y' ORDER BY CB_SQNC ASC, CB_UID ASC");
                                                        foreach ($buildings as $building) {
                                                            echo '<option value="' . $building['CB_UID'] . '">' . htmlspecialchars($building['CB_NAME']) . '</option>';
                                                        }
                                                    } catch (Exception $e) {
                                                        echo '<option value="">건물 목록을 불러올 수 없습니다.</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">상태</label>
                                                <select id="status-filter" class="form-select">
                                                    <option value="">전체</option>
                                                    <option value="1">활성</option>
                                                    <option value="0">비활성</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">소속</label>
                                                <select id="group-filter" class="form-select">
                                                    <option value="">전체</option>
                                                    <option value="연구실">연구실</option>
                                                    <option value="실험실">실험실</option>
                                                    <option value="기타">기타</option>
                                                </select>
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
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">

                                    <!-- 랙 목록 테이블 -->
                                    <div class="table-responsive">
                                        <table class="table table-centered table-nowrap mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="text-center" style="width: 50px;">
                                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                                    </th>
                                                    <th style="width: 120px;">랙이름</th>
                                                    <th style="width: 100px;">건물</th>
                                                    <th style="width: 100px;">방</th>
                                                    <th class="text-center" style="width: 120px;">총 케이지 공간</th>
                                                    <th class="text-center" style="width: 100px;">운용케이지수</th>
                                                    <th class="text-center" style="width: 100px;">여유 케이지수</th>
                                                    <th class="text-center" style="width: 80px;">동물수</th>
                                                    <th class="text-center" style="width: 80px;">상태</th>
                                                    <th class="text-center" style="width: 100px;">작업</th>
                                                </tr>
                                            </thead>
                                            <tbody id="rackTableBody">
                                                <tr>
                                                    <td colspan="11" class="text-center">
                                                        <div class="spinner-border text-primary" role="status">
                                                            <span class="visually-hidden">로딩 중...</span>
                                                        </div>
                                                        <div class="mt-2">랙 목록을 불러오는 중...</div>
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
                                            <button id="bulk-delete" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash me-1"></i>일괄 삭제
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- container -->
            </div> <!-- content -->
            
            <?php include_once(dirname(__DIR__) . '/partials/inc/footer.php'); ?>
        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->

    <!-- 랙 추가 모달 -->
    <div class="modal fade" id="addRackModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">랙 추가</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addRackForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="rackName" class="form-label">랙 이름 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="rackName" name="rack_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="buildingSelect" class="form-label">건물 <span class="text-danger">*</span></label>
                            <select class="form-select" id="buildingSelect" name="building_id" required>
                                <option value="">선택하세요</option>
                                <?php
                                try {
                                    $buildings = DB::query("SELECT CB_UID, CB_NAME FROM CATE_BUILDING WHERE CB_USE = 'Y' ORDER BY CB_SQNC ASC, CB_UID ASC");
                                    foreach ($buildings as $building) {
                                        echo '<option value="' . $building['CB_UID'] . '">' . htmlspecialchars($building['CB_NAME']) . '</option>';
                                    }
                                } catch (Exception $e) {
                                    echo '<option value="">건물 목록을 불러올 수 없습니다.</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="roomSelect" class="form-label">룸 <span class="text-danger">*</span></label>
                            <select class="form-select" id="roomSelect" name="room_id" required>
                                <option value="">선택하세요</option>
                                <?php
                                try {
                                    $rooms = DB::query("SELECT CR_UID, CR_NAME, CB_NAME FROM CATE_ROOM CR LEFT JOIN CATE_BUILDING CB ON CR.CB_UID = CB.CB_UID WHERE CR.CR_USE = 'Y' ORDER BY CB.CB_NAME, CR.CR_NAME");
                                    foreach ($rooms as $room) {
                                        echo '<option value="' . $room['CR_UID'] . '" data-building="' . $room['CB_UID'] . '">' . htmlspecialchars($room['CB_NAME'] . ' - ' . $room['CR_NAME']) . '</option>';
                                    }
                                } catch (Exception $e) {
                                    echo '<option value="">룸 목록을 불러올 수 없습니다.</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="rackSize" class="form-label">총 케이지 공간: NxM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="rackSize" name="rack_size" placeholder="예: 3x4" required>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rackStatus" name="rack_status" checked>
                                <label class="form-check-label" for="rackStatus">
                                    활성화
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                        <button type="submit" class="btn btn-primary">추가</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 랙 수정 모달 -->
    <div class="modal fade" id="editRackModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">랙 수정</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editRackForm">
                    <input type="hidden" id="editRackId" name="rack_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editRackName" class="form-label">랙 이름 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editRackName" name="rack_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editBuildingSelect" class="form-label">건물 <span class="text-danger">*</span></label>
                            <select class="form-select" id="editBuildingSelect" name="building_id" required>
                                <option value="">선택하세요</option>
                                <?php
                                try {
                                    $buildings = DB::query("SELECT CB_UID, CB_NAME FROM CATE_BUILDING WHERE CB_USE = 'Y' ORDER BY CB_SQNC ASC, CB_UID ASC");
                                    foreach ($buildings as $building) {
                                        echo '<option value="' . $building['CB_UID'] . '">' . htmlspecialchars($building['CB_NAME']) . '</option>';
                                    }
                                } catch (Exception $e) {
                                    echo '<option value="">건물 목록을 불러올 수 없습니다.</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editRoomSelect" class="form-label">룸 <span class="text-danger">*</span></label>
                            <select class="form-select" id="editRoomSelect" name="room_id" required>
                                <option value="">선택하세요</option>
    <?php 
                                try {
                                    $rooms = DB::query("SELECT CR_UID, CR_NAME, CB_NAME FROM CATE_ROOM CR LEFT JOIN CATE_BUILDING CB ON CR.CB_UID = CB.CB_UID WHERE CR.CR_USE = 'Y' ORDER BY CB.CB_NAME, CR.CR_NAME");
                                    foreach ($rooms as $room) {
                                        echo '<option value="' . $room['CR_UID'] . '" data-building="' . $room['CB_UID'] . '">' . htmlspecialchars($room['CB_NAME'] . ' - ' . $room['CR_NAME']) . '</option>';
                                    }
                                } catch (Exception $e) {
                                    echo '<option value="">룸 목록을 불러올 수 없습니다.</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editRackSize" class="form-label">총 케이지 공간: NxM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editRackSize" name="rack_size" placeholder="예: 3x4" required>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="editRackStatus" name="rack_status">
                                <label class="form-check-label" for="editRackStatus">
                                    활성화
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                        <button type="submit" class="btn btn-primary">수정</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include_once(dirname(__DIR__) . '/partials/inc/right-sidebar.php'); ?>
    <?php include_once(dirname(__DIR__) . '/partials/inc/footer-scripts.php'); ?>
    
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
    $(document).ready(function() {
        // 페이지 로드 시 랙 목록 불러오기
        loadRacks();
        
        // 30초마다 자동으로 랙 목록 새로고침 (실시간 업데이트)
        setInterval(function() {
            loadRacks();
        }, 30000);
        
        // 전체 선택/해제
        $('#selectAll').change(function() {
            $('.rack-checkbox').prop('checked', this.checked);
            updateBulkActions();
        });
        
        // 개별 체크박스 변경
        $(document).on('change', '.rack-checkbox', function() {
            updateBulkActions();
        });
        
        // Select2 초기화 (추가 모달)
        $('#roomSelect').select2({
            placeholder: '룸을 검색하거나 선택하세요',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#addRackModal')
        });
        
        // Select2 초기화 (수정 모달)
        $('#editRoomSelect').select2({
            placeholder: '룸을 검색하거나 선택하세요',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#editRackModal')
        });
        
        // 건물 선택에 따른 룸 필터링 (추가 모달)
        $('#buildingSelect').change(function() {
            const selectedBuilding = $(this).val();
            const $roomSelect = $('#roomSelect');
            
            // 모든 옵션을 다시 표시
            $roomSelect.find('option').show();
            
            if (selectedBuilding) {
                // 선택된 건물의 룸만 표시
                $roomSelect.find('option').each(function() {
                    if ($(this).val() !== '' && $(this).data('building') !== selectedBuilding) {
                        $(this).hide();
                    }
                });
            }
            
            // 룸 선택 초기화
            $roomSelect.val('').trigger('change');
        });
        
        // 건물 선택에 따른 룸 필터링 (수정 모달)
        $('#editBuildingSelect').change(function() {
            const selectedBuilding = $(this).val();
            const $roomSelect = $('#editRoomSelect');
            
            // 모든 옵션을 다시 표시
            $roomSelect.find('option').show();
            
            if (selectedBuilding) {
                // 선택된 건물의 룸만 표시
                $roomSelect.find('option').each(function() {
                    if ($(this).val() !== '' && $(this).data('building') !== selectedBuilding) {
                        $(this).hide();
                    }
                });
            }
            
            // 룸 선택 초기화
            $roomSelect.val('').trigger('change');
        });
        
        // 일괄 삭제
        $('#bulk-delete').click(function() {
            const selectedIds = $('.rack-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            
            if (selectedIds.length === 0) {
                alert('삭제할 랙을 선택해주세요.');
                return;
            }
            
            if (confirm('선택한 ' + selectedIds.length + '개의 랙을 삭제하시겠습니까?')) {
                $.ajax({
                    url: 'ajax/delete-rack.php',
                    type: 'POST',
                    data: { 
                        action: 'bulk_delete',
                        rack_ids: selectedIds 
                    },
                    dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('선택한 랙들이 성공적으로 삭제되었습니다.');
                        loadRacks(); // 목록 새로고침
                    } else {
                        alert('오류: ' + (response.message || '랙 삭제에 실패했습니다.'));
                    }
                },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                    }
                });
            }
        });
        
        // 랙 추가 폼 제출
        $('#addRackForm').submit(function(e) {
            e.preventDefault();
            
            // 폼 데이터 수집
            var formData = {
                rack_name: $('#rackName').val(),
                rack_size: $('#rackSize').val(),
                room_id: $('#roomSelect').val(),
                rack_status: $('#rackStatus').is(':checked') ? '1' : '0'
            };
            
            // 디버깅: 전송할 데이터 확인
            console.log('Sending data:', formData);
            
            $.ajax({
                url: 'ajax/add-rack.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert('랙이 성공적으로 추가되었습니다.');
                            $('#addRackModal').modal('hide');
                            loadRacks(); // 목록 새로고침
                        } else {
                            alert('오류: ' + (response.message || '랙 추가에 실패했습니다.'));
                        }
                    },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    console.error('Response:', xhr.responseText);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        });
        
        // 랙 수정 폼 제출
        $('#editRackForm').submit(function(e) {
            e.preventDefault();
            
            // 폼 데이터 수집
            var formData = {
                action: 'update',
                rack_id: $('#editRackId').val(),
                rack_name: $('#editRackName').val(),
                rack_size: $('#editRackSize').val(),
                room_id: $('#editRoomSelect').val(),
                rack_status: $('#editRackStatus').is(':checked') ? '1' : '0'
            };
            
            // 디버깅: 전송할 데이터 확인
            console.log('Sending update data:', formData);
            
            $.ajax({
                url: 'ajax/rack.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('랙이 성공적으로 수정되었습니다.');
                        $('#editRackModal').modal('hide');
                        loadRacks(); // 목록 새로고침
                    } else {
                        alert('오류: ' + (response.message || '랙 수정에 실패했습니다.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    console.error('Response:', xhr.responseText);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        });
    });
    
    // 일괄 작업 표시/숨김 업데이트
    function updateBulkActions() {
        const selectedCount = $('.rack-checkbox:checked').length;
        const bulkActions = $('#bulk-actions');
        const selectedCountSpan = $('#selected-count');
        
        selectedCountSpan.text(selectedCount);
        
        if (selectedCount > 0) {
            bulkActions.removeClass('d-none');
        } else {
            bulkActions.addClass('d-none');
        }
    }
    
    // 랙 목록 불러오기
    function loadRacks() {
        $.ajax({
            url: 'ajax/rack.php',
            type: 'POST',
            data: { action: 'list' },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    renderRackList(response.data);
                } else {
                    console.error('랙 목록 로드 실패:', response.message);
                    $('#rackTableBody').html('<tr><td colspan="10" class="text-center text-danger">랙 목록을 불러오는데 실패했습니다.</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                $('#rackTableBody').html('<tr><td colspan="10" class="text-center text-danger">서버 오류가 발생했습니다.</td></tr>');
            }
        });
    }
    
    // 총 케이지 수 계산 함수
    function calculateTotalCages(size) {
        if (!size) return 0;
        
        // 크기에서 행x열 계산 (예: "3x5" -> 3*5 = 15)
        const sizeMatch = size.match(/(\d+)x(\d+)/i);
        if (sizeMatch) {
            const rows = parseInt(sizeMatch[1]);
            const cols = parseInt(sizeMatch[2]);
            return rows * cols;
        }
        
        // 크기 형식이 맞지 않으면 0 반환
        return 0;
    }
    
    // 공간 포맷팅 함수
    function formatSpace(size, totalCages) {
        if (!size) return '-';
        
        // 크기에서 행x열 계산 (예: "3x5" -> 3*5 = 15)
        const sizeMatch = size.match(/(\d+)x(\d+)/i);
        if (sizeMatch) {
            const rows = parseInt(sizeMatch[1]);
            const cols = parseInt(sizeMatch[2]);
            const calculatedTotal = rows * cols;
            return `${calculatedTotal}(${size})`;
        }
        
        // 크기 형식이 맞지 않으면 원래 크기 표시
        return size;
    }
    
    // 랙 목록 렌더링
    function renderRackList(racks) {
        const tbody = $('#rackTableBody');
        tbody.empty();
        
        if (!racks || racks.length === 0) {
            tbody.html(`
                <tr>
                    <td colspan="10" class="text-center text-muted">
                        <i class="fas fa-layer-group fa-3x mb-3"></i>
                        <p>등록된 랙이 없습니다.</p>
                    </td>
                </tr>
            `);
            return;
        }
        
        racks.forEach(function(rack) {
            const statusBadge = rack.status == 1 ? 
                '<span class="badge bg-success">활성</span>' : 
                '<span class="badge bg-secondary">비활성</span>';
            
            const row = `
                <tr data-rack-id="${rack.id}">
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input rack-checkbox" value="${rack.id}">
                    </td>
                    <td>
                        <div>
                            <h6 class="mb-1 text-primary">${rack.name}</h6>
                        </div>
                    </td>
                    <td><span class="text-info">${rack.building_name || '미지정'}</span></td>
                    <td><span class="text-success">${rack.room_name || '미지정'}</span></td>
                    <td class="text-center fw-bold text-primary">${formatSpace(rack.size, rack.total_cages)}</td>
                    <td class="text-center text-warning fw-bold">${rack.used_cages || 0}</td>
                    <td class="text-center text-success fw-bold">${rack.available_cages || 0}</td>
                    <td class="text-center text-info fw-bold">${rack.animal_count || 0}</td>
                    <td class="text-center">${statusBadge}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="editRack(${rack.id})" title="수정">
                                <i class="fas fa-edit text-primary"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteRack(${rack.id})" title="삭제">
                                <i class="fas fa-trash text-danger"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }
    
    // 랙 수정 함수
    function editRack(rackId) {
        $.ajax({
            url: 'ajax/rack.php',
            type: 'POST',
            data: { action: 'get', rack_id: rackId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const rack = response.data;
                    $('#editRackId').val(rack.CRK_UID);
                    $('#editRackName').val(rack.CRK_NAME);
                    $('#editRackSize').val(rack.CRK_SIZE || '');
                    $('#editBuildingSelect').val(rack.CB_UID || '');
                    $('#editRoomSelect').val(rack.CR_UID || '');
                    $('#editRackStatus').prop('checked', rack.CRK_USE == '1');
                    
                    // 건물 선택에 따른 룸 필터링 적용
                    const selectedBuilding = $('#editBuildingSelect').val();
                    if (selectedBuilding) {
                        $('#editRoomSelect option').each(function() {
                            if ($(this).val() !== '' && $(this).data('building') !== selectedBuilding) {
                                $(this).hide();
                            }
                        });
                    }
                    
                    // 수정 모달 열기
                    $('#editRackModal').modal('show');
                } else {
                    alert('오류: ' + (response.message || '랙 정보를 불러오는데 실패했습니다.'));
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
            }
        });
    }
    
    // 랙 삭제 함수
    function deleteRack(rackId) {
        if (confirm('정말로 이 랙을 삭제하시겠습니까?')) {
            $.ajax({
                url: 'ajax/delete-rack.php',
                type: 'POST',
                data: { 
                    action: 'delete',
                    rack_id: rackId 
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('랙이 성공적으로 삭제되었습니다.');
                        loadRacks(); // 목록 새로고침
                    } else {
                        alert('오류: ' + (response.message || '랙 삭제에 실패했습니다.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        }
    }
    </script>


</body>
</html>
