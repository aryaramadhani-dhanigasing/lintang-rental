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
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('origin'); // Contoh: Surabaya (Terminal Bungurasih)
            $table->string('destination'); // Contoh: Yogyakarta (Terminal Giwangan)
            $table->integer('distance_km')->nullable(); // Jarak tempuh (km)
            $table->string('estimated_duration')->nullable(); // Estimasi durasi, misal: "5 Jam 30 Menit"

            // 4 Kolom koordinat GPS untuk peta interaktif Leaflet & OSRM
            $table->decimal('origin_lat', 10, 7)->nullable();
            $table->decimal('origin_lng', 10, 7)->nullable();
            $table->decimal('destination_lat', 10, 7)->nullable();
            $table->decimal('destination_lng', 10, 7)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
