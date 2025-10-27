<?php
/**
 * 룸 관리 페이지
 */

// 공통 함수 포함
require_once __DIR__ . '/../config/functions.php';

// 로그인 확인
requireLogin(__DIR__ . '/../auth/login.php');

// 관리자 권한 확인
if (!isAdmin()) {
    header('Location: ' . getDashboardUrl());
    exit;
}

include_once(__DIR__ . '/../partials/inc/html.php');
?>

<head>
    <?php include_once(__DIR__ . '/../partials/inc/title-meta.php'); ?>
    <?php include_once(__DIR__ . '/../partials/inc/head-css.php'); ?>
</head>

<body>
    <?php include_once(__DIR__ . '/../partials/inc/preloader.php'); ?>
    
    <!-- Begin page -->
    <div class="wrapper">
        <?php include_once(__DIR__ . '/../partials/inc/menu.php'); ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    <?php 
                        $page_tit_data = array("subtitle"=>"관리자", "title"=>"룸 관리");
                        include_once(__DIR__ . '/../partials/inc/page-title.php'); 
                    ?>
                    
                    <!-- 룸 관리 내용 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                                        <i class="fas fa-plus"></i> 룸 추가
                                    </button>
                                </div>
                                <h4 class="page-title">
                                    <i class="fas fa-door-open"></i> 룸 목록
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
                                                    <input type="text" id="search-input" class="form-control" placeholder="룸명 또는 코드로 검색...">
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
                                                <select id="purpose-filter" class="form-select">
                                                    <option value="">전체</option>
                                                    <option value="실험실">실험실</option>
                                                    <option value="사육실">사육실</option>
                                                    <option value="저장실">저장실</option>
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
                                    <div class="table-responsive">
                                        <table class="table table-centered table-nowrap mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">
                                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                                    </th>
                                                    <th class="text-center">룸 코드</th>
                                                    <th>룸명</th>
                                                    <th>건물</th>
                                                    <th>층수</th>
                                                    <th>소속</th>
                                                    <th class="text-center">총 랙</th>
                                                    <th class="text-center">총 케이지</th>
                                                    <th>상태</th>
                                                    <th>수정일</th>
                                                    <th class="text-center">작업</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                try {
                                                    // 룸 목록 조회
                                                    $rooms = DB::query("
                                                        SELECT 
                                                            CR.CR_UID as ROOM_ID,
                                                            CR.CR_UID as ROOM_CODE,
                                                            CR.CR_NAME as ROOM_NAME,
                                                            CB.CB_NAME as BUILDING_NAME,
                                                            CR.CR_LAYER as ROOM_LAYER,
                                                            CR.CR_GROP as ROOM_PURPOSE,
                                                            '' as ROOM_DESCRIPTION,
                                                            CASE WHEN CR.CR_USE = 'Y' THEN 1 ELSE 0 END as IS_ACTIVE,
                                                            CR.CR_EDT_DT as CREATED_AT,
                                                            '' as CREATED_BY_NAME,
                                                            COALESCE(rack_count.TOTAL_RACKS, 0) as TOTAL_RACKS,
                                                            COALESCE(cage_count.TOTAL_CAGES, 0) as TOTAL_CAGES
                                                        FROM CATE_ROOM CR
                                                        LEFT JOIN CATE_BUILDING CB ON CR.CB_UID = CB.CB_UID
                                                        LEFT JOIN (
                                                            SELECT CR_UID, COUNT(*) as TOTAL_RACKS 
                                                            FROM CATE_RACK 
                                                            GROUP BY CR_UID
                                                        ) rack_count ON CR.CR_UID = rack_count.CR_UID
                                                        LEFT JOIN (
                                                            SELECT 
                                                                CRK.CR_UID,
                                                                COUNT(*) as TOTAL_CAGES
                                                            FROM MOUSE_CAGE MC
                                                            INNER JOIN CATE_RACK CRK ON MC.CRK_UID = CRK.CRK_UID
                                                            WHERE MC.MC_USE = 'Y'
                                                            GROUP BY CRK.CR_UID
                                                        ) cage_count ON CR.CR_UID = cage_count.CR_UID
                                                        ORDER BY CB.CB_SQNC ASC, CR.CR_SQNC ASC, CR.CR_UID ASC
                                                    ");
                                                    
                                                    // 디버깅: 랙 데이터 확인
                                                    $debugRacks = DB::query("SELECT CR_UID, CRK_NAME, CRK_USE FROM CATE_RACK LIMIT 5");
                                                    error_log("Debug racks: " . print_r($debugRacks, true));
                                                    
                                                    if (empty($rooms)) {
                                                        echo '<tr>
                                                            <td colspan="11" class="text-center text-muted">
                                                                <i class="fas fa-door-open fa-3x mb-3"></i>
                                                                <p>등록된 룸이 없습니다.</p>
                                                            </td>
                                                        </tr>';
                                                    } else {
                                                        foreach ($rooms as $room) {
                                                            $statusBadge = $room['IS_ACTIVE'] ? 
                                                                '<span class="badge bg-success">활성</span>' : 
                                                                '<span class="badge bg-secondary">비활성</span>';
                                                            
                                                            echo '<tr>
                                                                <td class="text-center">
                                                                    <input type="checkbox" class="form-check-input room-checkbox" value="' . $room['ROOM_ID'] . '">
                                                                </td>
                                                                <td class="fw-bold text-center">' . htmlspecialchars($room['ROOM_CODE']) . '</td>
                                                                <td>
                                                                    <div>
                                                                        <h6 class="mb-1">' . htmlspecialchars($room['ROOM_NAME']) . '</h6>
                                                                        ' . ($room['ROOM_DESCRIPTION'] ? '<small class="text-muted">' . htmlspecialchars($room['ROOM_DESCRIPTION']) . '</small>' : '') . '
                                                                    </div>
                                                                </td>
                                                                <td>' . htmlspecialchars($room['BUILDING_NAME'] ?: '-') . '</td>
                                                                <td>' . ($room['ROOM_LAYER'] ? $room['ROOM_LAYER'] . '층' : '-') . '</td>
                                                                <td>' . htmlspecialchars($room['ROOM_PURPOSE'] ?: '-') . '</td>
                                                                <td class="text-center">' . $room['TOTAL_RACKS'] . '</td>
                                                                <td class="text-center">' . $room['TOTAL_CAGES'] . '</td>
                                                                <td>' . $statusBadge . '</td>
                                                                <td>' . ($room['CREATED_AT'] ? date('Y-m-d H:i', strtotime($room['CREATED_AT'])) : '-') . '</td>
                                                                <td class="text-center">
                                                                    <div class="btn-group" role="group">
                                                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="editRoom(' . $room['ROOM_ID'] . ')" title="수정">
                                                                            <i class="fas fa-edit"></i>
                                                                        </button>
                                                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteRoom(' . $room['ROOM_ID'] . ')" title="삭제">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    </div>
                                                                </td>
                                                            </tr>';
                                                        }
                                                    }
                                                } catch (Exception $e) {
                                                    echo '<tr>
                                                        <td colspan="11" class="text-center text-danger">
                                                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                                                            <p>룸 목록을 불러오는 중 오류가 발생했습니다.</p>
                                                            <small>' . htmlspecialchars($e->getMessage()) . '</small>
                                                    </td>
                                                    </tr>';
                                                }
                                                ?>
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
                </div>
                <!-- container -->
            </div>
            <!-- content -->
            
            <!-- 룸 추가 모달 -->
            <div class="modal fade" id="addRoomModal" tabindex="-1" aria-labelledby="addRoomModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addRoomModalLabel">룸 추가</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="addRoomForm">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="roomName" class="form-label">룸명 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="roomName" name="room_name" required placeholder="예: 실험실 A-101">
                                </div>
                                <div class="mb-3">
                                    <label for="roomBuilding" class="form-label">건물 <span class="text-danger">*</span></label>
                                    <select class="form-select" id="roomBuilding" name="room_building" required>
                                        <option value="">건물을 선택하세요</option>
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
                                    <label for="roomLayer" class="form-label">층수</label>
                                    <input type="number" class="form-control" id="roomLayer" name="room_layer" min="1" placeholder="예: 1">
                                </div>
                                <div class="mb-3">
                                    <label for="roomPurpose" class="form-label">소속</label>
                                    <select class="form-select" id="roomPurpose" name="room_purpose">
                                        <option value="">소속을 선택하세요</option>
                                        <option value="실험실">실험실</option>
                                        <option value="사육실">사육실</option>
                                        <option value="저장실">저장실</option>
                                        <option value="기타">기타</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="roomDescription" class="form-label">설명</label>
                                    <textarea class="form-control" id="roomDescription" name="room_description" rows="3" placeholder="룸에 대한 추가 설명을 입력하세요"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="roomStatus" class="form-label">상태</label>
                                    <select class="form-select" id="roomStatus" name="room_status">
                                        <option value="1" selected>활성</option>
                                        <option value="0">비활성</option>
                                    </select>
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
            
            <!-- 룸 수정 모달 -->
            <div class="modal fade" id="editRoomModal" tabindex="-1" aria-labelledby="editRoomModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editRoomModalLabel">룸 수정</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editRoomForm">
                            <input type="hidden" id="editRoomId" name="room_id">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="editRoomName" class="form-label">룸명 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="editRoomName" name="room_name" required placeholder="예: 실험실 A-101">
                                </div>
                                <div class="mb-3">
                                    <label for="editRoomBuilding" class="form-label">건물 <span class="text-danger">*</span></label>
                                    <select class="form-select" id="editRoomBuilding" name="room_building" required>
                                        <option value="">건물을 선택하세요</option>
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
                                    <label for="editRoomLayer" class="form-label">층수</label>
                                    <input type="number" class="form-control" id="editRoomLayer" name="room_layer" min="1" placeholder="예: 1">
                                </div>
                                <div class="mb-3">
                                    <label for="editRoomPurpose" class="form-label">소속</label>
                                    <select class="form-select" id="editRoomPurpose" name="room_purpose">
                                        <option value="">소속을 선택하세요</option>
                                        <option value="실험실">실험실</option>
                                        <option value="사육실">사육실</option>
                                        <option value="저장실">저장실</option>
                                        <option value="기타">기타</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="editRoomDescription" class="form-label">설명</label>
                                    <textarea class="form-control" id="editRoomDescription" name="room_description" rows="3" placeholder="룸에 대한 추가 설명을 입력하세요"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="editRoomStatus" class="form-label">상태</label>
                                    <select class="form-select" id="editRoomStatus" name="room_status">
                                        <option value="1">활성</option>
                                        <option value="0">비활성</option>
                                    </select>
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
            
            <?php include_once(__DIR__ . '/../partials/inc/footer.php'); ?>
        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->

    <?php 
        include_once(__DIR__ . '/../partials/inc/right-sidebar.php'); 
        include_once(__DIR__ . '/../partials/inc/footer-scripts.php'); 
    ?>
    
    <script>
    $(document).ready(function() {
        // 검색 및 필터 기능
        $('#search-btn').on('click', function() {
            filterRooms();
        });
        
        $('#search-input').on('keypress', function(e) {
            if (e.which === 13) {
                filterRooms();
            }
        });
        
        $('#building-filter, #status-filter, #purpose-filter').on('change', function() {
            filterRooms();
        });
        
        // 룸 추가 폼 제출 처리
        $('#addRoomForm').on('submit', function(e) {
            e.preventDefault();
            
            var formData = {
                room_name: $('#roomName').val(),
                room_building: $('#roomBuilding').val(),
                room_layer: $('#roomLayer').val(),
                room_purpose: $('#roomPurpose').val(),
                room_description: $('#roomDescription').val(),
                room_status: $('#roomStatus').val()
            };
            
            // 필수 필드 검증
            if (!formData.room_name.trim()) {
                alert('룸명을 입력해주세요.');
                $('#roomName').focus();
                return;
            }
            
            if (!formData.room_building) {
                alert('건물을 선택해주세요.');
                $('#roomBuilding').focus();
                return;
            }
            
            // AJAX로 룸 추가 요청
            $.ajax({
                url: 'ajax/add-room.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('룸이 성공적으로 추가되었습니다.');
                        $('#addRoomModal').modal('hide');
                        $('#addRoomForm')[0].reset();
                        // 페이지 새로고침
                        location.reload();
                    } else {
                        alert('오류: ' + (response.message || '룸 추가에 실패했습니다.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        });
        
        // 모달이 닫힐 때 폼 초기화
        $('#addRoomModal').on('hidden.bs.modal', function() {
            $('#addRoomForm')[0].reset();
        });
        
        // 룸 수정 폼 제출 처리
        $('#editRoomForm').on('submit', function(e) {
            e.preventDefault();
            
            var formData = {
                action: 'update',
                room_id: $('#editRoomId').val(),
                room_name: $('#editRoomName').val(),
                room_building: $('#editRoomBuilding').val(),
                room_layer: $('#editRoomLayer').val(),
                room_purpose: $('#editRoomPurpose').val(),
                room_description: $('#editRoomDescription').val(),
                room_status: $('#editRoomStatus').val()
            };
            
            // 필수 필드 검증
            if (!formData.room_name.trim()) {
                alert('룸명을 입력해주세요.');
                $('#editRoomName').focus();
                return;
            }
            
            if (!formData.room_building) {
                alert('건물을 선택해주세요.');
                $('#editRoomBuilding').focus();
                return;
            }
            
            // AJAX로 룸 수정 요청
            $.ajax({
                url: 'ajax/room.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('룸이 성공적으로 수정되었습니다.');
                        $('#editRoomModal').modal('hide');
                        $('#editRoomForm')[0].reset();
                        // 페이지 새로고침
                        setTimeout(function() {
                            location.reload();
                        }, 500);
                    } else {
                        alert('오류: ' + (response.message || '룸 수정에 실패했습니다.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        });
        
        // 수정 모달이 닫힐 때 폼 초기화
        $('#editRoomModal').on('hidden.bs.modal', function() {
            $('#editRoomForm')[0].reset();
        });
        
        // 전체 선택 체크박스
        $('#selectAll').on('change', function() {
            $('.room-checkbox').prop('checked', this.checked);
            updateBulkDeleteButton();
        });
        
        // 개별 체크박스 변경 시
        $(document).on('change', '.room-checkbox', function() {
            updateBulkDeleteButton();
            updateSelectAllCheckbox();
        });
        
        // 일괄 삭제 버튼
        $('#bulk-delete').on('click', function() {
            var selectedRooms = $('.room-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            
            if (selectedRooms.length === 0) {
                alert('삭제할 룸을 선택해주세요.');
                return;
            }
            
            if (confirm('선택한 ' + selectedRooms.length + '개의 룸을 삭제하시겠습니까?')) {
                bulkDeleteRooms(selectedRooms);
            }
        });
        
        // 필터링 함수
        function filterRooms() {
            var searchTerm = $('#search-input').val().toLowerCase();
            var buildingFilter = $('#building-filter').val();
            var statusFilter = $('#status-filter').val();
            var purposeFilter = $('#purpose-filter').val();
            
            $('tbody tr').each(function() {
                var $row = $(this);
                var roomCode = $row.find('td:eq(0)').text().toLowerCase();
                var roomName = $row.find('td:eq(1)').text().toLowerCase();
                var buildingName = $row.find('td:eq(2)').text().toLowerCase();
                var roomPurpose = $row.find('td:eq(4)').text().toLowerCase();
                var roomStatus = $row.find('td:eq(7)').text().toLowerCase();
                
                var matchesSearch = roomCode.includes(searchTerm) || roomName.includes(searchTerm);
                var matchesBuilding = !buildingFilter || buildingName.includes(buildingFilter);
                var matchesStatus = !statusFilter || (statusFilter === '1' && roomStatus.includes('활성')) || (statusFilter === '0' && roomStatus.includes('비활성'));
                var matchesPurpose = !purposeFilter || roomPurpose.includes(purposeFilter);
                
                if (matchesSearch && matchesBuilding && matchesStatus && matchesPurpose) {
                    $row.show();
                } else {
                    $row.hide();
                }
            });
        }
        
        // 일괄 삭제 버튼 상태 업데이트
        function updateBulkDeleteButton() {
            var selectedCount = $('.room-checkbox:checked').length;
            var bulkActions = $('#bulk-actions');
            var selectedCountSpan = $('#selected-count');
            
            if (selectedCount > 0) {
                bulkActions.removeClass('d-none');
                selectedCountSpan.text(selectedCount);
            } else {
                bulkActions.addClass('d-none');
            }
        }
        
        // 전체 선택 체크박스 상태 업데이트
        function updateSelectAllCheckbox() {
            var totalCheckboxes = $('.room-checkbox').length;
            var checkedCheckboxes = $('.room-checkbox:checked').length;
            
            if (checkedCheckboxes === 0) {
                $('#selectAll').prop('indeterminate', false).prop('checked', false);
            } else if (checkedCheckboxes === totalCheckboxes) {
                $('#selectAll').prop('indeterminate', false).prop('checked', true);
            } else {
                $('#selectAll').prop('indeterminate', true);
            }
        }
        
        // 일괄 삭제 실행
        function bulkDeleteRooms(roomIds) {
            $.ajax({
                url: 'ajax/bulk-delete-room.php',
                type: 'POST',
                data: { room_ids: roomIds },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('선택한 ' + roomIds.length + '개의 룸이 성공적으로 삭제되었습니다.');
                        location.reload();
                    } else {
                        alert('오류: ' + (response.message || '일괄 삭제에 실패했습니다.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        }
    });
    
    // 룸 편집 함수
    function editRoom(roomId) {
        // 룸 정보를 AJAX로 가져와서 모달에 채우기
        $.ajax({
            url: 'ajax/room.php',
            type: 'POST',
            data: { 
                action: 'get',
                room_id: roomId 
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var room = response.data;
                    
                    // 모달 폼에 데이터 채우기
                    $('#editRoomId').val(room.room_id);
                    $('#editRoomName').val(room.room_name || '');
                    $('#editRoomBuilding').val(room.room_building || '');
                    $('#editRoomLayer').val(room.room_layer || '');
                    $('#editRoomPurpose').val(room.room_purpose || '');
                    $('#editRoomDescription').val(room.room_description || '');
                    $('#editRoomStatus').val(room.room_status || 1);
                    
                    // 수정 모달 열기
                    $('#editRoomModal').modal('show');
                } else {
                    alert('오류: ' + (response.message || '룸 정보를 불러오는데 실패했습니다.'));
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
            }
        });
    }
    
    // 룸 삭제 함수
    function deleteRoom(roomId) {
        if (confirm('정말로 이 룸을 삭제하시겠습니까?')) {
            $.ajax({
                url: 'ajax/delete-room.php',
                type: 'POST',
                data: { room_id: roomId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('룸이 성공적으로 삭제되었습니다.');
                        location.reload();
                    } else {
                        alert('오류: ' + (response.message || '룸 삭제에 실패했습니다.'));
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
