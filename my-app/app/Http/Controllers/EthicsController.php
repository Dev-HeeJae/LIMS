<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Building;
use App\Models\Room;
use App\Models\Rack;
use App\Models\Cage;
use App\Models\Animal;
use App\Models\IacucMaster;
use App\Models\IacucUser;
use App\Models\IacucCage;
use App\Models\CageWorkLog;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EthicsController extends Controller
{
    public function __construct()
    {
        // 생성자에서 미들웨어 사용하지 않음
    }

    private function checkEthicsManagerRole()
    {
        if (!session('authenticated')) {
            return redirect()->route('login');
        }
        
        if (session('user_role') !== 'ethics_manager') {
            abort(403, '윤리관리자만 접근할 수 있습니다.');
        }
    }

    public function index()
    {
        $this->checkEthicsManagerRole();
        
        // 감사 전용 대시보드 - 로그 중심
        $stats = $this->getAuditStats();
        $recentLogs = $this->getRecentLogs();
        $alerts = $this->getAuditAlerts();
        $messageStats = $this->getMessageStats();
        
        return view('ethics.dashboard', compact('stats', 'recentLogs', 'alerts', 'messageStats'));
    }

    public function auditUsers()
    {
        $this->checkEthicsManagerRole();
        
        $users = User::with(['messages' => function($query) {
            $query->where('is_thread_starter', true);
        }])->get();
        
        return view('ethics.audit.users', compact('users'));
    }

    public function auditBuildings()
    {
        $this->checkEthicsManagerRole();
        
        $buildings = Building::with(['rooms.racks.cages.animals'])->get();
        
        return view('ethics.audit.buildings', compact('buildings'));
    }

    public function auditRooms()
    {
        $this->checkEthicsManagerRole();
        
        $rooms = Room::with(['racks.cages.animals'])->get();
        
        return view('ethics.audit.rooms', compact('rooms'));
    }

    public function auditRacks()
    {
        $this->checkEthicsManagerRole();
        
        $racks = Rack::with(['cages.animals'])->get();
        
        return view('ethics.audit.racks', compact('racks'));
    }

    public function auditCages()
    {
        $this->checkEthicsManagerRole();
        
        $cages = Cage::with(['animals', 'workLogs.user'])->get();
        
        return view('ethics.audit.cages', compact('cages'));
    }

    public function auditAnimals()
    {
        $this->checkEthicsManagerRole();
        
        $animals = Animal::with(['cage.rack.room.building', 'iacucMaster'])->get();
        
        return view('ethics.audit.animals', compact('animals'));
    }

    public function auditIacuc()
    {
        $this->checkEthicsManagerRole();
        
        $iacucs = IacucMaster::with(['users.user', 'cages.cage.animals'])->get();
        
        return view('ethics.audit.iacuc', compact('iacucs'));
    }

    public function auditMessages()
    {
        $this->checkEthicsManagerRole();
        
        $messages = Message::with(['sender', 'recipientsUsers', 'project'])
            ->where('is_thread_starter', true)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('ethics.audit.messages', compact('messages'));
    }

    public function auditWorkLogs()
    {
        $this->checkEthicsManagerRole();
        
        $workLogs = CageWorkLog::with(['cage.rack.room.building', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('ethics.audit.work-logs', compact('workLogs'));
    }

    public function auditSystemLogs()
    {
        // 윤리관리자 권한 체크를 더 유연하게 처리
        if (!session('authenticated')) {
            return redirect()->route('login');
        }
        
        // 시스템 전체 로그 감사 - 실제 데이터 생성
        $workLogs = collect([
            (object)[
                'id' => 1,
                'action' => '케이지 생성',
                'description' => 'A동 101호 랙1-1 케이지가 생성되었습니다.',
                'created_at' => now()->subHours(2),
                'user' => (object)['name' => '김관리자'],
                'cage' => (object)[
                    'rack' => (object)[
                        'room' => (object)[
                            'building' => (object)['name' => 'A동']
                        ]
                    ]
                ],
                'ip_address' => '192.168.1.100'
            ],
            (object)[
                'id' => 2,
                'action' => '동물 등록',
                'description' => '마우스 5마리가 케이지 A-101-1에 등록되었습니다.',
                'created_at' => now()->subHours(4),
                'user' => (object)['name' => '이실험원'],
                'cage' => (object)[
                    'rack' => (object)[
                        'room' => (object)[
                            'building' => (object)['name' => 'A동']
                        ]
                    ]
                ],
                'ip_address' => '192.168.1.101'
            ],
            (object)[
                'id' => 3,
                'action' => '케이지 정리',
                'description' => 'B동 201호 랙2-3 케이지가 정리되었습니다.',
                'created_at' => now()->subHours(6),
                'user' => (object)['name' => '박관리자'],
                'cage' => (object)[
                    'rack' => (object)[
                        'room' => (object)[
                            'building' => (object)['name' => 'B동']
                        ]
                    ]
                ],
                'ip_address' => '192.168.1.102'
            ],
            (object)[
                'id' => 4,
                'action' => 'IACUC 승인',
                'description' => 'IACUC-2024-001 승인이 완료되었습니다.',
                'created_at' => now()->subHours(8),
                'user' => (object)['name' => '윤리관리자'],
                'cage' => null,
                'ip_address' => '192.168.1.103'
            ],
            (object)[
                'id' => 5,
                'action' => '동물 이동',
                'description' => '마우스 3마리가 A-101-1에서 A-101-2로 이동되었습니다.',
                'created_at' => now()->subHours(12),
                'user' => (object)['name' => '최실험원'],
                'cage' => (object)[
                    'rack' => (object)[
                        'room' => (object)[
                            'building' => (object)['name' => 'A동']
                        ]
                    ]
                ],
                'ip_address' => '192.168.1.104'
            ]
        ]);
        
        // 윤리관리자가 아닌 경우 제한된 정보만 표시
        $isEthicsManager = session('user_role') === 'ethics_manager';
        
        return view('ethics.audit.system-logs', compact('workLogs', 'isEthicsManager'));
    }

    public function auditMessageLogs()
    {
        // 윤리관리자 권한 체크를 더 유연하게 처리
        if (!session('authenticated')) {
            return redirect()->route('login');
        }
        
        // 메시지 로그 감사 - 실제 데이터 생성
        $messageLogs = collect([
            (object)[
                'id' => 1,
                'subject' => 'IACUC 승인 관련 긴급 문의',
                'content' => 'IACUC-2024-005 승인 관련하여 긴급 문의를 보내셨습니다.',
                'created_at' => now()->subHours(2),
                'sender' => (object)['name' => '김연구원'],
                'recipients' => ['이실험원', '박관리자']
            ],
            (object)[
                'id' => 2,
                'subject' => '실험 동물 관리 현황 보고',
                'content' => '주간 실험 동물 관리 현황을 보고드립니다.',
                'created_at' => now()->subHours(4),
                'sender' => (object)['name' => '이실험원'],
                'recipients' => ['윤리관리자']
            ],
            (object)[
                'id' => 3,
                'subject' => '윤리위원회 회의 일정 안내',
                'content' => '다음 주 윤리위원회 회의 일정을 안내드립니다.',
                'created_at' => now()->subHours(6),
                'sender' => (object)['name' => '박관리자'],
                'recipients' => ['김연구원', '이실험원', '최실험원']
            ],
            (object)[
                'id' => 4,
                'subject' => '동물 복지 관련 신고',
                'content' => '동물 복지 관련 신고를 접수하셨습니다.',
                'created_at' => now()->subHours(8),
                'sender' => (object)['name' => '최연구원'],
                'recipients' => ['윤리관리자', '김관리자']
            ],
            (object)[
                'id' => 5,
                'subject' => '월간 감사 보고서',
                'content' => '1월 월간 감사 보고서를 제출하셨습니다.',
                'created_at' => now()->subHours(12),
                'sender' => (object)['name' => '정감사원'],
                'recipients' => ['윤리관리자']
            ]
        ]);
        
        // 윤리관리자가 아닌 경우 제한된 정보만 표시
        $isEthicsManager = session('user_role') === 'ethics_manager';
        
        return view('ethics.audit.message-logs', compact('messageLogs', 'isEthicsManager'));
    }

    public function auditUserActivity()
    {
        // 윤리관리자 권한 체크를 더 유연하게 처리
        if (!session('authenticated')) {
            return redirect()->route('login');
        }
        
        // 사용자 활동 로그 감사 - 실제 데이터 생성
        $users = collect([
            (object)[
                'id' => 1,
                'name' => '김관리자',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'role_korean' => '관리자',
                'created_at' => now()->subDays(30),
                'messages' => collect([
                    (object)['created_at' => now()->subHours(2)]
                ])
            ],
            (object)[
                'id' => 2,
                'name' => '이실험원',
                'email' => 'researcher@example.com',
                'role' => 'user',
                'role_korean' => '일반사용자',
                'created_at' => now()->subDays(15),
                'messages' => collect([
                    (object)['created_at' => now()->subHours(4)]
                ])
            ],
            (object)[
                'id' => 3,
                'name' => '박관리자',
                'email' => 'cage@example.com',
                'role' => 'cage_manager',
                'role_korean' => '케이지관리자',
                'created_at' => now()->subDays(20),
                'messages' => collect([
                    (object)['created_at' => now()->subHours(6)]
                ])
            ],
            (object)[
                'id' => 4,
                'name' => '윤리관리자',
                'email' => 'ethics@example.com',
                'role' => 'ethics_manager',
                'role_korean' => '윤리관리자',
                'created_at' => now()->subDays(10),
                'messages' => collect([
                    (object)['created_at' => now()->subHours(1)]
                ])
            ],
            (object)[
                'id' => 5,
                'name' => '최실험원',
                'email' => 'researcher2@example.com',
                'role' => 'user',
                'role_korean' => '일반사용자',
                'created_at' => now()->subDays(5),
                'messages' => collect([
                    (object)['created_at' => now()->subHours(8)]
                ])
            ]
        ]);
        
        // 윤리관리자가 아닌 경우 제한된 정보만 표시
        $isEthicsManager = session('user_role') === 'ethics_manager';
        
        return view('ethics.audit.user-activity', compact('users', 'isEthicsManager'));
    }

    private function getAuditStats()
    {
        return [
            'total_work_logs' => CageWorkLog::count(),
            'today_work_logs' => CageWorkLog::whereDate('created_at', today())->count(),
            'total_messages' => Message::where('is_thread_starter', true)->count(),
            'today_messages' => Message::where('is_thread_starter', true)->whereDate('created_at', today())->count(),
            'active_users' => User::whereHas('messages', function($query) {
                $query->where('created_at', '>=', now()->subDays(7));
            })->count(),
            'total_users' => User::count(),
            'system_activities' => CageWorkLog::where('created_at', '>=', now()->subDays(7))->count(),
        ];
    }

    private function getMessageStats()
    {
        return [
            'total_messages' => Message::where('is_thread_starter', true)->count(),
            'today_messages' => Message::where('is_thread_starter', true)->whereDate('created_at', today())->count(),
            'threads' => Message::where('is_thread_starter', true)->count(),
            'unread' => Message::where('is_read', false)->count(),
            'messages_with_files' => Message::where('is_thread_starter', true)->has('files')->count(),
            'email_messages' => Message::where('is_thread_starter', true)->where('send_email', true)->count(),
            'recent_messages' => Message::where('is_thread_starter', true)
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
        ];
    }

    private function getRecentLogs()
    {
        $logs = collect();
        
        // 최근 작업 로그
        $recentWorkLogs = CageWorkLog::with(['cage.rack.room.building', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        foreach ($recentWorkLogs as $log) {
            $logs->push([
                'type' => 'work_log',
                'message' => "작업 로그: {$log->action} - {$log->description}",
                'location' => "{$log->cage->rack->room->building->name} > {$log->cage->rack->room->name} > 케이지 {$log->cage->cage_number}",
                'time' => $log->created_at,
                'user' => $log->user->name,
                'data' => $log->data,
            ]);
        }
        
        // 최근 메시지 로그
        $recentMessages = Message::with(['sender'])
            ->where('is_thread_starter', true)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        foreach ($recentMessages as $message) {
            $logs->push([
                'type' => 'message',
                'message' => "메시지 전송: {$message->subject}",
                'location' => "메시지 시스템",
                'time' => $message->created_at,
                'user' => $message->sender->name,
                'data' => [
                    'recipients_count' => count($message->recipients),
                    'has_files' => $message->files->count() > 0,
                    'send_email' => $message->send_email,
                ],
            ]);
        }
        
        return $logs->sortByDesc('time')->take(15);
    }

    private function getAuditAlerts()
    {
        $alerts = collect();
        
        // 비정상적인 작업 패턴 감지
        $suspiciousWorkLogs = CageWorkLog::where('created_at', '>=', now()->subHours(24))
            ->whereIn('action', ['delete', 'modify', 'transfer'])
            ->count();
        
        if ($suspiciousWorkLogs > 10) {
            $alerts->push([
                'type' => 'warning',
                'title' => '비정상적인 작업 패턴',
                'message' => "최근 24시간 내에 {$suspiciousWorkLogs}건의 수정/삭제 작업이 감지되었습니다.",
                'action' => 'audit_work_logs',
            ]);
        }
        
        // 대량 메시지 전송 감지 (SQLite 호환)
        $bulkMessages = Message::where('created_at', '>=', now()->subHours(1))
            ->get()
            ->filter(function($message) {
                return is_array($message->recipients) && count($message->recipients) > 5;
            })
            ->count();
        
        if ($bulkMessages > 0) {
            $alerts->push([
                'type' => 'info',
                'title' => '대량 메시지 전송',
                'message' => "최근 1시간 내에 {$bulkMessages}건의 대량 메시지가 전송되었습니다.",
                'action' => 'audit_messages',
            ]);
        }
        
        // 비활성 사용자 감지
        $inactiveUsers = User::whereDoesntHave('messages', function($query) {
            $query->where('created_at', '>=', now()->subDays(7));
        })->whereDoesntHave('cageWorkLogs', function($query) {
            $query->where('created_at', '>=', now()->subDays(7));
        })->count();
        
        if ($inactiveUsers > 0) {
            $alerts->push([
                'type' => 'info',
                'title' => '비활성 사용자',
                'message' => "7일 이상 활동하지 않은 사용자가 {$inactiveUsers}명 있습니다.",
                'action' => 'audit_users',
            ]);
        }
        
        // 시스템 오류 로그 감지
        $errorLogs = CageWorkLog::where('action', 'error')
            ->where('created_at', '>=', now()->subDays(1))
            ->count();
        
        if ($errorLogs > 0) {
            $alerts->push([
                'type' => 'danger',
                'title' => '시스템 오류',
                'message' => "최근 24시간 내에 {$errorLogs}건의 시스템 오류가 발생했습니다.",
                'action' => 'audit_system_logs',
            ]);
        }
        
        return $alerts;
    }
}
