        <!-- ========== Left Sidebar Start ========== -->
        <div class="leftside-menu">

            <!-- Brand Logo Light -->
            <a href="#index.php" class="logo logo-light">
                <span class="logo-lg">
                    <img src="assets/images/logo.png" alt="logo">
                </span>
                <span class="logo-sm">
                    <img src="assets/images/logo-sm.png" alt="small logo">
                </span>
            </a>

            <!-- Brand Logo Dark -->
            <a href="#index.php" class="logo logo-dark">
                <span class="logo-lg">
                    <img src="assets/images/logo-dark.png" alt="dark logo">
                </span>
                <span class="logo-sm">
                    <img src="assets/images/logo-dark-sm.png" alt="small logo">
                </span>
            </a>

            <!-- Sidebar Hover Menu Toggle Button -->
            <div class="button-sm-hover" data-bs-toggle="tooltip" data-bs-placement="right" title="Show Full Sidebar">
                <i class="ri-checkbox-blank-circle-line align-middle"></i>
            </div>

            <!-- Full Sidebar Menu Close Button -->
            <div class="button-close-fullsidebar">
                <i class="ri-close-fill align-middle"></i>
            </div>

            <!-- Sidebar -->
            <div class="h-100" id="leftside-menu-container" data-simplebar>
                <!-- Leftbar User -->
                <div class="leftbar-user">
                    <a href="#pages-profile.php">
                        <img src="assets/images/users/avatar-9.jpg" alt="user-image" height="42" class="rounded-circle shadow-sm">
                        <span class="leftbar-user-name mt-2">박구현</span>
                    </a>
                </div>

                <!--- Sidemenu -->
                <ul class="side-nav">



                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarDashboards" aria-expanded="false" aria-controls="sidebarDashboards" class="side-nav-link">
                            <i class="uil-home-alt"></i>
                           
                            <span> Dashboards </span>
							<span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarDashboards">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#dashboard-analytics.php">예약리스트</a>
                                </li>
                                <li>
                                    <a href="#index.php">나의예약리스트</a>
                                </li>
                                <li>
                                    <a href="#dashboard-projects.php">자료실</a>
                                </li>
                                <li>
                                    <a href="#dashboard-crm.php">병원서식</a>
                                </li>
                                <li>
                                    <a href="#dashboard-wallet.php">진료예약</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="side-nav-title">원무행정</li>
					<li class="side-nav-item">
                        <a href="#apps-social-feed.php" class="side-nav-link">
                            <i class="uil-edit-alt"></i>
                            <span> 초진+재접수 </span>
                        </a>
                    </li>
					<li class="side-nav-item">
                        <a href="#apps-social-feed.php" class="side-nav-link">
                            <i class="uil-list-ul"></i>
                            <span> 접수목록 </span>
                        </a>
                    </li>
					<li class="side-nav-item">
                        <a href="#apps-social-feed.php" class="side-nav-link">
                            <i class="uil-calendar-alt"></i>
                            <span> 예약목록 </span>
                        </a>
                    </li>
					<li class="side-nav-item">
                        <a href="#apps-social-feed.php" class="side-nav-link">
                            <i class="uil-comment-dots"></i>
                            <span> 문자발송 로그 </span>
                        </a>
                    </li>
					<li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#payMentWon" aria-expanded="false" aria-controls="payMentWon" class="side-nav-link">
                            <i class="uil-usd-circle"></i>
                            <span> 결제관리 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="payMentWon">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#apps-ecommerce-products.php"> 결제완료 목록 </a>
                                </li>
                                <li>
                                    <a href="#apps-ecommerce-products-details.php">개체별미납액조회</a>
                                </li>
                                <li>
                                    <a href="#apps-ecommerce-orders.php">일일현황보고</a>
                                </li>
                                <li>
                                    <a href="#apps-ecommerce-orders-details.php">휴지통</a>
                                </li>
     
                            </ul>
                        </div>
                    </li>





                    <li class="side-nav-title">진료메뉴</li>


                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#medicalMenu" aria-expanded="false" aria-controls="medicalMenu" class="side-nav-link">
                            <i class="uil-store"></i>
                            <span> 진료 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="medicalMenu">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#apps-ecommerce-products.php">나의진료</a>
                                </li>
                                <li>
                                    <a href="#apps-ecommerce-products-details.php">로컬병원진료</a>
                                </li>
                                <li>
                                    <a href="#apps-ecommerce-orders.php">지역병원진료</a>
                                </li>
                                <li>
                                    <a href="#apps-ecommerce-orders-details.php">입원중인 환자 목록</a>
                                </li>
                                <li>
                                    <a href="#apps-ecommerce-customers.php">관심챠트</a>
                                </li>
     
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarEmail" aria-expanded="false" aria-controls="sidebarEmail" class="side-nav-link">
                            <i class="uil-user-square"></i>
                            <span> 보호자 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarEmail">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#apps-email-inbox.php">보호자 목록</a>
                                </li>
                                <li>
                                    <a href="#apps-email-read.php">환자 목록</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarProjects" aria-expanded="false" aria-controls="sidebarProjects" class="side-nav-link">
                            <i class="uil-usd-square"></i>
                            <span> 수납관리 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarProjects">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#apps-projects-list.php">수납목록</a>
                                </li>
                                <li>
                                    <a href="#apps-projects-details.php">새로운수가 등록</a>
                                </li>
                                <li>
                                    <a href="#apps-projects-gantt.php"> 결제완료 목록<span class="badge rounded-pill bg-light text-dark font-10 float-end">New</span></a>
                                </li>
                                <li>
                                    <a href="#apps-projects-add.php">미납환자 조회</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a href="#apps-social-feed.php" class="side-nav-link">
                            <i class="uil-glass-tea"></i>
                            <span> 마약류 폐기 대장 </span>
                        </a>
                    </li>
                    <li class="side-nav-item">
                        <a href="#apps-social-feed.php" class="side-nav-link">
                            <i class="uil-medical-square"></i>
                            <span> 로컬병원 관리 </span>
                        </a>
                    </li>
                   
                    <li class="side-nav-title">과별업무</li>

					<li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarMaps" aria-expanded="false" aria-controls="sidebarMaps" class="side-nav-link">
                             <i class=" uil-syringe"></i>
                            <span> 내과검사 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarMaps">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#maps-google.php">내과검사목록</a>
                                </li>
                                <li>
                                    <a href="#maps-vector.php">내시경&심전도 Series</a>
                                </li>
                            </ul>
                        </div>
                    </li>

					<li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarMaps10" aria-expanded="false" aria-controls="sidebarMaps10" class="side-nav-link">
                             <i class="uil-layer-group"></i>
                            <span> 외과검사 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarMaps10">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#maps-google.php">외과신체검사</a>
                                </li>
                                <li>
                                    <a href="#maps-vector.php">정형외과</a>
                                </li>
                                <li>
                                    <a href="#maps-vector.php">안과외과</a>
                                </li>
                                <li>
                                    <a href="#maps-vector.php">치과</a>
                                </li>
                                <li>
                                    <a href="#maps-vector.php">일반외과</a>
                                </li>
                                <li>
                                    <a href="#maps-vector.php">수술보고서</a>
                                </li>
                                <li>
                                    <a href="#maps-vector.php">마취보고서</a>
                                </li>
                            </ul>
                        </div>
                    </li>

					<li class="side-nav-item">
                        <a href="#widgets.php" class="side-nav-link">
                            <i class="uil-file-medical-alt"></i>
                            <span> 신경계 </span>
                        </a>
                    </li>
					<li class="side-nav-item">
                        <a href="#widgets.php" class="side-nav-link">
                            <i class="uil-thermometer"></i>
                            <span> 진단병리 </span>
                        </a>
                    </li>
					<li class="side-nav-item">
                        <a href="#widgets.php" class="side-nav-link">
                            <i class="uil-tablets"></i>
                            <span> 조직검사 </span>
                        </a>
                    </li>
					<li class="side-nav-item">
                        <a href="#widgets.php" class="side-nav-link">
                            <i class="uil-ear"></i>
                            <span> 귀검사 </span>
                        </a>
                    </li>



                    <li class="side-nav-title">영상진단</li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarBaseUI" aria-expanded="false" aria-controls="sidebarBaseUI" class="side-nav-link">
                            <i class="uil-image-check"></i>
                            <span> 영상분석 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarBaseUI">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#ui-accordions.php">영상진단 전체</a>
                                </li>
                                <li>
                                    <a href="#ui-alerts.php">엑스레이</a>
                                </li>
                                <li>
                                    <a href="#ui-avatars.php">초음파</a>
                                </li>
                                <li>
                                    <a href="#ui-badges.php">CT</a>
                                </li>
                                <li>
                                    <a href="#ui-breadcrumb.php">MRI</a>
                                </li>
                                <li>
                                    <a href="#ui-buttons.php">심초음파</a>
                                </li>
                                <li>
                                    <a href="#ui-cards.php">특수촬영</a>
                                </li>
                                
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarExtendedUI" aria-expanded="false" aria-controls="sidebarExtendedUI" class="side-nav-link">
                            <i class="uil-notes"></i>
                            <span> 영상일정 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarExtendedUI">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#extended-dragula.php">시간대별일정</a>
                                </li>
                                <li>
                                    <a href="#extended-range-slider.php">일정목록</a>
                                </li>
                                
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a href="#widgets.php" class="side-nav-link">
                            <i class="uil-user-circle"></i>
                            <span> 핀독자관리 </span>
                        </a>
                    </li>
                    <li class="side-nav-item">
                        <a href="#widgets.php" class="side-nav-link">
                            <i class="uil-image-share"></i>
                            <span> Pacs Series </span>
                        </a>
                    </li>
					
					<li class="side-nav-title">진단검사</li>
                    <li class="side-nav-item">
                        <a href="#widgets.php" class="side-nav-link">
                            <i class="uil-flask"></i>
                            <span> 진단검사 </span>
                        </a>
                    </li>
					
					
					<li class="side-nav-title">설정</li>
                    <li class="side-nav-item">
                        <a href="#widgets.php" class="side-nav-link">
                            <i class="uil-layer-group"></i>
                            <span> 프로토콜 </span>
                        </a>
                    </li>					
                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#drugSearchMenu" aria-expanded="false" aria-controls="drugSearchMenu" class="side-nav-link">
                            <i class="uil-backpack"></i>
                            <span> 약품검색 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="drugSearchMenu">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#icons-remixicons.php">약품목록</a>
                                </li>
                                <li>
                                    <a href="#icons-mdi.php">Medication</a>
                                </li>
                                <li>
                                    <a href="#icons-unicons.php">Medical Procedure</a>
                                </li>
                                <li>
                                    <a href="#icons-lucide.php">향정약품</a>
                                </li>
                                <li>
                                    <a href="#icons-lucide.php">향정처방대장</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#diagSearchMenu" aria-expanded="false" aria-controls="diagSearchMenu" class="side-nav-link">
                            <i class="uil-streering"></i>
                            <span> 진단명검색 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="diagSearchMenu">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#icons-remixicons.php">진단통계</a>
                                </li>
                                <li>
                                    <a href="#icons-mdi.php">진단결과 상세검색</a>
                                </li>
                                
                            </ul>
                        </div>
                    </li>
                    <li class="side-nav-item">
                        <a href="#widgets.php" class="side-nav-link">
                            <i class="uil-calculator-alt"></i>
                            <span> Vet PDA-Calcs </span>
                        </a>
                    </li>
                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarCharts" aria-expanded="false" aria-controls="sidebarCharts" class="side-nav-link">
                            <i class="uil-film"></i>
                            <span> 멀티미디어 자료실 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarCharts">
                            <ul class="side-nav-second-level">
                                <li class="side-nav-item">
                                    <a data-bs-toggle="collapse" href="#sidebarApexCharts" aria-expanded="false" aria-controls="sidebarApexCharts">
                                        <span> 자료목록 </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarApexCharts">
                                        <ul class="side-nav-third-level">
                                            <li>
                                                <a href="#charts-apex-area.php">자료등록</a>
                                            </li>
                                            <li>
                                                <a href="#charts-apex-bar.php">분류목록</a>
                                            </li>
                                            <li>
                                                <a href="#charts-apex-bubble.php">자료 구분</a>
                                            </li>
                                            
                                        </ul>
                                    </div>
                                </li>
                                <li class="side-nav-item">
                                    <a data-bs-toggle="collapse" href="#sidebarChartJSCharts" aria-expanded="false" aria-controls="sidebarChartJSCharts">
                                        <span> 교육자료실 </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarChartJSCharts">
                                        <ul class="side-nav-third-level">
                                            <li>
                                                <a href="#charts-chartjs-area.php">교육자료리스트</a>
                                            </li>
                                            <li>
                                                <a href="#charts-chartjs-bar.php">교육자료분류관리</a>
                                            </li>
                                            

                                        </ul>
                                    </div>
                                </li>
                                
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarForms" aria-expanded="false" aria-controls="sidebarForms" class="side-nav-link">
                            <i class="uil-document-layout-center"></i>
                            <span> 분류관리 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarForms">
                            <ul class="side-nav-second-level">
                                <li>
                                    <a href="#form-elements.php">수가분류</a>
                                </li>
                                <li>
                                    <a href="#form-advanced.php">면세분류</a>
                                </li>
                                <li>
                                    <a href="#form-validation.php">수가통계</a>
                                </li>
                                <li>
                                    <a href="#form-wizard.php">수가다운로드</a>
                                </li>
                                <li>
                                    <a href="#form-elements.php">동물종분류</a>
                                </li>
                                <li>
                                    <a href="#form-elements.php">품종분류</a>
                                </li>
    
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarMultiLevel" aria-expanded="false" aria-controls="sidebarMultiLevel" class="side-nav-link">
                            <i class="uil-chart"></i>
                            <span> 통계 </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarMultiLevel">
                            <ul class="side-nav-second-level">
                                <li class="side-nav-item">
                                    <a data-bs-toggle="collapse" href="#sidebarSecondLevel" aria-expanded="false" aria-controls="sidebarSecondLevel">
                                        <span> 현황 </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="sidebarSecondLevel">
                                        <ul class="side-nav-third-level">
                                            <li>
                                                <a href="javascript: void(0);">진료 기본</a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);">진료 동물/월별</a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);">진료과별</a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="side-nav-item">
                                    <a data-bs-toggle="collapse" href="#defaultStaticsMenu" aria-expanded="false" aria-controls="defaultStaticsMenu">
                                        <span> 기본통계 </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="defaultStaticsMenu">
                                        <ul class="side-nav-third-level">
                                            <li>
                                                <a href="javascript: void(0);">진료수가별 통계</a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);">지역별 분포</a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);">외래동물병원 통계</a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);">초진/재진 통계</a>
                                            </li>
                                            
                                        </ul>
                                    </div>
                                </li>
								<li class="side-nav-item">
                                    <a data-bs-toggle="collapse" href="#groupStaticsMenu" aria-expanded="false" aria-controls="groupStaticsMenu">
                                        <span> Group 별 </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="groupStaticsMenu">
                                        <ul class="side-nav-third-level">
                                            <li>
                                                <a href="javascript: void(0);">기간별 교수 및 과별 현황</a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);">기간별 임상교수 및 과별 현황</a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);">기간별 수의사 및 과별 현황</a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);">기간별 진료교수 과별 현황(비분배)</a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);">교수/임상/수의사 별</a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);">진료과별</a>
                                            </li>
                                            
                                        </ul>
                                    </div>
                                </li>								
                            </ul>
                        </div>
                    </li>
















                    <!-- Help Box -->
                    <div class="help-box text-white text-center">
                        <a href="javascript: void(0);" class="float-end close-btn text-white">
                            <i class="mdi mdi-close"></i>
                        </a>
                        <img src="assets/images/svg/help-icon.svg" height="90" alt="Helper Icon Image" />
                        <h5 class="mt-3">즐겨찾기</h5>
                        <p class="mb-3">자주 이용하는 메뉴를 등록관리합니다</p>
                        <a href="javascript: void(0);" class="btn btn-secondary btn-sm">바로가기</a>
                    </div>
                    <!-- end Help Box -->


                </ul>
                <!--- End Sidemenu -->

                <div class="clearfix"></div>
            </div>
        </div>
        <!-- ========== Left Sidebar End ========== -->