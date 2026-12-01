<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'JahitKu'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CDN + Tema JahitKu -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        krim: '#FAF6F0',
                        marun: '#6B1D2F',
                        marunGelap: '#4E1220',
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased bg-stone-200 text-stone-800">
    <div class="min-h-screen max-w-[430px] mx-auto bg-krim shadow-xl flex flex-col justify-between relative">
        {{-- Header Mobile JahitKu --}}
        <header class="bg-marun text-krim px-4 py-3.5 flex items-center justify-between sticky top-0 z-20">
            <span class="font-semibold tracking-wide text-base">@yield('header_title', 'JahitKu')</span>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs bg-krim/15 hover:bg-krim/25 px-3 py-1 rounded-full transition">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-xs bg-krim text-marun font-semibold px-3 py-1 rounded-full">
                    Masuk
                </a>
            @endauth
        </header>

        {{-- Page Heading (opsional jika halaman mengirim $header) --}}
        @isset($header)
            <div class="bg-white border-b border-stone-200/80 px-4 py-3 text-sm font-semibold text-marun">
                {{ $header }}
            </div>
        @endisset

        {{-- Page Content --}}
        <main class="flex-1 p-4 pb-24">
            @yield('content')
        </main>

        {{-- Bottom Navigation Bar --}}
        <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] bg-white border-t border-stone-200 px-4 py-2.5 flex justify-around text-xs font-medium text-stone-500 z-20">
            <a href="/" class="flex flex-col items-center text-marun">
                <span>Beranda</span>
            </a>
            <a href="#katalog" class="flex flex-col items-center hover:text-marun">
                <span>Katalog</span>
            </a>
            <a href="#pesanan" class="flex flex-col items-center hover:text-marun">
                <span>Pesanan</span>
            </a>
            <a href="#profil" class="flex flex-col items-center hover:text-marun">
                <span>Profil</span>
            </a>
        </nav>
    </div>
</body>
</html>