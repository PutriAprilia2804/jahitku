<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - JahitKu</title>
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
        <div class="flex-1 mt-4 bg-white border-[1.5px] border-marunFigma rounded-[38px] px-6 py-7 flex flex-col justify-center">
            <h1 class="text-2xl font-bold text-center text-marunFigma mb-6">
                Registrasi
            </h1>

            @if ($errors->any())
                <div class="mb-4 text-xs text-marunFigma bg-red-50 border border-red-200 rounded-xl px-3 py-2 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                @csrf

                {{-- Nama --}}
                <div>
                    <input id="name"
                           type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           autocomplete="name"
                           placeholder="NAMA"
                           class="w-full bg-marunFigma text-white placeholder-white/85 text-xs font-semibold tracking-wider text-center px-5 py-3 rounded-full focus:outline-none focus:ring-2 focus:ring-marunFigma/40">
                </div>

                {{-- Email --}}
                <div>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="username"
                           placeholder="EMAIL"
                           class="w-full bg-marunFigma text-white placeholder-white/85 text-xs font-semibold tracking-wider text-center px-5 py-3 rounded-full focus:outline-none focus:ring-2 focus:ring-marunFigma/40">
                </div>

                {{-- Password --}}
                <div>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="PASSWORD"
                           class="w-full bg-marunFigma text-white placeholder-white/85 text-xs font-semibold tracking-wider text-center px-5 py-3 rounded-full focus:outline-none focus:ring-2 focus:ring-marunFigma/40">
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <input id="password_confirmation"
                           type="password"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="KONFIRMASI PASSWORD"
                           class="w-full bg-marunFigma text-white placeholder-white/85 text-xs font-semibold tracking-wider text-center px-5 py-3 rounded-full focus:outline-none focus:ring-2 focus:ring-marunFigma/40">
                </div>

                {{-- Checkbox Syarat dan Ketentuan --}}
                <div class="pt-1 flex items-center justify-center gap-2">
                    <input id="terms"
                           type="checkbox"
                           required
                           class="w-3.5 h-3.5 accent-marunFigma rounded border-marunFigma cursor-pointer">
                    <label for="terms" class="text-[10px] text-marunFigma/85 cursor-pointer select-none">
                        Saya setuju dengan Syarat dan Ketentuan
                    </label>
                </div>

                {{-- Tombol DAFTAR --}}
                <div class="pt-2 flex justify-center">
                    <button type="submit"
                            class="w-28 bg-marunFigma hover:bg-marunHover active:scale-[0.98] text-white text-xs font-bold tracking-wider py-2.5 rounded-full shadow transition">
                        DAFTAR
                    </button>
                </div>
            </form>

            {{-- Link ke Halaman Login --}}
            <p class="mt-6 text-[11px] text-center text-marunFigma font-medium">
                Sudah Punya Akun?
                <a href="{{ route('login') }}" class="font-bold underline hover:text-marunHover">
                    Login Disini
                </a>
            </p>
        </div>
    </div>
</body>
</html>