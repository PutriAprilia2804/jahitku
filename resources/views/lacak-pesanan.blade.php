@php
    $ord = $order ?? [];
    $code = $ord['code'] ?? 'JK20260915';
    $orderedAt = $ord['ordered_at'] ?? '15 Sept 2026, 10:24';
    $activeStep = (int) ($ord['step'] ?? 3);

    $stepsTop = [
        1 => 'Dikemas',
        2 => 'Dikirim',
        3 => 'Dalam Perjalanan',
        4 => 'Sampai',
    ];

    $timeline = [
        ['title' => 'Pesanan diproses', 'time' => '15 Sept 2026, 10:33', 'sub' => null, 'done' => true],
        ['title' => 'Dikemas', 'time' => '15 Sept 2026, 14:52', 'sub' => null, 'done' => true],
        ['title' => 'Dikirim', 'time' => '16 Sept 2026, 09:10', 'sub' => 'J&T – Resi 123456789', 'done' => true],
        ['title' => 'Dalam Perjalanan', 'time' => '16 Sept 2026, 10:35', 'sub' => null, 'done' => $activeStep >= 3],
        ['title' => 'Sampai ditujuan', 'time' => '17 Sept 2026, 08:25', 'sub' => null, 'done' => $activeStep >= 4],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pesanan - JahitKu</title>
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

            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-4">
                <a href="{{ route('pesanan.saya') }}" aria-label="Kembali" class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">LACAK PESANAN</h1>
            </div>

            {{-- Stepper 1 - 4 --}}
            <div class="grid grid-cols-4 gap-1 text-center mb-4">
                @foreach ($stepsTop as $num => $stepLabel)
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $num === 1 ? 'bg-marunFigma text-white' : 'bg-stone-200 text-black' }}">
                            {{ $num }}
                        </div>
                        <span class="text-[9px] font-semibold text-black mt-1 leading-tight">{{ $stepLabel }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Kartu Info Pesanan --}}
            <div class="border border-marunFigma/65 rounded-xl px-3.5 py-3 mb-3.5 space-y-1.5">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-black font-medium">No. Pesanan</span>
                    <span class="font-bold text-black">{{ $code }}</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-black font-medium">Pemesanan pada</span>
                    <span class="font-bold text-black">{{ $orderedAt }}</span>
                </div>
            </div>

            {{-- Kartu Timeline Status --}}
            <div class="border border-marunFigma/65 rounded-xl px-4 py-4">
                <div class="space-y-4">
                    @foreach ($timeline as $idx => $row)
                        <div class="flex items-start gap-3 relative">
                            <div class="flex flex-col items-center">
                                <span class="w-3.5 h-3.5 rounded-full mt-0.5 {{ $row['done'] ? 'bg-marunFigma' : 'border-2 border-marunFigma bg-white' }}"></span>
                                @if ($idx < count($timeline) - 1)
                                    <span class="w-0.5 h-7 bg-marunFigma/40 mt-1"></span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-black leading-tight">{{ $row['title'] }}</p>
                                <p class="text-[10px] text-stone-600 mt-0.5">{{ $row['time'] }}</p>
                                @if ($row['sub'])
                                    <p class="text-[10px] text-stone-600">{{ $row['sub'] }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</body>
</html>