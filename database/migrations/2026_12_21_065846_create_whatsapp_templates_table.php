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
        Schema::create('whatsapp_templates', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // Kode panggil sistem, misal: booking_created, payment_verified, departure_reminder
            $table->string('title'); // Judul template di halaman Admin, misal: "Konfirmasi Pembayaran Lunas"
            $table->text('message'); // Isi pesan WA lengkap dengan placeholder seperti {customer_name}, {booking_code}
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_templates');
    }
};
