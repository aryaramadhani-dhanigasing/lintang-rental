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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique(); // Kode unik tiket, misal: LTR-20261221-A8F2
            $table->enum('booking_type', ['car_rental', 'bus_ticket']); // Pembeda jenis pesanan

            // Relasi opsional tergantung jenis pesanan:
            // Jika car_rental -> isi vehicle_id, bus_schedule_id dikosongkan (null)
            // Jika bus_ticket -> isi bus_schedule_id, vehicle_id bisa diisi/null
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->nullOnDelete();
            $table->foreignId('bus_schedule_id')->nullable()->constrained('bus_schedules')->nullOnDelete();

            // Data Pemesan (Customer tanpa perlu bikin akun/login)
            $table->string('customer_name');
            $table->string('customer_phone'); // Nomor WhatsApp aktif untuk notifikasi & e-ticket
            $table->string('customer_email')->nullable();
            $table->text('pickup_address')->nullable(); // Alamat jemput / catatan khusus

            // Detail Waktu & Harga
            $table->date('start_date'); // Tanggal mulai sewa mobil / tanggal berangkat bus
            $table->date('end_date')->nullable(); // Tanggal selesai sewa (khusus sewa mobil)
            $table->integer('total_days')->default(1); // Jumlah hari sewa (mobil) atau jumlah kursi (bus)
            $table->decimal('total_price', 12, 2); // Total tagihan yang harus dibayar

            // Status Pemesanan & E-Ticket
            $table->enum('status', ['pending', 'paid', 'confirmed', 'completed', 'cancelled'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
