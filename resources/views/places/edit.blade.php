<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tempat - Michelin Lokal</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F7F5F0;
            color: #292524;
        }
        h1, h2, h3, .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-up {
            animation: fadeSlideUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
</head>
<body class="bg-[#F7F5F0] text-stone-800 min-h-screen">

    <!-- Navbar -->
    <nav class="sticky top-0 z-30 bg-[#FFFDF9]/90 backdrop-blur-md border-b border-stone-200/80 px-6 py-4">
        <div class="max-w-4xl mx-auto flex justify-between items-center gap-4">
            <a href="{{ route('places.index') }}" class="font-display font-bold text-xl text-amber-900">
                ☕ Michelin Lokal
            </a>

            <div class="flex items-center gap-3">
                @auth
                    <span class="bg-amber-100 text-amber-900 px-3 py-1 rounded-full text-xs sm:text-sm font-semibold">
                        🏆 {{ auth()->user()->points ?? 0 }} Poin
                    </span>
                @endauth
                <a href="{{ route('places.show', $place) }}" class="text-xs sm:text-sm font-medium text-stone-600 hover:text-stone-900 transition">
                    ← Kembali ke Detail
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="animate-fade-up bg-[#FFFDF9] rounded-2xl shadow-sm border border-stone-200/90 p-6 sm:p-8">
            <div class="mb-6">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-semibold mb-2">
                    ✏️ Edit Tempat Milikmu
                </span>
                <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-stone-900">
                    Perbarui Data {{ $place->name }}
                </h1>
                <p class="text-sm text-stone-600 mt-1">
                    Ubah informasi tempat, foto sampul, atau perbarui titik koordinat lokasi.
                </p>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl mb-6 text-sm">
                    <p class="font-semibold mb-1">Periksa kembali input berikut:</p>
                    <ul class="list-disc list-inside space-y-1 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('places.update', $place) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama Tempat -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Nama Tempat <span class="text-red-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $place->name) }}"
                        class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-700/30 focus:border-amber-800"
                        required
                    >
                </div>

                <!-- Kategori & Vibe Tag -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category" class="block text-sm font-semibold text-stone-700 mb-1.5">
                            Kategori <span class="text-red-600">*</span>
                        </label>
                        <input
                            type="text"
                            id="category"
                            name="category"
                            value="{{ old('category', $place->category) }}"
                            class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-700/30 focus:border-amber-800"
                            required
                        >
                    </div>

                    <div>
                        <label for="vibe_tag" class="block text-sm font-semibold text-stone-700 mb-1.5">
                            Vibe Tag <span class="text-red-600">*</span>
                        </label>
                        <input
                            type="text"
                            id="vibe_tag"
                            name="vibe_tag"
                            value="{{ old('vibe_tag', $place->vibe_tag) }}"
                            class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-700/30 focus:border-amber-800"
                            required
                        >
                    </div>
                </div>

                <!-- Alamat -->
                <div>
                    <label for="address" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Alamat / Patokan Lokasi <span class="text-red-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="{{ old('address', $place->address) }}"
                        class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-700/30 focus:border-amber-800"
                        required
                    >
                </div>

                <!-- Fitur Koordinat Lokasi Aktif + Peta Interaktif -->
                <div class="rounded-2xl bg-stone-50/90 border border-stone-200 p-4 sm:p-5 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-display text-sm sm:text-base font-bold text-stone-900">
                                Titik Koordinat Lokasi
                            </h2>
                            <p class="text-xs text-stone-500">
                                Ambil otomatis dari GPS/lokasi HP yang aktif, atau klik peta / geser pin untuk koreksi titik.
                            </p>
                        </div>

                        <button
                            type="button"
                            id="btnUseCurrentLocation"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-900 hover:bg-amber-800 text-amber-50 text-xs sm:text-sm font-semibold shadow-sm transition active:scale-[0.98]"
                        >
                            <span>📍 Gunakan Lokasi Saat Ini</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="latitude" class="block text-xs font-semibold text-stone-700 mb-1">
                                Latitude
                            </label>
                            <input
                                type="text"
                                id="latitude"
                                name="latitude"
                                value="{{ old('latitude', $place->latitude) }}"
                                class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-700/30 focus:border-amber-800"
                            >
                        </div>

                        <div>
                            <label for="longitude" class="block text-xs font-semibold text-stone-700 mb-1">
                                Longitude
                            </label>
                            <input
                                type="text"
                                id="longitude"
                                name="longitude"
                                value="{{ old('longitude', $place->longitude) }}"
                                class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-700/30 focus:border-amber-800"
                            >
                        </div>
                    </div>

                    <p id="locationStatus" class="text-xs font-medium text-stone-600">
                        Geser marker, klik peta, atau tekan "Gunakan Lokasi Saat Ini" untuk memperbarui koordinat.
                    </p>

                    <div id="picker-map" class="w-full h-64 rounded-xl border border-stone-300 overflow-hidden z-10"></div>
                </div>

                <!-- Foto Cover (Opsional saat edit) -->
                <div>
                    <label for="cover_image" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Ganti Foto Tempat (Opsional)
                    </label>
                    <input
                        type="file"
                        id="cover_image"
                        name="cover_image"
                        accept="image/jpeg,image/png,image/webp"
                        class="w-full rounded-xl border border-stone-300 px-3 py-2 text-xs sm:text-sm bg-white"
                    >
                    <p class="text-xs text-stone-500 mt-1">Kosongkan jika tidak ingin mengganti foto saat ini.</p>

                    @if($place->cover_image)
                        <div class="mt-3">
                            <p class="text-xs font-medium text-stone-600 mb-1">Foto saat ini:</p>
                            <img id="coverPreview" src="{{ asset('storage/' . $place->cover_image) }}" alt="{{ $place->name }}" class="w-full max-h-60 object-cover rounded-xl border border-stone-200">
                        </div>
                    @else
                        <img id="coverPreview" alt="Preview foto tempat" class="hidden mt-3 w-full max-h-60 object-cover rounded-xl border border-stone-200">
                    @endif
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ route('places.show', $place) }}"
                       class="px-4 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-sm font-semibold transition">
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="px-6 py-2.5 rounded-xl bg-amber-900 hover:bg-amber-800 text-amber-50 text-sm font-semibold shadow-sm transition active:scale-[0.98]"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btnLocation = document.getElementById('btnUseCurrentLocation');
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const statusText = document.getElementById('locationStatus');

            const defaultLat = parseFloat(latInput.value) || -6.4450;
            const defaultLng = parseFloat(lngInput.value) || 106.6640;
            const initialZoom = (latInput.value && lngInput.value) ? 16 : 14;

            const pickerMap = L.map('picker-map').setView([defaultLat, defaultLng], initialZoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(pickerMap);

            const marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(pickerMap);

            function syncInputs(lat, lng, zoom = null) {
                const fixedLat = Number(lat).toFixed(7);
                const fixedLng = Number(lng).toFixed(7);
                latInput.value = fixedLat;
                lngInput.value = fixedLng;
                marker.setLatLng([fixedLat, fixedLng]);
                if (zoom) {
                    pickerMap.setView([fixedLat, fixedLng], zoom);
                } else {
                    pickerMap.panTo([fixedLat, fixedLng]);
                }
            }

            marker.on('dragend', () => {
                const pos = marker.getLatLng();
                syncInputs(pos.lat, pos.lng);
                statusText.textContent = `Pin disesuaikan manual ke ${Number(pos.lat).toFixed(7)}, ${Number(pos.lng).toFixed(7)}.`;
            });

            pickerMap.on('click', (e) => {
                syncInputs(e.latlng.lat, e.latlng.lng);
                statusText.textContent = `Titik dipilih dari peta: ${Number(e.latlng.lat).toFixed(7)}, ${Number(e.latlng.lng).toFixed(7)}.`;
            });

            function handleManualCoordChange() {
                const parsedLat = parseFloat(latInput.value);
                const parsedLng = parseFloat(lngInput.value);
                if (!Number.isNaN(parsedLat) && !Number.isNaN(parsedLng)) {
                    marker.setLatLng([parsedLat, parsedLng]);
                    pickerMap.panTo([parsedLat, parsedLng]);
                }
            }
            latInput.addEventListener('change', handleManualCoordChange);
            lngInput.addEventListener('change', handleManualCoordChange);

            if (btnLocation) {
                btnLocation.addEventListener('click', () => {
                    if (!navigator.geolocation) {
                        statusText.textContent = 'Browser ini tidak mendukung fitur geolokasi.';
                        return;
                    }

                    btnLocation.disabled = true;
                    btnLocation.classList.add('opacity-70');
                    statusText.textContent = 'Sedang mengambil koordinat lokasi aktif dari perangkat...';

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;
                            const accuracy = Math.round(position.coords.accuracy);

                            syncInputs(lat, lng, 17);
                            statusText.textContent = `Lokasi aktif terdeteksi (akurasi ±${accuracy} m). Kamu bisa menggeser pin jika perlu.`;

                            btnLocation.disabled = false;
                            btnLocation.classList.remove('opacity-70');
                        },
                        (error) => {
                            btnLocation.disabled = false;
                            btnLocation.classList.remove('opacity-70');

                            if (error.code === error.PERMISSION_DENIED) {
                                statusText.textContent = 'Akses lokasi ditolak. Aktifkan izin lokasi di pengaturan browser/HP lalu coba lagi.';
                            } else if (error.code === error.POSITION_UNAVAILABLE) {
                                statusText.textContent = 'Sinyal lokasi/GPS tidak tersedia saat ini.';
                            } else if (error.code === error.TIMEOUT) {
                                statusText.textContent = 'Permintaan lokasi habis waktu. Coba lagi atau pilih titik langsung di peta.';
                            } else {
                                statusText.textContent = 'Gagal mengambil lokasi aktif.';
                            }
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 12000,
                            maximumAge: 0
                        }
                    );
                });
            }

            const coverInput = document.getElementById('cover_image');
            const coverPreview = document.getElementById('coverPreview');
            if (coverInput && coverPreview) {
                coverInput.addEventListener('change', () => {
                    const file = coverInput.files && coverInput.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        coverPreview.src = e.target.result;
                        coverPreview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                });
            }
        });
    </script>
</body>
</html>