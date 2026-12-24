<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusSeat;
use App\Models\ServiceCategory;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('category')->withCount('seats')->latest()->get();
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $categories = ServiceCategory::orderBy('name')->get();
        return view('admin.vehicles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'   => 'required|exists:service_categories,id',
            'name'          => 'required|string|max:120',
            'plate_number'  => 'required|string|max:25|unique:vehicles,plate_number',
            'capacity'      => 'required|integer|min:1|max:80',
            'price_per_day' => 'required|numeric|min:0',
            'facilities'    => 'nullable|string|max:500',
            'status'        => 'required|in:available,maintenance,inactive',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'category_id.required'  => 'Kategori layanan wajib dipilih.',
            'name.required'         => 'Nama kendaraan/bus wajib diisi.',
            'plate_number.required' => 'Nomor polisi wajib diisi.',
            'plate_number.unique'   => 'Nomor polisi tersebut sudah terdaftar.',
            'capacity.required'     => 'Kapasitas penumpang wajib diisi.',
            'price_per_day.required'=> 'Harga sewa/dasar wajib diisi.',
            'photo.image'           => 'File harus berupa gambar (JPG, PNG, WebP).',
            'photo.max'             => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Ubah teks fasilitas dipisah koma menjadi array untuk kolom JSON
        $validated['facilities'] = $this->parseFacilities($request->input('facilities'));

        // Simpan file foto jika di-upload
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('vehicles', 'public');
        }

        $category = ServiceCategory::findOrFail($validated['category_id']);

        DB::transaction(function () use ($validated, $category) {
            $vehicle = Vehicle::create($validated);

            // Jika kategori bertipe 'bus', otomatis generate nomor kursi (1A, 1B, 1C, 1D, dst.)
            if ($category->type === 'bus') {
                $this->generateBusSeats($vehicle);
            }
        });

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Data armada berhasil ditambahkan.');
    }

    public function edit(Vehicle $vehicle)
    {
        $categories = ServiceCategory::orderBy('name')->get();
        return view('admin.vehicles.edit', compact('vehicle', 'categories'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'category_id'   => 'required|exists:service_categories,id',
            'name'          => 'required|string|max:120',
            'plate_number'  => 'required|string|max:25|unique:vehicles,plate_number,' . $vehicle->id,
            'capacity'      => 'required|integer|min:1|max:80',
            'price_per_day' => 'required|numeric|min:0',
            'facilities'    => 'nullable|string|max:500',
            'status'        => 'required|in:available,maintenance,inactive',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'plate_number.unique' => 'Nomor polisi tersebut sudah dipakai armada lain.',
            'photo.max'           => 'Ukuran gambar maksimal 2MB.',
        ]);

        $validated['facilities'] = $this->parseFacilities($request->input('facilities'));

        if ($request->hasFile('photo')) {
            if ($vehicle->photo && Storage::disk('public')->exists($vehicle->photo)) {
                Storage::disk('public')->delete($vehicle->photo);
            }
            $validated['photo'] = $request->file('photo')->store('vehicles', 'public');
        }

        $category = ServiceCategory::findOrFail($validated['category_id']);

        DB::transaction(function () use ($vehicle, $validated, $category) {
            $vehicle->update($validated);

            if ($category->type === 'bus' && $vehicle->seats()->count() === 0) {
                $this->generateBusSeats($vehicle);
            }
        });

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Data armada berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->bookings()->count() > 0) {
            return back()->with('error', 'Armada tidak dapat dihapus karena sudah memiliki riwayat pesanan.');
        }

        if ($vehicle->photo && Storage::disk('public')->exists($vehicle->photo)) {
            Storage::disk('public')->delete($vehicle->photo);
        }

        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Data armada berhasil dihapus.');
    }

    /**
     * Ubah input string dipisah koma ("AC, WiFi, TV") menjadi array bersih untuk kolom JSON
     */
    private function parseFacilities(?string $raw): ?array
    {
        if (blank($raw)) {
            return null;
        }

        $items = array_filter(array_map('trim', explode(',', $raw)));
        return empty($items) ? null : array_values($items);
    }

   /**
     * Generate nomor kursi bus otomatis (konfigurasi 2-2: 1A, 1B, 1C, 1D, dst.)
     */
    private function generateBusSeats(Vehicle $vehicle): void
    {
        $columns = [1 => 'A', 2 => 'B', 3 => 'C', 4 => 'D'];
        $totalSeats = (int) $vehicle->capacity;
        $seatsData = [];
        $count = 0;
        $row = 1;

        while ($count < $totalSeats) {
            foreach ($columns as $colNum => $colLetter) {
                if ($count >= $totalSeats) {
                    break;
                }
                $seatsData[] = [
                    'vehicle_id'  => $vehicle->id,
                    'seat_number' => $row . $colLetter,
                    'row'         => $row,
                    'column'      => $colNum,
                    'type'        => in_array($colNum, [1, 4]) ? 'window' : 'aisle',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
                $count++;
            }
            $row++;
        }

        BusSeat::insert($seatsData);
    }
}