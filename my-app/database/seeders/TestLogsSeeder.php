<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CageWorkLog;
use App\Models\Message;
use App\Models\Cage;
use App\Models\Rack;
use App\Models\Room;
use App\Models\Building;

class TestLogsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 사용자 가져오기
        $admin = User::where('email', 'admin@example.com')->first();
        $cageManager = User::where('email', 'cage@example.com')->first();
        $ethicsManager = User::where('email', 'ethics@example.com')->first();

        // 기존 데이터 사용
        $cage = Cage::first();
        if (!$cage) {
            // 간단한 케이지 생성 (외래키 없이)
            $cage = new Cage();
            $cage->id = 1;
            $cage->rack_id = 1;
            $cage->cage_number = 'A1';
            $cage->row_position = 1;
            $cage->column_position = 1;
            $cage->status = 'available';
            $cage->save();
        }

        // 테스트 작업 로그 생성
        $actions = ['create', 'update', 'delete', 'transfer', 'clean', 'feed', 'check'];
        $descriptions = [
            '케이지 생성', '케이지 정보 수정', '케이지 삭제', 
            '동물 이동', '케이지 청소', '사료 공급', '건강 상태 확인'
        ];

        for ($i = 0; $i < 20; $i++) {
            CageWorkLog::create([
                'cage_id' => $cage->id,
                'user_id' => $users = [$admin, $cageManager, $ethicsManager][array_rand([$admin, $cageManager, $ethicsManager])]->id,
                'action' => $actions[array_rand($actions)],
                'description' => $descriptions[array_rand($descriptions)] . ' - 테스트 로그 ' . ($i + 1),
                'data' => [
                    'test_data' => true,
                    'log_number' => $i + 1,
                    'timestamp' => now()->subHours(rand(1, 72))->toISOString()
                ]
            ]);
        }

        // 테스트 메시지 생성
        $subjects = [
            '시스템 점검 알림',
            '새 프로젝트 승인 요청',
            '케이지 배정 완료',
            '동물 건강 상태 보고',
            '실험 일정 변경',
            '장비 점검 요청',
            '보고서 제출',
            '회의 일정 안내'
        ];

        $contents = [
            '시스템 점검이 완료되었습니다.',
            '새로운 프로젝트 승인을 요청드립니다.',
            '요청하신 케이지 배정이 완료되었습니다.',
            '동물들의 건강 상태가 양호합니다.',
            '실험 일정이 변경되었습니다.',
            '장비 점검을 요청드립니다.',
            '월간 보고서를 제출합니다.',
            '다음 주 회의 일정을 안내드립니다.'
        ];

        for ($i = 0; $i < 15; $i++) {
            Message::create([
                'sender_id' => $users = [$admin, $cageManager, $ethicsManager][array_rand([$admin, $cageManager, $ethicsManager])]->id,
                'subject' => $subjects[array_rand($subjects)] . ' ' . ($i + 1),
                'content' => $contents[array_rand($contents)] . ' (테스트 메시지 ' . ($i + 1) . ')',
                'recipients' => array_rand([$admin->id, $cageManager->id, $ethicsManager->id], rand(1, 3)),
                'send_email' => rand(0, 1) == 1,
                'is_thread_starter' => true,
                'is_read' => rand(0, 1) == 1
            ]);
        }

        $this->command->info('테스트 로그 데이터가 생성되었습니다.');
    }
}
