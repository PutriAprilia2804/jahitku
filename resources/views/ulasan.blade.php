@php
    $reviewList = $reviews ?? [];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan - JahitKu</title>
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

            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-3.5">
                <a href="{{ route('akun') }}" aria-label="Kembali" class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">ULASAN</h1>
            </div>

            {{-- Ringkasan Produk --}}
            <div class="flex items-center gap-3 mb-3">
                <img src="{{ $productImage }}" alt="{{ $productName }}" class="w-16 h-16 rounded-lg object-cover bg-stone-100">
                <div>
                    <p class="text-xs font-bold text-black">{{ $productName }}</p>
                    <p class="text-xs font-bold text-black mt-0.5">Rp {{ number_format((int) $productPrice, 0, ',', '.') }}</p>
                    <p class="text-[10px] text-stone-600 mt-0.5">
                        <span class="text-amber-400">★</span> 4.9 / 5.0 <span class="text-stone-400">(120 ulasan)</span>
                    </p>
                </div>
            </div>

            {{-- Tab Filter Semua & Foto --}}
            <div class="flex items-center gap-2 mb-3">
                <button type="button"
                        onclick="filterReviews('all', this)"
                        class="rev-tab bg-marunFigma text-white text-[10px] font-bold px-3.5 py-1 rounded-md">
                    Semua
                </button>
                <button type="button"
                        onclick="filterReviews('photo', this)"
                        class="rev-tab bg-white text-black border border-stone-400 text-[10px] font-semibold px-3.5 py-1 rounded-md">
                    Foto
                </button>
            </div>

            {{-- Daftar Ulasan --}}
            <div class="space-y-2.5 mb-4">
                @foreach ($reviewList as $rev)
                    <div class="rev-card border border-marunFigma/60 rounded-xl p-3" data-has-photo="{{ !empty($rev['has_photo']) ? '1' : '0' }}">
                        <div class="flex items-center gap-2 pb-1.5 border-b border-stone-200">
                            <span class="w-5 h-5 rounded-full bg-rose-100 text-marunFigma text-[10px] font-bold flex items-center justify-center">
                                {{ strtoupper(substr($rev['author'], 0, 1)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-[11px] font-bold text-black leading-tight">{{ $rev['author'] }}</p>
                                <p class="text-[9px] text-stone-500">{{ $rev['time'] }}</p>
                            </div>
                        </div>

                        <div class="text-amber-400 text-xs mt-1.5">
                            {{ str_repeat('★', (int) ($rev['rating'] ?? 5)) }}
                        </div>
                        <p class="text-[11px] text-black mt-1 leading-snug">{{ $rev['comment'] }}</p>

                        @if (!empty($rev['photos']))
                            <div class="flex items-center gap-2 mt-2">
                                @foreach ($rev['photos'] as $ph)
                                    <img src="{{ $ph }}" alt="Foto ulasan" class="w-12 h-12 rounded object-cover">
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="flex justify-center">
                <a href="{{ route('beri.ulasan') }}"
                   class="w-44 text-center bg-marunFigma hover:bg-marunHover text-white text-xs font-bold py-2.5 rounded-full transition">
                    Tulis Ulasan
                </a>
            </div>
        </div>
    </div>

    <script>
        function filterReviews(mode, btn) {
            document.querySelectorAll('.rev-tab').forEach(t => {
                t.classList.remove('bg-marunFigma', 'text-white', 'font-bold');
                t.classList.add('bg-white', 'text-black', 'border', 'border-stone-400', 'font-semibold');
            });
            btn.classList.remove('bg-white', 'text-black', 'border', 'border-stone-400', 'font-semibold');
            btn.classList.add('bg-marunFigma', 'text-white', 'font-bold');

            document.querySelectorAll('.rev-card').forEach(card => {
                const hasPhoto = card.getAttribute('data-has-photo') === '1';
                card.style.display = (mode === 'all' || hasPhoto) ? '' : 'none';
            });
        }
    </script>
</body>
</html>