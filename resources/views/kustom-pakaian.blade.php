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
                        <input id="design-file" type="file" accept="image/png,image/jpeg" class="hidden" onchange="handleFileChange(this)">
                    </label>
                </div>

                <div>
                    <p class="text-xs font-bold text-black mb-2">Atau Pilih dari Katalog</p>
                    @php
                        $refThumbs = [
                            ['title' => 'Gaun Kustom Putih', 'img' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=300&q=80'],
                            ['title' => 'Gaun Kustom Maroon', 'img' => 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=300&q=80'],
                            ['title' => 'Dress Kustom Hijau', 'img' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=300&q=80'],
                            ['title' => 'Dress Kustom Pink', 'img' => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=300&q=80'],
                        ];
                    @endphp
                    <div class="grid grid-cols-4 gap-2">
                        @foreach ($refThumbs as $idx => $thumb)
                            <button type="button"
                                    onclick="pickRefDesign('{{ $thumb['title'] }}', '{{ $thumb['img'] }}', this)"
                                    class="ref-thumb h-16 rounded-lg overflow-hidden border-2 {{ $idx === 1 ? 'border-marunFigma' : 'border-transparent' }} bg-stone-100">
                                <img src="{{ $thumb['img'] }}" alt="{{ $thumb['title'] }}" class="w-full h-full object-cover">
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
                    @php
                        $fabrics = [
                            ['name' => 'Satin Zara Premium', 'rate' => 210000, 'img' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?auto=format&fit=crop&w=300&q=80'],
                            ['name' => 'Katun Toyobo', 'rate' => 140000, 'img' => 'https://images.unsplash.com/photo-1528459801416-a9e53bbf4e17?auto=format&fit=crop&w=300&q=80'],
                            ['name' => 'Brokat', 'rate' => 230000, 'img' => 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?auto=format&fit=crop&w=300&q=80'],
                            ['name' => 'Linen', 'rate' => 160000, 'img' => 'https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?auto=format&fit=crop&w=300&q=80'],
                            ['name' => 'Silk', 'rate' => 250000, 'img' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=300&q=80'],
                            ['name' => 'Organza', 'rate' => 180000, 'img' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=300&q=80'],
                            ['name' => 'Velvet', 'rate' => 220000, 'img' => 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=300&q=80'],
                            ['name' => 'Ceruty', 'rate' => 150000, 'img' => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=300&q=80'],
                        ];
                    @endphp
                    <div class="grid grid-cols-4 gap-2">
                        @foreach ($fabrics as $idx => $fab)
                            <button type="button"
                                    onclick="pickFabric('{{ $fab['name'] }}', {{ $fab['rate'] }}, this)"
                                    class="fabric-card text-left rounded-lg overflow-hidden border-2 {{ $idx === 0 ? 'border-marunFigma' : 'border-transparent' }} bg-stone-50">
                                <img src="{{ $fab['img'] }}" alt="{{ $fab['name'] }}" class="w-full h-14 object-cover">
                                <div class="p-1">
                                    <p class="text-[9px] font-bold text-black truncate">{{ $fab['name'] }}</p>
                                    <p class="text-[8px] text-stone-600">Rp. {{ number_format($fab['rate'], 0, ',', '.') }}/m</p>
                                </div>
                            </button>
                        @endforeach
                    </div>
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
            <form id="step-4" method="POST" action="{{ route('kustom.checkout') }}" class="step-panel hidden space-y-3.5">
                @csrf
                <input type="hidden" id="out-title" name="title" value="Gaun Kustom Maroon">
                <input type="hidden" id="out-category" name="category" value="Gaun / Dress">
                <input type="hidden" id="out-fabric" name="fabric" value="Satin Zara Premium">
                <input type="hidden" id="out-color" name="color" value="#7F1D1D">
                <input type="hidden" id="out-size" name="size_summary" value="Ukuran L (96 cm / 135 cm)">
                <input type="hidden" id="out-notes" name="notes" value="">
                <input type="hidden" id="out-total" name="total" value="1200000">

                {{-- Ringkasan Pesanan --}}
                <div>
                    <p class="text-xs font-bold text-black mb-1.5">Ringkasan Pesanan</p>
                    <div class="border border-marunFigma/70 rounded-xl p-3">
                        <div class="flex gap-3">
                            <img id="sum-img"
                                 src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=300&q=80"
                                 alt="Ringkasan"
                                 class="w-16 h-20 rounded-lg object-cover shrink-0 bg-stone-100">
                            <div class="text-[11px] leading-snug text-stone-800 min-w-0">
                                <p id="sum-title" class="font-bold text-xs text-black">Gaun Kustom Maroon</p>
                                <p id="sum-fabric" class="mt-0.5">Satin Zara Premium | 210.000/m |</p>
                                <p id="sum-size">Kustom (2x2) + Lingkar dada : 96 cm, panjang : 135 cm</p>
                                <p id="sum-notes" class="text-stone-600 truncate">Detail : Jangan terlalu ketat di...</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between border-t border-stone-200 mt-2.5 pt-2 text-xs font-bold text-black">
                            <span>Total</span>
                            <span id="sum-item-total">Rp 1.500.000</span>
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
                            <span>Estimasi jasa jahit :</span>
                            <span id="cost-tailor" class="font-semibold text-black">Rp. 1.000.000</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pola custom :</span>
                            <span id="cost-pattern" class="font-semibold text-black">Rp. 200.000</span>
                        </div>
                        <div class="flex justify-between border-t border-stone-200 pt-1.5 text-xs font-bold text-black">
                            <span>Total</span>
                            <span id="cost-total">Rp. 1.200.000</span>
                        </div>
                    </div>
                </div>

                <div class="pt-1 flex justify-center">
                    <button type="submit"
                            class="bg-marunFigma hover:bg-marunHover text-white text-[11px] font-bold tracking-wide px-10 py-2.5 rounded-full transition">
                        PEMBAYARAN
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let selectedTitle = 'Gaun Kustom Maroon';
        let selectedImg = 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=300&q=80';
        let selectedFabric = 'Satin Zara Premium';
        let selectedFabricRate = 210000;
        let selectedColor = '#7F1D1D';
        let selectedStdSize = 'L';

        const sizeSpecs = {
            'S': 'Lingkar dada : 86 cm, panjang : 130 cm',
            'M': 'Lingkar dada : 92 cm, panjang : 132 cm',
            'L': 'Lingkar dada : 96 cm, panjang : 135 cm',
            'XL': 'Lingkar dada : 102 cm, panjang : 138 cm',
            'XXL': 'Lingkar dada : 108 cm, panjang : 140 cm',
        };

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

        function handleFileChange(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                document.getElementById('upload-label').innerHTML =
                    `<span class="font-semibold text-marunFigma">${file.name}</span><br><span class="text-[10px] text-stone-500">Siap dipakai sebagai referensi</span>`;
                selectedImg = URL.createObjectURL(file);
                selectedTitle = 'Kustom ' + file.name.replace(/\.[^/.]+$/, '');
            }
        }

        function pickRefDesign(title, imgUrl, btn) {
            selectedTitle = title;
            selectedImg = imgUrl;
            document.querySelectorAll('.ref-thumb').forEach(el => {
                el.classList.remove('border-marunFigma');
                el.classList.add('border-transparent');
            });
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
        }

        function startEstimateAndGoStep4() {
            const loading = document.getElementById('loading-screen');
            loading.classList.remove('hidden');

            const customDada = document.getElementById('m-dada').value.trim();
            const customPinggang = document.getElementById('m-pinggang').value.trim();
            const hasCustomMeasure = Boolean(customDada || customPinggang);

            const sizeSummary = hasCustomMeasure
                ? `Kustom (${customDada || '-'} / ${customPinggang || '-'} cm)`
                : `Size ${selectedStdSize} (${sizeSpecs[selectedStdSize]})`;

            const tailorCost = 1000000;
            const patternCost = hasCustomMeasure ? 250000 : 200000;
            const totalCost = tailorCost + patternCost;
            const itemCardTotal = totalCost + (selectedFabricRate * 2);

            const notes = (document.getElementById('design-notes').value.trim() || document.getElementById('fabric-notes').value.trim() || 'Sesuai referensi kustom');

            setTimeout(() => {
                document.getElementById('sum-img').src = selectedImg;
                document.getElementById('sum-title').textContent = selectedTitle;
                document.getElementById('sum-fabric').textContent = `${selectedFabric} | ${Number(selectedFabricRate).toLocaleString('id-ID')}/m |`;
                document.getElementById('sum-size').textContent = sizeSummary;
                document.getElementById('sum-notes').textContent = `Detail : ${notes}`;
                document.getElementById('sum-item-total').textContent = formatRp(itemCardTotal);

                document.getElementById('cost-tailor').textContent = formatRp(tailorCost);
                document.getElementById('cost-pattern').textContent = formatRp(patternCost);
                document.getElementById('cost-total').textContent = formatRp(totalCost);

                document.getElementById('out-title').value = selectedTitle;
                document.getElementById('out-category').value = document.getElementById('design-category').value;
                document.getElementById('out-fabric').value = selectedFabric;
                document.getElementById('out-color').value = selectedColor;
                document.getElementById('out-size').value = sizeSummary;
                document.getElementById('out-notes').value = notes;
                document.getElementById('out-total').value = totalCost;

                loading.classList.add('hidden');
                goToStep(4);
            }, 900);
        }
    </script>
</body>
</html>