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

        return view('dashboard', [
            'controller' => $this,
            'currentUser' => $currentUser,
            'systemStats' => $systemStats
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

        // 케이지 배분 현황 데이터 가져오기
        $cageDistributionData = $this->getCageDistributionData();

        return view('cage-distribution-dashboard', [
            'controller' => $this,
            'currentUser' => $currentUser,
            'cageDistributionData' => $cageDistributionData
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
        // 인증된 사용자 정보 가져오기
        $authController = new AuthController();
        $currentUser = $authController->getCurrentUser();

        if (!$currentUser) {
            return redirect()->route('login');
        }

        return view('animal-introduction-wizard', [
            'controller' => $this,
            'currentUser' => $currentUser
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

        return view('rack-management', [
            'controller' => $this,
            'currentUser' => $currentUser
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

        return view('approval-number-management', [
            'controller' => $this,
            'currentUser' => $currentUser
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

        return view('cage-distribution', [
            'controller' => $this,
            'currentUser' => $currentUser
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
            'cageDistributions' => $cageDistributions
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
}
