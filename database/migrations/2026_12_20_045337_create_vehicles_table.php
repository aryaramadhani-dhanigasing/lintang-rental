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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            // Terhubung ke tabel service_categories (hapus kategori = hapus armada terkait)
            $table->foreignId('category_id')->constrained('service_categories')->cascadeOnDelete();
            $table->string('name'); // Contoh: Toyota Avanza Veloz, Mercedes-Benz Jetbus 5
            $table->string('plate_number')->unique(); // Contoh: L 1234 AB (wajib unik)
            $table->integer('capacity'); // Kapasitas penumpang (misal: 7 untuk mobil, 45 untuk bus)
            $table->json('facilities')->nullable(); // Daftar fasilitas dalam format JSON, misal: ["AC", "WiFi", "Reclining Seat"]
            $table->decimal('price_per_day', 12, 2)->default(0); // Harga sewa per hari (khusus mobil; untuk bus ikut harga tiket per jadwal)
            $table->string('photo')->nullable(); // Path foto armada
            $table->enum('status', ['available', 'maintenance', 'inactive'])->default('available'); // Status kesiapan unit
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
