<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Support\ServiceAreaValidator;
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

        if ($error = $this->validateJavaCorridor($validated)) {
            return back()->withErrors($error)->withInput();
        }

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

        if ($error = $this->validateJavaCorridor($validated)) {
            return back()->withErrors($error)->withInput();
        }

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

    /**
     * Pastikan rute bus PO Lintang-Rental berada dalam koridor wilayah Pulau Jawa.
     */
    private function validateJavaCorridor(array $data): ?array
    {
        $errors = [];

        if (! ServiceAreaValidator::isTextInJavaCorridor($data['origin'])) {
            $errors['origin'] = 'Kota/terminal asal harus berada di koridor wilayah Pulau Jawa (tidak melayani lintas pulau).';
        }

        if (! ServiceAreaValidator::isTextInJavaCorridor($data['destination'])) {
            $errors['destination'] = 'Kota/terminal tujuan harus berada di koridor wilayah Pulau Jawa (tidak melayani lintas pulau).';
        }

        $originLat = isset($data['origin_lat']) && $data['origin_lat'] !== '' ? (float) $data['origin_lat'] : null;
        $originLng = isset($data['origin_lng']) && $data['origin_lng'] !== '' ? (float) $data['origin_lng'] : null;
        if (! ServiceAreaValidator::isCoordinateInJavaCorridor($originLat, $originLng)) {
            $errors['origin_lat'] = 'Koordinat titik asal berada di luar wilayah Pulau Jawa.';
        }

        $destLat = isset($data['destination_lat']) && $data['destination_lat'] !== '' ? (float) $data['destination_lat'] : null;
        $destLng = isset($data['destination_lng']) && $data['destination_lng'] !== '' ? (float) $data['destination_lng'] : null;
        if (! ServiceAreaValidator::isCoordinateInJavaCorridor($destLat, $destLng)) {
            $errors['destination_lat'] = 'Koordinat titik tujuan berada di luar wilayah Pulau Jawa.';
        }

        return empty($errors) ? null : $errors;
    }
}
