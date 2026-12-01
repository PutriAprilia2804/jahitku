@php
    $notifList = $notifications ?? [];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - JahitKu</title>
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

        {{-- ================= KONTEN UTAMA NOTIFIKASI ================= --}}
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

            {{-- Judul Pill "NOTIFIKASI" --}}
            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-3.5">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"
                   aria-label="Kembali"
                   class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">NOTIFIKASI</h1>
            </div>

            {{-- Tab Filter: Semua & Pesanan --}}
            <div class="flex items-center gap-2 mb-3.5">
                <button type="button"
                        onclick="filterNotif('semua', this)"
                        class="notif-tab bg-marunFigma text-white text-[11px] font-bold px-4 py-1 rounded-md transition">
                    Semua
                </button>
                <button type="button"
                        onclick="filterNotif('pesanan', this)"
                        class="notif-tab bg-white text-black border border-stone-400 text-[11px] font-semibold px-4 py-1 rounded-md transition">
                    Pesanan
                </button>
            </div>

            {{-- Daftar Notifikasi --}}
            <div id="notif-list" class="space-y-2.5">
                @foreach ($notifList as $n)
                    @php
                        $iconType = $n['icon'] ?? 'bag';
                    @endphp
                    <div class="notif-card flex items-start gap-3 border border-stone-200 hover:border-marunFigma/50 rounded-xl px-3 py-2.5 bg-white transition"
                         data-type="{{ $n['type'] ?? 'semua' }}">
                        {{-- Ikon Kiri --}}
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5
                            @if ($iconType === 'bag') bg-amber-100 text-amber-500
                            @elseif ($iconType === 'discount') bg-sky-100 text-sky-500
                            @elseif ($iconType === 'review') bg-blue-100 text-blue-600
                            @else bg-lime-100 text-lime-700
                            @endif">
                            @if ($iconType === 'bag')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 6h-2c0-2.21-1.79-4-4-4S8 3.79 8 6H6c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-6-2c1.1 0 2 .9 2 2h-4c0-1.1.9-2 2-2z"/>
                                </svg>
                            @elseif ($iconType === 'discount')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.79 2.22a1.1 1.1 0 00-1.58 0L9.66 3.77l-2.18-.57a1.1 1.1 0 00-1.35.78l-.57 2.18-1.55 1.55a1.1 1.1 0 000 1.58l1.55 1.55.57 2.18c.14.53.65.87 1.19.78l2.18-.57 1.55 1.55c.44.44 1.14.44 1.58 0l1.55-1.55 2.18.57c.53.09 1.05-.25 1.19-.78l.57-2.18 1.55-1.55a1.1 1.1 0 000-1.58l-1.55-1.55-.57-2.18a1.1 1.1 0 00-1.35-.78l-2.18.57-1.55-1.55zM9.5 8a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm5 8a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm.21-6.79l-6 6-1.42-1.42 6-6 1.42 1.42z"/>
                                </svg>
                            @elseif ($iconType === 'review')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                                </svg>
                            @else
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 7h-2V5c0-1.1-.9-2-2-2H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2v-2h-2v2H5V5h12v2h4zm-5 4h-4v4h4v-4z"/>
                                </svg>
                            @endif
                        </div>

                        {{-- Teks Notifikasi --}}
                        <div class="min-w-0 flex-1">
                            <p class="text-[11px] font-bold text-black leading-tight">{{ $n['title'] }}</p>
                            <p class="text-[10px] text-stone-700 mt-0.5 leading-snug">{{ $n['message'] }}</p>
                            <p class="text-[9px] text-stone-400 mt-1">{{ $n['time'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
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

            <a href="{{ route('keranjang') }}" class="flex flex-col items-center gap-0.5 text-stone-700 hover:text-marunFigma">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                </svg>
                <span>Keranjang</span>
            </a>

            <a href="{{ route('notifikasi') }}" class="flex flex-col items-center gap-0.5 text-marunFigma font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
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
        function filterNotif(mode, btn) {
            document.querySelectorAll('.notif-tab').forEach(tab => {
                tab.classList.remove('bg-marunFigma', 'text-white', 'font-bold');
                tab.classList.add('bg-white', 'text-black', 'border', 'border-stone-400', 'font-semibold');
            });

            btn.classList.remove('bg-white', 'text-black', 'border', 'border-stone-400', 'font-semibold');
            btn.classList.add('bg-marunFigma', 'text-white', 'font-bold');

            document.querySelectorAll('.notif-card').forEach(card => {
                const type = card.getAttribute('data-type') || '';
                if (mode === 'semua' || type === mode) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>