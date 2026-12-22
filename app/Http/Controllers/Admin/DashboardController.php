<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BusSchedule;
use App\Models\Route;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalArmada = Vehicle::count();
        $totalRute = Route::count();
        $jadwalAktif = BusSchedule::where('status', 'scheduled')->count();
        $pesananMasuk = Booking::count();
        $pesananPending = Booking::where('status', 'pending')->count();
        $pesananTerbaru = Booking::with(['vehicle', 'busSchedule.route'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalArmada',
            'totalRute',
            'jadwalAktif',
            'pesananMasuk',
            'pesananPending',
            'pesananTerbaru'
        ));
    }
}