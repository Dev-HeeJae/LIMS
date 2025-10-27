<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = [
        'cage_id',
        'name',
        'strain',
        'total_count',
        'male_count',
        'female_count',
        'genotype',
        'dob',
        'manager',
        'type',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    public function cage()
    {
        return $this->belongsTo(Cage::class);
    }

    public function getAgeInDays()
    {
        if (!$this->dob) {
            return 0;
        }
        
        return Carbon::now()->diffInDays($this->dob);
    }

    public function getAgeInWeeks()
    {
        return floor($this->getAgeInDays() / 7);
    }

    public function isAdult()
    {
        return $this->getAgeInWeeks() >= 8; // 8주 이상이면 성체로 간주
    }

    /**
     * 동물 입고 시 활동 로그 생성
     */
    public static function createWithLog($data)
    {
        $animal = self::create($data);
        
        // 활동 로그 생성
        \App\Models\ActivityLog::logIntake(
            auth()->id(),
            $animal->cage_id,
            $animal->id,
            $animal->total_count,
            $animal->name
        );
        
        return $animal;
    }

    /**
     * 동물 수량 변경 시 활동 로그 생성
     */
    public function updateQuantity($newTotalCount, $reason = '수량 변경')
    {
        $oldCount = $this->total_count;
        $this->total_count = $newTotalCount;
        $this->save();

        // 활동 로그 생성
        \App\Models\ActivityLog::createLog([
            'user_id' => auth()->id(),
            'cage_id' => $this->cage_id,
            'animal_id' => $this->id,
            'activity_type' => \App\Models\ActivityLog::TYPE_UPDATE,
            'description' => "동물 수량 변경: {$this->name} ({$oldCount} → {$newTotalCount})",
            'quantity_before' => $oldCount,
            'quantity_after' => $newTotalCount,
            'quantity_change' => $newTotalCount - $oldCount,
            'reason' => $reason
        ]);
    }
}
