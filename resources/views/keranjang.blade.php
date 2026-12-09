@php
    $items = $cartItems ?? [];
    $totalQty = 0;
    $subtotal = 0;

    foreach ($items as $row) {
        $rowArr = is_array($row) ? $row : (array) $row;
        $qty = (int) ($rowArr['qty'] ?? 1);
        $price = (int) ($rowArr['price'] ?? 0);
        $totalQty += $qty;
        $subtotal += $price * $qty;
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - JahitKu</title>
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
    <div class="min-h-screen max-w-[430px] mx-auto bg-white shadow-xl flex flex-col justify-between relative pb-24">

        {{-- ================= NOTIFIKASI KERANJANG ================= --}}
        @if (session('notif_cart'))
            <div onclick="this.remove()"
                 class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-[86%] max-w-[360px] bg-notifPink border-2 border-marunFigma rounded-2xl px-4 py-3.5 text-center shadow-2xl cursor-pointer">
                <p class="text-xs font-bold text-black">{{ session('notif_cart') }}</p>
                <p class="text-[10px] text-black/70 mt-1">(Ketuk untuk menutup)</p>
            </div>
        @endif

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

            {{-- Judul Pill "KERANJANG" --}}
            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-4">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('katalog') }}"
                   aria-label="Kembali"
                   class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">KERANJANG</h1>
            </div>

            {{-- Jumlah Produk Dipilih --}}
            <p id="selected-count-label" class="text-[11px] font-semibold text-black mb-3">
                {{ $totalQty }} Produk dipilih
            </p>

            {{-- Daftar Item Keranjang --}}
            @if (count($items) > 0)
                <div class="space-y-4 mb-5">
                    @foreach ($items as $key => $item)
                        @php
                            $row = is_array($item) ? $item : (array) $item;
                            $qty = (int) ($row['qty'] ?? 1);
                            $price = (int) ($row['price'] ?? 0);
                            $itemType = $row['item_type'] ?? 'product';
                            $colorLabel = $row['color'] ?? 'Default';
                            $sizeLabel = $row['size'] ?? 'M';
                            $slug = $row['slug'] ?? null;
                            $rawImage = trim((string) ($row['image'] ?? ''));

                            $defaultAsset = $itemType === 'custom'
                                ? 'images/product/dress-a-line.jpg'
                                : ($slug ? "images/product/{$slug}.jpg" : 'images/product/dress-a-line.jpg');

                            if ($rawImage !== '') {
                                $itemImgSrc = \Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://', 'data:image/'])
                                    ? $rawImage
                                    : asset(ltrim($rawImage, '/'));
                            } else {
                                $itemImgSrc = asset($defaultAsset);
                            }

                            $fallbackImgSrc = asset($defaultAsset);
                        @endphp
                        <div class="flex items-stretch justify-between gap-3 pb-3 border-b border-stone-100">
                            <img src="{{ $itemImgSrc }}"
                                 onerror="this.onerror=null; this.src='{{ $fallbackImgSrc }}';"
                                 alt="{{ $row['name'] ?? 'Produk JahitKu' }}"
                                 class="w-20 h-24 rounded-lg object-cover bg-stone-100 shrink-0">

                            <div class="flex-1 min-w-0 flex flex-col justify-between">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h2 class="text-xs font-bold text-black truncate">{{ $row['name'] ?? 'Produk JahitKu' }}</h2>
                                        <p class="text-[10px] text-stone-600 mt-0.5 truncate">
                                            {{ $colorLabel }} . {{ $sizeLabel }}
                                        </p>
                                    </div>

                                    {{-- Tombol Hapus (Sampah) --}}
                                    <form method="POST" action="{{ route('keranjang.update', $key) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="remove">
                                        <button type="submit" aria-label="Hapus item" class="text-black hover:text-marunFigma p-0.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                <div class="flex items-end justify-between mt-2">
                                    <p class="text-xs font-bold text-black">
                                        Rp {{ number_format($price, 0, ',', '.') }}
                                    </p>

                                    {{-- Kontrol Qty (- / angka / +) --}}
                                    <div class="inline-flex items-center border border-marunFigma/70 rounded text-[11px] font-semibold text-black overflow-hidden">
                                        <form method="POST" action="{{ route('keranjang.update', $key) }}">
                                            @csrf
                                            <input type="hidden" name="action" value="dec">
                                            <button type="submit" class="px-2 py-0.5 hover:bg-kremFigma/60 transition">-</button>
                                        </form>
                                        <span class="px-2 py-0.5 border-x border-marunFigma/30">{{ $qty }}</span>
                                        <form method="POST" action="{{ route('keranjang.update', $key) }}">
                                            @csrf
                                            <input type="hidden" name="action" value="inc">
                                            <button type="submit" class="px-2 py-0.5 hover:bg-kremFigma/60 transition">+</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Form Kode Voucher & Arahkan ke Halaman Pembayaran --}}
                <form method="GET" action="{{ route('pembayaran') }}" class="space-y-4">
                    <div>
                        <label for="voucher-code" class="block text-xs font-bold text-black mb-1.5">Kode Voucher</label>
                        <input id="voucher-code"
                               name="voucher_code"
                               type="text"
                               value="{{ request('voucher_code', '') }}"
                               oninput="recalcVoucher({{ $subtotal }})"
                               placeholder="Masukkan Kode Voucher"
                               class="w-full border border-marunFigma/70 rounded px-3 py-2 text-xs text-black placeholder-stone-400 focus:outline-none focus:border-marunFigma">
                        <p id="voucher-hint" class="text-[10px] text-stone-500 mt-1">
                            Tip: coba kode <span class="font-semibold text-marunFigma">JAHITKU10</span> untuk potongan 10%.
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <span id="total-item-label" class="text-xs font-bold text-black">Total ( {{ $totalQty }} item )</span>
                        <span id="cart-total-display" class="text-sm font-bold text-black">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="pt-2 flex justify-center">
                        <button type="submit"
                                class="w-48 bg-marunFigma hover:bg-marunHover text-white text-xs font-bold tracking-wider py-2.5 rounded-full transition">
                            CHECKOUT
                        </button>
                    </div>
                </form>
            @else
                <div class="text-center py-12 px-4">
                    <p class="text-xs font-semibold text-marunFigma mb-3">Keranjang belanja kamu masih kosong.</p>
                    <a href="{{ route('katalog') }}"
                       class="inline-block bg-marunFigma hover:bg-marunHover text-white text-[11px] font-bold px-6 py-2.5 rounded-full transition">
                        Jelajahi Katalog
                    </a>
                </div>
            @endif
        </div>

        {{-- ================= BOTTOM NAVIGATION (5 MENU) ================= --}}
        <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] bg-white border-t border-stone-200 px-3 py-2 flex items-center justify-around text-[10px] z-30">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-0.5 text-stone-700 hover:text-marunFigma">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>
                </svg>
                <span>beranda</span>
            </a>

            <a href="{{ route('katalog') }}" class="flex flex-col items-center gap-0.5 text-stone-700 hover:text-marunFigma">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span>Katalog</span>
            </a>

            <a href="{{ route('keranjang') }}" class="flex flex-col items-center gap-0.5 text-marunFigma font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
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
        function recalcVoucher(subtotal) {
            const code = document.getElementById('voucher-code').value.trim().toUpperCase();
            const discount = (code === 'JAHITKU10') ? Math.round(subtotal * 0.1) : 0;
            const total = Math.max(0, subtotal - discount);

            document.getElementById('cart-total-display').textContent =
                'Rp ' + total.toLocaleString('id-ID');

            const hint = document.getElementById('voucher-hint');
            if (code === 'JAHITKU10') {
                hint.innerHTML = '<span class="font-semibold text-marunFigma">Voucher aktif: potongan 10% (Rp ' + discount.toLocaleString('id-ID') + ')</span>';
            } else {
                hint.innerHTML = 'Tip: coba kode <span class="font-semibold text-marunFigma">JAHITKU10</span> untuk potongan 10%.';
            }
        }
    </script>
</body>
</html>