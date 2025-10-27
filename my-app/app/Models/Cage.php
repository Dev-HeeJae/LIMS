<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cage extends Model
{
    use HasFactory;

    protected $fillable = [
        'rack_id',
        'row',
        'column',
        'assigned_project',
        'assigned_users',
    ];

    protected $casts = [
        'assigned_users' => 'array',
    ];

    public function rack()
    {
        return $this->belongsTo(Rack::class);
    }

    public function animals()
    {
        return $this->hasMany(Animal::class);
    }

    public function workLogs()
    {
        return $this->hasMany(CageWorkLog::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'assigned_project', 'approval_number');
    }

    public function isAssigned()
    {
        return !empty($this->assigned_project);
    }

    public function getTotalAnimals()
    {
        return $this->animals()->sum('total_count');
    }

    public function getMaleCount()
    {
        return $this->animals()->sum('male_count');
    }

    public function getFemaleCount()
    {
        return $this->animals()->sum('female_count');
    }

    public function getPositionString()
    {
        return $this->row . '행 ' . $this->column . '열';
    }
}
