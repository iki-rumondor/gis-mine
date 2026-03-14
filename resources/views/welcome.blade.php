<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Pertambangan</title>
    <!-- Vite Assets (Tailwind CSS 4.0) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <style>
        #map { height: 500px; width: 100%; z-index: 10; border-radius: 0.5rem; }
    </style>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

<nav class="bg-slate-800 p-4 shadow-lg mb-6">
    <div class="container mx-auto flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-white text-xl font-bold">GIS Tambang ESDM</a>
        <a href="/admin" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold transition">Login Admin</a>
    </div>
</nav>

<div class="container mx-auto px-4 pb-10">
    <!-- Feedback -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Column 1 & 2: Map and List -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Map Section -->
            <div class="bg-white p-4 rounded-lg shadow-md border border-gray-200">
                <h2 class="text-xl font-bold mb-4 text-gray-800">Peta Persebaran Tambang</h2>
                <div id="map"></div>
                <div class="mt-4 flex gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full" style="background-color: #22c55e;"></span>
                        <span>Legal / Berizin</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full" style="background-color: #ef4444;"></span>
                        <span>Ilegal / Tanpa Izin</span>
                    </div>
                </div>
            </div>

            <!-- List Section -->
            <div class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Daftar Lokasi Tambang</h2>
                    <form action="{{ route('home') }}" method="GET" class="flex gap-2">
                        <select name="district_id" class="border-gray-300 border rounded py-1 px-3 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Semua Kecamatan --</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}" {{ $districtId == $district->id ? 'selected' : '' }}>
                                    {{ $district->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-slate-700 hover:bg-slate-800 text-white px-3 py-1 rounded">Filter</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead class="uppercase tracking-wider border-b-2 border-gray-300">
                            <tr>
                                <th scope="col" class="px-6 py-3">Nama Tambang</th>
                                <th scope="col" class="px-6 py-3">Kecamatan</th>
                                <th scope="col" class="px-6 py-3">Status</th>
                                <th scope="col" class="px-6 py-3">Info Izin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($locations as $loc)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium">{{ $loc->name }}</td>
                                <td class="px-6 py-4">{{ $loc->district->name ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    @if($loc->status === 'legal')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Legal</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Ilegal</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($loc->permit)
                                        <div class="text-xs">
                                            <div><strong>No:</strong> {{ $loc->permit->permit_number }}</div>
                                            <div><strong>Pemegang:</strong> {{ $loc->permit->holder_name }}</div>
                                            <div><strong>Masa Berlaku:</strong> {{ $loc->permit->valid_from->format('d/m/Y') }} - {{ $loc->permit->valid_until->format('d/m/Y') }}</div>
                                        </div>
                                    @else
                                        <span class="text-gray-500 italic text-xs">Tidak ada data izin</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Tidak ada data tambang ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Column 3: Report Form -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-red-500">
                <h2 class="text-xl font-bold mb-4 text-gray-800 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Lapor Tambang Ilegal
                </h2>
                <p class="text-sm text-gray-600 mb-6 border-b pb-4">Bantu pemerintah mengawasi aktivitas pertambangan dengan melaporkan kegiatan tambang yang dicurigai ilegal.</p>

                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
                    @csrf

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Nama Pelapor <span class="text-red-500">*</span></label>
                        <input type="text" name="reporter_name" required class="w-full border border-gray-300 rounded px-3 py-2 outline-none focus:border-red-400 focus:ring-1 focus:ring-red-400">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Kontak (HP/Email) <span class="text-red-500">*</span></label>
                        <input type="text" name="contact" required class="w-full border border-gray-300 rounded px-3 py-2 outline-none focus:border-red-400 focus:ring-1 focus:ring-red-400">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Latitude <span class="text-red-500">*</span></label>
                            <input type="number" step="any" name="latitude" id="lat_input" required class="w-full border border-gray-300 rounded px-3 py-2 outline-none focus:border-red-400 focus:ring-1 focus:ring-red-400" placeholder="-3.754">
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Longitude <span class="text-red-500">*</span></label>
                            <input type="number" step="any" name="longitude" id="lng_input" required class="w-full border border-gray-300 rounded px-3 py-2 outline-none focus:border-red-400 focus:ring-1 focus:ring-red-400" placeholder="103.766">
                        </div>
                    </div>
                    <p class="text-xs text-blue-600 italic">Tips: Klik area peta di samping untuk otomatis mengisi koordinat.</p>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Deskripsi Laporan <span class="text-red-500">*</span></label>
                        <textarea name="description" rows="3" required class="w-full border border-gray-300 rounded px-3 py-2 outline-none focus:border-red-400 focus:ring-1 focus:ring-red-400" placeholder="Jelaskan aktivitas mencurigakan yang terjadi..."></textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Foto Bukti (Opsional)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>

                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded transition shadow-md">
                        Kirim Laporan
                    </button>
                </form>

                @if ($errors->any())
                    <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm relative">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

<script>
    // Initialize map
    const map = L.map('map').setView([-3.750, 103.760], 11);

    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Dynamic Leaflet Marker Colors (Green/Red)
    const greenIcon = new L.Icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });

    const redIcon = new L.Icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });

    // Pass PHP locations array to Javascript
    const locations = @json($locations);

    locations.forEach(loc => {
        const icon = loc.status === 'legal' ? greenIcon : redIcon;
        const statusText = loc.status === 'legal' ? '<span style="color:green; font-weight:bold;">Legal</span>' : '<span style="color:red; font-weight:bold;">Ilegal</span>';

        let permitInfo = '';
        if (loc.permit) {
            permitInfo = `
                <hr style="margin: 8px 0;">
                <div style="font-size: 11px;">
                    <strong>Izin:</strong> ${loc.permit.permit_number}<br>
                    <strong>Oleh:</strong> ${loc.permit.holder_name}<br>
                    <strong>Berlaku s/d:</strong> ${new Date(loc.permit.valid_until).toLocaleDateString()}
                </div>
            `;
        } else {
            permitInfo = `
            <hr style="margin: 8px 0;">
            <div style="font-size: 11px; color:#d97706; font-style:italic;">Tidak ada data izin terkait.</div>
            `;
        }

        const popupContent = `
            <div style="min-width: 150px;">
                <h3 style="margin: 0 0 5px 0; font-size: 14px; font-weight: bold;">${loc.name}</h3>
                <p style="margin: 0 0 5px 0; font-size: 12px;"><strong>Status:</strong> ${statusText}</p>
                <p style="margin: 0 0 5px 0; font-size: 12px;"><strong>Kecamatan:</strong> ${loc.district ? loc.district.name : '-'}</p>
                ${permitInfo}
            </div>
        `;

        L.marker([loc.latitude, loc.longitude], {icon: icon})
         .addTo(map)
         .bindPopup(popupContent);
    });

    // Auto fit bounds to markers if they exist
    if (locations.length > 0) {
        const group = new L.featureGroup(locations.map(loc => L.marker([loc.latitude, loc.longitude])));
        map.fitBounds(group.getBounds().pad(0.1));
    }

    // Capture Map Click to fill report coordinates
    map.on('click', function(e) {
        document.getElementById('lat_input').value = e.latlng.lat.toFixed(6);
        document.getElementById('lng_input').value = e.latlng.lng.toFixed(6);
    });
</script>

</body>
</html>
