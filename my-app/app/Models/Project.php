<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'approval_number',
        'title',
        'status',
        'start_date',
        'end_date',
        'expected_animal_count',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function getStatusDisplayName()
    {
        return match($this->status) {
            'active' => '진행중',
            'completed' => '완료',
            'pending' => '대기중',
            default => '알 수 없음'
        };
    }
}