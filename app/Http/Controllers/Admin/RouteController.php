<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::withCount('busSchedules')->latest()->get();
        return view('admin.routes.index', compact('routes'));
    }

    public function create()
    {
        return view('admin.routes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'origin'             => 'required|string|max:120',
            'destination'        => 'required|string|max:120',
            'distance_km'        => 'nullable|integer|min:1|max:5000',
            'estimated_duration' => 'nullable|string|max:60',
            'origin_lat'         => 'nullable|numeric|between:-90,90',
            'origin_lng'         => 'nullable|numeric|between:-180,180',
            'destination_lat'    => 'nullable|numeric|between:-90,90',
            'destination_lng'    => 'nullable|numeric|between:-180,180',
        ], [
            'origin.required'      => 'Kota/terminal asal wajib diisi.',
            'destination.required' => 'Kota/terminal tujuan wajib diisi.',
            'distance_km.integer'  => 'Jarak tempuh harus berupa angka bulat (km).',
        ]);

        Route::create($validated);

        return redirect()->route('admin.routes.index')
            ->with('success', 'Rute perjalanan baru berhasil ditambahkan.');
    }

    public function edit(Route $route)
    {
        return view('admin.routes.edit', compact('route'));
    }

    public function update(Request $request, Route $route)
    {
        $validated = $request->validate([
            'origin'             => 'required|string|max:120',
            'destination'        => 'required|string|max:120',
            'distance_km'        => 'nullable|integer|min:1|max:5000',
            'estimated_duration' => 'nullable|string|max:60',
            'origin_lat'         => 'nullable|numeric|between:-90,90',
            'origin_lng'         => 'nullable|numeric|between:-180,180',
            'destination_lat'    => 'nullable|numeric|between:-90,90',
            'destination_lng'    => 'nullable|numeric|between:-180,180',
        ], [
            'origin.required'      => 'Kota/terminal asal wajib diisi.',
            'destination.required' => 'Kota/terminal tujuan wajib diisi.',
        ]);

        $route->update($validated);

        return redirect()->route('admin.routes.index')
            ->with('success', 'Data rute perjalanan berhasil diperbarui.');
    }

    public function destroy(Route $route)
    {
        if ($route->busSchedules()->count() > 0) {
            return back()->with('error', 'Rute tidak dapat dihapus karena masih dipakai oleh jadwal keberangkatan bus.');
        }

        $route->delete();

        return redirect()->route('admin.routes.index')
            ->with('success', 'Rute perjalanan berhasil dihapus.');
    }
}