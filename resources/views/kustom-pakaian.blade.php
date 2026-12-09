@php
    $catalogRefs = \Illuminate\Support\Facades\Schema::hasTable('products')
        ? \Illuminate\Support\Facades\DB::table('products')->where('category', '!=', 'bahan')->take(4)->get()
        : collect();

    $refThumbs = [];
    foreach ($catalogRefs as $prod) {
        $pSlug = $prod->slug ?? null;
        $pName = $prod->name ?? ($prod->title ?? 'Produk JahitKu');
        $rawImg = trim((string) ($prod->image ?? ''));
        $defaultAsset = $pSlug
            ? "images/product/{$pSlug}.jpg"
            : 'images/product/dress-a-line.jpg';

        $imgUrl = $rawImg !== ''
            ? (\Illuminate\Support\Str::startsWith($rawImg, ['http://', 'https://'])
                ? $rawImg
                : asset(ltrim($rawImg, '/')))
            : asset($defaultAsset);

        $refThumbs[] = [
            'title' => $pName,
            'img' => $imgUrl,
            'fallback' => asset($defaultAsset),
        ];
    }

    if (empty($refThumbs)) {
        $refThumbs = [
            [
                'title' => 'Dress A-Line',
                'img' => asset('images/product/dress-a-line.jpg'),
                'fallback' => asset('images/product/dress-a-line.jpg'),
            ],
            [
                'title' => 'Kemeja Linen',
                'img' => asset('images/product/kemeja-linen.jpg'),
                'fallback' => asset('images/product/kemeja-linen.jpg'),
            ],
        ];
    }

    $defaultRefImg = asset('images/product/dress-a-line.jpg');
    $defaultRefTitle = 'Kustom Pakaian';

    $dbFabrics = \Illuminate\Support\Facades\Schema::hasTable('products')
        ? \Illuminate\Support\Facades\DB::table('products')->where('category', 'bahan')->take(8)->get()
        : collect();

    $fabrics = [];
    foreach ($dbFabrics as $fabRow) {
        $fSlug = $fabRow->slug ?? \Illuminate\Support\Str::slug($fabRow->name ?? 'bahan');
        $fName = $fabRow->name ?? ($fabRow->title ?? 'Bahan');
        $fRate = (int) ($fabRow->price ?? 150000);
        $rawFabImg = trim((string) ($fabRow->image ?? ''));
        $defaultFabAsset = "images/product/bahan/{$fSlug}.jpg";

        $fabImgUrl = $rawFabImg !== ''
            ? (\Illuminate\Support\Str::startsWith($rawFabImg, ['http://', 'https://'])
                ? $rawFabImg
                : asset(ltrim($rawFabImg, '/')))
            : asset($defaultFabAsset);

        $fabrics[] = [
            'name' => $fName,
            'rate' => $fRate,
            'img' => $fabImgUrl,
            'fallback' => asset('images/product/bahan/linen.jpg'),
        ];
    }

    if (empty($fabrics)) {
        $defaultFabricItems = [
            ['name' => 'Satin Zara Premium', 'rate' => 210000, 'file' => 'satin-zara-premium.jpg'],
            ['name' => 'Katun Toyobo', 'rate' => 140000, 'file' => 'katun-toyobo.jpg'],
            ['name' => 'Brokat', 'rate' => 230000, 'file' => 'brokat.jpg'],
            ['name' => 'Linen', 'rate' => 160000, 'file' => 'linen.jpg'],
            ['name' => 'Silk', 'rate' => 250000, 'file' => 'silk.jpg'],
            ['name' => 'Organza', 'rate' => 180000, 'file' => 'organza.jpg'],
            ['name' => 'Velvet', 'rate' => 220000, 'file' => 'velvet.jpg'],
            ['name' => 'Ceruty', 'rate' => 150000, 'file' => 'ceruty.jpg'],
        ];

        foreach ($defaultFabricItems as $df) {
            $fabrics[] = [
                'name' => $df['name'],
                'rate' => $df['rate'],
                'img' => asset('images/product/bahan/' . $df['file']),
                'fallback' => asset('images/product/bahan/linen.jpg'),
            ];
        }
    }

    $initialFabric = $fabrics[0];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kustom Pakaian - JahitKu</title>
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
    <div id="app-shell" class="min-h-screen max-w-[430px] mx-auto bg-white shadow-xl flex flex-col justify-between relative pb-8 transition-colors duration-300">

        {{-- ================= NOTIFIKASI BERHASIL MASUK KERANJANG ================= --}}
        @if (session('notif_custom'))
            <div onclick="this.remove()"
                 class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-[86%] max-w-[360px] bg-notifPink border-2 border-marunFigma rounded-2xl px-4 py-3.5 text-center shadow-2xl cursor-pointer">
                <p class="text-xs font-bold text-black">{{ session('notif_custom') }}</p>
                <p class="text-[10px] text-black/70 mt-1">(Ketuk untuk menutup)</p>
            </div>
        @endif

        {{-- ================= LAYAR LOADING ESTIMASI HARGA ================= --}}
        <div id="loading-screen" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/25">
            <div class="w-full max-w-[430px] h-full bg-kremFigma flex flex-col items-center justify-center px-6 text-center">
                <div class="flex items-center justify-center gap-2 mb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-marunFigma animate-bounce"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-marunFigma/65 animate-bounce" style="animation-delay: 0.15s"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-marunFigma/40 animate-bounce" style="animation-delay: 0.3s"></span>
                </div>
                <p class="text-xs font-bold text-black">Menunggu Estimasi Harga...</p>
            </div>
        </div>

        {{-- ================= HEADER & STEPPER 1 - 4 ================= --}}
        <div id="main-custom-content" class="px-4 pt-4">
            {{-- Header Logo & Navigasi Katalog --}}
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

                <a href="{{ route('katalog') }}"
                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-kremFigma/70 hover:bg-kremFigma border border-marunFigma/30 text-[10px] font-bold text-marunFigma transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>Katalog</span>
                </a>
            </header>

            {{-- Judul Pill "KUSTOM PAKAIAN" --}}
            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-4">
                <button type="button" onclick="handleBackStep()" aria-label="Kembali" class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </button>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">KUSTOM PAKAIAN</h1>
            </div>

            {{-- Stepper 4 Langkah --}}
            <div class="grid grid-cols-4 gap-1 text-center mb-5 relative">
                @php
                    $steps = [1 => 'Desain', 2 => 'Bahan', 3 => 'Ukuran', 4 => 'Konfirmasi'];
                @endphp
                @foreach ($steps as $num => $label)
                    <button type="button" onclick="goToStep({{ $num }})" class="flex flex-col items-center group">
                        <span id="step-circle-{{ $num }}"
                              class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition {{ $num === 1 ? 'bg-marunFigma text-white' : 'bg-stone-300 text-stone-700' }}">
                            {{ $num }}
                        </span>
                        <span id="step-label-{{ $num }}"
                              class="mt-1 text-[10px] {{ $num === 1 ? 'font-bold text-black' : 'text-stone-500' }}">
                            {{ $label }}
                        </span>
                    </button>
                @endforeach
            </div>

            {{-- ==================== STEP 1: DESAIN ==================== --}}
            <div id="step-1" class="step-panel space-y-4">
                <div>
                    <label class="block text-xs font-bold text-black mb-1.5">Unggah Referensi Gambar</label>
                    <label for="design-file"
                           class="block border border-marunFigma/70 rounded-xl p-5 text-center cursor-pointer hover:bg-kremFigma/30 transition">
                        <div class="flex justify-center text-marunFigma mb-1.5">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p id="upload-label" class="text-[11px] text-stone-700 leading-snug">
                            Unggah gambar atau pilih dari galeri<br>
                            <span class="text-[10px] text-stone-500">(PNG, JPG atau 5 MB)</span>
                        </p>
                        <input id="design-file"
                               form="step-4"
                               name="design_file"
                               type="file"
                               accept="image/png,image/jpeg"
                               class="hidden"
                               onchange="handleFileChange(this)">
                    </label>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-xs font-bold text-black">Atau Pilih dari Katalog</p>
                        <a href="{{ route('katalog') }}" class="text-[10px] font-medium text-marunFigma/80 hover:underline">
                            Lihat katalog
                        </a>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach ($refThumbs as $thumb)
                            <button type="button"
                                    onclick="pickRefDesign(@js($thumb['title']), @js($thumb['img']), @js($thumb['fallback']), this)"
                                    class="ref-thumb h-16 rounded-lg overflow-hidden border-2 border-transparent bg-stone-100">
                                <img src="{{ $thumb['img'] }}"
                                     onerror="this.onerror=null; this.src='{{ $thumb['fallback'] }}';"
                                     alt="{{ $thumb['title'] }}"
                                     class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="design-notes" class="block text-xs font-bold text-black mb-1.5">Detail Desain</label>
                    <textarea id="design-notes"
                              rows="3"
                              placeholder="Tulis detail model pakaian (Optional)"
                              class="w-full border border-marunFigma/70 rounded-xl p-3 text-xs text-black placeholder-stone-400 focus:outline-none focus:border-marunFigma"></textarea>
                </div>

                <div>
                    <label for="design-category" class="block text-xs font-bold text-black mb-1.5">Kategori</label>
                    <select id="design-category"
                            onchange="syncRecommendedMeters()"
                            class="w-full border border-marunFigma/70 rounded-lg px-3 py-2 text-xs text-black bg-white focus:outline-none focus:border-marunFigma">
                        <option value="Gaun / Dress">Gaun / Dress</option>
                        <option value="Kemeja / Atasan">Kemeja / Atasan</option>
                        <option value="Kebaya / Busana Pesta">Kebaya / Busana Pesta</option>
                        <option value="Setelan / Celana">Setelan / Celana</option>
                    </select>
                </div>

                <div class="pt-2 flex justify-center">
                    <button type="button"
                            onclick="goToStep(2)"
                            class="bg-marunFigma hover:bg-marunHover text-white text-[11px] font-bold tracking-wide px-8 py-2.5 rounded-full transition">
                        LANJUT KE BAHAN
                    </button>
                </div>
            </div>

            {{-- ==================== STEP 2: BAHAN ==================== --}}
            <div id="step-2" class="step-panel hidden space-y-4">
                <div>
                    <p class="text-xs font-bold text-black mb-2">Pilih Bahan</p>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach ($fabrics as $idx => $fab)
                            <button type="button"
                                    onclick="pickFabric(@js($fab['name']), {{ $fab['rate'] }}, this)"
                                    class="fabric-card text-left rounded-lg overflow-hidden border-2 {{ $idx === 0 ? 'border-marunFigma' : 'border-transparent' }} bg-stone-50">
                                <img src="{{ $fab['img'] }}"
                                     onerror="this.onerror=null; this.src='{{ $fab['fallback'] }}';"
                                     alt="{{ $fab['name'] }}"
                                     class="w-full h-14 object-cover">
                                <div class="p-1">
                                    <p class="text-[9px] font-bold text-black truncate">{{ $fab['name'] }}</p>
                                    <p class="text-[8px] text-stone-600">Rp. {{ number_format($fab['rate'], 0, ',', '.') }}/m</p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="fabric-meters" class="text-xs font-bold text-black">Estimasi Kebutuhan Kain (Meter)</label>
                        <span id="meter-hint" class="text-[10px] text-stone-500">Saran: 2.2 m</span>
                    </div>
                    <select id="fabric-meters"
                            class="w-full border border-marunFigma/70 rounded-lg px-3 py-2 text-xs text-black bg-white focus:outline-none focus:border-marunFigma">
                        <option value="1.5">1.5 meter</option>
                        <option value="2">2.0 meter</option>
                        <option value="2.2" selected>2.2 meter</option>
                        <option value="2.5">2.5 meter</option>
                        <option value="3">3.0 meter</option>
                        <option value="3.5">3.5 meter</option>
                    </select>
                </div>

                <div>
                    <p class="text-xs font-bold text-black mb-2">Pilih Warna</p>
                    @php
                        $palette = [
                            '#F4A6A6', '#F59E0B', '#14532D', '#1E3A8A', '#581C87', '#111111',
                            '#7F1D1D', '#78350F', '#164E63', '#713F12', '#E9D5FF', '#6B7280',
                        ];
                    @endphp
                    <div class="grid grid-cols-6 gap-2.5 w-fit">
                        @foreach ($palette as $idx => $hex)
                            <button type="button"
                                    onclick="pickCustomColor('{{ $hex }}', this)"
                                    style="background-color: {{ $hex }}"
                                    class="custom-color-dot w-7 h-7 rounded-full border border-stone-300 transition {{ $idx === 6 ? 'ring-2 ring-offset-2 ring-marunFigma' : '' }}">
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="fabric-notes" class="block text-xs font-bold text-black mb-1.5">Detail Bahan</label>
                    <textarea id="fabric-notes"
                              rows="2"
                              placeholder="Tulis detail bahan dan warna (Optional)"
                              class="w-full border border-marunFigma/70 rounded-xl p-3 text-xs text-black placeholder-stone-400 focus:outline-none focus:border-marunFigma"></textarea>
                </div>

                <div class="pt-1 flex justify-center">
                    <button type="button"
                            onclick="goToStep(3)"
                            class="bg-marunFigma hover:bg-marunHover text-white text-[11px] font-bold tracking-wide px-8 py-2.5 rounded-full transition">
                        LANJUT KE UKURAN
                    </button>
                </div>
            </div>

            {{-- ==================== STEP 3: UKURAN ==================== --}}
            <div id="step-3" class="step-panel hidden space-y-4">
                <p class="text-xs font-bold text-black">Pilih Metode Ukuran</p>

                <div class="border border-marunFigma/70 rounded-xl p-3.5">
                    <p class="text-xs font-bold text-black mb-2.5">Ukuran Standart</p>
                    <div class="grid grid-cols-5 gap-2 mb-3">
                        @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $sz)
                            <button type="button"
                                    onclick="pickStandardSize('{{ $sz }}', this)"
                                    class="std-size-btn py-1.5 rounded text-xs font-bold border transition {{ $sz === 'L' ? 'bg-marunFigma text-white border-marunFigma' : 'bg-white text-black border-stone-400' }}">
                                {{ $sz }}
                            </button>
                        @endforeach
                    </div>
                    <p id="std-size-info" class="text-[11px] text-stone-700">
                        Lingkar dada : 96 cm, panjang : 135 cm
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold text-black mb-2">Ukuran Kustom</p>
                    <div class="space-y-2">
                        <input id="m-tinggi" type="text" placeholder="Tinggi Badan ( Cm )" class="w-full border border-marunFigma/70 rounded-md px-3 py-1.5 text-xs text-black placeholder-stone-400 focus:outline-none">
                        <input id="m-dada" type="text" placeholder="Lingkar Dada ( Cm )" class="w-full border border-marunFigma/70 rounded-md px-3 py-1.5 text-xs text-black placeholder-stone-400 focus:outline-none">
                        <input id="m-pinggang" type="text" placeholder="Lingkar Pinggang ( Cm )" class="w-full border border-marunFigma/70 rounded-md px-3 py-1.5 text-xs text-black placeholder-stone-400 focus:outline-none">
                        <input id="m-pinggul" type="text" placeholder="Lingkar Pinggul ( Cm )" class="w-full border border-marunFigma/70 rounded-md px-3 py-1.5 text-xs text-black placeholder-stone-400 focus:outline-none">
                        <input id="m-tangan" type="text" placeholder="Panjang Tangan ( Cm )" class="w-full border border-marunFigma/70 rounded-md px-3 py-1.5 text-xs text-black placeholder-stone-400 focus:outline-none">
                    </div>
                </div>

                <div class="pt-2 flex justify-center">
                    <button type="button"
                            onclick="startEstimateAndGoStep4()"
                            class="bg-marunFigma hover:bg-marunHover text-white text-[11px] font-bold tracking-wide px-9 py-2.5 rounded-full transition">
                        LIHAT HASIL
                    </button>
                </div>
            </div>

            {{-- ==================== STEP 4: KONFIRMASI ==================== --}}
            <form id="step-4"
                  method="POST"
                  action="{{ route('kustom.checkout') }}"
                  enctype="multipart/form-data"
                  class="step-panel hidden space-y-3.5">
                @csrf
                <input type="hidden" id="out-title" name="title" value="{{ $defaultRefTitle }}">
                <input type="hidden" id="out-category" name="category" value="Gaun / Dress">
                <input type="hidden" id="out-fabric" name="fabric" value="{{ $initialFabric['name'] }}">
                <input type="hidden" id="out-color" name="color" value="#7F1D1D">
                <input type="hidden" id="out-size" name="size_summary" value="Ukuran L (96 cm / 135 cm)">
                <input type="hidden" id="out-notes" name="notes" value="">
                <input type="hidden" id="out-total" name="total" value="350000">
                <input type="hidden" id="out-image" name="image" value="{{ $defaultRefImg }}">

                {{-- Ringkasan Pesanan --}}
                <div>
                    <p class="text-xs font-bold text-black mb-1.5">Ringkasan Pesanan</p>
                    <div class="border border-marunFigma/70 rounded-xl p-3">
                        <div class="flex gap-3">
                            <img id="sum-img"
                                 src="{{ $defaultRefImg }}"
                                 onerror="this.onerror=null; this.src='{{ $defaultRefImg }}';"
                                 alt="Ringkasan"
                                 class="w-16 h-20 rounded-lg object-cover shrink-0 bg-stone-100">
                            <div class="text-[11px] leading-snug text-stone-800 min-w-0">
                                <p id="sum-title" class="font-bold text-xs text-black">{{ $defaultRefTitle }}</p>
                                <p id="sum-fabric" class="mt-0.5">{{ $initialFabric['name'] }} | {{ number_format($initialFabric['rate'], 0, ',', '.') }}/m |</p>
                                <p id="sum-size">Size L (Lingkar dada : 96 cm, panjang : 135 cm)</p>
                                <p id="sum-notes" class="text-stone-600 truncate">Detail : Sesuai referensi kustom</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between border-t border-stone-200 mt-2.5 pt-2 text-xs font-bold text-black">
                            <span>Total</span>
                            <span id="sum-item-total">Rp. 812.000</span>
                        </div>
                    </div>
                </div>

                {{-- Alamat Pengiriman --}}
                <div>
                    <p class="text-xs font-bold text-black mb-1.5">Alamat Pengiriman</p>
                    <div class="border border-marunFigma/70 rounded-xl p-3 flex items-start gap-3">
                        <div class="w-9 h-9 rounded-full bg-kremFigma flex items-center justify-center text-marunFigma shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="text-[11px] leading-snug text-stone-800">
                            <p><span class="font-semibold">Penerima :</span> {{ $recipientName }}</p>
                            <p><span class="font-semibold">No Hp :</span> {{ $recipientPhone }}</p>
                            <p><span class="font-semibold">Alamat Lengkap :</span> {{ $recipientAddress }}</p>
                        </div>
                    </div>
                </div>

                {{-- Rincian Biaya --}}
                <div>
                    <p class="text-xs font-bold text-black mb-1.5">Rincian Biaya</p>
                    <div class="border border-marunFigma/70 rounded-xl p-3 text-[11px] space-y-1 text-stone-800">
                        <div class="flex justify-between">
                            <span id="label-fabric-cost">Biaya bahan :</span>
                            <span id="cost-fabric" class="font-semibold text-black">Rp. 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Estimasi jasa jahit :</span>
                            <span id="cost-tailor" class="font-semibold text-black">Rp. 300.000</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pola custom :</span>
                            <span id="cost-pattern" class="font-semibold text-black">Rp. 50.000</span>
                        </div>
                        <div class="flex justify-between border-t border-stone-200 pt-1.5 text-xs font-bold text-black">
                            <span>Total</span>
                            <span id="cost-total">Rp. 350.000</span>
                        </div>
                    </div>
                </div>

                <div class="pt-1 flex justify-center">
                    <button type="submit"
                            class="bg-marunFigma hover:bg-marunHover text-white text-[11px] font-bold tracking-wide px-10 py-2.5 rounded-full transition">
                        Keranjang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let selectedRefSource = 'none';
        let activeRefBtn = null;
        let selectedTitle = @json($defaultRefTitle);
        let selectedImg = @json($defaultRefImg);
        let selectedFallbackImg = @json($defaultRefImg);
        let selectedFabric = @json($initialFabric['name']);
        let selectedFabricRate = @json($initialFabric['rate']);
        let selectedColor = '#7F1D1D';
        let selectedStdSize = 'L';
        let meterManuallyChanged = false;

        const sizeSpecs = {
            'S': 'Lingkar dada : 86 cm, panjang : 130 cm',
            'M': 'Lingkar dada : 92 cm, panjang : 132 cm',
            'L': 'Lingkar dada : 96 cm, panjang : 135 cm',
            'XL': 'Lingkar dada : 102 cm, panjang : 138 cm',
            'XXL': 'Lingkar dada : 108 cm, panjang : 140 cm',
        };

        const tailorByCategory = {
            'Kemeja / Atasan': 200000,
            'Gaun / Dress': 300000,
            'Setelan / Celana': 350000,
            'Kebaya / Busana Pesta': 500000,
        };

        const metersBySize = {
            'S': 1.5,
            'M': 2.0,
            'L': 2.2,
            'XL': 2.5,
            'XXL': 3.0,
        };

        const categoryMeterDelta = {
            'Kemeja / Atasan': -0.5,
            'Setelan / Celana': 0.3,
            'Gaun / Dress': 0,
            'Kebaya / Busana Pesta': 0.5,
        };

        document.getElementById('fabric-meters').addEventListener('change', function () {
            meterManuallyChanged = true;
        });

        function computeRecommendedMeters() {
            const category = document.getElementById('design-category').value;
            const tinggi = document.getElementById('m-tinggi').value.trim();
            const dada = document.getElementById('m-dada').value.trim();
            const pinggang = document.getElementById('m-pinggang').value.trim();
            const pinggul = document.getElementById('m-pinggul').value.trim();
            const tangan = document.getElementById('m-tangan').value.trim();
            const hasCustomMeasure = Boolean(tinggi || dada || pinggang || pinggul || tangan);

            let baseMeters = hasCustomMeasure ? 2.5 : (metersBySize[selectedStdSize] ?? 2.2);
            const delta = categoryMeterDelta[category] ?? 0;
            let totalMeters = Math.max(1.5, Math.min(3.5, Number((baseMeters + delta).toFixed(1))));

            const allowed = [1.5, 2, 2.2, 2.5, 3, 3.5];
            return allowed.reduce((prev, curr) =>
                Math.abs(curr - totalMeters) < Math.abs(prev - totalMeters) ? curr : prev
            );
        }

        function syncRecommendedMeters() {
            const rec = computeRecommendedMeters();
            document.getElementById('meter-hint').textContent = `Saran: ${rec} m`;
            if (!meterManuallyChanged) {
                document.getElementById('fabric-meters').value = String(rec);
            }
        }

        function formatRp(num) {
            return 'Rp. ' + Number(num).toLocaleString('id-ID');
        }

        function goToStep(step) {
            currentStep = step;
            document.querySelectorAll('.step-panel').forEach(p => p.classList.add('hidden'));
            document.getElementById('step-' + step).classList.remove('hidden');

            for (let i = 1; i <= 4; i++) {
                const circle = document.getElementById('step-circle-' + i);
                const label = document.getElementById('step-label-' + i);
                if (i <= step) {
                    circle.classList.remove('bg-stone-300', 'text-stone-700');
                    circle.classList.add('bg-marunFigma', 'text-white');
                    label.classList.remove('text-stone-500');
                    label.classList.add('font-bold', 'text-black');
                } else {
                    circle.classList.remove('bg-marunFigma', 'text-white');
                    circle.classList.add('bg-stone-300', 'text-stone-700');
                    label.classList.remove('font-bold', 'text-black');
                    label.classList.add('text-stone-500');
                }
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function handleBackStep() {
            if (currentStep > 1) {
                goToStep(currentStep - 1);
            } else {
                window.location.href = "{{ route('dashboard') }}";
            }
        }

        function clearCatalogSelection() {
            document.querySelectorAll('.ref-thumb').forEach(el => {
                el.classList.remove('border-marunFigma');
                el.classList.add('border-transparent');
            });
        }

        function resetRefToDefault() {
            selectedRefSource = 'none';
            activeRefBtn = null;
            selectedTitle = @json($defaultRefTitle);
            selectedImg = @json($defaultRefImg);
            selectedFallbackImg = @json($defaultRefImg);
            document.getElementById('out-image').value = selectedImg;
            clearCatalogSelection();
        }

        function handleFileChange(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                clearCatalogSelection();
                activeRefBtn = null;
                selectedRefSource = 'upload';
                selectedTitle = 'Kustom ' + file.name.replace(/\.[^/.]+$/, '');
                document.getElementById('upload-label').innerHTML =
                    `<span class="font-semibold text-marunFigma">${file.name}</span><br><span class="text-[10px] text-stone-500">Siap dipakai sebagai referensi</span>`;

                const reader = new FileReader();
                reader.onload = function (e) {
                    selectedImg = e.target.result;
                    selectedFallbackImg = @json($defaultRefImg);
                    const outImg = document.getElementById('out-image');
                    if (outImg && String(selectedImg).length <= 250) {
                        outImg.value = selectedImg;
                    }
                };
                reader.readAsDataURL(file);
            } else if (selectedRefSource === 'upload') {
                document.getElementById('upload-label').innerHTML =
                    `Unggah gambar atau pilih dari galeri<br><span class="text-[10px] text-stone-500">(PNG, JPG atau 5 MB)</span>`;
                resetRefToDefault();
            }
        }

        function pickRefDesign(title, imgUrl, fallbackUrl, btn) {
            if (selectedRefSource === 'catalog' && activeRefBtn === btn) {
                resetRefToDefault();
                return;
            }

            const fileInput = document.getElementById('design-file');
            if (fileInput) {
                fileInput.value = '';
                document.getElementById('upload-label').innerHTML =
                    `Unggah gambar atau pilih dari galeri<br><span class="text-[10px] text-stone-500">(PNG, JPG atau 5 MB)</span>`;
            }

            selectedRefSource = 'catalog';
            activeRefBtn = btn;
            selectedTitle = title;
            selectedImg = imgUrl;
            selectedFallbackImg = fallbackUrl || @json($defaultRefImg);
            document.getElementById('out-image').value = selectedImg;

            clearCatalogSelection();
            btn.classList.remove('border-transparent');
            btn.classList.add('border-marunFigma');
        }

        function pickFabric(name, rate, btn) {
            selectedFabric = name;
            selectedFabricRate = rate;
            document.querySelectorAll('.fabric-card').forEach(el => {
                el.classList.remove('border-marunFigma');
                el.classList.add('border-transparent');
            });
            btn.classList.remove('border-transparent');
            btn.classList.add('border-marunFigma');
        }

        function pickCustomColor(hex, btn) {
            selectedColor = hex;
            document.querySelectorAll('.custom-color-dot').forEach(el => {
                el.classList.remove('ring-2', 'ring-offset-2', 'ring-marunFigma');
            });
            btn.classList.add('ring-2', 'ring-offset-2', 'ring-marunFigma');
        }

        function pickStandardSize(sz, btn) {
            selectedStdSize = sz;
            document.querySelectorAll('.std-size-btn').forEach(el => {
                el.classList.remove('bg-marunFigma', 'text-white', 'border-marunFigma');
                el.classList.add('bg-white', 'text-black', 'border-stone-400');
            });
            btn.classList.remove('bg-white', 'text-black', 'border-stone-400');
            btn.classList.add('bg-marunFigma', 'text-white', 'border-marunFigma');
            document.getElementById('std-size-info').textContent = sizeSpecs[sz] || sizeSpecs['L'];
            syncRecommendedMeters();
        }

        function startEstimateAndGoStep4() {
            const loading = document.getElementById('loading-screen');
            loading.classList.remove('hidden');

            syncRecommendedMeters();

            const category = document.getElementById('design-category').value;
            const tinggi = document.getElementById('m-tinggi').value.trim();
            const dada = document.getElementById('m-dada').value.trim();
            const pinggang = document.getElementById('m-pinggang').value.trim();
            const pinggul = document.getElementById('m-pinggul').value.trim();
            const tangan = document.getElementById('m-tangan').value.trim();

            const hasCustomMeasure = Boolean(tinggi || dada || pinggang || pinggul || tangan);
            const fabricMeters = parseFloat(document.getElementById('fabric-meters').value) || 2.2;

            // 1. Biaya jasa jahit berdasarkan kategori
            const tailorCost = tailorByCategory[category] ?? 300000;

            // 2. Biaya pola berdasarkan metode ukuran (standar vs kustom)
            const patternCost = hasCustomMeasure ? 75000 : 50000;

            // 3. Biaya bahan berdasarkan harga/m x panjang kain (meter)
            const fabricCost = Math.round(selectedFabricRate * fabricMeters);

            const totalCost = tailorCost + patternCost + fabricCost;

            const sizeSummary = hasCustomMeasure
                ? `Kustom (LD:${dada || '-'} / LP:${pinggang || '-'} / Pjg:${tinggi || '-'} cm)`
                : `Size ${selectedStdSize} (${sizeSpecs[selectedStdSize]})`;

            const notes = (
                document.getElementById('design-notes').value.trim() ||
                document.getElementById('fabric-notes').value.trim() ||
                'Sesuai referensi kustom'
            );

            setTimeout(() => {
                const sumImgEl = document.getElementById('sum-img');
                sumImgEl.onerror = function () {
                    this.onerror = null;
                    this.src = selectedFallbackImg;
                };
                sumImgEl.src = selectedImg;

                document.getElementById('sum-title').textContent = selectedTitle;
                document.getElementById('sum-fabric').textContent = `${selectedFabric} | ${Number(selectedFabricRate).toLocaleString('id-ID')}/m (${fabricMeters}m) |`;
                document.getElementById('sum-size').textContent = sizeSummary;
                document.getElementById('sum-notes').textContent = `Detail : ${notes}`;
                document.getElementById('sum-item-total').textContent = formatRp(totalCost);

                document.getElementById('label-fabric-cost').textContent = `Biaya bahan (${fabricMeters}m) :`;
                document.getElementById('cost-fabric').textContent = formatRp(fabricCost);
                document.getElementById('cost-tailor').textContent = formatRp(tailorCost);
                document.getElementById('cost-pattern').textContent = formatRp(patternCost);
                document.getElementById('cost-total').textContent = formatRp(totalCost);

                document.getElementById('out-title').value = selectedTitle;
                document.getElementById('out-category').value = category;
                document.getElementById('out-fabric').value = selectedFabric;
                document.getElementById('out-color').value = selectedColor;
                document.getElementById('out-size').value = sizeSummary;
                document.getElementById('out-notes').value = notes;
                document.getElementById('out-total').value = totalCost;
                if (String(selectedImg).length <= 250) {
                    document.getElementById('out-image').value = selectedImg;
                }

                loading.classList.add('hidden');
                goToStep(4);
            }, 900);
        }
    </script>
</body>
</html>