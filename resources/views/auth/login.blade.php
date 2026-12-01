<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JahitKu</title>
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
    <div class="min-h-screen max-w-[430px] mx-auto bg-kremFigma shadow-xl flex flex-col px-6 pt-5 pb-7">

        {{-- Logo Pojok Kiri Atas --}}
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 w-fit">
            <svg class="w-6 h-5 text-marunFigma" viewBox="0 0 120 90" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M52 24C52 17.5 56.5 13 62 13C67.5 13 71.5 17 71.5 22C71.5 26.5 68 29 63 32L60 34"
                      stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                <path d="M60 34L16 62C12.5 64.2 14 69.5 18.2 69.5H101.8C106 69.5 107.5 64.2 104 62L60 34Z"
                      stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
            </svg>
            <span class="font-brand text-xs font-bold tracking-wider text-marunFigma">JAHITKU</span>
        </a>

        {{-- Kartu Putih Berbingkai Marun --}}
        <div class="flex-1 mt-4 bg-white border-[1.5px] border-marunFigma rounded-[38px] px-6 py-8 flex flex-col justify-center">
            <h1 class="text-2xl font-bold text-center text-marunFigma mb-7">
                Login
            </h1>

            {{-- Pesan Status / Error --}}
            @if (session('status'))
                <div class="mb-4 text-xs text-center text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-3 py-2">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 text-xs text-marunFigma bg-red-50 border border-red-200 rounded-xl px-3 py-2 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Input Email --}}
                <div>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="EMAIL"
                           class="w-full bg-marunFigma text-white placeholder-white/85 text-xs font-semibold tracking-wider text-center px-5 py-3.5 rounded-full focus:outline-none focus:ring-2 focus:ring-marunFigma/40">
                </div>

                {{-- Input Password --}}
                <div>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="PASSWORD"
                           class="w-full bg-marunFigma text-white placeholder-white/85 text-xs font-semibold tracking-wider text-center px-5 py-3.5 rounded-full focus:outline-none focus:ring-2 focus:ring-marunFigma/40">
                </div>

                {{-- Tombol LOGIN --}}
                <div class="pt-2 flex justify-center">
                    <button type="submit"
                            class="w-28 bg-marunFigma hover:bg-marunHover active:scale-[0.98] text-white text-xs font-bold tracking-wider py-2.5 rounded-full shadow transition">
                        LOGIN
                    </button>
                </div>
            </form>

            {{-- Tombol Masuk dengan Google --}}
            <div class="mt-5 flex justify-center">
                <button type="button"
                        onclick="alert('Fitur Masuk dengan Google siap dihubungkan ke OAuth saat pengembangan lanjutan. Silakan login memakai Email & Password ya!')"
                        class="w-full max-w-[235px] bg-white hover:bg-stone-50 border border-stone-300 text-stone-700 text-xs font-medium py-2.5 px-4 rounded-xl shadow-sm flex items-center justify-center gap-2.5 transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.54-1.14 2.85-2.4 3.72v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.22z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                    </svg>
                    <span>Masuk dengan Google</span>
                </button>
            </div>

            {{-- Link ke Halaman Registrasi --}}
            <p class="mt-7 text-[11px] text-center text-marunFigma font-medium">
                Belum Punya Akun?
                <a href="{{ route('register') }}" class="font-bold underline hover:text-marunHover">
                    Daftar disini
                </a>
            </p>
        </div>
    </div>
</body>
</html>