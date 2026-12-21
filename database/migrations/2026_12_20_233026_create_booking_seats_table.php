<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('bus_schedule_id')->constrained('bus_schedules')->cascadeOnDelete();
            $table->foreignId('bus_seat_id')->constrained('bus_seats')->cascadeOnDelete();
            $table->string('passenger_name')->nullable(); // Nama penumpang di kursi tersebut (opsional)
            $table->timestamps();

            // KUNCI ANTI DOUBLE-BOOKING:
            // Satu kursi (bus_seat_id) pada jadwal keberangkatan yang sama (bus_schedule_id)
            // hanya boleh dipesan 1 kali!
            $table->unique(['bus_schedule_id', 'bus_seat_id']);
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_seats');
    }
};
