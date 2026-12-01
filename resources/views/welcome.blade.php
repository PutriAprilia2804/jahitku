<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JahitKu - Jahit Dengan Hati, Tampil Percaya Diri</title>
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
    {{-- Bingkai Mobile-First 430px --}}
    <div class="min-h-screen max-w-[430px] mx-auto bg-kremFigma shadow-xl relative overflow-hidden flex flex-col justify-between">

        {{-- ================= 1. SPLASH SCREEN ================= --}}
        <div id="splash-screen" onclick="showOnboarding(0)"
             class="absolute inset-0 z-30 bg-kremFigma flex flex-col items-center justify-center px-8 text-center cursor-pointer transition-opacity duration-500">
            {{-- Ikon Gantungan Baju (Hanger) sesuai Figma --}}
            <svg class="w-24 h-20 text-marunFigma mb-2" viewBox="0 0 120 90" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M52 24C52 17.5 56.5 13 62 13C67.5 13 71.5 17 71.5 22C71.5 26.5 68 29 63 32L60 34"
                      stroke="currentColor" stroke-width="5.5" stroke-linecap="round"/>
                <path d="M60 34L16 62C12.5 64.2 14 69.5 18.2 69.5H101.8C106 69.5 107.5 64.2 104 62L60 34Z"
                      stroke="currentColor" stroke-width="5.5" stroke-linejoin="round"/>
            </svg>

            <h1 class="font-brand text-3xl tracking-wider text-marunFigma font-bold">
                JAHITKU
            </h1>
            <p class="mt-2 text-[11px] leading-relaxed text-marunFigma/80 font-medium">
                Jahit dengan hati,<br>tampil percaya diri
            </p>
        </div>

        {{-- ================= 2. ONBOARDING SCREENS ================= --}}
        <div id="onboarding-wrapper" class="flex-1 flex flex-col justify-between px-7 pt-10 pb-8 opacity-0 transition-opacity duration-500">

            {{-- Area Kartu Gambar --}}
            <div class="w-full mt-2">
                <div class="w-full aspect-square rounded-[32px] overflow-hidden shadow-md bg-amber-100 border border-marunFigma/10">
                    <img id="ob-image"
                         src="{{ asset('images/onboarding-1.jpg') }}"
                         onerror="this.src='https://images.unsplash.com/photo-1583391733956-6c78276477e2?auto=format&fit=crop&w=700&q=80'"
                         alt="OnBoarding JahitKu"
                         class="w-full h-full object-cover transition-all duration-300">
                </div>
            </div>

            {{-- Area Teks Judul & Subjudul --}}
            <div class="text-center px-2 mt-6">
                <h2 id="ob-title" class="text-[19px] font-bold text-marunFigma leading-snug">
                    Fashion Modest<br>untuk Setiap Cerita
                </h2>
                <p id="ob-desc" class="mt-3 text-xs text-marunFigma/80 leading-relaxed">
                    Temukan pakaian impianmu,<br>baik dari katalog maupun custom<br>sesuai keinginanmu.
                </p>
            </div>

            {{-- Area Tombol Aksi --}}
            <div class="mt-6 flex flex-col items-center">
                <button id="ob-next-btn" onclick="nextSlide()"
                        class="w-52 bg-marunFigma hover:bg-marunHover active:scale-[0.99] text-kremFigma text-xs font-semibold py-3 rounded-full shadow transition">
                    Lanjut
                </button>

                <a id="ob-skip-btn"
                   href="{{ auth()->check() ? url('/dashboard') : route('login') }}"
                   class="mt-3 text-[11px] font-semibold text-marunFigma/80 hover:text-marunFigma">
                    Lewati
                </a>
            </div>

            {{-- Indikator Titik (3 Dots) di Bawah --}}
            <div class="flex items-center justify-center gap-2 mt-5">
                <button onclick="showOnboarding(0)" id="dot-0" class="w-2.5 h-2.5 rounded-full bg-marunFigma transition-all"></button>
                <button onclick="showOnboarding(1)" id="dot-1" class="w-2.5 h-2.5 rounded-full bg-marunFigma/25 transition-all"></button>
                <button onclick="showOnboarding(2)" id="dot-2" class="w-2.5 h-2.5 rounded-full bg-marunFigma/25 transition-all"></button>
            </div>
        </div>
    </div>

    <script>
        const targetUrl = "{{ auth()->check() ? url('/dashboard') : route('login') }}";

        const slides = [
            {
                image: "{{ asset('images/onboarding-1.jpg') }}",
                fallback: "https://images.unsplash.com/photo-1583391733956-6c78276477e2?auto=format&fit=crop&w=700&q=80",
                title: "Fashion Modest<br>untuk Setiap Cerita",
                desc: "Temukan pakaian impianmu,<br>baik dari katalog maupun custom<br>sesuai keinginanmu.",
                btnText: "Lanjut",
                showSkip: true
            },
            {
                image: "{{ asset('images/onboarding-2.jpg') }}",
                fallback: "https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=700&q=80",
                title: "Custom Sesuai Keinginanmu",
                desc: "Wujudkan pakaian impianmu<br>dengan desain dan ukuran<br>yang sesuai keinginan.",
                btnText: "Lanjut",
                showSkip: true
            },
            {
                image: "{{ asset('images/onboarding-3.jpg') }}",
                fallback: "https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=700&q=80",
                title: "Pesan Mudah, Pantau Pesanan",
                desc: "Pesan jahitanmu dengan mudah<br>dan pantau prosesnya sampai<br>siap digunakan.",
                btnText: "Mulai Sekarang",
                showSkip: false
            }
        ];

        let currentSlide = 0;

        function showOnboarding(index) {
            const splash = document.getElementById('splash-screen');
            const wrapper = document.getElementById('onboarding-wrapper');

            if (splash && !splash.classList.contains('hidden')) {
                splash.classList.add('opacity-0');
                setTimeout(() => splash.classList.add('hidden'), 400);
                wrapper.classList.remove('opacity-0');
            }

            currentSlide = index;
            const data = slides[index];

            const imgEl = document.getElementById('ob-image');
            imgEl.onerror = function () { this.src = data.fallback; };
            imgEl.src = data.image;

            document.getElementById('ob-title').innerHTML = data.title;
            document.getElementById('ob-desc').innerHTML = data.desc;
            document.getElementById('ob-next-btn').textContent = data.btnText;

            const skipBtn = document.getElementById('ob-skip-btn');
            skipBtn.style.visibility = data.showSkip ? 'visible' : 'hidden';

            for (let i = 0; i < 3; i++) {
                const dot = document.getElementById(`dot-${i}`);
                if (i === index) {
                    dot.classList.remove('bg-marunFigma/25');
                    dot.classList.add('bg-marunFigma');
                } else {
                    dot.classList.remove('bg-marunFigma');
                    dot.classList.add('bg-marunFigma/25');
                }
            }
        }

        function nextSlide() {
            if (currentSlide < slides.length - 1) {
                showOnboarding(currentSlide + 1);
            } else {
                window.location.href = targetUrl;
            }
        }

        // Otomatis pindah dari Splash Screen ke OnBoarding 1 setelah 2 detik
        setTimeout(() => {
            showOnboarding(0);
        }, 2000);
    </script>
</body>
</html>