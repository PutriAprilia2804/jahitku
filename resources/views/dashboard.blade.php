@php
    $drawerProfile = session('jahitku_profile', []);
    $drawerName = $drawerProfile['name'] ?? (Auth::user()->name ?? 'Pengguna');
    $drawerEmail = $drawerProfile['email'] ?? (Auth::user()->email ?? '');

    $catalogItems = \Illuminate\Support\Facades\Schema::hasTable('products')
        ? \Illuminate\Support\Facades\DB::table('products')->take(4)->get()
        : collect();

    if ($catalogItems->isEmpty()) {
        $catalogItems = collect([
            (object) [
                'slug' => 'dress-a-line',
                'name' => 'Dress A- Line',
                'price' => 250000,
                'image' => 'images/product/dress-a-line.jpg',
            ],
            (object) [
                'slug' => 'kemeja-linen',
                'name' => 'Kemeja Linen',
                'price' => 250000,
                'image' => 'images/product/kemeja-linen.jpg',
            ],
        ]);
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - JahitKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kremFigma: '#FFF7C2',
                        marunFigma: '#5E1418',
                        marunHover: '#460D10',
                        notifPink: '#F6D5D5',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        brand: ['"Cinzel Decorative"', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-stone-200 text-marunFigma antialiased">
    <div class="min-h-screen max-w-[430px] mx-auto bg-white shadow-xl flex flex-col justify-between relative pb-20">

        {{-- ================= POPUP SAPAAN BERANDA ================= --}}
        <div id="notif-popup" onclick="closeWelcomePopup()"
             class="hidden absolute top-3 left-4 right-4 z-40 bg-notifPink border border-marunFigma/20 rounded-2xl px-4 py-4 text-center shadow-lg cursor-pointer transition">
            <div class="text-2xl leading-none mb-1.5">👋</div>
            <p class="text-xs font-bold text-marunFigma leading-snug">
                Selamat datang di JAHITKU,<br>mau cari apa hari ini??
            </p>
            <p class="text-[10px] text-marunFigma/70 mt-1.5">(Ketuk untuk menutup)</p>
        </div>

        {{-- ================= MENU SAMPING / LOGOUT SEDERHANA ================= --}}
        <div id="side-drawer" class="hidden fixed inset-0 z-50 bg-black/40 flex justify-end" onclick="toggleDrawer()">
            <div class="w-64 bg-kremFigma h-full p-5 flex flex-col justify-between shadow-2xl" onclick="event.stopPropagation()">
                <div>
                    <p class="text-xs text-marunFigma/75">Halo,</p>
                    <p class="text-base font-bold text-marunFigma truncate">{{ $drawerName }}</p>
                    <p class="text-[11px] text-marunFigma/75 truncate">{{ $drawerEmail }}</p>

                    <div class="mt-6 space-y-2 text-xs font-semibold">
                        <a href="{{ route('dashboard') }}" class="block py-2 px-3 rounded-xl bg-white/80 text-marunFigma">Beranda</a>
                        <a href="{{ route('akun', ['tab' => 'edit-profil']) }}" class="block py-2 px-3 rounded-xl hover:bg-white/60 text-marunFigma">Pengaturan Profil</a>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" onsubmit="sessionStorage.removeItem(welcomeKey)">
                    @csrf
                    <button type="submit" class="w-full bg-marunFigma hover:bg-marunHover text-white text-xs font-semibold py-2.5 rounded-full transition">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </div>

        {{-- ================= KONTEN UTAMA BERANDA ================= --}}
        <div class="px-4 pt-4">
            {{-- Header Atas --}}
            <header class="flex items-center justify-between mb-4">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5">
                    <svg class="w-7 h-5 text-marunFigma" viewBox="0 0 120 90" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M52 24C52 17.5 56.5 13 62 13C67.5 13 71.5 17 71.5 22C71.5 26.5 68 29 63 32L60 34"
                              stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                        <path d="M60 34L16 62C12.5 64.2 14 69.5 18.2 69.5H101.8C106 69.5 107.5 64.2 104 62L60 34Z"
                              stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
                    </svg>
                    <span class="font-brand text-sm font-bold tracking-wider text-marunFigma">JAHITKU</span>
                </a>

                <div class="flex items-center gap-3 text-marunFigma">
                    <a href="{{ route('notifikasi') }}" class="flex flex-col items-center gap-0.5 text-marunFigma/65 hover:text-marunFigma">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0h6z"/>
                        </svg>
                    </a>
                    <button type="button" onclick="toggleDrawer()" aria-label="Menu" class="p-1 hover:opacity-75">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </header>

            {{-- Search Bar --}}
            <div class="mb-4">
                <div class="flex items-center gap-2.5 border border-marunFigma/60 rounded-full px-4 py-2 bg-white">
                    <svg class="w-4 h-4 text-marunFigma shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                    <input id="search-input"
                           type="text"
                           oninput="filterProducts()"
                           placeholder="Cari Produk atau Layanan"
                           class="w-full text-xs text-marunFigma placeholder-marunFigma/50 bg-transparent focus:outline-none">
                </div>
            </div>

            {{-- Banner Hero Custom Pakaian --}}
            <section class="rounded-2xl overflow-hidden bg-kremFigma border border-marunFigma/15 grid grid-cols-12 min-h-[145px] mb-5">
                <div class="col-span-7 p-4 flex flex-col justify-center">
                    <h1 class="text-[15px] font-bold text-marunFigma leading-tight">
                        Custom Pakaian<br>Sesuai Gayamu
                    </h1>
                    <p class="text-[10px] text-marunFigma/80 mt-1.5 leading-snug">
                        Dari desain, bahan, hingga ukuran semua bisa kami atur
                    </p>
                    <a href="{{ route('kustom.pakaian') }}"
                       class="mt-3 inline-block w-fit bg-marunFigma hover:bg-marunHover text-white text-[10px] font-semibold px-4 py-1.5 rounded-full transition">
                        Buat Custom
                    </a>
                </div>
                <div class="col-span-5 relative bg-amber-100">
                    <img src="{{ asset('images/hero-custom.jpg') }}"
                         onerror="this.onerror=null; this.src='{{ asset('images/product/dress-a-line.jpg') }}';"
                         alt="Custom Pakaian JahitKu"
                         class="w-full h-full object-cover">
                </div>
            </section>

            {{-- 4 Kategori --}}
            <section class="grid grid-cols-4 gap-2.5 text-center mb-6">
                <a href="{{ route('kustom.pakaian') }}" class="flex flex-col items-center group">
                    <div class="w-[52px] h-[52px] rounded-lg bg-kremFigma border border-marunFigma/75 flex items-center justify-center text-marunFigma group-hover:scale-105 transition">
                        <svg class="w-8 h-8" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 9h3l3 5 3-5h3l1 6-2 4 4 19H15l4-19-2-4 1-6z"/>
                        </svg>
                    </div>
                    <span class="mt-1.5 text-[10px] font-bold text-[#1F1F1F] leading-tight">Kustom<br>Pakaian</span>
                </a>

                <a href="{{ route('permak.pakaian') }}" class="flex flex-col items-center group">
                    <div class="w-[52px] h-[52px] rounded-lg bg-kremFigma border border-marunFigma/75 flex items-center justify-center text-marunFigma group-hover:scale-105 transition">
                        <svg class="w-8 h-8" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 11l19 19 2 6-6-2-19-19a4.2 4.2 0 114-4z"/>
                            <circle cx="15.5" cy="15.5" r="1.3" fill="currentColor" stroke="none"/>
                            <path d="M22 14c-5-2-9 2-8 7 1 4 6 5 7 9 .8 3-2 6-5 6"/>
                        </svg>
                    </div>
                    <span class="mt-1.5 text-[10px] font-bold text-[#1F1F1F] leading-tight">Permak<br>Pakaian</span>
                </a>

                <button type="button" onclick="setFilter('Dress')" class="flex flex-col items-center group">
                    <div class="w-[52px] h-[52px] rounded-lg bg-kremFigma border border-marunFigma/75 flex items-center justify-center text-marunFigma group-hover:scale-105 transition">
                        <svg class="w-8 h-8" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 10c1 2 4 2 6 2s5 0 6-2c1.5 2.5 1 6-1 8l-1 4h-8l-1-4c-2-2-2.5-5.5-1-8z"/>
                            <line x1="19" y1="22" x2="29" y2="22" stroke-width="3.2"/>
                            <path d="M19 22c-4 3-7 8-6 13 1 3 5 3 7 1 2 2 2 2 4 0 2 2 2 2 4 0 2 2 6 2 7-1 1-5-2-10-6-13"/>
                        </svg>
                    </div>
                    <span class="mt-1.5 text-[10px] font-bold text-[#1F1F1F] leading-tight">Wanita</span>
                </button>

                <button type="button" onclick="setFilter('Kemeja')" class="flex flex-col items-center group">
                    <div class="w-[52px] h-[52px] rounded-lg bg-kremFigma border border-marunFigma/75 flex items-center justify-center text-marunFigma group-hover:scale-105 transition">
                        <svg class="w-8 h-8" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 10c1.5 2.5 8.5 2.5 10 0l7 4-3 7-4-2v19H17V19l-4 2-3-7 7-4z"/>
                        </svg>
                    </div>
                    <span class="mt-1.5 text-[10px] font-bold text-[#1F1F1F] leading-tight">Pria</span>
                </button>
            </section>

            {{-- Produk Favorit --}}
            <section id="produk-favorit">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-bold text-marunFigma">Produk Favorit</h2>
                    <a href="{{ route('katalog') }}" class="text-[10px] font-medium text-marunFigma/80 hover:underline">
                        Lihat semua
                    </a>
                </div>

                <div id="product-grid" class="grid grid-cols-2 gap-3.5">
                    @foreach ($catalogItems as $item)
                        @php
                            $itemSlug = $item->slug ?? null;
                            $itemName = $item->name ?? ($item->title ?? 'Produk JahitKu');
                            $itemPrice = $item->price ?? 250000;
                            $rawImage = trim((string) ($item->image ?? ''));

                            $defaultAsset = $itemSlug
                                ? "images/product/{$itemSlug}.jpg"
                                : 'images/product/dress-a-line.jpg';

                            if ($rawImage !== '') {
                                $itemImg = \Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://'])
                                    ? $rawImage
                                    : asset(ltrim($rawImage, '/'));
                            } else {
                                $itemImg = asset($defaultAsset);
                            }

                            $fallbackImg = asset($defaultAsset);

                            $detailHref = ($itemSlug && Route::has('produk.detail') && function_exists('jahitkuProducts') && array_key_exists($itemSlug, jahitkuProducts()))
                                ? route('produk.detail', $itemSlug)
                                : null;
                        @endphp
                        <div class="product-card bg-white rounded-lg overflow-hidden" data-name="{{ strtolower($itemName) }}">
                            @if ($detailHref)
                                <a href="{{ $detailHref }}" class="block w-full h-36 bg-stone-100 overflow-hidden">
                                    <img src="{{ $itemImg }}"
                                         onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                                         alt="{{ $itemName }}"
                                         class="w-full h-full object-cover">
                                </a>
                            @else
                                <div class="w-full h-36 bg-stone-100 overflow-hidden">
                                    <img src="{{ $itemImg }}"
                                         onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                                         alt="{{ $itemName }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @endif
                            <div class="pt-2">
                                <h3 class="text-xs font-bold text-marunFigma truncate">{{ $itemName }}</h3>
                                <p class="text-[11px] font-semibold text-marunFigma/90 mt-0.5">
                                    Rp. {{ number_format((float) $itemPrice, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- ================= BOTTOM NAVIGATION (5 MENU) ================= --}}
        <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] bg-white border-t border-stone-200 px-3 py-2 flex items-center justify-around text-[10px] z-30">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-0.5 text-marunFigma font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>
                </svg>
                <span>beranda</span>
            </a>

            <a href="{{ route('katalog') }}" class="flex flex-col items-center gap-0.5 text-marunFigma/65 hover:text-marunFigma">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span>Katalog</span>
            </a>

            <a href="{{ route('keranjang') }}" class="flex flex-col items-center gap-0.5 text-marunFigma/65 hover:text-marunFigma">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                </svg>
                <span>Keranjang</span>
            </a>

            <a href="{{ route('notifikasi') }}" class="flex flex-col items-center gap-0.5 text-marunFigma/65 hover:text-marunFigma">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0h6z"/>
                </svg>
                <span>Notifikasi</span>
            </a>

            <a href="{{ route('akun') }}" class="flex flex-col items-center gap-0.5 text-marunFigma/70 hover:text-marunFigma">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Akun</span>
            </a>
        </nav>
    </div>

    <script>
        const welcomeKey = 'jahitku_welcomed_{{ Auth::id() ?? "guest" }}';

        document.addEventListener('DOMContentLoaded', function () {
            const popup = document.getElementById('notif-popup');
            if (popup && !sessionStorage.getItem(welcomeKey)) {
                popup.classList.remove('hidden');
                sessionStorage.setItem(welcomeKey, '1');
            }
        });

        function closeWelcomePopup() {
            const popup = document.getElementById('notif-popup');
            if (popup) {
                popup.classList.add('hidden');
            }
            sessionStorage.setItem(welcomeKey, '1');
        }

        function toggleDrawer() {
            document.getElementById('side-drawer').classList.toggle('hidden');
        }

        function setFilter(keyword) {
            const input = document.getElementById('search-input');
            input.value = keyword;
            filterProducts();
            document.getElementById('produk-favorit').scrollIntoView({ behavior: 'smooth' });
        }

        function filterProducts() {
            const q = document.getElementById('search-input').value.toLowerCase().trim();
            document.querySelectorAll('.product-card').forEach(card => {
                const name = card.getAttribute('data-name') || '';
                card.style.display = (!q || name.includes(q)) ? '' : 'none';
            });
        }
    </script>
</body>
</html>