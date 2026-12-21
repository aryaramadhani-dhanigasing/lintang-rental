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
        Schema::create('bus_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->string('seat_number'); // Contoh: 1A, 1B, 2C, 2D
            $table->integer('row'); // Posisi baris ke-berapa dari depan (1, 2, 3...) untuk rendering grid denah kursi
            $table->integer('column'); // Posisi kolom ke-berapa dari kiri (1, 2, 3, 4) untuk memisahkan lorong tengah
            $table->enum('type', ['window', 'aisle'])->default('window'); // Posisi dekat jendela atau lorong
            $table->timestamps();

            // Mencegah satu bus punya nomor kursi ganda (misal 1A terinput dua kali)
            $table->unique(['vehicle_id', 'seat_number']);
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bus_seats');
    }
};
