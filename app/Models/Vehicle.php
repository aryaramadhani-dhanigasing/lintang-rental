<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'plate_number',
        'capacity',
        'facilities',
        'price_per_day',
        'photo',
        'status',
    ];

    protected $casts = [
        'facilities' => 'array',
        'price_per_day' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function seats(): HasMany
    {
        return $this->hasMany(BusSeat::class, 'vehicle_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'vehicle_id');
    }
}