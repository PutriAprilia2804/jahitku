@php
    $reviewList = $reviews ?? [];
    $fallbackProdImg = asset('images/product/dress-a-line.jpg');
    $resolvedProdImg = trim((string) ($productImage ?? ''));
    if ($resolvedProdImg === '') {
        $resolvedProdImg = $fallbackProdImg;
    } elseif (!\Illuminate\Support\Str::startsWith($resolvedProdImg, ['http://', 'https://'])) {
        $resolvedProdImg = asset(ltrim($resolvedProdImg, '/'));
    }

    $totalReviews = count($reviewList);
    $avgRating = $totalReviews > 0
        ? number_format(collect($reviewList)->avg(fn ($r) => (float) ($r['rating'] ?? 5)), 1, '.', '')
        : '4.9';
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
                <img src="{{ $resolvedProdImg }}"
                     onerror="this.onerror=null; this.src='{{ $fallbackProdImg }}';"
                     alt="{{ $productName }}"
                     class="w-16 h-16 rounded-lg object-cover bg-stone-100 shrink-0">
                <div>
                    <p class="text-xs font-bold text-black">{{ $productName }}</p>
                    <p class="text-xs font-bold text-black mt-0.5">Rp {{ number_format((int) $productPrice, 0, ',', '.') }}</p>
                    <p class="text-[10px] text-stone-600 mt-0.5">
                        <span class="text-amber-400">★</span> {{ $avgRating }} / 5.0 <span class="text-stone-400">({{ $totalReviews }} ulasan)</span>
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
            <div id="review-list" class="space-y-2.5 mb-4">
                @foreach ($reviewList as $rev)
                    @php
                        $revPhotos = is_array($rev['photos'] ?? null) ? $rev['photos'] : [];
                        $hasPhoto = !empty($rev['has_photo']) || count($revPhotos) > 0;
                    @endphp
                    <div class="rev-card border border-marunFigma/60 rounded-xl p-3" data-has-photo="{{ $hasPhoto ? '1' : '0' }}">
                        <div class="flex items-center gap-2 pb-1.5 border-b border-stone-200">
                            <span class="w-5 h-5 rounded-full bg-rose-100 text-marunFigma text-[10px] font-bold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr((string) ($rev['author'] ?? 'U'), 0, 1)) }}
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

                        @if (!empty($revPhotos))
                            <div class="flex items-center gap-2 mt-2 flex-wrap">
                                @foreach ($revPhotos as $ph)
                                    @php
                                        $phStr = trim((string) $ph);
                                        $phSrc = \Illuminate\Support\Str::startsWith($phStr, ['http://', 'https://'])
                                            ? $phStr
                                            : asset(ltrim($phStr, '/'));
                                    @endphp
                                    <img src="{{ $phSrc }}"
                                         onerror="this.onerror=null; this.src='{{ $fallbackProdImg }}';"
                                         alt="Foto ulasan"
                                         class="w-14 h-14 rounded-lg object-cover border border-marunFigma/20 bg-stone-100">
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach

                <p id="empty-photo-msg" class="hidden text-center text-[11px] text-stone-500 py-6">
                    Belum ada ulasan dengan foto.
                </p>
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

            let visibleCount = 0;
            document.querySelectorAll('.rev-card').forEach(card => {
                const hasPhoto = card.getAttribute('data-has-photo') === '1';
                const show = (mode === 'all') || hasPhoto;
                card.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            const emptyMsg = document.getElementById('empty-photo-msg');
            if (emptyMsg) {
                emptyMsg.classList.toggle('hidden', visibleCount > 0);
            }
        }
    </script>
</body>
</html>