<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BusSchedule;
use App\Models\Route;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil daftar kota asal & tujuan unik untuk dropdown pencarian bus
        $origins = Route::select('origin')->distinct()->orderBy('origin')->pluck('origin');
        $destinations = Route::select('destination')->distinct()->orderBy('destination')->pluck('destination');

        // 2. Query jadwal bus terjadwal (status = scheduled), diurutkan berdasarkan tanggal & jam terdekat
        $scheduleQuery = BusSchedule::with(['route', 'vehicle'])
            ->withCount('bookingSeats')
            ->where('status', 'scheduled')
            ->orderBy('departure_date', 'asc')
            ->orderBy('departure_time', 'asc');

        // 3. Terapkan filter kota asal, tujuan, dan tanggal keberangkatan jika dipilih pengunjung
        if ($request->filled('origin')) {
            $scheduleQuery->whereHas('route', fn ($q) => $q->where('origin', $request->origin));
        }

        if ($request->filled('destination')) {
            $scheduleQuery->whereHas('route', fn ($q) => $q->where('destination', $request->destination));
        }

        if ($request->filled('departure_date')) {
            $scheduleQuery->whereDate('departure_date', $request->departure_date);
        } else {
            $scheduleQuery->whereDate('departure_date', '>=', today());
        }

        $busSchedules = $scheduleQuery->get();

        // 4. Ambil daftar mobil sewaan yang siap jalan (status = available) dengan kategori bertipe 'car'
        $cars = Vehicle::with('category')
            ->where('status', 'available')
            ->whereHas('category', fn ($q) => $q->where('type', 'car'))
            ->latest()
            ->get();

        return view('public.home', compact(
            'origins',
            'destinations',
            'busSchedules',
            'cars'
        ));
    }
}
