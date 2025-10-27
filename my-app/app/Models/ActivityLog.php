<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cage_id',
        'animal_id',
        'activity_type',
        'description',
        'quantity_before',
        'quantity_after',
        'quantity_change',
        'reason',
        'metadata',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // 활동 유형 상수
    const TYPE_INTAKE = 'intake';           // 입고
    const TYPE_BIRTH = 'birth';             // 출생
    const TYPE_DEATH = 'death';             // 폐사
    const TYPE_EXPORT = 'export';           // 반출
    const TYPE_TRANSFER = 'transfer';       // 이동
    const TYPE_UPDATE = 'update';           // 정보 수정
    const TYPE_DELETE = 'delete';           // 삭제

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cage()
    {
        return $this->belongsTo(Cage::class);
    }

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }

    public function getActivityTypeDisplayName()
    {
        $types = [
            self::TYPE_INTAKE => '입고',
            self::TYPE_BIRTH => '출생',
            self::TYPE_DEATH => '폐사',
            self::TYPE_EXPORT => '반출',
            self::TYPE_TRANSFER => '이동',
            self::TYPE_UPDATE => '정보 수정',
            self::TYPE_DELETE => '삭제'
        ];

        return $types[$this->activity_type] ?? $this->activity_type;
    }

    public function getFormattedCreatedAt()
    {
        return $this->created_at->format('Y-m-d H:i:s');
    }

    public function getQuantityChangeDisplay()
    {
        if ($this->quantity_change > 0) {
            return '+' . $this->quantity_change;
        } elseif ($this->quantity_change < 0) {
            return $this->quantity_change;
        }
        return '0';
    }

    public function getQuantityChangeColor()
    {
        if ($this->quantity_change > 0) {
            return 'text-green-600';
        } elseif ($this->quantity_change < 0) {
            return 'text-red-600';
        }
        return 'text-gray-600';
    }

    /**
     * 활동 로그 생성 (정적 메서드)
     */
    public static function createLog($data)
    {
        return self::create([
            'user_id' => $data['user_id'],
            'cage_id' => $data['cage_id'] ?? null,
            'animal_id' => $data['animal_id'] ?? null,
            'activity_type' => $data['activity_type'],
            'description' => $data['description'],
            'quantity_before' => $data['quantity_before'] ?? 0,
            'quantity_after' => $data['quantity_after'] ?? 0,
            'quantity_change' => $data['quantity_change'] ?? 0,
            'reason' => $data['reason'] ?? null,
            'metadata' => $data['metadata'] ?? [],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    }

    /**
     * 동물 입고 로그 생성
     */
    public static function logIntake($userId, $cageId, $animalId, $quantity, $animalName)
    {
        return self::createLog([
            'user_id' => $userId,
            'cage_id' => $cageId,
            'animal_id' => $animalId,
            'activity_type' => self::TYPE_INTAKE,
            'description' => "동물 입고: {$animalName} ({$quantity}마리)",
            'quantity_before' => 0,
            'quantity_after' => $quantity,
            'quantity_change' => $quantity,
            'reason' => '새로운 동물 입고'
        ]);
    }

    /**
     * 동물 출생 로그 생성
     */
    public static function logBirth($userId, $cageId, $animalId, $quantity, $animalName)
    {
        return self::createLog([
            'user_id' => $userId,
            'cage_id' => $cageId,
            'animal_id' => $animalId,
            'activity_type' => self::TYPE_BIRTH,
            'description' => "동물 출생: {$animalName} ({$quantity}마리)",
            'quantity_before' => 0,
            'quantity_after' => $quantity,
            'quantity_change' => $quantity,
            'reason' => '자연 출생'
        ]);
    }

    /**
     * 동물 폐사 로그 생성
     */
    public static function logDeath($userId, $cageId, $animalId, $quantity, $animalName, $reason = '폐사')
    {
        return self::createLog([
            'user_id' => $userId,
            'cage_id' => $cageId,
            'animal_id' => $animalId,
            'activity_type' => self::TYPE_DEATH,
            'description' => "동물 폐사: {$animalName} ({$quantity}마리)",
            'quantity_before' => $quantity,
            'quantity_after' => 0,
            'quantity_change' => -$quantity,
            'reason' => $reason
        ]);
    }

    /**
     * 동물 반출 로그 생성
     */
    public static function logExport($userId, $cageId, $animalId, $quantity, $animalName, $reason = '실험을 위한 반출')
    {
        return self::createLog([
            'user_id' => $userId,
            'cage_id' => $cageId,
            'animal_id' => $animalId,
            'activity_type' => self::TYPE_EXPORT,
            'description' => "동물 반출: {$animalName} ({$quantity}마리)",
            'quantity_before' => $quantity,
            'quantity_after' => 0,
            'quantity_change' => -$quantity,
            'reason' => $reason
        ]);
    }
}
