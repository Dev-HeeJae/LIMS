<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'building_id',
        'total_cages',
        'used_cages',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function racks()
    {
        return $this->hasMany(Rack::class);
    }

    public function getTotalCages()
    {
        return $this->racks()->with('cages')->get()->sum(function($rack) {
            return $rack->getTotalCages();
        });
    }

    public function getUsedCages()
    {
        return $this->racks()->with('cages')->get()->sum(function($rack) {
            return $rack->getUsedCages();
        });
    }

    public function getAvailableCages()
    {
        return $this->getTotalCages() - $this->getUsedCages();
    }
}
