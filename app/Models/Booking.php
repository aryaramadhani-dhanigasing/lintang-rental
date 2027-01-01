<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'booking_type',
        'vehicle_id',
        'bus_schedule_id',
        'customer_name',
        'customer_id_number',
        'customer_phone',
        'customer_email',
        'handover_method',
        'pickup_address',
        'start_date',
        'end_date',
        'total_days',
        'total_price',
        'status',
        'admin_notes',
        'completed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_price' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function busSchedule(): BelongsTo
    {
        return $this->belongsTo(BusSchedule::class, 'bus_schedule_id');
    }

    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class, 'booking_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'booking_id');
    }

    /**
     * Pesanan hanya boleh dihapus permanen jika sudah Selesai Total atau Gagal/Dibatalkan.
     */
    public function canBeDeleted(): bool
    {
        return in_array($this->status, ['completed', 'cancelled', 'rejected'], true)
            || in_array($this->payment?->payment_status, ['failed', 'rejected'], true);
    }
}