<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Building;
use App\Models\Room;
use App\Models\Rack;
use App\Models\Cage;
use App\Models\Animal;
use App\Models\Project;
use App\Models\Message;
use App\Http\Controllers\AuthController;

class DashboardController extends Controller
{
    public function index()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        // 사용자 역할에 따라 다른 대시보드 표시
        if ($currentUser->role === 'ethics_manager') {
            return view('ethics-manager-dashboard', [
                'controller' => $this,
                'currentUser' => $currentUser
            ]);
        }

        if ($currentUser->role === 'cage_manager') {
            return view('cage-dashboard', [
                'controller' => $this,
                'currentUser' => $currentUser
            ]);
        }

        // 일반 사용자인 경우 일반 사용자용 케이지 관리 페이지 표시
        if ($currentUser->role === 'user') {
            return view('user-cage-management', [
                'controller' => $this,
                'currentUser' => $currentUser
            ]);
        }

        // 시스템 현황 데이터 가져오기
        $systemStats = $this->getSystemStats();
        $roomListData = $this->getRoomListData();

        return view('dashboard', [
            'controller' => $this,
            'currentUser' => $currentUser,
            'systemStats' => $systemStats,
            'roomListData' => $roomListData
        ]);
    }

    public function userManagement()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('user-management', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function buildingManagement()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('building-management', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function roomManagement()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('room-management', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function teamManagement()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('team-management', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function cageDistributionDashboard()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('cage-distribution-dashboard', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function iacucManagement()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('iacuc-management', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function cageAllocation()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('cage-allocation', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function generalUserDashboard()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('general-user-dashboard', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function animalIntroductionWizard()
    {
        return view('animal-introduction-wizard', [
            'controller' => $this
        ]);
    }

    public function ethicsManagerDashboard()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('ethics-manager-dashboard', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function rackManagement()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        $rackData = $this->getRackStatusData();

        return view('rack-management', [
            'controller' => $this,
            'currentUser' => $currentUser,
            'rackData' => ['racks' => $rackData]
        ]);
    }

    public function approvalNumberManagement()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        $approvalData = $this->getApprovalNumberData();
        $users = $this->getUsers();

        return view('approval-number-management', [
            'controller' => $this,
            'currentUser' => $currentUser,
            'approvalData' => ['approvals' => $approvalData],
            'users' => $users
        ]);
    }

    public function cageDistribution()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        $cageData = $this->getCageDistributionData();

        return view('cage-distribution', [
            'controller' => $this,
            'currentUser' => $currentUser,
            'cageData' => $cageData
        ]);
    }

    public function userCageManagement()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('user-cage-management', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function animalIntake()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('animal-intake', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function animalDetail()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('animal-detail', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function statisticsReports()
    {
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('statistics-reports', [
            'controller' => $this,
            'currentUser' => $currentUser
        ]);
    }

    public function getSystemStats()
    {
        return [
            'totalUsers' => User::count(),
            'totalBuildings' => Building::count(),
            'totalRooms' => Room::count(),
            'totalRacks' => Rack::count(),
            'totalCages' => Cage::count(),
            'totalAnimals' => Animal::count(),
            'totalProjects' => Project::count(),
            'totalMessages' => Message::count(),
        ];
    }

    public function getRoomListData()
    {
        try {
            $rooms = Room::with(['building', 'racks.cages'])->get();
            
            if ($rooms->isEmpty()) {
                // 샘플 데이터 반환
                return collect([
                    (object)[
                        'id' => 1,
                        'name' => '161호',
                        'building_name' => 'L1 건물',
                        'total_cages' => 20,
                        'used_cages' => 15,
                        'available_cages' => 5,
                        'usage_rate' => 75,
                        'animal_count' => 45,
                        'status' => 'occupied'
                    ],
                    (object)[
                        'id' => 2,
                        'name' => '162호',
                        'building_name' => 'L1 건물',
                        'total_cages' => 20,
                        'used_cages' => 8,
                        'available_cages' => 12,
                        'usage_rate' => 40,
                        'animal_count' => 24,
                        'status' => 'available'
                    ],
                    (object)[
                        'id' => 3,
                        'name' => '163호',
                        'building_name' => 'L1 건물',
                        'total_cages' => 20,
                        'used_cages' => 0,
                        'available_cages' => 20,
                        'usage_rate' => 0,
                        'animal_count' => 0,
                        'status' => 'available'
                    ],
                    (object)[
                        'id' => 4,
                        'name' => '172호',
                        'building_name' => 'L1 건물',
                        'total_cages' => 20,
                        'used_cages' => 18,
                        'available_cages' => 2,
                        'usage_rate' => 90,
                        'animal_count' => 54,
                        'status' => 'occupied'
                    ],
                    (object)[
                        'id' => 5,
                        'name' => '173호',
                        'building_name' => 'L1 건물',
                        'total_cages' => 20,
                        'used_cages' => 12,
                        'available_cages' => 8,
                        'usage_rate' => 60,
                        'animal_count' => 36,
                        'status' => 'occupied'
                    ],
                    (object)[
                        'id' => 6,
                        'name' => '301호',
                        'building_name' => 'L2 건물',
                        'total_cages' => 30,
                        'used_cages' => 25,
                        'available_cages' => 5,
                        'usage_rate' => 83,
                        'animal_count' => 75,
                        'status' => 'occupied'
                    ],
                    (object)[
                        'id' => 7,
                        'name' => '302호',
                        'building_name' => 'L2 건물',
                        'total_cages' => 30,
                        'used_cages' => 10,
                        'available_cages' => 20,
                        'usage_rate' => 33,
                        'animal_count' => 30,
                        'status' => 'available'
                    ],
                    (object)[
                        'id' => 8,
                        'name' => '207호',
                        'building_name' => 'L2 건물',
                        'total_cages' => 18,
                        'used_cages' => 0,
                        'available_cages' => 18,
                        'usage_rate' => 0,
                        'animal_count' => 0,
                        'status' => 'available'
                    ]
                ]);
            }

            return $rooms->map(function ($room) {
                $totalCages = $room->racks->sum(function ($rack) {
                    return $rack->cages->count();
                });
                $usedCages = $room->racks->sum(function ($rack) {
                    return $rack->cages->whereNotNull('assigned_project')->count();
                });
                $availableCages = $totalCages - $usedCages;
                $usageRate = $totalCages > 0 ? round(($usedCages / $totalCages) * 100) : 0;
                
                // 동물 수 계산
                $animalCount = $room->racks->sum(function ($rack) {
                    return $rack->cages->sum(function ($cage) {
                        return $cage->animals ? $cage->animals->count() : 0;
                    });
                });

                return (object)[
                    'id' => $room->id,
                    'name' => $room->name,
                    'building_name' => $room->building ? $room->building->name : 'N/A',
                    'total_cages' => $totalCages,
                    'used_cages' => $usedCages,
                    'available_cages' => $availableCages,
                    'usage_rate' => $usageRate,
                    'animal_count' => $animalCount,
                    'status' => $usageRate > 80 ? 'occupied' : ($usageRate > 0 ? 'partial' : 'available')
                ];
            });
        } catch (\Exception $e) {
            // 오류 발생 시 샘플 데이터 반환
            return collect([
                (object)[
                    'id' => 1,
                    'name' => '161호',
                    'building_name' => 'L1 건물',
                    'total_cages' => 20,
                    'used_cages' => 15,
                    'available_cages' => 5,
                    'usage_rate' => 75,
                    'animal_count' => 45,
                    'status' => 'occupied'
                ],
                (object)[
                    'id' => 2,
                    'name' => '162호',
                    'building_name' => 'L1 건물',
                    'total_cages' => 20,
                    'used_cages' => 8,
                    'available_cages' => 12,
                    'usage_rate' => 40,
                    'animal_count' => 24,
                    'status' => 'available'
                ]
            ]);
        }
    }

    public function getMessages()
    {
        return collect([
            new Message(['subject' => '새로운 메시지 1', 'content' => '내용 1', 'isRead' => false]),
            new Message(['subject' => '새로운 메시지 2', 'content' => '내용 2', 'isRead' => true]),
            new Message(['subject' => '새로운 메시지 3', 'content' => '내용 3', 'isRead' => false]),
        ]);
    }

    public function getUnreadMessageCount()
    {
        return $this->getMessages()->where('isRead', false)->count();
    }

    public function getUsers()
    {
        return collect([
            new User(['name' => '관리자', 'role' => 'admin']),
            new User(['name' => '케이지관리자', 'role' => 'cage_manager']),
            new User(['name' => '윤리관리자', 'role' => 'ethics_manager']),
        ]);
    }

    public function getBuildings()
    {
        return collect([
            new Building(['name' => 'L1', 'description' => '실험동물 사육동 1']),
            new Building(['name' => 'L2', 'description' => '실험동물 사육동 2']),
            new Building(['name' => 'L3', 'description' => '실험동물 사육동 3']),
        ]);
    }

    public function getRooms()
    {
        return collect([
            new Room(['name' => '161', 'building_id' => 1, 'total_cages' => 20, 'used_cages' => 20]),
            new Room(['name' => '162', 'building_id' => 1, 'total_cages' => 20, 'used_cages' => 18]),
            new Room(['name' => '163', 'building_id' => 1, 'total_cages' => 20, 'used_cages' => 12]),
        ]);
    }

    public function getRacks()
    {
        return collect([
            new Rack(['name' => '랙 1', 'room_id' => 1, 'rows' => 4, 'columns' => 5]),
            new Rack(['name' => '랙 2', 'room_id' => 1, 'rows' => 4, 'columns' => 5]),
            new Rack(['name' => '랙 3', 'room_id' => 2, 'rows' => 4, 'columns' => 5]),
        ]);
    }

    public function getCages()
    {
        return collect([
            new Cage(['rack_id' => 1, 'row' => 1, 'column' => 1, 'assigned_project' => 'PROJ-001']),
            new Cage(['rack_id' => 1, 'row' => 1, 'column' => 2, 'assigned_project' => 'PROJ-002']),
            new Cage(['rack_id' => 2, 'row' => 1, 'column' => 1, 'assigned_project' => null]),
        ]);
    }

    public function getAnimals()
    {
        return collect([
            new Animal(['cage_id' => 1, 'name' => '마우스 1', 'strain' => 'C57BL/6J', 'total_count' => 5, 'male_count' => 3, 'female_count' => 2, 'genotype' => 'WT', 'dob' => '2024-01-01', 'manager' => '연구원1']),
            new Animal(['cage_id' => 2, 'name' => '마우스 2', 'strain' => 'BALB/c', 'total_count' => 3, 'male_count' => 1, 'female_count' => 2, 'genotype' => 'KO', 'dob' => '2024-01-15', 'manager' => '연구원2']),
        ]);
    }

    public function getProjects()
    {
        return collect([
            new Project(['approval_number' => 'IACUC-2024-001', 'title' => '알츠하이머 치료제 개발 연구', 'status' => 'active', 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'expected_animal_count' => 100, 'user_id' => 1]),
            new Project(['approval_number' => 'IACUC-2024-002', 'title' => '당뇨병 치료제 효능 평가', 'status' => 'active', 'start_date' => '2024-02-01', 'end_date' => '2024-11-30', 'expected_animal_count' => 50, 'user_id' => 2]),
        ]);
    }

    public function getCageDistributionData()
    {
        // 총 케이지 수 계산
        $totalCages = Cage::count();
        $usedCages = Cage::whereNotNull('assigned_project')->count();
        $availableCages = Cage::whereNull('assigned_project')->count();
        
        // 최근 배분된 케이지들을 created_at 기준으로 내림차순 정렬하여 가져오기
        $cageDistributions = Cage::with(['rack.room.building', 'project.user', 'animals'])
            ->whereNotNull('assigned_project')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($cage) {
                $project = $cage->project;
                $totalAnimals = $cage->getTotalAnimals();
                
        return [
                    'iacuc_number' => $project ? $project->approval_number : 'N/A',
                    'project_title' => $project ? $project->title : '프로젝트 없음',
                    'experiment_manager' => $project && $project->user ? $project->user->name : 'N/A',
                    'cage_location' => $cage->rack->room->building->name . ' ' . 
                                     $cage->rack->room->name . ' ' . 
                                     $cage->rack->name . ' (' . 
                                     $cage->getPositionString() . ')',
                    'animal_count' => $totalAnimals . '마리',
                    'experiment_period' => $project ? 
                        ($project->start_date ? $project->start_date->format('Y-m-d') : 'N/A') . ' ~ ' . 
                        ($project->end_date ? $project->end_date->format('Y-m-d') : 'N/A') : 'N/A',
                    'status' => $project ? $project->getStatusDisplayName() : '알 수 없음',
                    'status_class' => $this->getStatusClass($project ? $project->status : 'unknown'),
                    'created_at' => $cage->created_at,
                    'updated_at' => $cage->updated_at
                ];
            });

        return [
            'totalCages' => $totalCages,
            'usedCages' => $usedCages,
            'availableCages' => $availableCages,
            'maintenanceCages' => 0,
            'cageDistributions' => $cageDistributions,
            'pendingAssignments' => $this->getPendingAssignments(),
            'rackStatus' => $this->getRackStatusForDistribution(),
            'cageGridDetails' => $this->getCageGridDetails()
        ];
    }

    private function getStatusClass($status)
    {
        return match($status) {
            'active' => 'status-active',
            'completed' => 'status-completed',
            'pending' => 'status-pending',
            'cancelled' => 'status-cancelled',
            default => 'status-pending'
        };
    }

    public function getRackStatusData()
    {
        // 실제 데이터베이스에서 랙 정보를 가져오거나 샘플 데이터 반환
        try {
            $racks = Rack::with(['room.building', 'cages'])->get();
            
            if ($racks->isEmpty()) {
                // 샘플 데이터 반환
                return collect([
                    (object)[
                        'id' => 1,
                        'name' => 'Rack-01',
                        'room_name' => '101호',
                        'building_name' => '연구동 A',
                        'total_cage_space' => 20,
                        'used_cages' => 15,
                        'available_cages' => 5,
                        'status' => 'active'
                    ],
                    (object)[
                        'id' => 2,
                        'name' => 'Rack-02',
                        'room_name' => '102호',
                        'building_name' => '연구동 A',
                        'total_cage_space' => 16,
                        'used_cages' => 12,
                        'available_cages' => 4,
                        'status' => 'active'
                    ],
                    (object)[
                        'id' => 3,
                        'name' => 'Rack-03',
                        'room_name' => '201호',
                        'building_name' => '연구동 B',
                        'total_cage_space' => 24,
                        'used_cages' => 18,
                        'available_cages' => 6,
                        'status' => 'maintenance'
                    ]
                ]);
            }

            return $racks->map(function ($rack) {
                $totalCages = $rack->cages->count();
                $usedCages = $rack->cages->whereNotNull('assigned_project')->count();
                $availableCages = $totalCages - $usedCages;

                return (object)[
                    'id' => $rack->id,
                    'name' => $rack->name,
                    'room_name' => $rack->room ? $rack->room->name : 'N/A',
                    'building_name' => $rack->room && $rack->room->building ? $rack->room->building->name : 'N/A',
                    'total_cage_space' => $totalCages,
                    'used_cages' => $usedCages,
                    'available_cages' => $availableCages,
                    'status' => 'active'
                ];
            });
        } catch (\Exception $e) {
            // 오류 발생 시 샘플 데이터 반환
            return collect([
                (object)[
                    'id' => 1,
                    'name' => 'Rack-01',
                    'room_name' => '101호',
                    'building_name' => '연구동 A',
                    'total_cage_space' => 20,
                    'used_cages' => 15,
                    'available_cages' => 5,
                    'status' => 'active'
                ],
                (object)[
                    'id' => 2,
                    'name' => 'Rack-02',
                    'room_name' => '102호',
                    'building_name' => '연구동 A',
                    'total_cage_space' => 16,
                    'used_cages' => 12,
                    'available_cages' => 4,
                    'status' => 'active'
                ]
            ]);
        }
    }

    public function getApprovalNumberData()
    {
        // 실제 데이터베이스에서 프로젝트 정보를 가져오거나 샘플 데이터 반환
        try {
            $projects = Project::with('user')->get();
            
            if ($projects->isEmpty()) {
                // 샘플 데이터 반환
                return collect([
                    (object)[
                        'id' => 1,
                        'approval_number' => 'IACUC-2024-001',
                        'title' => '알츠하이머 치료제 개발 연구',
                        'status' => 'active',
                        'start_date' => '2024-01-01',
                        'end_date' => '2024-12-31',
                        'expected_animal_count' => 100,
                        'manager_name' => '김연구원',
                        'created_at' => '2024-01-01 00:00:00'
                    ],
                    (object)[
                        'id' => 2,
                        'approval_number' => 'IACUC-2024-002',
                        'title' => '당뇨병 치료제 효능 평가',
                        'status' => 'active',
                        'start_date' => '2024-02-01',
                        'end_date' => '2024-11-30',
                        'expected_animal_count' => 50,
                        'manager_name' => '이실험원',
                        'created_at' => '2024-02-01 00:00:00'
                    ],
                    (object)[
                        'id' => 3,
                        'approval_number' => 'IACUC-2024-003',
                        'title' => '암 치료제 부작용 연구',
                        'status' => 'completed',
                        'start_date' => '2024-03-01',
                        'end_date' => '2024-09-30',
                        'expected_animal_count' => 75,
                        'manager_name' => '박과학원',
                        'created_at' => '2024-03-01 00:00:00'
                    ]
                ]);
            }

            return $projects->map(function ($project) {
                return (object)[
                    'id' => $project->id,
                    'approval_number' => $project->approval_number,
                    'title' => $project->title,
                    'status' => $project->status,
                    'start_date' => $project->start_date ? $project->start_date->format('Y-m-d') : 'N/A',
                    'end_date' => $project->end_date ? $project->end_date->format('Y-m-d') : 'N/A',
                    'expected_animal_count' => $project->expected_animal_count,
                    'manager_name' => $project->user ? $project->user->name : 'N/A',
                    'created_at' => $project->created_at ? $project->created_at->format('Y-m-d H:i:s') : 'N/A'
                ];
            });
        } catch (\Exception $e) {
            // 오류 발생 시 샘플 데이터 반환
            return collect([
                (object)[
                    'id' => 1,
                    'approval_number' => 'IACUC-2024-001',
                    'title' => '알츠하이머 치료제 개발 연구',
                    'status' => 'active',
                    'start_date' => '2024-01-01',
                    'end_date' => '2024-12-31',
                    'expected_animal_count' => 100,
                    'manager_name' => '김연구원',
                    'created_at' => '2024-01-01 00:00:00'
                ],
                (object)[
                    'id' => 2,
                    'approval_number' => 'IACUC-2024-002',
                    'title' => '당뇨병 치료제 효능 평가',
                    'status' => 'active',
                    'start_date' => '2024-02-01',
                    'end_date' => '2024-11-30',
                    'expected_animal_count' => 50,
                    'manager_name' => '이실험원',
                    'created_at' => '2024-02-01 00:00:00'
                ]
            ]);
        }
    }

    public function getPendingAssignments()
    {
        // 실제 데이터베이스에서 대기 중인 케이지 배정 요청을 가져오거나 샘플 데이터 반환
        try {
            $projects = Project::with('user')->where('status', 'pending')->get();
            
            if ($projects->isEmpty()) {
                // 샘플 데이터 반환
                return collect([
                    (object)[
                        'approvalNumber' => 'IACUC-2024-004',
                        'projectName' => '신규 약물 효능 평가 연구',
                        'researcher' => '김연구원',
                        'experimenter' => '박실험원',
                        'experimentPeriod' => '2024-10-01 ~ 2024-12-31',
                        'animalName' => 'C57BL/6J',
                        'requiredCages' => 8
                    ],
                    (object)[
                        'approvalNumber' => 'IACUC-2024-005',
                        'projectName' => '면역반응 연구',
                        'researcher' => '이박사',
                        'experimenter' => '최연구원',
                        'experimentPeriod' => '2024-11-01 ~ 2025-01-31',
                    'animalName' => 'BALB/c',
                        'requiredCages' => 12
                    ],
                    (object)[
                        'approvalNumber' => 'IACUC-2024-006',
                        'projectName' => '독성 평가 연구',
                        'researcher' => '정교수',
                        'experimenter' => '한실험원',
                        'experimentPeriod' => '2024-12-01 ~ 2025-02-28',
                    'animalName' => 'ICR',
                        'requiredCages' => 6
                    ]
                ]);
            }

            return $projects->map(function ($project) {
                return (object)[
                    'approvalNumber' => $project->approval_number,
                    'projectName' => $project->title,
                    'researcher' => $project->user ? $project->user->name : 'N/A',
                    'experimenter' => $project->user ? $project->user->name : 'N/A',
                    'experimentPeriod' => ($project->start_date ? $project->start_date->format('Y-m-d') : 'N/A') . ' ~ ' . 
                                        ($project->end_date ? $project->end_date->format('Y-m-d') : 'N/A'),
                    'animalName' => 'C57BL/6J', // 기본값
                    'requiredCages' => $project->expected_animal_count ? ceil($project->expected_animal_count / 5) : 5
                ];
            });
        } catch (\Exception $e) {
            // 오류 발생 시 샘플 데이터 반환
            return collect([
                (object)[
                    'approvalNumber' => 'IACUC-2024-004',
                    'projectName' => '신규 약물 효능 평가 연구',
                    'researcher' => '김연구원',
                    'experimenter' => '박실험원',
                    'experimentPeriod' => '2024-10-01 ~ 2024-12-31',
                    'animalName' => 'C57BL/6J',
                    'requiredCages' => 8
                ],
                (object)[
                    'approvalNumber' => 'IACUC-2024-005',
                    'projectName' => '면역반응 연구',
                    'researcher' => '이박사',
                    'experimenter' => '최연구원',
                    'experimentPeriod' => '2024-11-01 ~ 2025-01-31',
                    'animalName' => 'BALB/c',
                    'requiredCages' => 12
                ]
            ]);
        }
    }

    public function getRackStatusForDistribution()
    {
        // 실제 데이터베이스에서 랙 정보를 가져오거나 샘플 데이터 반환
        try {
            $racks = Rack::with(['room.building', 'cages.animals'])->get();
            
            if ($racks->isEmpty()) {
                // 샘플 데이터 반환
                return collect([
                    (object)[
                        'building' => '연구동 A',
                        'room' => '101호',
                        'rackName' => 'Rack-01',
                        'totalCageSpace' => 20,
                        'operatingCages' => 15,
                    'availableCages' => 5,
                        'animalCount' => 45,
                        'animalName' => 'C57BL/6J',
                        'newAssignment' => '가능'
                    ],
                    (object)[
                        'building' => '연구동 A',
                        'room' => '102호',
                        'rackName' => 'Rack-02',
                        'totalCageSpace' => 16,
                        'operatingCages' => 12,
                        'availableCages' => 4,
                        'animalCount' => 36,
                    'animalName' => 'BALB/c',
                        'newAssignment' => '가능'
                    ],
                    (object)[
                        'building' => '연구동 B',
                        'room' => '201호',
                        'rackName' => 'Rack-03',
                        'totalCageSpace' => 24,
                    'operatingCages' => 18,
                        'availableCages' => 6,
                        'animalCount' => 54,
                    'animalName' => 'ICR',
                        'newAssignment' => '가능'
                    ]
                ]);
            }

            return $racks->map(function ($rack) {
                $totalCages = $rack->cages->count();
                $usedCages = $rack->cages->whereNotNull('assigned_project')->count();
                $availableCages = $totalCages - $usedCages;
                
                // 동물 수 계산
                $animalCount = $rack->cages->sum(function ($cage) {
                    return $cage->animals ? $cage->animals->count() : 0;
                });
                
                // 가장 많은 동물 종류 찾기
                $animalTypes = $rack->cages->flatMap(function ($cage) {
                    return $cage->animals ? $cage->animals->pluck('strain') : collect();
                });
                $mostCommonAnimal = $animalTypes->countBy()->sortDesc()->keys()->first() ?: 'C57BL/6J';

                return (object)[
                    'building' => $rack->room && $rack->room->building ? $rack->room->building->name : 'N/A',
                    'room' => $rack->room ? $rack->room->name : 'N/A',
                    'rackName' => $rack->name,
                    'totalCageSpace' => $totalCages,
                    'operatingCages' => $usedCages,
                    'availableCages' => $availableCages,
                    'animalCount' => $animalCount,
                    'animalName' => $mostCommonAnimal,
                    'newAssignment' => $availableCages > 0 ? '가능' : '불가능'
                ];
            });
        } catch (\Exception $e) {
            // 오류 발생 시 샘플 데이터 반환
            return collect([
                (object)[
                    'building' => '연구동 A',
                    'room' => '101호',
                    'rackName' => 'Rack-01',
                    'totalCageSpace' => 20,
                    'operatingCages' => 15,
                    'availableCages' => 5,
                    'animalCount' => 45,
                    'animalName' => 'C57BL/6J',
                    'newAssignment' => '가능'
                ],
                (object)[
                    'building' => '연구동 A',
                    'room' => '102호',
                    'rackName' => 'Rack-02',
                    'totalCageSpace' => 16,
                    'operatingCages' => 12,
                    'availableCages' => 4,
                    'animalCount' => 36,
                    'animalName' => 'BALB/c',
                    'newAssignment' => '가능'
                ]
            ]);
        }
    }

    public function getCageGridDetails()
    {
        // 실제 데이터베이스에서 랙과 케이지 정보를 가져오거나 샘플 데이터 반환
        try {
            $racks = Rack::with(['room.building', 'cages.animals', 'cages.project'])->get();
            
            if ($racks->isEmpty()) {
                // 샘플 데이터 반환
        return [
                    'Rack-01' => [
                        'layout' => [4, 5], // [width, height]
                    'cages' => [
                            'A-1-1' => ['status' => 'occupied', 'project' => 'IACUC-2024-001', 'animals' => 5],
                            'A-1-2' => ['status' => 'occupied', 'project' => 'IACUC-2024-001', 'animals' => 3],
                            'A-1-3' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                            'A-1-4' => ['status' => 'occupied', 'project' => 'IACUC-2024-002', 'animals' => 4],
                            'A-2-1' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                            'A-2-2' => ['status' => 'occupied', 'project' => 'IACUC-2024-002', 'animals' => 6],
                            'A-2-3' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                            'A-2-4' => ['status' => 'occupied', 'project' => 'IACUC-2024-003', 'animals' => 2]
                        ]
                    ],
                    'Rack-02' => [
                        'layout' => [4, 4],
                    'cages' => [
                            'B-1-1' => ['status' => 'occupied', 'project' => 'IACUC-2024-003', 'animals' => 4],
                            'B-1-2' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                            'B-1-3' => ['status' => 'occupied', 'project' => 'IACUC-2024-004', 'animals' => 3],
                            'B-1-4' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                            'B-2-1' => ['status' => 'occupied', 'project' => 'IACUC-2024-004', 'animals' => 5],
                            'B-2-2' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                            'B-2-3' => ['status' => 'occupied', 'project' => 'IACUC-2024-005', 'animals' => 2],
                            'B-2-4' => ['status' => 'empty', 'project' => null, 'animals' => 0]
                ]
            ]
        ];
    }

            $gridDetails = [];
            foreach ($racks as $rack) {
                $cages = [];
                foreach ($rack->cages as $cage) {
                    $position = $cage->getPositionString();
                    $cages[$position] = [
                        'status' => $cage->assigned_project ? 'occupied' : 'empty',
                        'project' => $cage->project ? $cage->project->approval_number : null,
                        'animals' => $cage->animals ? $cage->animals->count() : 0
                    ];
                }
                
                $gridDetails[$rack->name] = [
                    'layout' => [4, 5], // 기본 레이아웃
                    'cages' => $cages
                ];
            }

            return $gridDetails;
        } catch (\Exception $e) {
            // 오류 발생 시 샘플 데이터 반환
        return [
                'Rack-01' => [
                    'layout' => [4, 5],
                    'cages' => [
                        'A-1-1' => ['status' => 'occupied', 'project' => 'IACUC-2024-001', 'animals' => 5],
                        'A-1-2' => ['status' => 'occupied', 'project' => 'IACUC-2024-001', 'animals' => 3],
                        'A-1-3' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                        'A-1-4' => ['status' => 'occupied', 'project' => 'IACUC-2024-002', 'animals' => 4],
                        'A-2-1' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                        'A-2-2' => ['status' => 'occupied', 'project' => 'IACUC-2024-002', 'animals' => 6],
                        'A-2-3' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                        'A-2-4' => ['status' => 'occupied', 'project' => 'IACUC-2024-003', 'animals' => 2]
                    ]
                ],
                'Rack-02' => [
                    'layout' => [4, 4],
                    'cages' => [
                        'B-1-1' => ['status' => 'occupied', 'project' => 'IACUC-2024-003', 'animals' => 4],
                        'B-1-2' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                        'B-1-3' => ['status' => 'occupied', 'project' => 'IACUC-2024-004', 'animals' => 3],
                        'B-1-4' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                        'B-2-1' => ['status' => 'occupied', 'project' => 'IACUC-2024-004', 'animals' => 5],
                        'B-2-2' => ['status' => 'empty', 'project' => null, 'animals' => 0],
                        'B-2-3' => ['status' => 'occupied', 'project' => 'IACUC-2024-005', 'animals' => 2],
                        'B-2-4' => ['status' => 'empty', 'project' => null, 'animals' => 0]
                    ]
                ]
            ];
        }
    }

    public function getUserCageManagementData()
    {
        // 실제 데이터베이스에서 사용자 케이지 관리 데이터를 가져오거나 샘플 데이터 반환
        try {
            // 실제 구현에서는 데이터베이스에서 케이지 데이터를 가져와야 함
        return [
                'userCages' => [
                    [
                        'approvalNumber' => 'IACUC-2024-001',
                        'newAssignment' => '신규',
                        'building' => '연구동 A',
                        'room' => '101호',
                        'rack' => 'Rack-01',
                        'cageLocation' => 'A-1-1',
                        'animalCount' => '5마리',
                        'animalName' => 'C57BL/6J',
                        'experimentManager' => '김연구원',
                        'experimentLeader' => '홍교수',
                        'managementRecord' => '기록작성/변경'
                    ],
                    [
                        'approvalNumber' => 'IACUC-2024-002',
                        'newAssignment' => '기존',
                        'building' => '연구동 A',
                        'room' => '101호',
                        'rack' => 'Rack-01',
                        'cageLocation' => 'A-1-2',
                        'animalCount' => '3마리',
                    'animalName' => 'BALB/c',
                        'experimentManager' => '이박사',
                        'experimentLeader' => '정교수',
                        'managementRecord' => '기록작성/변경'
                    ],
                    [
                        'approvalNumber' => 'IACUC-2024-003',
                        'newAssignment' => '신규',
                        'building' => '연구동 A',
                        'room' => '102호',
                        'rack' => 'Rack-02',
                        'cageLocation' => 'B-1-1',
                        'animalCount' => '4마리',
                    'animalName' => 'ICR',
                        'experimentManager' => '박실험원',
                        'experimentLeader' => '최교수',
                        'managementRecord' => '기록작성/변경'
                    ]
                ],
                'statistics' => [
                    'total_cages' => 120,
                    'occupied_cages' => 85,
                    'empty_cages' => 35,
                    'maintenance_cages' => 0
                ]
            ];
        } catch (\Exception $e) {
            // 오류 발생 시 샘플 데이터 반환
        return [
                'userCages' => [
                    [
                        'approvalNumber' => 'IACUC-2024-001',
                        'newAssignment' => '신규',
                        'building' => '연구동 A',
                        'room' => '101호',
                        'rack' => 'Rack-01',
                        'cageLocation' => 'A-1-1',
                        'animalCount' => '5마리',
                        'animalName' => 'C57BL/6J',
                        'experimentManager' => '김연구원',
                        'experimentLeader' => '홍교수',
                        'managementRecord' => '기록작성/변경'
                    ],
                    [
                        'approvalNumber' => 'IACUC-2024-002',
                        'newAssignment' => '기존',
                        'building' => '연구동 A',
                        'room' => '101호',
                        'rack' => 'Rack-01',
                        'cageLocation' => 'A-1-2',
                        'animalCount' => '3마리',
                        'animalName' => 'BALB/c',
                        'experimentManager' => '이박사',
                        'experimentLeader' => '정교수',
                        'managementRecord' => '기록작성/변경'
                    ]
                ],
                'statistics' => [
                    'total_cages' => 120,
                    'occupied_cages' => 85,
                    'empty_cages' => 35,
                    'maintenance_cages' => 0
                ]
            ];
        }
    }
}
