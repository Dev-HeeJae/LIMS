<?php
/**
 * 건물 관리 페이지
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
                        $page_tit_data = array("subtitle"=>"관리자", "title"=>"건물 관리");
                        include_once(__DIR__ . '/../partials/inc/page-title.php'); 
                    ?>
                    
                    <!-- 건물 관리 내용 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBuildingModal">
                                        <i class="fas fa-plus"></i> 건물 추가
                                    </button>
                                </div>
                                <h4 class="page-title">
                                    <i class="fas fa-building"></i> 건물 목록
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
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">검색</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                                    <input type="text" id="search-input" class="form-control" placeholder="건물명 또는 코드로 검색...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">상태</label>
                                                <select id="status-filter" class="form-select">
                                                    <option value="">전체</option>
                                                    <option value="1">활성</option>
                                                    <option value="0">비활성</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">층수</label>
                                                <select id="layer-filter" class="form-select">
                                                    <option value="">전체</option>
                                                    <option value="1">1층</option>
                                                    <option value="2">2층</option>
                                                    <option value="3">3층</option>
                                                    <option value="4">4층</option>
                                                    <option value="5">5층 이상</option>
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
                                                    <th class="text-center">건물 코드</th>
                                                    <th>건물명</th>
                                                    <th>위치</th>
                                                    <th>층수</th>
                                                    <th>유형</th>
                                                    <th class="text-center">총 룸</th>
                                                    <th class="text-center">총 케이지</th>
                                                    <th>상태</th>
                                                    <th>수정일</th>
                                                    <th class="text-center">작업</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                try {
                                                    // 건물 목록 조회 (CATE_BUILDING 테이블 사용)
                                                    $buildings = DB::query("
                                                        SELECT 
                                                            CB.CB_UID as BUILDING_ID,
                                                            CB.CB_UID as BUILDING_CODE,
                                                            CB.CB_NAME as BUILDING_NAME,
                                                            'building' as BUILDING_TYPE,
                                                            CB.CB_LOCATION as BUILDING_LOCATION,
                                                            CB.CB_LAYER as BUILDING_HEIGHT,
                                                            '' as BUILDING_DESCRIPTION,
                                                            CASE WHEN CB.CB_USE = 'Y' THEN 1 ELSE 0 END as IS_ACTIVE,
                                                            CB.CB_EDT_DT as CREATED_AT,
                                                            '' as CREATED_BY_NAME,
                                                            COALESCE(ROOM_COUNT.TOTAL_ROOMS, 0) as TOTAL_ROOMS,
                                                            COALESCE(CAGE_COUNT.TOTAL_CAGES, 0) as TOTAL_CAGES
                                                        FROM CATE_BUILDING CB
                                                        LEFT JOIN (
                                                            SELECT 
                                                                CB_UID,
                                                                COUNT(*) as TOTAL_ROOMS
                                                            FROM CATE_ROOM
                                                            GROUP BY CB_UID
                                                        ) ROOM_COUNT ON CB.CB_UID = ROOM_COUNT.CB_UID
                                                        LEFT JOIN (
                                                            SELECT 
                                                                CR.CB_UID,
                                                                COUNT(*) as TOTAL_CAGES
                                                            FROM MOUSE_CAGE MC
                                                            INNER JOIN CATE_RACK CRK ON MC.CRK_UID = CRK.CRK_UID
                                                            INNER JOIN CATE_ROOM CR ON CRK.CR_UID = CR.CR_UID
                                                            WHERE MC.MC_USE = 'Y'
                                                            GROUP BY CR.CB_UID
                                                        ) CAGE_COUNT ON CB.CB_UID = CAGE_COUNT.CB_UID
                                                        ORDER BY CB.CB_SQNC ASC, CB.CB_UID ASC
                                                    ");
                                                    
                                                    if (empty($buildings)) {
                                                        echo '<tr>
                                                            <td colspan="10" class="text-center text-muted">
                                                                <i class="fas fa-building fa-3x mb-3"></i>
                                                                <p>등록된 건물이 없습니다.</p>
                                                            </td>
                                                        </tr>';
                                                    } else {
                                                        foreach ($buildings as $building) {
                                                            $statusBadge = $building['IS_ACTIVE'] ? 
                                                                '<span class="badge bg-success">활성</span>' : 
                                                                '<span class="badge bg-secondary">비활성</span>';
                                                            
                                                            $typeText = '건물'; // CATE_BUILDING 테이블에는 유형 구분이 없음
                                                            
                                                            echo '<tr>
                                                                <td class="fw-bold text-center">' . htmlspecialchars($building['BUILDING_CODE']) . '</td>
                                                                <td>
                                                                    <div>
                                                                        <h6 class="mb-1">' . htmlspecialchars($building['BUILDING_NAME']) . '</h6>
                                                                        ' . ($building['BUILDING_DESCRIPTION'] ? '<small class="text-muted">' . htmlspecialchars($building['BUILDING_DESCRIPTION']) . '</small>' : '') . '
                                                                    </div>
                                                                </td>
                                                                <td>' . htmlspecialchars($building['BUILDING_LOCATION'] ?: '-') . '</td>
                                                                <td>' . ($building['BUILDING_HEIGHT'] ? $building['BUILDING_HEIGHT'] . '층' : '-') . '</td>
                                                                <td>' . $typeText . '</td>
                                                                <td class="text-center">' . $building['TOTAL_ROOMS'] . '</td>
                                                                <td class="text-center">' . $building['TOTAL_CAGES'] . '</td>
                                                                <td>' . $statusBadge . '</td>
                                                                <td>' . ($building['CREATED_AT'] ? date('Y-m-d H:i', strtotime($building['CREATED_AT'])) : '-') . '</td>
                                                                <td class="text-center">
                                                                    <div class="btn-group" role="group">
                                                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="editBuilding(' . $building['BUILDING_ID'] . ')" title="수정">
                                                                            <i class="fas fa-edit"></i>
                                                                        </button>
                                                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteBuilding(' . $building['BUILDING_ID'] . ')" title="삭제">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    </div>
                                                                </td>
                                                            </tr>';
                                                        }
                                                    }
                                                } catch (Exception $e) {
                                                    echo '<tr>
                                                        <td colspan="10" class="text-center text-danger">
                                                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                                                            <p>건물 목록을 불러오는 중 오류가 발생했습니다.</p>
                                                            <small>' . htmlspecialchars($e->getMessage()) . '</small>
                                                    </td>
                                                    </tr>';
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- container -->
            </div>
            <!-- content -->
            
            <!-- 건물 추가 모달 -->
            <div class="modal fade" id="addBuildingModal" tabindex="-1" aria-labelledby="addBuildingModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addBuildingModalLabel">건물 추가</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="addBuildingForm">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="buildingName" class="form-label">건물명 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="buildingName" name="building_name" required placeholder="예: 동물실험동 A동">
                                </div>
                                <div class="mb-3">
                                    <label for="buildingLocation" class="form-label">건물위치</label>
                                    <input type="text" class="form-control" id="buildingLocation" name="building_location" placeholder="예: 청주시 상당구 중흥로71">
                                </div>
                                <div class="mb-3">
                                    <label for="buildingHeight" class="form-label">층수</label>
                                    <input type="number" class="form-control" id="buildingHeight" name="building_height" min="1" placeholder="예: 3">
                                </div>
                                <div class="mb-3">
                                    <label for="buildingDescription" class="form-label">설명</label>
                                    <textarea class="form-control" id="buildingDescription" name="building_description" rows="3" placeholder="건물에 대한 추가 설명을 입력하세요"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="buildingStatus" class="form-label">상태</label>
                                    <select class="form-select" id="buildingStatus" name="building_status">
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
            
            <!-- 건물 수정 모달 -->
            <div class="modal fade" id="editBuildingModal" tabindex="-1" aria-labelledby="editBuildingModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editBuildingModalLabel">건물 수정</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editBuildingForm">
                            <input type="hidden" id="editBuildingId" name="building_id">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="editBuildingName" class="form-label">건물명 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="editBuildingName" name="building_name" required placeholder="예: 동물실험동 A동">
                                </div>
                                <div class="mb-3">
                                    <label for="editBuildingLocation" class="form-label">건물위치</label>
                                    <input type="text" class="form-control" id="editBuildingLocation" name="building_location" placeholder="예: 청주시 상당구 중흥로71">
                                </div>
                                <div class="mb-3">
                                    <label for="editBuildingHeight" class="form-label">층수</label>
                                    <input type="number" class="form-control" id="editBuildingHeight" name="building_height" min="1" placeholder="예: 3">
                                </div>
                                <div class="mb-3">
                                    <label for="editBuildingDescription" class="form-label">설명</label>
                                    <textarea class="form-control" id="editBuildingDescription" name="building_description" rows="3" placeholder="건물에 대한 추가 설명을 입력하세요"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="editBuildingStatus" class="form-label">상태</label>
                                    <select class="form-select" id="editBuildingStatus" name="building_status">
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
            filterBuildings();
        });
        
        $('#search-input').on('keypress', function(e) {
            if (e.which === 13) {
                filterBuildings();
            }
        });
        
        $('#status-filter, #layer-filter').on('change', function() {
            filterBuildings();
        });
        
        // 건물 추가 폼 제출 처리
        $('#addBuildingForm').on('submit', function(e) {
            e.preventDefault();
            
            var formData = {
                building_name: $('#buildingName').val(),
                building_height: $('#buildingHeight').val(),
                building_location: $('#buildingLocation').val(),
                building_description: $('#buildingDescription').val(),
                building_status: $('#buildingStatus').val()
            };
            
            
            // 필수 필드 검증
            if (!formData.building_name.trim()) {
                alert('건물명을 입력해주세요.');
                $('#buildingName').focus();
                return;
            }
            
            // AJAX로 건물 추가 요청
            $.ajax({
                url: 'ajax/add-building.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('건물이 성공적으로 추가되었습니다.');
                        $('#addBuildingModal').modal('hide');
                        $('#addBuildingForm')[0].reset();
                        // 페이지 새로고침 또는 테이블 업데이트
                        location.reload();
                    } else {
                        alert('오류: ' + (response.message || '건물 추가에 실패했습니다.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        });
        
        // 모달이 닫힐 때 폼 초기화
        $('#addBuildingModal').on('hidden.bs.modal', function() {
            $('#addBuildingForm')[0].reset();
        });
        
        // 건물 수정 폼 제출 처리
        $('#editBuildingForm').on('submit', function(e) {
            e.preventDefault();
            
            var formData = {
                action: 'update',
                building_id: $('#editBuildingId').val(),
                building_name: $('#editBuildingName').val(),
                building_height: $('#editBuildingHeight').val(),
                building_location: $('#editBuildingLocation').val(),
                building_description: $('#editBuildingDescription').val(),
                building_status: $('#editBuildingStatus').val()
            };
            
            // 디버깅을 위한 로그
            console.log('Form data before submit:', formData);
            console.log('Building name value:', $('#editBuildingName').val());
            
            
            // 필수 필드 검증
            if (!formData.building_name.trim()) {
                alert('건물명을 입력해주세요.');
                $('#editBuildingName').focus();
                return;
            }
            
            // AJAX로 건물 수정 요청
            $.ajax({
                url: 'ajax/building.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('건물이 성공적으로 수정되었습니다.');
                        $('#editBuildingModal').modal('hide');
                        $('#editBuildingForm')[0].reset();
                        // 페이지 새로고침
                        setTimeout(function() {
                            location.reload();
                        }, 500);
                    } else {
                        alert('오류: ' + (response.message || '건물 수정에 실패했습니다.'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
                }
            });
        });
        
        // 수정 모달이 닫힐 때 폼 초기화
        $('#editBuildingModal').on('hidden.bs.modal', function() {
            $('#editBuildingForm')[0].reset();
        });
        
        // 필터링 함수
        function filterBuildings() {
            var searchTerm = $('#search-input').val().toLowerCase();
            var statusFilter = $('#status-filter').val();
            var layerFilter = $('#layer-filter').val();
            
            $('tbody tr').each(function() {
                var $row = $(this);
                var buildingCode = $row.find('td:eq(0)').text().toLowerCase();
                var buildingName = $row.find('td:eq(1)').text().toLowerCase();
                var buildingLayer = $row.find('td:eq(3)').text().toLowerCase();
                var buildingStatus = $row.find('td:eq(7)').text().toLowerCase();
                
                var matchesSearch = buildingCode.includes(searchTerm) || buildingName.includes(searchTerm);
                var matchesStatus = !statusFilter || (statusFilter === '1' && buildingStatus.includes('활성')) || (statusFilter === '0' && buildingStatus.includes('비활성'));
                var matchesLayer = !layerFilter || buildingLayer.includes(layerFilter + '층') || (layerFilter === '5' && parseInt(buildingLayer) >= 5);
                
                if (matchesSearch && matchesStatus && matchesLayer) {
                    $row.show();
                } else {
                    $row.hide();
                }
            });
        }
    });
    
    // 건물 편집 함수
    function editBuilding(buildingId) {
        // 건물 정보를 AJAX로 가져와서 모달에 채우기
        $.ajax({
            url: 'ajax/building.php',
            type: 'POST',
            data: { 
                action: 'get',
                building_id: buildingId 
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var building = response.data;
                    
                    // 디버깅을 위한 로그
                    console.log('Building data received:', building);
                    console.log('Building name:', building.building_name);
                    
                    // 모달 폼에 데이터 채우기
                    $('#editBuildingId').val(building.building_id);
                    $('#editBuildingName').val(building.building_name || '');
                    $('#editBuildingLocation').val(building.building_location || '');
                    $('#editBuildingHeight').val(building.building_height || '');
                    $('#editBuildingDescription').val(building.building_description || '');
                    $('#editBuildingStatus').val(building.building_status || 1);
                    
                    // 수정 모달 열기
                    $('#editBuildingModal').modal('show');
                } else {
                    alert('오류: ' + (response.message || '건물 정보를 불러오는데 실패했습니다.'));
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('서버 오류가 발생했습니다. 다시 시도해주세요.');
            }
        });
    }
    
    // 건물 삭제 함수
    function deleteBuilding(buildingId) {
        if (confirm('정말로 이 건물을 삭제하시겠습니까?')) {
            $.ajax({
                url: 'ajax/delete-building.php',
                type: 'POST',
                data: { building_id: buildingId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('건물이 성공적으로 삭제되었습니다.');
                        location.reload();
                    } else {
                        alert('오류: ' + (response.message || '건물 삭제에 실패했습니다.'));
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