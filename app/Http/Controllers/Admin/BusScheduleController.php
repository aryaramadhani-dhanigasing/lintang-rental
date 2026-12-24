<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusSchedule;
use App\Models\Route;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class BusScheduleController extends Controller
{
    public function index()
    {
        $schedules = BusSchedule::with(['vehicle.category', 'route'])
            ->withCount('bookingSeats')
            ->orderBy('departure_date', 'desc')
            ->orderBy('departure_time', 'asc')
            ->paginate(10);

        return view('admin.bus-schedules.index', compact('schedules'));
    }

    public function create()
    {
        $vehicles = Vehicle::with('category')
            ->where('status', '!=', 'inactive')
            ->orderBy('name')
            ->get();

        $routes = Route::orderBy('origin')->get();

        return view('admin.bus-schedules.create', compact('vehicles', 'routes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id'     => 'required|exists:vehicles,id',
            'route_id'       => 'required|exists:routes,id',
            'departure_date' => 'required|date',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time'   => 'nullable|date_format:H:i',
            'price_per_seat' => 'required|numeric|min:0',
            'status'         => 'required|in:scheduled,departed,completed,cancelled',
        ], [
            'vehicle_id.required'     => 'Armada bus wajib dipilih.',
            'route_id.required'       => 'Rute perjalanan wajib dipilih.',
            'departure_date.required' => 'Tanggal berangkat wajib diisi.',
            'departure_time.required' => 'Jam berangkat wajib diisi.',
            'price_per_seat.required' => 'Harga per kursi wajib diisi.',
        ]);

        BusSchedule::create($validated);

        return redirect()
            ->route('admin.bus-schedules.index')
            ->with('success', 'Jadwal keberangkatan bus berhasil ditambahkan.');
    }

    public function edit(BusSchedule $busSchedule)
    {
        $vehicles = Vehicle::with('category')
            ->where('status', '!=', 'inactive')
            ->orderBy('name')
            ->get();

        $routes = Route::orderBy('origin')->get();

        return view('admin.bus-schedules.edit', compact('busSchedule', 'vehicles', 'routes'));
    }

    public function update(Request $request, BusSchedule $busSchedule)
    {
        $validated = $request->validate([
            'vehicle_id'     => 'required|exists:vehicles,id',
            'route_id'       => 'required|exists:routes,id',
            'departure_date' => 'required|date',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time'   => 'nullable|date_format:H:i',
            'price_per_seat' => 'required|numeric|min:0',
            'status'         => 'required|in:scheduled,departed,completed,cancelled',
        ], [
            'vehicle_id.required'     => 'Armada bus wajib dipilih.',
            'route_id.required'       => 'Rute perjalanan wajib dipilih.',
            'departure_date.required' => 'Tanggal berangkat wajib diisi.',
            'departure_time.required' => 'Jam berangkat wajib diisi.',
            'price_per_seat.required' => 'Harga per kursi wajib diisi.',
        ]);

        $busSchedule->update($validated);

        return redirect()
            ->route('admin.bus-schedules.index')
            ->with('success', 'Jadwal keberangkatan bus berhasil diperbarui.');
    }

    public function destroy(BusSchedule $busSchedule)
    {
        if ($busSchedule->bookingSeats()->exists()) {
            return back()->with('error', 'Jadwal tidak dapat dihapus karena sudah memiliki pemesanan kursi.');
        }

        $busSchedule->delete();

        return redirect()
            ->route('admin.bus-schedules.index')
            ->with('success', 'Jadwal keberangkatan bus berhasil dihapus.');
    }
}