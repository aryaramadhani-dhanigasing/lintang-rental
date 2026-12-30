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

        // 2. Query jadwal bus aktif, diurutkan berdasarkan jam keberangkatan paling pagi
        $scheduleQuery = BusSchedule::with(['route', 'vehicle'])
            ->where('status', 'active')
            ->orderBy('departure_time', 'asc');

        // 3. Terapkan filter kota asal & tujuan jika pengunjung memilih filter
        if ($request->filled('origin')) {
            $scheduleQuery->whereHas('route', fn ($q) => $q->where('origin', $request->origin));
        }

        if ($request->filled('destination')) {
            $scheduleQuery->whereHas('route', fn ($q) => $q->where('destination', $request->destination));
        }

        $busSchedules = $scheduleQuery->get();

       // 4. Ambil daftar mobil sewaan yang siap jalan (status = available) dan kategorinya bukan Bus
        $cars = Vehicle::with('category')
            ->where('status', 'available')
            ->whereHas('category', function ($q) {
                $q->where('name', 'not like', '%Bus%');
            })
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