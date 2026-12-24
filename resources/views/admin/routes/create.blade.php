@extends('layouts.admin')

@section('title', 'Tambah Rute')
@section('header', 'Tambah Rute Perjalanan Baru')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <div class="max-w-4xl bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <form action="{{ route('admin.routes.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kota / Terminal Asal <span class="text-rose-500">*</span></label>
                    <input type="text" name="origin" value="{{ old('origin') }}" placeholder="Contoh: Surabaya (Terminal Bungurasih)"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('origin') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kota / Terminal Tujuan <span class="text-rose-500">*</span></label>
                    <input type="text" name="destination" value="{{ old('destination') }}" placeholder="Contoh: Yogyakarta (Terminal Giwangan)"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('destination') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jarak Tempuh (km)</label>
                    <input type="number" name="distance_km" value="{{ old('distance_km') }}" placeholder="Otomatis terisi saat 2 pin dipasang" min="1"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('distance_km') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Durasi Perjalanan</label>
                    <input type="text" name="estimated_duration" value="{{ old('estimated_duration') }}" placeholder="Otomatis terisi saat 2 pin dipasang"
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-sm">
                    @error('estimated_duration') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Picker Peta Interaktif -->
            <div class="border border-slate-200 rounded-xl p-4 bg-slate-50 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Pilih Titik Koordinat di Peta (Opsional)</p>
                        <p class="text-xs text-slate-500">Pilih mode pin, lalu cari nama terminal/kota atau klik langsung pada peta.</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" id="btnModeOrigin"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white">
                            Pin Asal (Hijau)
                        </button>
                        <button type="button" id="btnModeDest"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-200 text-slate-700">
                            Pin Tujuan (Merah)
                        </button>
                    </div>
                </div>

                <!-- Kotak Pencarian Lokasi -->
                <div class="flex gap-2">
                    <input type="text" id="mapSearchInput" placeholder="Cari terminal/kota di peta (misal: Terminal Bungurasih Surabaya)..."
                           class="w-full rounded-lg border-slate-300 focus:border-amber-500 focus:ring-amber-500 text-xs">
                    <button type="button" id="btnMapSearch"
                            class="px-3.5 py-2 text-xs font-semibold bg-slate-800 hover:bg-slate-900 text-white rounded-lg whitespace-nowrap">
                        Cari Lokasi
                    </button>
                </div>
                <p id="mapSearchStatus" class="text-[11px] text-slate-500 hidden"></p>

                <div id="routePickerMap" class="w-full h-80 rounded-lg border border-slate-300 z-0"></div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-1">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Origin Lat</label>
                        <input type="text" id="origin_lat" name="origin_lat" value="{{ old('origin_lat') }}" placeholder="-7.3516"
                               class="w-full rounded-lg border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Origin Lng</label>
                        <input type="text" id="origin_lng" name="origin_lng" value="{{ old('origin_lng') }}" placeholder="112.7250"
                               class="w-full rounded-lg border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Destination Lat</label>
                        <input type="text" id="destination_lat" name="destination_lat" value="{{ old('destination_lat') }}" placeholder="-7.8342"
                               class="w-full rounded-lg border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Destination Lng</label>
                        <input type="text" id="destination_lng" name="destination_lng" value="{{ old('destination_lng') }}" placeholder="110.3924"
                               class="w-full rounded-lg border-slate-300 text-xs">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.routes.index') }}"
                   class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 text-sm font-semibold text-slate-900 bg-amber-500 hover:bg-amber-600 rounded-lg">
                    Simpan Rute
                </button>
            </div>
        </form>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const map = L.map('routePickerMap').setView([-7.2575, 112.7521], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            let mode = 'origin';
            let originMarker = null;
            let destMarker = null;
            let routeLine = null;

            const btnOrigin = document.getElementById('btnModeOrigin');
            const btnDest = document.getElementById('btnModeDest');
            const searchInput = document.getElementById('mapSearchInput');
            const searchBtn = document.getElementById('btnMapSearch');
            const searchStatus = document.getElementById('mapSearchStatus');

            btnOrigin.addEventListener('click', () => {
                mode = 'origin';
                btnOrigin.className = 'px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white';
                btnDest.className = 'px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-200 text-slate-700';
            });

            btnDest.addEventListener('click', () => {
                mode = 'dest';
                btnDest.className = 'px-3 py-1.5 text-xs font-semibold rounded-lg bg-rose-600 text-white';
                btnOrigin.className = 'px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-200 text-slate-700';
            });

            async function setPin(lat, lng, labelText) {
                const fixedLat = parseFloat(lat).toFixed(6);
                const fixedLng = parseFloat(lng).toFixed(6);

                if (mode === 'origin') {
                    document.getElementById('origin_lat').value = fixedLat;
                    document.getElementById('origin_lng').value = fixedLng;
                    if (originMarker) map.removeLayer(originMarker);
                    originMarker = L.marker([fixedLat, fixedLng]).addTo(map)
                        .bindPopup('<b>Titik Asal:</b><br>' + (labelText || fixedLat + ', ' + fixedLng)).openPopup();
                } else {
                    document.getElementById('destination_lat').value = fixedLat;
                    document.getElementById('destination_lng').value = fixedLng;
                    if (destMarker) map.removeLayer(destMarker);
                    destMarker = L.marker([fixedLat, fixedLng]).addTo(map)
                        .bindPopup('<b>Titik Tujuan:</b><br>' + (labelText || fixedLat + ', ' + fixedLng)).openPopup();
                }

                // Hitung jarak, estimasi waktu, dan jalur jalan raya asli via OSRM gratis
                if (originMarker && destMarker) {
                    const o = originMarker.getLatLng();
                    const d = destMarker.getLatLng();

                    if (routeLine) map.removeLayer(routeLine);
                    searchStatus.classList.remove('hidden');
                    searchStatus.textContent = 'Menghitung jarak & estimasi waktu tempuh otomatis...';

                    try {
                        const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${o.lng},${o.lat};${d.lng},${d.lat}?overview=full&geometries=geojson`;
                        const res = await fetch(osrmUrl);
                        const json = await res.json();

                        if (json.code === 'Ok' && json.routes.length > 0) {
                            const routeData = json.routes[0];
                            const km = Math.round(routeData.distance / 1000);
                            const totalMinutes = Math.round(routeData.duration / 60);
                            const hours = Math.floor(totalMinutes / 60);
                            const mins = totalMinutes % 60;

                            document.querySelector('input[name="distance_km"]').value = km;
                            document.querySelector('input[name="estimated_duration"]').value =
                                hours > 0 ? `${hours} Jam ${mins} Menit` : `${mins} Menit`;

                            routeLine = L.geoJSON(routeData.geometry, {
                                style: { color: '#1a73e8', weight: 5 }
                            }).addTo(map);
                            map.fitBounds(routeLine.getBounds(), { padding: [50, 50] });
                            searchStatus.textContent = `Rute otomatis terhitung: ${km} km (${hours} Jam ${mins} Menit).`;
                        } else {
                            throw new Error('Fallback garis lurus');
                        }
                    } catch (e) {
                        routeLine = L.polyline([o, d], { color: '#1a73e8', weight: 4, dashArray: '8, 8' }).addTo(map);
                        map.fitBounds(routeLine.getBounds(), { padding: [50, 50] });
                        searchStatus.textContent = 'Garis koordinat terpasang. Silakan isi jarak & durasi secara manual.';
                    }
                }
            }

            map.on('click', function (e) {
                setPin(e.latlng.lat, e.latlng.lng, null);
            });

            async function searchLocation() {
                const query = searchInput.value.trim();
                if (!query) return;

                searchStatus.classList.remove('hidden');
                searchStatus.textContent = 'Mencari lokasi "' + query + '"...';

                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&countrycodes=id&limit=1&q=${encodeURIComponent(query)}`);
                    const data = await res.json();

                    if (data.length > 0) {
                        const place = data[0];
                        map.setView([place.lat, place.lon], 15);
                        setPin(place.lat, place.lon, place.display_name);
                        searchStatus.textContent = 'Ditemukan: ' + place.display_name;
                    } else {
                        searchStatus.textContent = 'Lokasi tidak ditemukan. Coba kata kunci kota atau terminal yang lebih umum.';
                    }
                } catch (err) {
                    searchStatus.textContent = 'Gagal memuat pencarian peta. Periksa koneksi internet.';
                }
            }

            searchBtn.addEventListener('click', searchLocation);
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    searchLocation();
                }
            });
        });
    </script>
@endsection