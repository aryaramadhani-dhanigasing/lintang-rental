<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Route extends Model
{
    protected $fillable = [
        'origin',
        'destination',
        'distance_km',
        'estimated_duration',
        'origin_lat',
        'origin_lng',
        'destination_lat',
        'destination_lng',
    ];

    protected $casts = [
        'origin_lat' => 'float',
        'origin_lng' => 'float',
        'destination_lat' => 'float',
        'destination_lng' => 'float',
    ];

    public function busSchedules(): HasMany
    {
        return $this->hasMany(BusSchedule::class, 'route_id');
    }
}