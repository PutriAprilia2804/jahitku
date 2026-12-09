<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Ulasan - JahitKu</title>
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

        {{-- Popup "Terimakasih atas ulasan anda..." --}}
        @if (session('review_thanks'))
            <div onclick="this.remove()"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/20 px-6">
                <div onclick="event.stopPropagation()"
                     class="w-full max-w-[320px] bg-notifPink border-2 border-marunFigma rounded-2xl px-5 py-5 text-center shadow-2xl">
                    <div class="text-2xl mb-1.5">📒</div>
                    <p class="text-xs font-bold text-black">{{ session('review_thanks') }}</p>
                    <a href="{{ route('ulasan') }}"
                       class="inline-block mt-3 bg-marunFigma text-white text-[10px] font-bold px-4 py-1.5 rounded-full">
                        Lihat Daftar Ulasan
                    </a>
                </div>
            </div>
        @endif

        <div class="px-4 pt-4">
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

            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-5">
                <a href="{{ route('ulasan') }}" aria-label="Kembali" class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">BERI ULASAN</h1>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-notifPink border border-marunFigma/50 px-3 py-2 text-[11px] text-black">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('beri.ulasan.simpan') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" id="rating-input" name="rating" value="5">

                <div class="text-center">
                    <p class="text-xs font-bold text-black leading-snug">
                        Bagaimana Pengalaman Belanjamu di<br>
                        {{ $storeName ?? 'JAHITKU Official' }} ?
                    </p>

                    <div class="flex items-center justify-center gap-1.5 mt-3" id="star-group">
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button"
                                    onclick="setStar({{ $i }})"
                                    class="star-btn text-2xl text-amber-400 leading-none">★</button>
                        @endfor
                    </div>
                    <p id="rating-label" class="text-[11px] font-bold text-black mt-1">5.0 / 5.0</p>
                </div>

                <div>
                    <label for="comment-box" class="block text-xs font-bold text-black mb-1.5">Tulis Ulasan (Opsional) :</label>
                    <textarea id="comment-box"
                              name="comment"
                              rows="4"
                              placeholder="Tulis Ulasan"
                              class="w-full border border-marunFigma/70 rounded-md p-3 text-xs text-black placeholder-stone-400 focus:outline-none focus:border-marunFigma"></textarea>
                </div>

                <div>
                    <label for="review-photos"
                           class="block border border-dashed border-marunFigma/70 rounded-xl py-3 px-3 text-center cursor-pointer hover:bg-kremFigma/30 transition">
                        <div class="flex justify-center text-marunFigma mb-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p id="review-photo-label" class="text-[11px] font-semibold text-black">
                            Tambah Foto Hasil / Produk (Opsional)
                        </p>
                        <p class="text-[10px] text-stone-500 mt-0.5">Maksimal 3 foto (JPG, PNG, maks. 5 MB)</p>
                        <input id="review-photos"
                               name="photos[]"
                               type="file"
                               accept="image/png,image/jpeg"
                               multiple
                               class="hidden"
                               onchange="handleReviewPhotos(this)">
                    </label>

                    <div id="review-photo-preview" class="mt-2 grid grid-cols-3 gap-2"></div>
                </div>

                <div class="flex justify-center pt-1">
                    <button type="submit"
                            class="w-40 bg-marunFigma hover:bg-marunHover text-white text-xs font-bold py-2.5 rounded-full transition">
                        KIRIM
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function setStar(val) {
            document.getElementById('rating-input').value = val;
            document.getElementById('rating-label').textContent = val.toFixed(1) + ' / 5.0';
            document.querySelectorAll('.star-btn').forEach((btn, idx) => {
                btn.classList.toggle('text-amber-400', idx < val);
                btn.classList.toggle('text-stone-300', idx >= val);
            });
        }

        function handleReviewPhotos(input) {
            const preview = document.getElementById('review-photo-preview');
            const label = document.getElementById('review-photo-label');
            preview.innerHTML = '';

            if (!input.files || input.files.length === 0) {
                label.textContent = 'Tambah Foto Hasil / Produk (Opsional)';
                return;
            }

            const files = Array.from(input.files).slice(0, 3);
            label.textContent = files.length + ' foto dipilih';

            files.forEach(file => {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                img.className = 'w-full h-20 object-cover rounded-lg border border-marunFigma/30 bg-stone-100';
                preview.appendChild(img);
            });
        }
    </script>
</body>
</html>