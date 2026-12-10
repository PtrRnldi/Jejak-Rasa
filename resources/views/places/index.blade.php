<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jejak Rasa — Kurasi Tempat Makan & Kopi Cozy</title>

   <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
/* Uap kopi naik perlahan */
@keyframes steamRise {
    0% {
        opacity: 0;
        transform: translateY(6px) scale(0.95);
    }
    50% {
        opacity: 0.75;
    }
    100% {
        opacity: 0;
        transform: translateY(-14px) scale(1.08);
    }
}

/* Pin lokasi & kartu melayang halus */
@keyframes floatSlow {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-7px);
    }
}

/* Radar titik peta berdenyut */
@keyframes pulseRing {
    0% {
        transform: scale(0.85);
        opacity: 0.7;
    }
    100% {
        transform: scale(1.9);
        opacity: 0;
    }
}

.animate-steam-1 { animation: steamRise 2.8s ease-in-out infinite; }
.animate-steam-2 { animation: steamRise 2.8s ease-in-out 0.9s infinite; }
.animate-steam-3 { animation: steamRise 2.8s ease-in-out 1.8s infinite; }
.animate-float-slow { animation: floatSlow 3.6s ease-in-out infinite; }
.animate-float-delayed { animation: floatSlow 4.2s ease-in-out 1.2s infinite; }
.animate-pulse-ring { animation: pulseRing 2.2s cubic-bezier(0.22, 1, 0.36, 1) infinite; }

        :root {
            --bg-warm: #F7F5F0;
            --surface-warm: #FFFDF9;
            --ink-espresso: #292524;
            --accent-amber: #9A3412;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-warm);
            color: var(--ink-espresso);
            overflow-x: hidden;
        }

        h1, h2, h3, .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-up {
            animation: fadeSlideUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .flash-alert {
            transition: opacity 0.45s ease, transform 0.45s ease;
        }

        .flash-alert.is-hiding {
            opacity: 0;
            transform: translateY(-10px);
            pointer-events: none;
        }

        .place-card img.cover-photo {
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .place-card:hover img.cover-photo {
            transform: scale(1.05);
        }

        .filter-chip.is-active {
            background-color: #292524;
            color: #FFFDF9;
            border-color: #292524;
            box-shadow: 0 6px 16px -6px rgba(41, 37, 36, 0.35);
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-fade-up,
            .flash-alert,
            .place-card img.cover-photo,
            .place-card,
            .filter-chip {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col selection:bg-amber-200 selection:text-stone-900">

    <!-- Navbar -->
    <header class="sticky top-0 z-30 bg-[#FFFDF9]/90 backdrop-blur-md border-b border-stone-200/80 transition-colors">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('places.index') }}" class="flex items-center gap-2.5 group shrink-0">
                <span class="w-9 h-9 rounded-xl bg-amber-900 text-amber-50 flex items-center justify-center text-lg shadow-sm group-hover:scale-105 group-hover:bg-amber-800 transition-all duration-200">
                    ☕
                </span>
                <div>
                    <span class="font-display font-extrabold text-lg tracking-tight text-stone-900 block leading-none">
                        J E J A K <br>R A S A
                    </span>
                    <span class="text-[11px] font-medium text-stone-500 hidden sm:block mt-0.5">
                        Jelajahi Tempat Makan & Kopi Pilihanmu
                    </span>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3">
                @auth
                    <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-full bg-amber-50 border border-amber-200/80 text-xs font-semibold text-amber-900">
                        <span>🏆 {{ auth()->user()->points ?? 0 }} Poin</span>
                        @if(!empty(auth()->user()->badge))
                            <span class="px-2 py-0.5 rounded-full bg-amber-900 text-amber-50 text-[10px]">
                                {{ auth()->user()->badge }}
                            </span>
                        @endif
                    </div>

                    <a href="{{ route('places.create') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-900 hover:bg-amber-800 text-amber-50 text-xs sm:text-sm font-semibold shadow-sm hover:shadow transition-all duration-200 active:scale-[0.98]">
                        <span>+ Tambah Tempat</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-3 py-2 rounded-xl text-xs sm:text-sm font-medium text-stone-600 hover:text-stone-900 hover:bg-stone-200/60 transition-colors">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-stone-700 hover:text-stone-900 hover:bg-stone-200/60 transition-colors">
                        Login
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-stone-50 text-xs sm:text-sm font-semibold shadow-sm transition-all duration-200 active:scale-[0.98]">
                            Daftar
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

        <!-- Flash Notification -->
        @if (session('success'))
            <div class="flash-alert animate-fade-up mb-6 flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-emerald-950 text-emerald-50 border border-emerald-800/60 shadow-md">
                <div class="flex items-center gap-2.5 text-sm font-medium">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-xs font-bold shrink-0">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="dismissAlert(this.parentElement)" class="text-emerald-300/80 hover:text-white text-xs font-semibold px-2 py-1 rounded-lg hover:bg-white/10 transition">
                    Tutup
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="flash-alert animate-fade-up mb-6 flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-rose-950 text-rose-50 border border-rose-800/60 shadow-md">
                <div class="flex items-center gap-2.5 text-sm font-medium">
                    <span class="w-6 h-6 rounded-full bg-rose-500/20 text-rose-300 flex items-center justify-center text-xs font-bold shrink-0">!</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="dismissAlert(this.parentElement)" class="text-rose-300/80 hover:text-white text-xs font-semibold px-2 py-1 rounded-lg hover:bg-white/10 transition">
                    Tutup
                </button>
            </div>
        @endif

       <!-- Hero Section dengan Animasi -->
<section class="relative overflow-hidden bg-[#FFFDF9] rounded-3xl border border-stone-200/90 shadow-sm p-6 sm:p-10">
    <!-- Dekorasi cahaya latar lembut -->
    <div class="pointer-events-none absolute -right-12 -top-12 w-56 h-56 rounded-full bg-amber-100/60 blur-2xl"></div>
    <div class="pointer-events-none absolute right-24 -bottom-16 w-48 h-48 rounded-full bg-orange-100/50 blur-2xl"></div>

    <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 items-center gap-8">
        <!-- Kolom Kiri: Teks Utama -->
        <div class="md:col-span-7 space-y-3">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-amber-100/90 text-amber-900 text-xs font-semibold">
                ✦ Panduan Kuliner & Kopi Lokal
            </span>

            <h1 class="font-display text-2xl sm:text-4xl font-extrabold text-stone-900 tracking-tight leading-tight">
                Tandai & Temukan Spot Favoritmu
            </h1>

            <p class="text-sm sm:text-base text-stone-600 leading-relaxed max-w-xl">
                Temukan spot favorit berdasarkan rating komunitas, vibe, dan catatan kunjungan terbaru.
            </p>
        </div>

        <!-- Kolom Kanan: Ilustrasi Animasi Bergerak -->
        <div class="md:col-span-5 flex items-center justify-center">
            <div class="relative w-64 h-44 sm:w-72 sm:h-48 flex items-center justify-center">

                <!-- Kartu Mini Melayang 1 (Kiri Atas) -->
                <div class="animate-float-delayed absolute left-0 top-2 z-20 flex items-center gap-2 bg-white/95 backdrop-blur-sm border border-stone-200/90 shadow-sm rounded-2xl px-3 py-2">
                    <span class="text-sm">⭐</span>
                    <div class="leading-tight">
                        <p class="text-[11px] font-bold text-stone-800">4.9 / 5.0</p>
                        <p class="text-[10px] text-stone-500">#HiddenGem</p>
                    </div>
                </div>

                <!-- Kartu Mini Melayang 2 (Kanan Bawah) -->
                <div class="animate-float-slow absolute right-0 bottom-2 z-20 flex items-center gap-2 bg-amber-900 text-amber-50 shadow-md rounded-2xl px-3 py-2">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-pulse-ring absolute inline-flex h-full w-full rounded-full bg-amber-300"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-300"></span>
                    </span>
                    <div class="leading-tight">
                        <p class="text-[11px] font-bold">Pin Terdekat</p>
                        <p class="text-[10px] text-amber-200">GPS Aktif</p>
                    </div>
                </div>

                <!-- Ilustrasi Utama: Peta Mini + Cangkir Kopi Hangat -->
                <div class="animate-float-slow relative w-36 h-36 rounded-3xl bg-gradient-to-br from-amber-50 to-orange-100/80 border border-amber-200/70 shadow-inner flex items-center justify-center">
                    <svg viewBox="0 0 140 140" class="w-28 h-28 overflow-visible" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Garis jalur peta halus -->
                        <path d="M18 98 C 42 78, 64 112, 92 88 C 106 76, 116 82, 124 72"
                              stroke="#D6D3D1" stroke-width="3" stroke-linecap="round" stroke-dasharray="5 5"/>

                        <!-- Uap Kopi Bergerak -->
                        <path class="animate-steam-1" d="M54 44 C 50 36, 58 30, 54 22"
                              stroke="#92400E" stroke-width="2.5" stroke-linecap="round"/>
                        <path class="animate-steam-2" d="M68 42 C 64 33, 72 27, 68 18"
                              stroke="#B45309" stroke-width="2.5" stroke-linecap="round"/>
                        <path class="animate-steam-3" d="M82 44 C 78 36, 86 30, 82 22"
                              stroke="#92400E" stroke-width="2.5" stroke-linecap="round"/>

                        <!-- Tatakan Cangkir -->
                        <ellipse cx="68" cy="100" rx="34" ry="7" fill="#E7E5E4"/>

                        <!-- Gagang Cangkir -->
                        <path d="M92 62 H 100 C 107 62, 111 67, 111 73 C 111 79, 107 84, 100 84 H 91"
                              stroke="#78350F" stroke-width="6" stroke-linecap="round"/>

                        <!-- Badan Cangkir -->
                        <path d="M42 54 H 94 V 76 C 94 90, 82 99, 68 99 C 54 99, 42 90, 42 76 V 54 Z"
                              fill="#78350F"/>

                        <!-- Permukaan Kopi -->
                        <ellipse cx="68" cy="54" rx="26" ry="6" fill="#D97706"/>
                        <ellipse cx="68" cy="54" rx="19" ry="3.8" fill="#FDE68A" opacity="0.7"/>

                        <!-- Pin Lokasi di Sudut Kanan Atas Cangkir -->
                        <g transform="translate(88, 22)">
                            <path d="M14 0 C 6.3 0, 0 6.1, 0 13.7 C 0 23.2, 14 35, 14 35 C 14 35, 28 23.2, 28 13.7 C 28 6.1, 21.7 0, 14 0 Z"
                                  fill="#DC2626"/>
                            <circle cx="14" cy="13.5" r="5.5" fill="#FFFDF9"/>
                        </g>
                    </svg>
                </div>

            </div>
        </div>
    </div>
</section>

        @php
            $placesCollection = $places ?? collect();
            $categories = $placesCollection
                ->map(fn ($p) => trim((string) ($p->category ?? '')))
                ->filter()
                ->unique()
                ->values();
        @endphp

        @if ($placesCollection->isEmpty())
            <div class="animate-fade-up rounded-3xl bg-[#FFFDF9] border border-dashed border-stone-300 p-10 sm:p-14 text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-100 text-amber-900 flex items-center justify-center text-2xl mb-4">
                    ☕
                </div>
                <h2 class="font-display text-lg sm:text-xl font-bold text-stone-900">
                    Belum ada tempat yang terdaftar.
                </h2>
                <p class="mt-1.5 text-sm text-stone-600 max-w-md mx-auto">
                    Login lalu tambahkan tempat pertama untuk mendapatkan +20 Poin!
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('places.create') }}"
                           class="px-5 py-2.5 rounded-xl bg-amber-900 hover:bg-amber-800 text-amber-50 text-sm font-semibold shadow-sm transition">
                            + Tambah Tempat Pertama
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-5 py-2.5 rounded-xl bg-amber-900 hover:bg-amber-800 text-amber-50 text-sm font-semibold shadow-sm transition">
                            Login Sekarang
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-5 py-2.5 rounded-xl bg-white hover:bg-stone-100 text-stone-800 border border-stone-300 text-sm font-semibold transition">
                                Daftar Akun
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        @else
            <!-- Search & Filter Bar -->
            <div class="animate-fade-up mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="relative w-full md:max-w-sm">
                    <input
                        id="searchInput"
                        type="text"
                        placeholder="Cari nama tempat, kategori, atau lokasi..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-[#FFFDF9] border border-stone-200 text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-700/30 focus:border-amber-700 transition"
                    >
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-sm">🔍</span>
                </div>

                <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
                    <button type="button"
                            data-filter="all"
                            class="filter-chip is-active shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold border border-stone-300 bg-[#FFFDF9] text-stone-700 hover:border-stone-400 transition-all">
                        Semua ({{ $placesCollection->count() }})
                    </button>

                    @foreach ($categories as $category)
                        <button type="button"
                                data-filter="{{ \Illuminate\Support\Str::lower($category) }}"
                                class="filter-chip shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold border border-stone-300 bg-[#FFFDF9] text-stone-700 hover:border-stone-400 transition-all">
                            {{ $category }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Grid Kartu Tempat -->
            <div id="placesGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($placesCollection as $place)
                    @php
                        $rawPhoto = $place->cover_image ?? $place->image ?? $place->photo ?? null;
                        $photoUrl = $rawPhoto
                            ? (\Illuminate\Support\Str::startsWith($rawPhoto, ['http://', 'https://'])
                                ? $rawPhoto
                                : asset('storage/' . ltrim($rawPhoto, '/')))
                            : null;

                        $reviewsCount = $place->reviews_count ?? ($place->relationLoaded('reviews') ? $place->reviews->count() : 0);
                        $avgRating = $place->reviews_avg_rating
                            ?? $place->avg_rating
                            ?? ($place->relationLoaded('reviews') && $place->reviews->count() > 0
                                ? round($place->reviews->avg('rating'), 1)
                                : null);

                        $lastVisited = $place->visited_at
                            ?? ($place->relationLoaded('reviews') ? $place->reviews->max('visited_at') : null);

                        $categoryText = $place->category ?? 'Kuliner & Kopi';
                        $addressText = $place->address ?? $place->location ?? '';

                        $hasCoords = filled($place->latitude) && filled($place->longitude);
                        $hasLocationInfo = $hasCoords || filled($addressText) || filled($place->name);
                        $gmapsUrl = $hasCoords
                            ? "https://www.google.com/maps/search/?api=1&query={$place->latitude},{$place->longitude}"
                            : "https://www.google.com/maps/search/?api=1&query=" . urlencode(trim($place->name . ' ' . $addressText));
                    @endphp

                    <article
                        style="animation-delay: {{ min($loop->index * 75, 450) }}ms"
                        data-title="{{ \Illuminate\Support\Str::lower($place->name . ' ' . $categoryText . ' ' . $addressText) }}"
                        data-category="{{ \Illuminate\Support\Str::lower($categoryText) }}"
                        class="place-card animate-fade-up group bg-[#FFFDF9] rounded-2xl border border-stone-200/90 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between"
                    >
                        <div>
                            <a href="{{ route('places.show', $place) }}" class="block relative aspect-[16/10] bg-stone-200 overflow-hidden">
                                @if ($photoUrl)
                                    <img src="{{ $photoUrl }}"
                                         alt="{{ $place->name }}"
                                         loading="lazy"
                                         class="cover-photo w-full h-full object-cover">
                                @else
                                    <div class="cover-photo w-full h-full bg-gradient-to-br from-amber-900/90 via-stone-800 to-stone-900 flex flex-col items-center justify-center text-amber-100 p-4 text-center">
                                        <span class="text-3xl mb-1.5">☕</span>
                                        <span class="text-xs font-medium text-amber-200/80">{{ $categoryText }}</span>
                                    </div>
                                @endif

                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#FFFDF9]/95 backdrop-blur text-stone-800 text-[11px] font-semibold shadow-sm">
                                    {{ $categoryText }}
                                </span>

                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-stone-900/85 backdrop-blur text-amber-300 text-xs font-bold shadow-sm">
                                    ★ {{ $avgRating ? number_format((float) $avgRating, 1) : 'Baru' }}
                                </span>
                            </a>

                            <div class="p-5">
                                <a href="{{ route('places.show', $place) }}" class="block">
                                    <h2 class="font-display text-lg font-bold text-stone-900 group-hover:text-amber-900 transition-colors line-clamp-1">
                                        {{ $place->name }}
                                    </h2>
                                </a>

                                @if ($addressText)
                                    <div class="mt-1.5 flex items-start justify-between gap-2">
                                        <p class="text-xs text-stone-500 line-clamp-1">
                                            📍 {{ $addressText }}
                                        </p>
                                        @if ($hasLocationInfo)
                                            <a href="{{ $gmapsUrl }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               title="Buka lokasi di Google Maps"
                                               class="shrink-0 inline-flex items-center gap-0.5 text-[11px] font-semibold text-amber-900 hover:text-amber-700 underline underline-offset-2 transition">
                                                <span>Maps</span>
                                                <span>↗</span>
                                            </a>
                                        @endif
                                    </div>
                                @elseif ($hasLocationInfo)
                                    <div class="mt-1.5">
                                        <a href="{{ $gmapsUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-900 hover:text-amber-700 underline underline-offset-2 transition">
                                            <span>Buka di Google Maps</span>
                                            <span>↗</span>
                                        </a>
                                    </div>
                                @endif

                                @if (!empty($place->description))
                                    <p class="mt-2.5 text-sm text-stone-600 line-clamp-2 leading-relaxed">
                                        {{ $place->description }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="px-5 py-3.5 bg-stone-100/70 border-t border-stone-200/70 flex items-center justify-between text-xs text-stone-600">
                            <span>
                                💬 <strong class="font-semibold text-stone-800">{{ $reviewsCount }}</strong> ulasan
                            </span>

                            <span>
                                @if ($lastVisited)
                                    Kunjungan: <strong class="font-semibold text-stone-800">{{ \Carbon\Carbon::parse($lastVisited)->translatedFormat('d M Y') }}</strong>
                                @else
                                    Belum ada kunjungan
                                @endif
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="emptyFilterState" class="hidden mt-8 rounded-2xl bg-[#FFFDF9] border border-stone-200 p-8 text-center">
                <p class="font-display font-bold text-stone-800">Tidak ada tempat yang cocok dengan pencarian/filter.</p>
                <p class="text-xs text-stone-500 mt-1">Coba kata kunci lain atau pilih kategori "Semua".</p>
            </div>
        @endif

    </main>

    <!-- Footer -->
    <footer class="border-t border-stone-200/80 bg-[#FFFDF9]/70 py-6 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-stone-500">
            <span>Jejak Rasa · Kurasi Tempat Makan & Kopi Cozy</span>
            
        </div>
    </footer>

    <script>
        function dismissAlert(el) {
            if (!el) return;
            el.classList.add('is-hiding');
            setTimeout(() => el.remove(), 450);
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.flash-alert').forEach((alert) => {
                setTimeout(() => dismissAlert(alert), 4500);
            });

            const searchInput = document.getElementById('searchInput');
            const filterChips = document.querySelectorAll('.filter-chip');
            const cards = document.querySelectorAll('.place-card');
            const emptyState = document.getElementById('emptyFilterState');

            if (!cards.length) return;

            let activeCategory = 'all';

            function applyFilters() {
                const keyword = (searchInput?.value || '').trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach((card) => {
                    const title = card.dataset.title || '';
                    const category = card.dataset.category || '';
                    const matchesCategory = activeCategory === 'all' || category === activeCategory;
                    const matchesKeyword = !keyword || title.includes(keyword);

                    if (matchesCategory && matchesKeyword) {
                        card.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            }

            filterChips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    filterChips.forEach((c) => c.classList.remove('is-active'));
                    chip.classList.add('is-active');
                    activeCategory = chip.dataset.filter || 'all';
                    applyFilters();
                });
            });

            searchInput?.addEventListener('input', applyFilters);
        });
    </script>
</body>
</html>