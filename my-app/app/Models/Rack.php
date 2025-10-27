<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rack extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'room_id',
        'rows',
        'columns',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function cages()
    {
        return $this->hasMany(Cage::class);
    }

    public function getCageByPosition($row, $col)
    {
        return $this->cages()->where('row', $row)->where('column', $col)->first();
    }

    public function getUsedCages()
    {
        return $this->cages()->whereNotNull('assigned_project')->count();
    }

    public function getAvailableCages()
    {
        return $this->cages()->whereNull('assigned_project')->count();
    }

    public function getTotalCages()
    {
        return $this->cages()->count();
    }
}
