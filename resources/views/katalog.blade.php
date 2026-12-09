@php
    $catalogItems = $items ?? [
        [
            'slug' => 'dress-a-line',
            'name' => 'Dress A- Line',
            'price' => 250000,
            'category' => 'wanita',
            'image' => 'images/product/dress-a-line.jpg',
        ],
        [
            'slug' => 'kemeja-linen',
            'name' => 'Kemeja Linen',
            'price' => 250000,
            'category' => 'pria',
            'image' => 'images/product/kemeja-linen.jpg',
        ],
        [
            'slug' => 'outer-linen',
            'name' => 'Outer Linen',
            'price' => 150000,
            'category' => 'wanita',
            'image' => 'images/product/outer-linen.jpg',
        ],
        [
            'slug' => 'rok-plisket',
            'name' => 'Rok Plisket',
            'price' => 100000,
            'category' => 'wanita',
            'image' => 'images/product/rok-plisket.jpg',
        ],
        [
            'slug' => 'brokat',
            'name' => 'Brokat',
            'price' => 70000,
            'category' => 'bahan',
            'image' => 'images/product/brokat.jpg',
        ],
        [
            'slug' => 'linen',
            'name' => 'Linen',
            'price' => 60000,
            'category' => 'bahan',
            'image' => 'images/product/linen.jpg',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - JahitKu</title>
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
                        abuTab: '#808080',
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

        {{-- ================= KONTEN UTAMA KATALOG ================= --}}
        <div class="px-4 pt-4">
            {{-- Header Logo --}}
            <header class="flex items-center justify-between mb-3">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5">
                    <svg class="w-7 h-5 text-marunFigma" viewBox="0 0 120 90" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M52 24C52 17.5 56.5 13 62 13C67.5 13 71.5 17 71.5 22C71.5 26.5 68 29 63 32L60 34"
                              stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                        <path d="M60 34L16 62C12.5 64.2 14 69.5 18.2 69.5H101.8C106 69.5 107.5 64.2 104 62L60 34Z"
                              stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
                    </svg>
                    <span class="font-brand text-sm font-bold tracking-wider text-marunFigma">JAHITKU</span>
                </a>
            </header>

            {{-- Judul Halaman Pill "KATALOG" + Tombol Kembali --}}
            <div class="relative flex items-center justify-center w-full border border-marunFigma/60 rounded-full py-1.5 px-3 mb-2.5">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"
                   aria-label="Kembali ke halaman sebelumnya"
                   class="absolute left-3 text-marunFigma hover:opacity-75 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-xs font-bold tracking-widest text-marunFigma uppercase">KATALOG</h1>
            </div>

            {{-- Search Bar --}}
            <div class="mb-3">
                <div class="flex items-center gap-2.5 border border-marunFigma/60 rounded-full px-4 py-2 bg-white">
                    <svg class="w-4 h-4 text-marunFigma shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                    <input id="katalog-search"
                           type="text"
                           oninput="applyFilter()"
                           placeholder="Cari Produk atau Layanan"
                           class="w-full text-xs text-marunFigma placeholder-marunFigma/50 bg-transparent focus:outline-none">
                </div>
            </div>

            {{-- 4 Filter Kategori: Semua, Wanita, Pria, Bahan --}}
            <div class="grid grid-cols-4 gap-2 mb-4">
                <button type="button" onclick="selectCategory('semua', this)"
                        class="cat-btn bg-marunFigma text-white text-[11px] font-semibold py-1.5 rounded-md transition">
                    Semua
                </button>
                <button type="button" onclick="selectCategory('wanita', this)"
                        class="cat-btn bg-abuTab text-white text-[11px] font-semibold py-1.5 rounded-md transition">
                    Wanita
                </button>
                <button type="button" onclick="selectCategory('pria', this)"
                        class="cat-btn bg-abuTab text-white text-[11px] font-semibold py-1.5 rounded-md transition">
                    Pria
                </button>
                <button type="button" onclick="selectCategory('bahan', this)"
                        class="cat-btn bg-abuTab text-white text-[11px] font-semibold py-1.5 rounded-md transition">
                    Bahan
                </button>
            </div>

            {{-- Grid Produk Katalog (2 Kolom) --}}
            <div id="katalog-grid" class="grid grid-cols-2 gap-x-3.5 gap-y-4">
                @foreach ($catalogItems as $item)
                    @php
                        $row = is_array($item) ? $item : (array) $item;
                        $itemName = $row['name'] ?? ($row['title'] ?? 'Produk JahitKu');
                        $itemSlug = $row['slug'] ?? \Illuminate\Support\Str::slug($itemName);
                        $itemPrice = (int) ($row['price'] ?? 0);
                        $itemCategory = $row['category'] ?? 'semua';
                        $rawImage = trim((string) ($row['image'] ?? ''));

                        $defaultAsset = $itemSlug
                            ? "images/product/{$itemSlug}.jpg"
                            : 'images/product/dress-a-line.jpg';

                        $itemImgSrc = $rawImage !== ''
                            ? (\Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://'])
                                ? $rawImage
                                : asset(ltrim($rawImage, '/')))
                            : asset($defaultAsset);

                        $fallbackImgSrc = asset($defaultAsset);
                    @endphp
                    <a href="{{ route('produk.detail', $itemSlug) }}"
                       class="katalog-card block group"
                       data-name="{{ strtolower($itemName) }}"
                       data-category="{{ $itemCategory }}">
                        <div class="w-full h-36 bg-stone-100 overflow-hidden">
                            <img src="{{ $itemImgSrc }}"
                                 onerror="this.onerror=null; this.src='{{ $fallbackImgSrc }}';"
                                 alt="{{ $itemName }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="pt-1.5">
                            <h2 class="text-xs font-bold text-black leading-snug">{{ $itemName }}</h2>
                            <p class="text-[11px] font-medium text-stone-800 mt-0.5">
                                Rp. {{ number_format($itemPrice, 0, ',', '.') }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            <p id="empty-state" class="hidden text-center text-xs text-marunFigma/70 py-10">
                Produk atau bahan yang dicari belum ditemukan.
            </p>
        </div>

        {{-- ================= BOTTOM NAVIGATION (5 MENU) ================= --}}
        <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] bg-white border-t border-stone-200 px-3 py-2 flex items-center justify-around text-[10px] z-30">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-0.5 text-stone-700 hover:text-marunFigma">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>
                </svg>
                <span>beranda</span>
            </a>

            <a href="{{ route('katalog') }}" class="flex flex-col items-center gap-0.5 text-marunFigma font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
        let activeCategory = 'semua';

        function selectCategory(cat, btn) {
            activeCategory = cat;
            document.querySelectorAll('.cat-btn').forEach(b => {
                b.classList.remove('bg-marunFigma');
                b.classList.add('bg-abuTab');
            });
            btn.classList.remove('bg-abuTab');
            btn.classList.add('bg-marunFigma');
            applyFilter();
        }

        function applyFilter() {
            const q = document.getElementById('katalog-search').value.toLowerCase().trim();
            let visibleCount = 0;

            document.querySelectorAll('.katalog-card').forEach(card => {
                const name = card.getAttribute('data-name') || '';
                const category = card.getAttribute('data-category') || '';
                const matchCategory = (activeCategory === 'semua' || category === activeCategory);
                const matchSearch = (!q || name.includes(q));

                if (matchCategory && matchSearch) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            document.getElementById('empty-state').classList.toggle('hidden', visibleCount > 0);
        }
    </script>
</body>
</html>