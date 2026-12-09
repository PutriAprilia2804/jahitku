@php
    $items = $wishlistItems ?? [];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist - JahitKu</title>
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
    <div class="min-h-screen max-w-[430px] mx-auto bg-white shadow-xl flex flex-col justify-between relative pb-8">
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

            {{-- Baris Kembali + Judul Pill "WISHLIST" --}}
            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-4">
                <a href="{{ route('akun') }}"
                   aria-label="Kembali ke Akun"
                   class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">WISHLIST</h1>
            </div>

            {{-- Grid 2 Kolom Produk Wishlist --}}
            @if (count($items) > 0)
                <div class="grid grid-cols-2 gap-x-3.5 gap-y-4">
                    @foreach ($items as $slug => $item)
                        @php
                            $row = is_array($item) ? $item : (array) $item;
                            $itemSlug = $row['slug'] ?? (is_string($slug) ? $slug : null);
                            $itemName = $row['name'] ?? 'Produk JahitKu';
                            $itemPrice = (int) ($row['price'] ?? 0);
                            $rawImage = trim((string) ($row['image'] ?? ''));

                            $defaultAsset = $itemSlug
                                ? "images/product/{$itemSlug}.jpg"
                                : 'images/product/dress-a-line.jpg';

                            if ($rawImage !== '') {
                                $itemImgSrc = \Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://'])
                                    ? $rawImage
                                    : asset(ltrim($rawImage, '/'));
                            } else {
                                $itemImgSrc = asset($defaultAsset);
                            }

                            $fallbackImgSrc = asset($defaultAsset);

                            $hasProductsHelper = function_exists('jahitkuProducts') && is_array(jahitkuProducts());
                            $detailHref = ($itemSlug && Route::has('produk.detail') && (!$hasProductsHelper || array_key_exists($itemSlug, jahitkuProducts())))
                                ? route('produk.detail', $itemSlug)
                                : route('katalog');
                        @endphp
                        <div class="group">
                            <div class="relative aspect-square w-full rounded-sm overflow-hidden bg-stone-100">
                                <a href="{{ $detailHref }}" class="block w-full h-full">
                                    <img src="{{ $itemImgSrc }}"
                                         onerror="this.onerror=null; this.src='{{ $fallbackImgSrc }}';"
                                         alt="{{ $itemName }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                </a>

                                {{-- Ribbon Bookmark Hati di Pojok Kanan Atas --}}
                                @if ($itemSlug)
                                    <form method="POST"
                                          action="{{ route('wishlist.hapus', $itemSlug) }}"
                                          class="absolute top-0 right-2">
                                        @csrf
                                        <button type="submit"
                                                title="Hapus dari Wishlist"
                                                aria-label="Hapus {{ $itemName }} dari Wishlist"
                                                class="w-6 h-7 bg-stone-600/85 hover:bg-marunFigma text-white flex items-center justify-center shadow transition"
                                                style="clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 78%, 0 100%);">
                                            <svg class="w-3 h-3 fill-current -mt-0.5" viewBox="0 0 24 24">
                                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <a href="{{ $detailHref }}" class="block mt-1.5">
                                <p class="text-[11px] font-bold text-black truncate">{{ $itemName }}</p>
                                <p class="text-[11px] text-stone-700 mt-0.5">
                                    Rp. {{ number_format($itemPrice, 0, ',', '.') }}
                                </p>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="border border-marunFigma/30 rounded-xl p-6 text-center my-4">
                    <p class="text-xs font-bold text-black">Wishlist kamu masih kosong</p>
                    <p class="text-[11px] text-stone-600 mt-1">Simpan produk favorit dari Katalog atau Detail Produk.</p>
                    <a href="{{ route('katalog') }}"
                       class="inline-block mt-3 bg-marunFigma text-white text-[11px] font-bold px-4 py-2 rounded-full">
                        Jelajahi Katalog
                    </a>
                </div>
            @endif

            {{-- Tombol LIHAT KERANJANG --}}
            <div class="flex justify-center mt-6">
                <a href="{{ route('keranjang') }}"
                   class="w-48 text-center bg-marunFigma hover:bg-marunHover text-white text-[11px] font-bold tracking-wider uppercase py-2.5 rounded-full transition">
                    LIHAT KERANJANG
                </a>
            </div>
        </div>
    </div>
</body>
</html>