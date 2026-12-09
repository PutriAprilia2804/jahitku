<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permak Pakaian - JahitKu</title>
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

        {{-- ================= NOTIFIKASI BERHASIL ================= --}}
        @if (session('notif_permak'))
            <div onclick="this.remove()"
                 class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-[86%] max-w-[360px] bg-notifPink border-2 border-marunFigma rounded-2xl px-4 py-3.5 text-center shadow-2xl cursor-pointer">
                <p class="text-xs font-bold text-black">{{ session('notif_permak') }}</p>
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

            {{-- Judul Pill "PERMAK PAKAIAN" --}}
            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-4">
                <a href="{{ route('dashboard') }}" aria-label="Kembali" class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">PERMAK PAKAIAN</h1>
            </div>

            <form method="POST" action="{{ route('permak.submit') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" id="service-name" name="service_name" value="Ubah Ukuran">
                <input type="hidden" id="service-price" name="service_price" value="25000">
                <input type="hidden" id="garment-type" name="garment_type" value="Atasan">
                <input type="hidden" id="garment-image" name="image" value="{{ asset('images/product/kemeja-linen.jpg') }}">
                <input type="hidden" id="delivery-method" name="delivery_method" value="Antar ke toko">

                {{-- 1. Pilih Layanan Permak (2x2) --}}
                <div>
                    <p class="text-xs font-bold text-black mb-2">Pilih Layanan Permak</p>
                    @php
                        $services = [
                            ['name' => 'Ubah Ukuran', 'price' => 25000, 'icon' => 'needle'],
                            ['name' => 'Perbaikan', 'price' => 20000, 'icon' => 'spool'],
                            ['name' => 'Ganti resleting', 'price' => 20000, 'icon' => 'zipper'],
                            ['name' => 'Ganti Kancing', 'price' => 10000, 'icon' => 'button'],
                        ];
                    @endphp
                    <div class="grid grid-cols-2 gap-2.5">
                        @foreach ($services as $idx => $srv)
                            <button type="button"
                                    onclick="pickService('{{ $srv['name'] }}', {{ $srv['price'] }}, this)"
                                    class="service-card flex items-center gap-2.5 bg-kremFigma rounded-xl p-2.5 text-left border-2 transition {{ $idx === 0 ? 'border-marunFigma shadow-sm' : 'border-marunFigma/30 hover:border-marunFigma/70' }}">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center text-marunFigma shrink-0">
                                    @if ($srv['icon'] === 'needle')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 4l5 5M4 20L17.5 6.5a2.121 2.121 0 10-3-3L1 17l-1 4 4-1z"/>
                                        </svg>
                                    @elseif ($srv['icon'] === 'spool')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 5h12M6 9h12M6 13h12M6 17h12M8 3v18M16 3v18"/>
                                        </svg>
                                    @elseif ($srv['icon'] === 'zipper')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m-3-14h6m-6 4h6m-3 4v4"/>
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="8"/>
                                            <circle cx="10" cy="10" r="1" fill="currentColor"/>
                                            <circle cx="14" cy="10" r="1" fill="currentColor"/>
                                            <circle cx="10" cy="14" r="1" fill="currentColor"/>
                                            <circle cx="14" cy="14" r="1" fill="currentColor"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="leading-tight">
                                    <p class="text-[11px] font-bold text-black">{{ $srv['name'] }}</p>
                                    <p class="text-[10px] text-stone-700 mt-0.5">Rp {{ number_format($srv['price'], 0, ',', '.') }}</p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- 2. Pilih Jenis Pakaian (4 Kotak) --}}
                <div>
                    <p class="text-xs font-bold text-black mb-2">Pilih Jenis Pakaian</p>
                    @php
                        $garments = [
                            ['name' => 'Atasan', 'img' => asset('images/product/kemeja-linen.jpg')],
                            ['name' => 'Rok', 'img' => asset('images/product/rok-plisket.jpg')],
                            ['name' => 'Celana', 'img' => asset('images/product/outer-linen.jpg')],
                            ['name' => 'Dress', 'img' => asset('images/product/dress-a-line.jpg')],
                        ];
                    @endphp
                    <div class="grid grid-cols-4 gap-2">
                        @foreach ($garments as $idx => $grm)
                            <button type="button"
                                    onclick="pickGarment('{{ $grm['name'] }}', '{{ $grm['img'] }}', this)"
                                    class="garment-card bg-kremFigma rounded-xl py-2 px-1 flex flex-col items-center justify-center border-2 transition {{ $idx === 0 ? 'border-marunFigma shadow-sm' : 'border-marunFigma/30 hover:border-marunFigma/70' }}">
                                <svg class="w-6 h-6 text-black mb-1" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    @if ($grm['name'] === 'Atasan')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 5l4 3 4-3 4 3-2 4-2-1v9H8v-9l-2 1-2-4 4-3z"/>
                                    @elseif ($grm['name'] === 'Rok')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 5h8l3 14H5L8 5zm2 0v3m4-3v3"/>
                                    @elseif ($grm['name'] === 'Celana')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 4h10l1 16h-4l-2-9-2 9H6L7 4z"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 4h4l-1 4 4 4-2 8H9l-2-8 4-4-1-4z"/>
                                    @endif
                                </svg>
                                <span class="text-[10px] font-semibold text-black">{{ $grm['name'] }}</span>
                            </button>
                        @endforeach
                    </div>

                    {{-- Preview Gambar Otomatis / Upload --}}
                    <div class="mt-2.5 flex items-center gap-2.5 border border-marunFigma/25 rounded-xl p-2 bg-stone-50/70">
                        <img id="permak-preview-img"
                             src="{{ asset('images/product/kemeja-linen.jpg') }}"
                             onerror="this.onerror=null; this.src='{{ asset('images/product/dress-a-line.jpg') }}';"
                             alt="Preview Pakaian Permak"
                             class="w-11 h-14 rounded-lg object-cover bg-stone-200 shrink-0">
                        <div class="min-w-0">
                            <p id="permak-preview-title" class="text-[11px] font-bold text-black truncate">
                                Referensi: Atasan
                            </p>
                            <p id="permak-preview-sub" class="text-[10px] text-stone-600 truncate">
                                Gambar default otomatis dipakai jika tidak upload
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 3. Keluhan / Catatan --}}
                <div>
                    <label for="permak-notes" class="block text-xs font-bold text-black mb-1.5">Keluhan / Catatan</label>
                    <textarea id="permak-notes"
                              name="notes"
                              rows="3"
                              placeholder="Tulis detail keluhan dan catatan"
                              class="w-full border border-marunFigma/70 rounded-2xl p-3 text-xs text-black placeholder-stone-400 focus:outline-none focus:border-marunFigma"></textarea>
                </div>

                {{-- 4. Unggah Gambar --}}
                <div>
                    <label for="permak-image"
                           class="block border border-marunFigma/70 rounded-2xl py-4 px-3 text-center cursor-pointer hover:bg-kremFigma/25 transition">
                        <div class="flex justify-center text-marunFigma mb-1">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p id="permak-file-label" class="text-[11px] font-medium text-stone-700">
                            Unggah gambar atau pilih dari galeri
                        </p>
                        <p class="text-[9px] text-stone-500 mt-0.5">(PNG, JPG atau 5 MB)</p>
                        <input id="permak-image"
                               name="permak_image"
                               type="file"
                               accept="image/png,image/jpeg"
                               class="hidden"
                               onchange="handlePermakFile(this)">
                    </label>
                </div>

                {{-- 5. Cara Mengirim Pakaian & Detail Alamat --}}
                <div class="space-y-2">
                    <p class="text-xs font-bold text-black">Cara Mengirim Pakaian</p>

                    <button type="button"
                            onclick="pickDelivery('Antar ke toko', this)"
                            class="delivery-btn w-full flex items-center gap-2.5 border border-marunFigma/70 rounded-xl px-3 py-2 text-left text-xs font-medium text-black bg-kremFigma/35">
                        <span class="w-4 h-4 rounded-full border border-black flex items-center justify-center text-[10px]">✓</span>
                        <span>Antar ke toko</span>
                    </button>

                    <button type="button"
                            onclick="pickDelivery('Jemput ke rumah', this)"
                            class="delivery-btn w-full flex items-center gap-2.5 border border-marunFigma/70 rounded-xl px-3 py-2 text-left text-xs font-medium text-black bg-white">
                        <span class="w-4 h-4 rounded-full border border-black flex items-center justify-center text-[10px]">✓</span>
                        <span>Jemput ke rumah</span>
                    </button>

                    <textarea id="permak-address"
                              name="address"
                              rows="2"
                              placeholder="Tulis detail&#10;Alamat"
                              class="w-full border border-marunFigma/70 rounded-xl p-2.5 text-xs text-black placeholder-stone-400 focus:outline-none focus:border-marunFigma">{{ $defaultAddress }}</textarea>
                </div>

                {{-- Estimasi & Tombol LANJUT --}}
                <div class="pt-1 text-center">
                    <p id="permak-estimate" class="text-[11px] font-semibold text-marunFigma mb-2.5">
                        Estimasi biaya: Rp 25.000
                    </p>
                    <button type="submit"
                            class="bg-marunFigma hover:bg-marunHover text-white text-[11px] font-bold tracking-wider px-10 py-2.5 rounded-full transition">
                        LANJUT
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let baseServicePrice = 25000;
        let pickupFee = 0;
        let selectedGarment = 'Atasan';
        let selectedGarmentImg = @json(asset('images/product/kemeja-linen.jpg'));
        let hasUploadedFile = false;

        function updateEstimateText() {
            const total = baseServicePrice + pickupFee;
            document.getElementById('permak-estimate').textContent =
                'Estimasi biaya: Rp ' + total.toLocaleString('id-ID') + (pickupFee > 0 ? ' (termasuk jemput Rp 15.000)' : '');
        }

        function pickService(name, price, btn) {
            baseServicePrice = price;
            document.getElementById('service-name').value = name;
            document.getElementById('service-price').value = price;

            document.querySelectorAll('.service-card').forEach(el => {
                el.classList.remove('border-marunFigma', 'shadow-sm');
                el.classList.add('border-marunFigma/30');
            });
            btn.classList.remove('border-marunFigma/30');
            btn.classList.add('border-marunFigma', 'shadow-sm');
            updateEstimateText();
        }

        function pickGarment(garment, imgUrl, btn) {
            selectedGarment = garment;
            selectedGarmentImg = imgUrl;
            document.getElementById('garment-type').value = garment;
            document.getElementById('garment-image').value = imgUrl;

            document.querySelectorAll('.garment-card').forEach(el => {
                el.classList.remove('border-marunFigma', 'shadow-sm');
                el.classList.add('border-marunFigma/30');
            });
            btn.classList.remove('border-marunFigma/30');
            btn.classList.add('border-marunFigma', 'shadow-sm');

            if (!hasUploadedFile) {
                document.getElementById('permak-preview-img').src = imgUrl;
                document.getElementById('permak-preview-title').textContent = 'Referensi: ' + garment;
                document.getElementById('permak-preview-sub').textContent = 'Gambar default otomatis dipakai jika tidak upload';
            }
        }

        function pickDelivery(method, btn) {
            document.getElementById('delivery-method').value = method;
            pickupFee = (method === 'Jemput ke rumah') ? 15000 : 0;

            document.querySelectorAll('.delivery-btn').forEach(el => {
                el.classList.remove('bg-kremFigma/35');
                el.classList.add('bg-white');
            });
            btn.classList.remove('bg-white');
            btn.classList.add('bg-kremFigma/35');
            updateEstimateText();
        }

        function handlePermakFile(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                hasUploadedFile = true;
                document.getElementById('permak-file-label').textContent = file.name;
                document.getElementById('permak-preview-img').src = URL.createObjectURL(file);
                document.getElementById('permak-preview-title').textContent = 'Foto Upload: ' + file.name;
                document.getElementById('permak-preview-sub').textContent = 'Akan disimpan ke keranjang saat klik Lanjut';
            } else {
                hasUploadedFile = false;
                document.getElementById('permak-file-label').textContent = 'Unggah gambar atau pilih dari galeri';
                document.getElementById('permak-preview-img').src = selectedGarmentImg;
                document.getElementById('permak-preview-title').textContent = 'Referensi: ' + selectedGarment;
                document.getElementById('permak-preview-sub').textContent = 'Gambar default otomatis dipakai jika tidak upload';
            }
        }
    </script>
</body>
</html>