<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Building;
use App\Models\Room;
use App\Models\Project;
use App\Models\Message;

class DashboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 기존 사용자 삭제 후 재생성
        User::truncate();
        
        // 사용자 생성
        User::create([
            'name' => '관리자',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => '케이지 관리자',
            'email' => 'cage@example.com',
            'password' => bcrypt('password'),
            'role' => 'cage_manager'
        ]);

        User::create([
            'name' => '윤리 관리자',
            'email' => 'ethics_manager',
            'password' => bcrypt('ethics_manager'),
            'role' => 'ethics_manager'
        ]);
        
        $this->command->info('사용자들이 생성되었습니다:');
        $this->command->info('- 관리자: admin@example.com / password');
        $this->command->info('- 케이지 관리자: cage@example.com / password');
        $this->command->info('- 윤리 관리자: ethics_manager / ethics_manager');

        // 건물 생성
        $building1 = Building::create([
            'name' => 'A동',
            'description' => '실험동물 관리 건물 A동'
        ]);

        $building2 = Building::create([
            'name' => 'B동',
            'description' => '실험동물 관리 건물 B동'
        ]);

        // 룸 생성
        Room::create([
            'name' => 'A101',
            'building_id' => $building1->id,
            'total_cages' => 50,
            'used_cages' => 30
        ]);

        Room::create([
            'name' => 'A102',
            'building_id' => $building1->id,
            'total_cages' => 40,
            'used_cages' => 25
        ]);

        Room::create([
            'name' => 'B101',
            'building_id' => $building2->id,
            'total_cages' => 60,
            'used_cages' => 45
        ]);

        // 프로젝트 생성
        Project::create([
            'approval_number' => 'IACUC-2024-001',
            'title' => '신경계 질환 연구',
            'status' => 'active',
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
            'expected_animal_count' => 100
        ]);

        Project::create([
            'approval_number' => 'IACUC-2024-002',
            'title' => '면역학 연구',
            'status' => 'pending',
            'start_date' => '2024-02-01',
            'end_date' => '2024-11-30',
            'expected_animal_count' => 80
        ]);

        // 메시지 생성 (새 스키마 사용)
        $admin = User::where('email', 'admin@example.com')->first();
        $cageManager = User::where('email', 'cage@example.com')->first();
        $ethicsManager = User::where('email', 'ethics@example.com')->first();
        
        Message::create([
            'sender_id' => $ethicsManager->id,
            'subject' => '새 프로젝트 승인 요청',
            'content' => '새로운 프로젝트 승인을 요청드립니다.',
            'recipients' => [$admin->id],
            'send_email' => false,
            'is_thread_starter' => true,
            'is_read' => false
        ]);

        Message::create([
            'sender_id' => $cageManager->id,
            'subject' => '케이지 배정 완료',
            'content' => '요청하신 케이지 배정이 완료되었습니다.',
            'recipients' => [$admin->id],
            'send_email' => false,
            'is_thread_starter' => true,
            'is_read' => true
        ]);
    }
}
