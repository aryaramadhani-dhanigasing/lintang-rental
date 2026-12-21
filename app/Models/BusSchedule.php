<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusSchedule extends Model
{
    protected $fillable = [
        'vehicle_id',
        'route_id',
        'departure_date',
        'departure_time',
        'arrival_time',
        'price_per_seat',
        'status',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'price_per_seat' => 'decimal:2',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class, 'bus_schedule_id');
    }
}