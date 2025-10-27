<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function getTotalCages()
    {
        return $this->rooms()->with('racks.cages')->get()->sum(function($room) {
            return $room->getTotalCages();
        });
    }

    public function getUsedCages()
    {
        return $this->rooms()->with('racks.cages')->get()->sum(function($room) {
            return $room->getUsedCages();
        });
    }

    public function getRoomById($roomId)
    {
        return $this->rooms()->where('id', $roomId)->first();
    }
}
