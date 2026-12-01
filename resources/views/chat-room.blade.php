@php
    $msgList = $messages ?? [];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Room - JahitKu</title>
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

            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-3">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('katalog') }}"
                   aria-label="Kembali"
                   class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-black">
                    <span class="relative">
                        <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="w-2 h-2 rounded-full bg-emerald-500 absolute -top-0.5 -right-0.5"></span>
                    </span>
                    Jahitku Official
                </span>
            </div>

            @if (!empty($activeProduct))
                <div class="mb-3 px-3 py-1.5 rounded-lg bg-kremFigma/60 border border-marunFigma/30 flex items-center justify-between text-[10px]">
                    <span class="font-semibold text-marunFigma truncate">
                        Produk: <span class="font-bold text-black">{{ $activeProduct }}</span>
                    </span>
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('katalog') }}"
                       class="font-bold text-marunFigma underline shrink-0 ml-2">
                        Kembali ke Produk
                    </a>
                </div>
            @endif

            {{-- Percakapan --}}
            <div id="chat-messages" class="space-y-3">
                @foreach ($msgList as $m)
                    @if (($m['sender'] ?? 'bot') === 'bot')
                        <div class="flex flex-col items-start max-w-[82%]">
                            <div class="bg-lime-200 border border-lime-400 rounded-xl rounded-bl-none px-3 py-2 text-[11px] text-black whitespace-pre-line">
                                {{ $m['text'] }}
                            </div>
                            <span class="text-[9px] text-stone-500 mt-0.5 pl-1">{{ $m['time'] ?? '' }}</span>
                        </div>
                    @else
                        <div class="flex flex-col items-end ml-auto max-w-[82%]">
                            <div class="bg-notifPink border border-rose-300 rounded-xl rounded-br-none px-3 py-2 text-[11px] text-black whitespace-pre-line">
                                {{ $m['text'] }}
                            </div>
                            <span class="text-[9px] text-stone-500 mt-0.5 pr-1">{{ $m['time'] ?? '' }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Input Pesan Bawah --}}
        <form method="POST"
              action="{{ route('chat.room.kirim') }}"
              class="fixed bottom-2 left-1/2 -translate-x-1/2 w-[calc(100%-2rem)] max-w-[398px] bg-marunFigma/85 rounded-full px-2.5 py-1.5 flex items-center gap-2 z-30">
            @csrf
            <input type="text"
                   name="message"
                   required
                   placeholder="Tulis Pesan..."
                   class="flex-1 bg-white rounded-full px-3.5 py-1.5 text-xs text-black placeholder-stone-400 focus:outline-none">
            <button type="submit"
                    aria-label="Kirim pesan"
                    class="w-8 h-8 rounded-full border border-white text-white flex items-center justify-center hover:bg-marunHover shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </button>
        </form>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
        });
    </script>
</body>
</html>