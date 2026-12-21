<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingSeat extends Model
{
    protected $fillable = [
        'booking_id',
        'bus_schedule_id',
        'bus_seat_id',
        'passenger_name',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function busSchedule(): BelongsTo
    {
        return $this->belongsTo(BusSchedule::class, 'bus_schedule_id');
    }

    public function busSeat(): BelongsTo
    {
        return $this->belongsTo(BusSeat::class, 'bus_seat_id');
    }
}