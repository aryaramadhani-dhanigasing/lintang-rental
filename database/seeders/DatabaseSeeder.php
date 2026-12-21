<?php

namespace Database\Seeders;

use App\Models\BusSchedule;
use App\Models\BusSeat;
use App\Models\Route;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WhatsappTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Utama
        User::create([
            'name' => 'Admin 1 - Lintang Rental',
            'email' => 'admin@lintangrental.com',
            'password' => Hash::make('Admin@1#'),
        ]);

        // 2. Kategori Layanan
        $catCar = ServiceCategory::create([
            'name' => 'Sewa Mobil Harian',
            'type' => 'car',
            'description' => 'Layanan sewa mobil lepas kunci maupun dengan driver untuk kebutuhan harian dan perjalanan keluarga.',
        ]);

        $catBus = ServiceCategory::create([
            'name' => 'Tiket Bus Antar Kota',
            'type' => 'bus',
            'description' => 'Perjalanan bus pariwisata dan eksekutif antar kota dengan pilihan kursi spesifik.',
        ]);

        // 3. Data Armada Mobil
        Vehicle::create([
            'category_id' => $catCar->id,
            'name' => 'Toyota Avanza Veloz 1.5 Q',
            'plate_number' => 'L 1420 AB',
            'capacity' => 7,
            'facilities' => ['AC Double Blower', 'Audio Bluetooth', 'USB Charger', 'Bagasi Luas'],
            'price_per_day' => 450000,
            'status' => 'available',
        ]);

        Vehicle::create([
            'category_id' => $catCar->id,
            'name' => 'Toyota Kijang Innova Zenix',
            'plate_number' => 'L 1889 CD',
            'capacity' => 7,
            'facilities' => ['Captain Seat', 'AC Digital', 'Panoramic Roof', 'Air Purifier', 'USB-C Fast Charging'],
            'price_per_day' => 750000,
            'status' => 'available',
        ]);

        // 4. Data Armada Bus + Generate 32 Kursi Otomatis (8 Baris x 4 Kolom)
        $bus = Vehicle::create([
            'category_id' => $catBus->id,
            'name' => 'Lintang Executive (Jetbus 5 SHD)',
            'plate_number' => 'L 7122 EF',
            'capacity' => 32,
            'facilities' => ['AC', 'WiFi', 'USB Charger', 'Toilet', 'Selimut & Bantal', 'Reclining Seat 2-2'],
            'price_per_day' => 0,
            'status' => 'available',
        ]);

        $columns = [
            1 => ['label' => 'A', 'type' => 'window'],
            2 => ['label' => 'B', 'type' => 'aisle'],
            3 => ['label' => 'C', 'type' => 'aisle'],
            4 => ['label' => 'D', 'type' => 'window'],
        ];

        for ($row = 1; $row <= 8; $row++) {
            foreach ($columns as $colNumber => $colInfo) {
                BusSeat::create([
                    'vehicle_id' => $bus->id,
                    'seat_number' => $row . $colInfo['label'],
                    'row' => $row,
                    'column' => $colNumber,
                    'type' => $colInfo['type'],
                ]);
            }
        }

        // 5. Master Rute Bus (Lengkap dengan Koordinat GPS Asli untuk Peta Leaflet + OSRM)
        $routeJogja = Route::create([
            'origin' => 'Surabaya (Terminal Bungurasih)',
            'destination' => 'Yogyakarta (Terminal Giwangan)',
            'distance_km' => 325,
            'estimated_duration' => '5 Jam 30 Menit',
            'origin_lat' => -7.3511620,
            'origin_lng' => 112.7244180,
            'destination_lat' => -7.8339690,
            'destination_lng' => 110.3917510,
        ]);

        $routeMalang = Route::create([
            'origin' => 'Surabaya (Terminal Bungurasih)',
            'destination' => 'Malang (Terminal Arjosari)',
            'distance_km' => 88,
            'estimated_duration' => '1 Jam 45 Menit',
            'origin_lat' => -7.3511620,
            'origin_lng' => 112.7244180,
            'destination_lat' => -7.9344910,
            'destination_lng' => 112.6584850,
        ]);

        // 6. Jadwal Keberangkatan Bus (Untuk Besok & Lusa)
        BusSchedule::create([
            'vehicle_id' => $bus->id,
            'route_id' => $routeJogja->id,
            'departure_date' => now()->addDay()->toDateString(),
            'departure_time' => '08:00:00',
            'arrival_time' => '13:30:00',
            'price_per_seat' => 180000,
            'status' => 'scheduled',
        ]);

        BusSchedule::create([
            'vehicle_id' => $bus->id,
            'route_id' => $routeMalang->id,
            'departure_date' => now()->addDays(2)->toDateString(),
            'departure_time' => '14:00:00',
            'arrival_time' => '15:45:00',
            'price_per_seat' => 75000,
            'status' => 'scheduled',
        ]);

        // 7. Template Pesan WhatsApp Bahasa Indonesia
        WhatsappTemplate::create([
            'slug' => 'booking_created',
            'title' => 'Konfirmasi Pemesanan Baru',
            'message' => "Halo *{customer_name}*,\nTerima kasih telah melakukan pemesanan di *Lintang-Rental*.\n\nKode Booking: *{booking_code}*\nTotal Tagihan: *Rp {total_price}*\n\nSilakan selesaikan pembayaran Anda agar pesanan segera kami proses.",
            'is_active' => true,
        ]);

        WhatsappTemplate::create([
            'slug' => 'payment_verified',
            'title' => 'Pembayaran Lunas & E-Ticket Terbit',
            'message' => "Halo *{customer_name}*,\nPembayaran untuk kode booking *{booking_code}* telah kami terima dan terverifikasi LUNAS.\n\nAnda dapat mengecek detail E-Ticket Anda melalui menu Cek Pesanan di website Lintang-Rental. Terima kasih!",
            'is_active' => true,
        ]);

        WhatsappTemplate::create([
            'slug' => 'departure_reminder',
            'title' => 'Pengingat Jadwal Keberangkatan',
            'message' => "Halo *{customer_name}*,\nMengingatkan jadwal perjalanan Anda bersama *Lintang-Rental* (Kode: *{booking_code}*) akan segera berangkat. Mohon hadir 30 menit sebelum jadwal keberangkatan.",
            'is_active' => true,
        ]);
    }
}