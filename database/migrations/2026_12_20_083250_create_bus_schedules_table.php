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
        Schema::create('bus_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('route_id')->constrained('routes')->cascadeOnDelete();
            $table->date('departure_date'); // Tanggal berangkat, misal: 2026-12-25
            $table->time('departure_time'); // Jam berangkat, misal: 08:00:00
            $table->time('arrival_time')->nullable(); // Estimasi jam tiba, misal: 13:30:00
            $table->decimal('price_per_seat', 12, 2); // Harga tiket per 1 kursi bus
            $table->enum('status', ['scheduled', 'departed', 'completed', 'cancelled'])->default('scheduled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bus_schedules');
    }
};
