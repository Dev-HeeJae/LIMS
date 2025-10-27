<?php
/**
 * 케이지 할당 페이지
 */

// 전역 초기화 (세션/권한 등)
require_once dirname(__DIR__) . '/config/init_global.inc.php';
// 공통 함수 포함
require_once dirname(__DIR__) . '/config/functions.php';
// DB 초기화 보장
require_once dirname(__DIR__) . '/config/database_meekro.php';
if (function_exists('initDB')) { initDB(); }

// master.php를 통해 로드되는지 확인 및 직접 접근 시 로그인 강제
$isMasterLoad = isset($_GET['src']) && basename($_SERVER['PHP_SELF']) === 'master.php';
if (!$isMasterLoad) {
    requireLogin('../auth/login.php');
}

// 승인번호 ID 확인
$approval_id = $_GET['approval_id'] ?? null;
if (!$approval_id) {
    header('Location: cage-management.php');
    exit;
}

// 권한 확인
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
        .cage-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 10px;
            margin: 20px 0;
        }
        .cage-item {
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #fff;
        }
        .cage-item:hover {
            border-color: #007bff;
            background: #f8f9fa;
        }
        .cage-item.selected {
            border-color: #28a745;
            background: #d4edda;
        }
        .cage-item.occupied {
            border-color: #dc3545;
            background: #f8d7da;
            cursor: not-allowed;
        }
        .cage-info {
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        .cage-animals {
            font-size: 0.8rem;
            color: #6c757d;
        }
        .room-selector {
            margin-bottom: 20px;
        }
        .rack-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .assignment-summary {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .selected-cages {
            background: #d4edda;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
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
                        $page_tit_data = array("subtitle"=>"케이지배분관리자", "title"=>"케이지할당");
                        include_once(dirname(__DIR__) . '/partials/inc/page-title.php'); 
                    ?>
                    
                    <!-- 케이지 할당 내용 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">
                                    <i class="fas fa-cube"></i> 케이지할당 - <span id="approval-number-display"></span>
                                </h4>
                            </div>
                        </div>
                    </div>

                    <!-- 승인번호 정보 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="assignment-summary">
                                        <h5>요구 조건</h5>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <strong>실험:</strong> <span id="approval-number"></span>
                                            </div>
                                            <div class="col-md-3">
                                                <strong>케이지관리자:</strong> <span id="cage-manager"></span>
                                            </div>
                                            <div class="col-md-3">
                                                <strong>요구 케이지:</strong> <span id="required-cages"></span>개
                                            </div>
                                            <div class="col-md-3">
                                                <strong>선택된 케이지:</strong> <span id="selected-count">0</span>개
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 랙 할당 현황 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">랙 할당 현황 보기</h5>
                                    <p class="text-muted">케이지를 아래에서 지정하고 저장하시면 반영됩니다. 요구케이지수와 동일하지 않아도 됩니다.</p>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>건물</th>
                                                    <th>방</th>
                                                    <th>랙이름</th>
                                                    <th>총 케이지 공간</th>
                                                    <th>운용케이지 수</th>
                                                    <th>여유 케이지수</th>
                                                    <th>동물수</th>
                                                    <th>동물명</th>
                                                    <th>신규할당</th>
                                                </tr>
                                            </thead>
                                            <tbody id="rack-status-table">
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted">
                                                        <i class="fas fa-spinner fa-spin me-2"></i>데이터를 불러오는 중...
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 케이지 할당 -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">케이지 할당</h5>
                                    <p class="text-muted">모든 케이지를 랙별로 보여주어서 선택하고 저장할수 있게함. 저장하면 위의 랙할당현황에 반영됨</p>
                                </div>
                                <div class="card-body">
                                    <!-- 룸 선택 -->
                                    <div class="room-selector">
                                        <label class="form-label">룸 선택</label>
                                        <select class="form-select" id="room-selector">
                                            <option value="">룸을 선택하세요</option>
                                        </select>
                                    </div>

                                    <!-- 선택된 케이지 목록 -->
                                    <div class="selected-cages" id="selected-cages-list" style="display: none;">
                                        <h6>선택된 케이지:</h6>
                                        <div id="selected-cages-content"></div>
                                    </div>

                                    <!-- 케이지 그리드 -->
                                    <div id="cage-grid-container">
                                        <div class="text-center text-muted">
                                            <i class="fas fa-info-circle me-2"></i>룸을 선택하면 케이지 목록이 표시됩니다.
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="button" class="btn btn-primary" id="save-assignment" disabled>
                                        <i class="fas fa-save me-1"></i>저장
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="history.back()">
                                        <i class="fas fa-arrow-left me-1"></i>뒤로가기
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 케이지 동물 수량 입력 모달 -->
    <div class="modal fade" id="animalCountModal" tabindex="-1" aria-labelledby="animalCountModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="animalCountModalLabel">동물 수량 입력</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="selectedCageName" class="form-label">선택한 케이지</label>
                        <input type="text" class="form-control" id="selectedCageName" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="animalCount" class="form-label">동물 수량 <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="animalCount" min="1" value="1" required>
                        <small class="text-muted">이 케이지에 넣을 동물 수를 입력하세요</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                    <button type="button" class="btn btn-primary" id="confirmAnimalCount">확인</button>
                </div>
            </div>
        </div>
    </div>

    <?php include_once(dirname(__DIR__) . '/partials/inc/footer-scripts.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        let approvalData = null;
        let selectedCages = [];
        let currentRoom = null;
        let currentCageBeingSelected = null; // 현재 선택 중인 케이지 정보

        $(document).ready(function() {
            loadApprovalData();
            loadRooms();
            
            // 룸 선택 이벤트
            $('#room-selector').change(function() {
                currentRoom = $(this).val();
                if (currentRoom) {
                    loadCagesForRoom(currentRoom);
                } else {
                    $('#cage-grid-container').html('<div class="text-center text-muted"><i class="fas fa-info-circle me-2"></i>룸을 선택하면 케이지 목록이 표시됩니다.</div>');
                }
            });

            // 저장 버튼
            $('#save-assignment').click(function() {
                saveCageAssignment();
            });
        });

        // 승인번호 데이터 로드
        function loadApprovalData() {
            const approvalId = '<?php echo $approval_id; ?>';
            
            $.ajax({
                url: 'ajax/lacuc-list.php',
                type: 'GET',
                data: { id: approvalId },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data.length > 0) {
                        approvalData = response.data[0];
                        displayApprovalInfo();
                    } else {
                        alert('승인번호 데이터를 찾을 수 없습니다.');
                        history.back();
                    }
                },
                error: function() {
                    alert('서버와의 통신 중 오류가 발생했습니다.');
                }
            });
        }

        // 승인번호 정보 표시
        function displayApprovalInfo() {
            $('#approval-number').text(approvalData.approval_number);
            $('#approval-number-display').text(approvalData.approval_number);
            $('#cage-manager').text(approvalData.experiment_manager || '-');
            $('#required-cages').text(approvalData.required_cages || '0');
            
            // 이미 할당된 랙이 있다면 자동으로 로드
            if (approvalData.room_id) {
                $('#room-selector').val(approvalData.room_id);
                currentRoom = approvalData.room_id;
                loadCagesForRoom(approvalData.room_id);
            }
        }

        // 룸 목록 로드
        function loadRooms() {
            $.ajax({
                url: 'ajax/room-list.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const select = $('#room-selector');
                        select.empty().append('<option value="">룸을 선택하세요</option>');
                        response.data.forEach(function(room) {
                            select.append(`<option value="${room.id}">${room.name}</option>`);
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // 오류 처리
                }
            });
        }

        // 특정 룸의 케이지 로드
        function loadCagesForRoom(roomId) {
            
            $.ajax({
                url: 'ajax/cage-list.php',
                type: 'GET',
                data: { room_id: roomId, im_uid: '<?php echo $approval_id; ?>' },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        renderCageGrid(response.data);
                        loadRackStatus(roomId);
                    } else {
                        alert('케이지 데이터를 불러오는데 실패했습니다.');
                    }
                },
                error: function(xhr, status, error) {
                    alert('서버와의 통신 중 오류가 발생했습니다.');
                }
            });
        }

        // 케이지 그리드 렌더링
        function renderCageGrid(cages) {
            const container = $('#cage-grid-container');
            container.empty();

            if (cages.length === 0) {
                container.html('<div class="text-center text-muted">해당 룸에 케이지가 없습니다.</div>');
                return;
            }

            // 랙별로 그룹화
            const groupedCages = {};
            cages.forEach(function(cage) {
                const rackKey = cage.rack_name || '미분류';
                if (!groupedCages[rackKey]) {
                    groupedCages[rackKey] = [];
                }
                groupedCages[rackKey].push(cage);
            });

            // 각 랙별로 그리드 생성
            Object.keys(groupedCages).forEach(function(rackName) {
                const rackDiv = $('<div class="mb-4"></div>');
                rackDiv.append(`<h6 class="mb-3">${rackName}</h6>`);
                
                const gridDiv = $('<div class="cage-grid"></div>');
                
                groupedCages[rackName].forEach(function(cage) {
                    const maxCapacity = cage.max_capacity ? `/최대${cage.max_capacity}마리` : '';
                    const cageItem = $(`
                        <div class="cage-item" data-cage-id="${cage.id}" data-occupied="${cage.occupied}" data-max-capacity="${cage.max_capacity || 10}">
                            <div class="cage-info">${cage.name}</div>
                            <div class="cage-animals">${cage.animal_info || '비어있음'}${maxCapacity}</div>
                        </div>
                    `);
                    
                    // occupied 값을 명확하게 처리 (문자열 "1", "0" 또는 숫자 1, 0)
                    const isOccupied = cage.occupied === 1 || cage.occupied === '1' || cage.occupied === true;
                    
                    if (isOccupied) {
                        cageItem.addClass('occupied');
                    } else {
                        cageItem.click(function() {
                            const maxCap = cage.max_capacity || 10;
                            openAnimalCountModal(cage.id, cage.name, maxCap);
                        });
                    }
                    
                    gridDiv.append(cageItem);
                });
                
                rackDiv.append(gridDiv);
                container.append(rackDiv);
            });
        }

        // 동물 수량 입력 모달 열기
        function openAnimalCountModal(cageId, cageName, maxCapacity) {
            // 이미 선택된 경우 제거
            const index = selectedCages.findIndex(cage => cage.id === cageId);
            if (index > -1) {
                selectedCages.splice(index, 1);
                $(`.cage-item[data-cage-id="${cageId}"]`).removeClass('selected');
                updateSelectedCagesDisplay();
                updateSaveButton();
                return;
            }
            
            // 최대 수용량이 0보다 큰 경우 확인
            const maxCount = parseInt(maxCapacity) || 10;
            
            currentCageBeingSelected = { id: cageId, name: cageName, maxCapacity: maxCount };
            $('#selectedCageName').val(cageName);
            $('#animalCount').attr('max', maxCount);
            $('#animalCount').val(1);
            $('#animalCountModal').modal('show');
        }

        // 케이지 확인 버튼 클릭
        $('#confirmAnimalCount').click(function() {
            const animalCount = parseInt($('#animalCount').val());
            const maxCapacity = currentCageBeingSelected.maxCapacity;
            
            if (!animalCount || animalCount < 1) {
                alert('동물 수량을 입력해주세요.');
                return;
            }
            
            if (animalCount > maxCapacity) {
                alert(`케이지 최대 수용량은 ${maxCapacity}마리입니다.`);
                return;
            }
            
            // 선택된 케이지에 동물 수량 추가
            currentCageBeingSelected.animalCount = animalCount;
            selectedCages.push(currentCageBeingSelected);
            
            // UI 업데이트
            $(`.cage-item[data-cage-id="${currentCageBeingSelected.id}"]`).addClass('selected');
            updateSelectedCagesDisplay();
            updateSaveButton();
            
            // 모달 닫기
            $('#animalCountModal').modal('hide');
        });

        // 선택된 케이지 표시 업데이트
        function updateSelectedCagesDisplay() {
            const container = $('#selected-cages-content');
            const listContainer = $('#selected-cages-list');
            
            if (selectedCages.length === 0) {
                listContainer.hide();
                return;
            }
            
            listContainer.show();
            container.empty();
            
            selectedCages.forEach(function(cage) {
                const animalInfo = cage.animalCount ? ` (${cage.animalCount}마리)` : '';
                container.append(`<span class="badge bg-primary me-2 mb-2">${cage.name}${animalInfo}</span>`);
            });
        }

        // 저장 버튼 상태 업데이트
        function updateSaveButton() {
            const saveBtn = $('#save-assignment');
            if (selectedCages.length > 0) {
                saveBtn.prop('disabled', false);
            } else {
                saveBtn.prop('disabled', true);
            }
        }

        // 랙 상태 테이블 로드
        function loadRackStatus(roomId) {
            
            $.ajax({
                url: 'ajax/rack-status.php',
                type: 'GET',
                data: { room_id: roomId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        renderRackStatusTable(response.data);
                    } else {
                        $('#rack-status-table tbody').html('<tr><td colspan="9" class="text-center text-danger">랙 상태를 불러오는데 실패했습니다: ' + response.message + '</td></tr>');
                    }
                },
                error: function(xhr, status, error) {
                    $('#rack-status-table tbody').html('<tr><td colspan="9" class="text-center text-danger">서버 오류가 발생했습니다: ' + error + '</td></tr>');
                }
            });
        }

        // 랙 상태 테이블 렌더링
        function renderRackStatusTable(racks) {
            const tbody = $('#rack-status-table');
            tbody.empty();

            if (racks.length === 0) {
                tbody.html('<tr><td colspan="9" class="text-center text-muted">데이터가 없습니다.</td></tr>');
                return;
            }

            racks.forEach(function(rack) {
                const row = `
                    <tr>
                        <td>${rack.building_name || '-'}</td>
                        <td>${rack.room_name || '-'}</td>
                        <td>${rack.rack_name || '-'}</td>
                        <td>${rack.total_cages || '0'}</td>
                        <td>${rack.used_cages || '0'}</td>
                        <td>${rack.available_cages || '0'}</td>
                        <td class="fw-bold">${rack.animal_count || '0'}</td>
                        <td>${rack.animal_names && rack.animal_names.trim() !== '' ? rack.animal_names : '-'}</td>
                        <td>
                            <span class="badge bg-info">${selectedCages.length}개 선택됨</span>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
        }

        // 케이지 할당 저장
        function saveCageAssignment() {
            if (selectedCages.length === 0) {
                alert('선택된 케이지가 없습니다.');
                return;
            }

            const assignmentData = {
                approval_id: '<?php echo $approval_id; ?>',
                cages: selectedCages
            };

            $.ajax({
                url: 'ajax/save-cage-assignment.php',
                type: 'POST',
                data: assignmentData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('케이지 할당이 완료되었습니다.');
                        // 부모 창 새로고침 후 현재 창 닫기
                        if (window.opener) {
                            window.opener.location.reload();
                            window.close();
                        } else {
                            history.back();
                        }
                    } else {
                        alert('저장에 실패했습니다: ' + response.message);
                    }
                },
                error: function() {
                    alert('서버와의 통신 중 오류가 발생했습니다.');
                }
            });
        }
    </script>
</body>
</html>