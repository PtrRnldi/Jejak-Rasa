<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $place->name }} - Michelin Lokal</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @if($place->latitude && $place->longitude)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endif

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
                transform: translateY(12px);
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
        <div class="max-w-5xl mx-auto flex justify-between items-center gap-4">
            <a href="{{ route('places.index') }}" class="font-display font-bold text-xl text-amber-900">
                ☕ Michelin Lokal
            </a>

            <div class="flex items-center gap-3">
                @auth
                    <span class="bg-amber-100 text-amber-900 px-3 py-1 rounded-full text-sm font-semibold">
                        🏆 {{ auth()->user()->points ?? 0 }} Poin
                    </span>
                @endauth
                <a href="{{ route('places.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900 transition">
                    ← Kembali ke Daftar
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-8 space-y-8">
        @if(session('success'))
            <div class="animate-fade-up bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @php
            $avgRating = round($place->reviews->avg('rating'), 1);
            $lastVisit = optional($place->reviews->sortByDesc('visited_at')->first())->visited_at;

            $hasCoords = filled($place->latitude) && filled($place->longitude);
            $gmapsSearchUrl = $hasCoords
                ? "https://www.google.com/maps/search/?api=1&query={$place->latitude},{$place->longitude}"
                : "https://www.google.com/maps/search/?api=1&query=" . urlencode(trim($place->name . ' ' . ($place->address ?? '')));

            $gmapsRouteUrl = $hasCoords
                ? "https://www.google.com/maps/dir/?api=1&destination={$place->latitude},{$place->longitude}"
                : "https://www.google.com/maps/dir/?api=1&destination=" . urlencode(trim($place->name . ' ' . ($place->address ?? '')));
        @endphp

        <!-- Detail Tempat -->
        <article class="animate-fade-up bg-[#FFFDF9] rounded-2xl shadow-sm border border-stone-200/90 overflow-hidden">
            <div class="overflow-hidden bg-stone-200">
                <img
                    src="{{ asset('storage/' . $place->cover_image) }}"
                    alt="{{ $place->name }}"
                    class="w-full h-64 md:h-80 object-cover transition duration-500 hover:scale-[1.02]"
                >
            </div>

            <div class="p-6 md:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold bg-amber-100 text-amber-900 px-3 py-1 rounded-full">
                            #{{ $place->vibe_tag }}
                        </span>
                        <span class="text-xs font-medium bg-stone-100 text-stone-700 px-3 py-1 rounded-full">
                            {{ $place->category }}
                        </span>
                    </div>

                    <div class="text-sm font-semibold text-amber-800">
                        ⭐ {{ $avgRating > 0 ? $avgRating . ' / 5' : 'Belum ada rating' }}
                        <span class="text-stone-400 font-normal">({{ $place->reviews->count() }} ulasan)</span>
                    </div>
                </div>

                <h1 class="font-display text-2xl md:text-3xl font-extrabold text-stone-900">{{ $place->name }}</h1>
                <p class="text-sm text-stone-600 mt-2">📍 {{ $place->address }}</p>

                {{-- Aksi Edit & Hapus hanya untuk pemilik tempat --}}
                @if(auth()->check() && auth()->id() === $place->user_id)
                    <div class="flex flex-wrap items-center gap-2 mt-4">
                        <a href="{{ route('places.edit', $place) }}"
                           class="px-3.5 py-2 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold transition">
                            ✏️ Edit Tempat
                        </a>

                        <form action="{{ route('places.destroy', $place) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus tempat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3.5 py-2 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-semibold transition">
                                🗑️ Hapus Tempat
                            </button>
                        </form>
                    </div>
                @endif

                <div class="mt-4 pt-4 border-t border-stone-100 flex flex-wrap items-center justify-between gap-4 text-xs text-stone-500">
                    <div class="flex flex-wrap gap-6">
                        <div>
                            Ditambahkan oleh: <strong class="text-stone-700">{{ $place->user->name ?? 'Pengguna' }}</strong>
                        </div>
                        <div>
                            Terakhir dikunjungi:
                            <strong class="text-stone-700">
                                {{ $lastVisit ? \Carbon\Carbon::parse($lastVisit)->format('d M Y') : 'Belum tercatat' }}
                            </strong>
                        </div>
                    </div>

                    <!-- Tombol Redirect ke Google Maps -->
                    <div class="flex items-center gap-2">
                        <a href="{{ $gmapsSearchUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-900 hover:bg-amber-800 text-amber-50 text-xs font-semibold shadow-sm transition">
                            <span>Buka di Google Maps</span>
                            <span>↗</span>
                        </a>
                        <a href="{{ $gmapsRouteUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 border border-stone-300 text-xs font-semibold transition">
                            <span>Petunjuk Arah</span>
                        </a>
                    </div>
                </div>

                @if($hasCoords)
                    <div class="mt-6">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <h2 class="text-sm font-bold text-stone-700">Lokasi di Peta (Klik pin untuk buka Google Maps)</h2>
                            <span class="text-[11px] text-stone-400">{{ $place->latitude }}, {{ $place->longitude }}</span>
                        </div>
                        <div id="detail-map" class="w-full h-64 rounded-xl border border-stone-300 z-0"></div>
                    </div>
                @endif
            </div>
        </article>

        <!-- Bagian Ulasan & Form -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Tulis Ulasan -->
            <div class="lg:col-span-1">
                <div class="bg-[#FFFDF9] rounded-2xl shadow-sm border border-stone-200/90 p-6">
                    <h2 class="font-display text-lg font-bold text-stone-900 mb-1">Tulis Ulasan</h2>
                    <p class="text-xs text-stone-500 mb-4">
                        Dapat <strong>+10 Poin</strong> untuk ulasan teks atau <strong>+15 Poin</strong> jika menyertakan foto.
                    </p>

                    @auth
                        @if($errors->any())
                            <div class="bg-red-50 border border-red-300 text-red-800 px-3 py-2 rounded-lg mb-4 text-xs">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('reviews.store', $place) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf

                            <div>
                                <label for="rating" class="block text-sm font-semibold text-stone-700 mb-1">Rating (1 - 5)</label>
                                <select
                                    id="rating"
                                    name="rating"
                                    class="w-full rounded-xl border-stone-300 border px-3 py-2 text-sm bg-white"
                                    required
                                >
                                    <option value="">-- Pilih Rating --</option>
                                    <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 - Sangat Memuaskan)</option>
                                    <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ (4 - Bagus)</option>
                                    <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>⭐⭐⭐ (3 - Cukup)</option>
                                    <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>⭐⭐ (2 - Kurang)</option>
                                    <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>⭐ (1 - Mengecewakan)</option>
                                </select>
                            </div>

                            <div>
                                <label for="visited_at" class="block text-sm font-semibold text-stone-700 mb-1">Tanggal Dikunjungi</label>
                                <input
                                    type="date"
                                    id="visited_at"
                                    name="visited_at"
                                    value="{{ old('visited_at', date('Y-m-d')) }}"
                                    class="w-full rounded-xl border-stone-300 border px-3 py-2 text-sm bg-white"
                                    required
                                >
                            </div>

                            <div>
                                <label for="comment" class="block text-sm font-semibold text-stone-700 mb-1">Komentar Ulasan</label>
                                <textarea
                                    id="comment"
                                    name="comment"
                                    rows="4"
                                    placeholder="Ceritakan rasa menu, suasana tempat, atau kenyamanan buat nongkrong/nugas (min. 15 karakter)..."
                                    class="w-full rounded-xl border-stone-300 border px-3 py-2 text-sm bg-white"
                                    required
                                >{{ old('comment') }}</textarea>
                            </div>

                            <div>
                                <label for="photo" class="block text-sm font-semibold text-stone-700 mb-1">Foto Ulasan (Opsional, +5 Poin)</label>
                                <input
                                    type="file"
                                    id="photo"
                                    name="photo"
                                    accept="image/jpeg,image/png"
                                    class="w-full rounded-xl border-stone-300 border px-3 py-1.5 text-xs bg-stone-50"
                                >
                                <img id="reviewPhotoPreview" alt="Preview foto ulasan" class="hidden mt-3 w-full h-36 object-cover rounded-xl border border-stone-200">
                            </div>

                            <button type="submit" class="w-full bg-amber-900 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-amber-800 transition">
                                Kirim Ulasan
                            </button>
                        </form>
                    @else
                        <div class="bg-stone-50 border border-stone-200 rounded-xl p-4 text-center text-sm">
                            <p class="text-stone-600 mb-3">Silakan login terlebih dahulu untuk menulis ulasan dan mengumpulkan poin.</p>
                            <a href="{{ route('login') }}" class="inline-block bg-amber-900 text-white px-4 py-2 rounded-xl text-xs font-semibold hover:bg-amber-800">
                                Login Sekarang
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Daftar Ulasan -->
            <div class="lg:col-span-2 space-y-4">
                <h2 class="font-display text-lg font-bold text-stone-900">
                    Ulasan Pengunjung ({{ $place->reviews->count() }})
                </h2>

                @forelse($place->reviews as $review)
                    <div class="bg-[#FFFDF9] rounded-2xl shadow-sm border border-stone-200/90 p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                            <div>
                                <span class="font-bold text-sm text-stone-900">{{ $review->user->name ?? 'Pengunjung' }}</span>
                                <span class="text-xs text-stone-400 ml-2">
                                    - Dikunjungi {{ \Carbon\Carbon::parse($review->visited_at)->format('d M Y') }}
                                </span>
                            </div>
                            <span class="text-sm font-semibold text-amber-800">
                                ⭐ {{ $review->rating }}/5
                            </span>
                        </div>

                        <p class="text-sm text-stone-700 leading-relaxed">{{ $review->comment }}</p>

                        @if($review->photo)
                            <img
                                src="{{ asset('storage/' . $review->photo) }}"
                                alt="Foto ulasan {{ $place->name }}"
                                class="mt-3 w-full max-w-xs h-44 object-cover rounded-xl border border-stone-200"
                            >
                        @endif

                        {{-- Hapus ulasan hanya untuk pemilik ulasan ini --}}
                        @if(auth()->check() && auth()->id() === $review->user_id)
                            <div class="mt-3 pt-2 border-t border-stone-100 flex justify-end">
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST"
                                      onsubmit="return confirm('Hapus ulasan milikmu?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs font-semibold text-rose-700 hover:text-rose-900 underline underline-offset-2">
                                        Hapus Ulasan
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-[#FFFDF9] rounded-2xl border border-dashed border-stone-300 p-8 text-center text-sm text-stone-500">
                        Belum ada ulasan untuk tempat ini. Jadilah yang pertama mengulas!
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    @if($hasCoords)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const lat = {{ $place->latitude }};
                const lng = {{ $place->longitude }};
                const placeName = @json($place->name);
                const gmapsUrl = @json($gmapsSearchUrl);

                const detailMap = L.map('detail-map').setView([lat, lng], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(detailMap);

                const marker = L.marker([lat, lng]).addTo(detailMap);

                const popupContent = document.createElement('div');
                popupContent.style.fontFamily = "'Inter', sans-serif";
                popupContent.style.minWidth = '155px';

                const titleEl = document.createElement('div');
                titleEl.style.fontWeight = '700';
                titleEl.style.marginBottom = '6px';
                titleEl.style.color = '#292524';
                titleEl.textContent = placeName;

                const linkEl = document.createElement('a');
                linkEl.href = gmapsUrl;
                linkEl.target = '_blank';
                linkEl.rel = 'noopener noreferrer';
                linkEl.textContent = 'Buka di Google Maps ↗';
                linkEl.style.display = 'inline-block';
                linkEl.style.padding = '5px 10px';
                linkEl.style.borderRadius = '8px';
                linkEl.style.backgroundColor = '#78350f';
                linkEl.style.color = '#fffbeb';
                linkEl.style.textDecoration = 'none';
                linkEl.style.fontSize = '12px';
                linkEl.style.fontWeight = '600';

                popupContent.appendChild(titleEl);
                popupContent.appendChild(linkEl);

                marker.bindPopup(popupContent).openPopup();
            });
        </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const photoInput = document.getElementById('photo');
            const previewImg = document.getElementById('reviewPhotoPreview');

            if (photoInput && previewImg) {
                photoInput.addEventListener('change', () => {
                    const file = photoInput.files && photoInput.files[0];
                    if (!file) {
                        previewImg.classList.add('hidden');
                        previewImg.removeAttribute('src');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        previewImg.src = e.target.result;
                        previewImg.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                });
            }
        });
    </script>
</body>
</html>