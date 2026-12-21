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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->enum('payment_method', ['midtrans', 'manual_transfer']); // Metode bayar yang dipilih customer
            $table->decimal('amount', 12, 2); // Nominal yang dibayarkan
            $table->enum('payment_status', ['unpaid', 'pending_verification', 'paid', 'failed', 'expired'])->default('unpaid');

            // Kolom khusus Midtrans (otomatis terisi jika pakai Midtrans Snap)
            $table->string('midtrans_order_id')->nullable()->unique();
            $table->string('midtrans_snap_token')->nullable();
            $table->string('midtrans_transaction_type')->nullable(); // Misal: gopay, qris, bank_transfer (bca/bri)

            // Kolom khusus Transfer Manual (jika customer upload bukti struk/mutasi)
            $table->string('proof_image')->nullable(); // Path foto bukti transfer di storage
            $table->timestamp('paid_at')->nullable(); // Waktu pembayaran dinyatakan sah/lunas
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
