<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('bookings', 'handover_method')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('handover_method', 30)->nullable()->after('pickup_address');
            });
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_status_check');
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_status_check CHECK (status IN ('pending', 'waiting_verification', 'paid', 'verified', 'confirmed', 'completed', 'rejected', 'cancelled'))");

            DB::statement('ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_handover_method_check');
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_handover_method_check CHECK (handover_method IS NULL OR handover_method IN ('garage_pickup', 'surabaya_delivery'))");

            DB::statement('ALTER TABLE payments DROP CONSTRAINT IF EXISTS payments_payment_status_check');
            DB::statement("ALTER TABLE payments ADD CONSTRAINT payments_payment_status_check CHECK (payment_status IN ('unpaid', 'pending', 'pending_verification', 'waiting_verification', 'paid', 'verified', 'failed', 'rejected', 'expired'))");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::table('payments')
                ->where('payment_status', 'waiting_verification')
                ->update(['payment_status' => 'pending_verification']);
            DB::table('payments')
                ->where('payment_status', 'pending')
                ->update(['payment_status' => 'unpaid']);
            DB::table('payments')
                ->where('payment_status', 'verified')
                ->update(['payment_status' => 'paid']);
            DB::table('payments')
                ->where('payment_status', 'rejected')
                ->update(['payment_status' => 'failed']);

            DB::statement('ALTER TABLE payments DROP CONSTRAINT IF EXISTS payments_payment_status_check');
            DB::statement("ALTER TABLE payments ADD CONSTRAINT payments_payment_status_check CHECK (payment_status IN ('unpaid', 'pending_verification', 'paid', 'failed', 'expired'))");

            DB::table('bookings')
                ->where('status', 'waiting_verification')
                ->update(['status' => 'pending']);
            DB::table('bookings')
                ->where('status', 'verified')
                ->update(['status' => 'confirmed']);
            DB::table('bookings')
                ->where('status', 'rejected')
                ->update(['status' => 'cancelled']);

            DB::statement('ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_status_check');
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_status_check CHECK (status IN ('pending', 'paid', 'confirmed', 'completed', 'cancelled'))");

            DB::statement('ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_handover_method_check');
        }

        if (Schema::hasColumn('bookings', 'handover_method')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('handover_method');
            });
        }
    }
};
