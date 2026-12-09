@php
    $slug = $product['slug'] ?? ($product->slug ?? null);
    $name = $product['name'] ?? ($product->name ?? 'Produk JahitKu');
    $price = $product['price'] ?? ($product->price ?? 250000);
    $originalPrice = $product['original_price'] ?? ($product->original_price ?? null);
    $discount = $product['discount'] ?? ($product->discount ?? null);
    $rating = $product['rating'] ?? ($product->rating ?? '4.9');
    $reviews = $product['reviews'] ?? ($product->reviews ?? 0);
    $description = $product['description'] ?? ($product->description ?? '');
    $colors = $product['colors'] ?? ['#5E1418'];
    $sizes = $product['sizes'] ?? ['All Size'];

    $rawImage = trim((string) ($product['image'] ?? ($product->image ?? '')));
    $defaultAsset = $slug
        ? "images/product/{$slug}.jpg"
        : 'images/product/dress-a-line.jpg';

    if ($rawImage !== '') {
        $productImgSrc = \Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://'])
            ? $rawImage
            : asset(ltrim($rawImage, '/'));
    } else {
        $productImgSrc = asset($defaultAsset);
    }

    $fallbackImgSrc = asset($defaultAsset);
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} - Detail Produk JahitKu</title>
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
    <div class="min-h-screen max-w-[430px] mx-auto bg-white shadow-xl flex flex-col justify-between relative pb-6">

        {{-- ================= NOTIFIKASI KERANJANG (SESUAI FIGMA) ================= --}}
        @if (session('notif_cart'))
            <div id="toast-cart"
                 onclick="this.remove()"
                 class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-50 w-[82%] max-w-[330px] bg-notifPink border-2 border-marunFigma/80 rounded-xl px-5 py-4 text-center shadow-2xl cursor-pointer">
                <div class="flex justify-center mb-1.5 text-marunFigma">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                    </svg>
                </div>
                <p class="text-xs font-bold text-black leading-snug">
                    {{ session('notif_cart') }}
                </p>
                <p class="text-[10px] text-black/65 mt-1">
                    Total di keranjang: {{ $cartCount }} item (ketuk untuk tutup)
                </p>
            </div>
        @endif

        {{-- ================= NOTIFIKASI WISHLIST (SESUAI FIGMA) ================= --}}
        @if (session('notif_wishlist'))
            <div id="toast-wishlist"
                 onclick="this.remove()"
                 class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-50 w-[82%] max-w-[330px] bg-notifPink border-2 border-marunFigma/80 rounded-xl px-5 py-4 text-center shadow-2xl cursor-pointer">
                <div class="flex justify-center mb-1.5 text-pink-500">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                </div>
                <p class="text-xs font-bold text-black leading-snug">
                    {{ session('notif_wishlist') }}
                </p>
                <p class="text-[10px] text-black/65 mt-1">
                    Total wishlist: {{ $wishlistCount }} produk (ketuk untuk tutup)
                </p>
            </div>
        @endif

        {{-- ================= KONTEN DETAIL PRODUK ================= --}}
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

                <div class="flex items-center gap-2 text-[11px] font-semibold text-marunFigma">
                    <span class="px-2 py-0.5 rounded-full bg-kremFigma border border-marunFigma/30">
                        Keranjang: {{ $cartCount }}
                    </span>
                    <span class="px-2 py-0.5 rounded-full bg-notifPink border border-marunFigma/30">
                        Wishlist: {{ $wishlistCount }}
                    </span>
                </div>
            </header>

            {{-- Baris Kembali + Judul Pill "DETAIL PRODUK" --}}
            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-3.5">
                <a href="{{ route('katalog') }}"
                   aria-label="Kembali ke Katalog"
                   class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">DETAIL PRODUK</h1>
            </div>

            {{-- Foto Produk --}}
            <div class="w-full h-56 rounded-xl overflow-hidden bg-stone-100 mb-3.5">
                <img src="{{ $productImgSrc }}"
                     onerror="this.onerror=null; this.src='{{ $fallbackImgSrc }}';"
                     alt="{{ $name }}"
                     class="w-full h-full object-cover">
            </div>

            {{-- Nama & Rating --}}
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-black">{{ $name }}</h2>
                <div class="flex items-center gap-1 text-[11px] text-stone-700 shrink-0">
                    <span class="text-amber-400">★</span>
                    <span class="font-semibold text-black">{{ $rating }}</span>
                    <span>({{ $reviews }})</span>
                </div>
            </div>

            {{-- Harga & Diskon --}}
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-base font-bold text-black">
                    Rp {{ number_format((float) $price, 0, ',', '.') }}
                </span>
                @if (!empty($originalPrice))
                    <span class="text-[11px] text-stone-400 line-through">
                        Rp {{ number_format((float) $originalPrice, 0, ',', '.') }}
                    </span>
                @endif
                @if (!empty($discount))
                    <span class="text-[11px] font-bold text-pink-600">
                        {{ $discount }}
                    </span>
                @endif
            </div>

            {{-- Deskripsi --}}
            <p class="text-[11px] text-stone-700 leading-relaxed mt-2">
                {{ $description }}
            </p>

            {{-- Form Tambah ke Keranjang --}}
            <form id="cart-form" method="POST" action="{{ route('keranjang.tambah') }}" class="mt-3.5">
                @csrf
                <input type="hidden" name="slug" value="{{ $slug }}">
                <input type="hidden" name="image" value="{{ $rawImage !== '' ? $rawImage : $defaultAsset }}">
                <input type="hidden" id="selected-color" name="color" value="{{ $colors[0] ?? '#5E1418' }}">
                <input type="hidden" id="selected-size" name="size" value="{{ $sizes[0] ?? 'All Size' }}">

                {{-- Pilihan Warna --}}
                <div>
                    <p class="text-xs font-bold text-black mb-1.5">Warna:</p>
                    <div class="flex items-center gap-2.5">
                        @foreach ($colors as $idx => $hex)
                            <button type="button"
                                    onclick="pickColor('{{ $hex }}', this)"
                                    style="background-color: {{ $hex }}"
                                    class="color-dot w-6 h-6 rounded-full border border-stone-300 transition {{ $idx === 0 ? 'ring-2 ring-offset-2 ring-marunFigma' : 'opacity-85 hover:opacity-100' }}"
                                    aria-label="Warna {{ $idx + 1 }}">
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Pilihan Size --}}
                <div class="mt-3.5">
                    <p class="text-xs font-bold text-black mb-1.5">Size:</p>
                    <div class="flex items-center gap-2">
                        @foreach ($sizes as $idx => $sz)
                            <button type="button"
                                    onclick="pickSize('{{ $sz }}', this)"
                                    class="size-btn min-w-[34px] px-2.5 py-1 rounded text-xs font-semibold border transition {{ $idx === 0 ? 'bg-marunFigma text-white border-marunFigma' : 'bg-white text-black border-stone-500 hover:border-marunFigma' }}">
                                {{ $sz }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Tombol Utama: TAMBAH KE KERANJANG --}}
                <button type="submit"
                        class="mt-5 w-full bg-marunFigma hover:bg-marunHover text-white text-xs font-bold tracking-wide py-2.5 rounded-full transition">
                    TAMBAH KE KERANJANG
                </button>
            </form>

            {{-- Baris Tombol Sekunder: Chat Penjual & Wishlist --}}
            <div class="grid grid-cols-2 gap-3 mt-2.5">
                <a id="chat-seller-link"
                   href="{{ route('chat.room', [
                       'produk' => $name,
                       'harga'  => $price,
                       'warna'  => $colors[0] ?? '',
                       'ukuran' => $sizes[0] ?? '',
                   ]) }}"
                   class="flex items-center justify-center gap-1.5 border border-marunFigma/70 rounded-full py-2 text-xs font-semibold text-black hover:bg-kremFigma/40 transition">
                    <svg class="w-4 h-4 text-marunFigma" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <span>Chat Penjual</span>
                </a>

                <form method="POST" action="{{ route('wishlist.toggle') }}">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $slug }}">
                    <input type="hidden" name="image" value="{{ $rawImage !== '' ? $rawImage : $defaultAsset }}">
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-1.5 border border-marunFigma/70 rounded-full py-2 text-xs font-semibold text-black hover:bg-notifPink/50 transition">
                        <svg class="w-4 h-4 {{ $isWishlisted ? 'text-pink-600 fill-pink-600' : 'text-pink-500' }}"
                             fill="{{ $isWishlisted ? 'currentColor' : 'none' }}"
                             stroke="currentColor"
                             stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span>{{ $isWishlisted ? 'Di Wishlist' : 'Wishlist' }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const baseChatUrl = @json(route('chat.room'));
        const productName = @json($name);
        const productPrice = @json($price);

        function syncChatSellerUrl() {
            const color = document.getElementById('selected-color').value;
            const size = document.getElementById('selected-size').value;
            const params = new URLSearchParams({
                produk: productName,
                harga: productPrice,
                warna: color,
                ukuran: size,
            });
            document.getElementById('chat-seller-link').href = `${baseChatUrl}?${params.toString()}`;
        }

        function pickColor(hex, el) {
            document.getElementById('selected-color').value = hex;
            document.querySelectorAll('.color-dot').forEach(dot => {
                dot.classList.remove('ring-2', 'ring-offset-2', 'ring-marunFigma');
                dot.classList.add('opacity-85');
            });
            el.classList.remove('opacity-85');
            el.classList.add('ring-2', 'ring-offset-2', 'ring-marunFigma');
            syncChatSellerUrl();
        }

        function pickSize(sz, el) {
            document.getElementById('selected-size').value = sz;
            document.querySelectorAll('.size-btn').forEach(btn => {
                btn.classList.remove('bg-marunFigma', 'text-white', 'border-marunFigma');
                btn.classList.add('bg-white', 'text-black', 'border-stone-500');
            });
            el.classList.remove('bg-white', 'text-black', 'border-stone-500');
            el.classList.add('bg-marunFigma', 'text-white', 'border-marunFigma');
            syncChatSellerUrl();
        }

        setTimeout(() => {
            ['toast-cart', 'toast-wishlist'].forEach(id => {
                const toast = document.getElementById(id);
                if (toast) toast.remove();
            });
        }, 2800);
    </script>
</body>
</html>