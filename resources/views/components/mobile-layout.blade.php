@props([
    'title' => 'JahitKu',
    'showBottomNav' => true,
    'activeNav' => '',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — JahitKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F3F4F6;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex justify-center">
    <div class="w-full max-w-[430px] min-h-screen bg-white text-[#5E1418] relative shadow-sm {{ $showBottomNav ? 'pb-20' : 'pb-6' }}">
        {{ $slot }}

        @if ($showBottomNav)
            <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] bg-white border-t border-gray-200 px-3 py-2 flex items-center justify-around z-40">
                <a href="{{ url('/') }}" class="flex flex-col items-center gap-0.5 text-[11px] {{ $activeNav === 'beranda' ? 'font-bold text-[#5E1418]' : 'text-gray-500 hover:text-[#5E1418]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                    <span>beranda</span>
                </a>

                <a href="{{ route('katalog') }}" class="flex flex-col items-center gap-0.5 text-[11px] {{ $activeNav === 'katalog' ? 'font-bold text-[#5E1418]' : 'text-gray-500 hover:text-[#5E1418]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span>Katalog</span>
                </a>

                <a href="{{ route('keranjang') }}" class="flex flex-col items-center gap-0.5 text-[11px] {{ $activeNav === 'keranjang' ? 'font-bold text-[#5E1418]' : 'text-gray-500 hover:text-[#5E1418]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Keranjang</span>
                </a>

                <a href="{{ route('notifikasi') }}" class="flex flex-col items-center gap-0.5 text-[11px] {{ $activeNav === 'notifikasi' ? 'font-bold text-[#5E1418]' : 'text-gray-500 hover:text-[#5E1418]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span>Notifikasi</span>
                </a>

                <a href="{{ route('akun') }}" class="flex flex-col items-center gap-0.5 text-[11px] {{ $activeNav === 'akun' ? 'font-bold text-[#5E1418]' : 'text-gray-500 hover:text-[#5E1418]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Akun</span>
                </a>
            </nav>
        @endif
    </div>

    @stack('scripts')
</body>
</html>