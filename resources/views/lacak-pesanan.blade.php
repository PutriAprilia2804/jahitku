@php
    $paymentStatus = $order['payment_status'] ?? 'pending';
    $statusGroup = $order['status_group'] ?? 'menunggu';
    $isPaid = $paymentStatus === 'paid' || in_array($statusGroup, ['diproses', 'dikirim', 'selesai'], true);

    $rawStep = (int) ($order['step'] ?? 1);
    $step = $isPaid ? max(1, min(4, $rawStep)) : 1;

    $topSteps = [
        1 => 'Dikemas',
        2 => 'Dikirim',
        3 => 'Dalam Perjalanan',
        4 => 'Sampai',
    ];

    $timelineItems = [];

    if (!$isPaid) {
        $timelineItems[] = [
            'title' => 'Menunggu pembayaran',
            'time' => $order['ordered_at'] ?? now()->format('d M Y, H:i'),
            'meta' => 'Selesaikan pembayaran agar pesanan mulai dikemas & diproses.',
            'state' => 'active',
        ];
        $timelineItems[] = [
            'title' => 'Pesanan diproses & dikemas',
            'time' => 'Menunggu pembayaran selesai',
            'meta' => null,
            'state' => 'pending',
        ];
        $timelineItems[] = [
            'title' => 'Dikirim',
            'time' => 'Belum dikirim',
            'meta' => null,
            'state' => 'pending',
        ];
        $timelineItems[] = [
            'title' => 'Dalam perjalanan',
            'time' => 'Belum dalam perjalanan',
            'meta' => null,
            'state' => 'pending',
        ];
        $timelineItems[] = [
            'title' => 'Sampai ditujuan',
            'time' => 'Belum sampai',
            'meta' => null,
            'state' => 'pending',
        ];
    } else {
        $timelineItems[] = [
            'title' => 'Pembayaran dikonfirmasi & pesanan diproses',
            'time' => $order['ordered_at'] ?? now()->format('d M Y, H:i'),
            'meta' => null,
            'state' => 'done',
        ];
        $timelineItems[] = [
            'title' => 'Dikemas',
            'time' => $step >= 1 ? ($order['ordered_at'] ?? 'Sedang dikemas') : 'Menunggu antrean',
            'meta' => null,
            'state' => $step > 1 ? 'done' : ($step === 1 ? 'active' : 'pending'),
        ];
        $timelineItems[] = [
            'title' => 'Dikirim',
            'time' => $step >= 2 ? 'Sudah diserahkan ke kurir' : 'Belum dikirim',
            'meta' => $step >= 2 ? 'Menunggu update resi/pengiriman' : null,
            'state' => $step > 2 ? 'done' : ($step === 2 ? 'active' : 'pending'),
        ];
        $timelineItems[] = [
            'title' => 'Dalam perjalanan',
            'time' => $step >= 3 ? 'Sedang menuju alamat tujuan' : 'Belum dalam perjalanan',
            'meta' => null,
            'state' => $step > 3 ? 'done' : ($step === 3 ? 'active' : 'pending'),
        ];
        $timelineItems[] = [
            'title' => 'Sampai ditujuan',
            'time' => $step >= 4 ? 'Pesanan telah diterima' : 'Belum sampai',
            'meta' => null,
            'state' => $step >= 4 ? 'done' : 'pending',
        ];
    }
@endphp

<x-mobile-layout title="Lacak Pesanan" :showBottomNav="false">
    <div class="bg-white min-h-screen px-4 pt-4 pb-8 text-[#1F1F1F]">
        {{-- Brand Header --}}
        <div class="flex items-center gap-1.5 mb-3">
            <svg class="w-6 h-6 text-[#5E1418]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6a2 2 0 100-4 2 2 0 000 4zm0 0v2.2m0 0L4.8 13.4A1.5 1.5 0 005.7 16h12.6a1.5 1.5 0 00.9-2.6L12 8.2z" />
            </svg>
            <span class="text-xl font-bold tracking-tight text-[#5E1418]">Jahitku</span>
        </div>

        {{-- Pill Title Bar --}}
        <div class="relative flex items-center justify-center rounded-full border border-[#5E1418]/50 px-4 py-2 mb-5">
            <a href="{{ route('pesanan.saya') }}" class="absolute left-4 text-[#5E1418] hover:opacity-75 transition" aria-label="Kembali">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h1 class="text-sm font-extrabold tracking-wide uppercase text-[#5E1418]">LACAK PESANAN</h1>
        </div>

        {{-- Horizontal 4-Step Indicator --}}
        <div class="grid grid-cols-4 items-start text-center mb-5 relative">
            @foreach ($topSteps as $num => $label)
                @php
                    $isReached = $isPaid && $step >= $num;
                    $isCurrent = $isPaid && $step === $num;
                @endphp
                <div class="relative flex flex-col items-center">
                    @if ($num < 4)
                        <span class="block h-[1.5px] bg-gray-300 absolute top-5 left-1/2 w-full z-0"></span>
                    @endif
                    <div class="relative z-10 w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold {{ $isCurrent ? 'bg-[#5E1418] text-white' : ($isReached ? 'bg-[#5E1418]/80 text-white' : 'bg-gray-200 text-[#1F1F1F]/70') }}">
                        {{ $num }}
                    </div>
                    <span class="text-[10px] font-bold {{ $isReached ? 'text-[#1F1F1F]' : 'text-gray-400' }} mt-1.5 leading-tight px-0.5">
                        {{ $label }}
                    </span>
                </div>
            @endforeach
        </div>

        {{-- Order Info Card --}}
        <div class="rounded-2xl border border-[#5E1418]/45 px-4 py-3.5 mb-5 space-y-2 text-xs">
            <div class="flex items-center justify-between gap-2">
                <span class="font-semibold text-[#1F1F1F]">No. Pesanan</span>
                <span class="font-medium text-[#1F1F1F]">#{{ $order['code'] ?? 'JK20260915' }}</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="font-semibold text-[#1F1418]">Pemesanan pada</span>
                <span class="font-medium text-[#1F1F1F]">{{ $order['ordered_at'] ?? '15 Sept 2026, 10:24' }}</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="font-semibold text-[#1F1F1F]">Status Pembayaran</span>
                <span class="font-bold {{ $isPaid ? 'text-emerald-700' : 'text-[#5E1418]' }}">
                    {{ $isPaid ? 'Sudah Dibayar' : 'Menunggu Pembayaran' }}
                </span>
            </div>
        </div>

        {{-- Vertical Timeline Card --}}
        <div class="rounded-3xl border border-[#5E1418]/45 px-5 py-6">
            <div class="relative space-y-5">
                @foreach ($timelineItems as $index => $entry)
                    @php
                        $isLast = $index === count($timelineItems) - 1;
                        $dotClass = match ($entry['state']) {
                            'done' => 'bg-[#5E1418] border-[#5E1418]',
                            'active' => 'bg-[#9E6B6E] border-[#9E6B6E]',
                            default => 'bg-white border-[#5E1418]/50',
                        };
                    @endphp
                    <div class="relative flex items-start gap-4">
                        @if (!$isLast)
                            <span class="block w-[1.5px] bg-[#5E1418]/35 absolute left-[6.5px] top-3.5 h-[calc(100%+12px)]"></span>
                        @endif

                        <span class="relative z-10 w-3.5 h-3.5 rounded-full border shrink-0 mt-0.5 {{ $dotClass }}"></span>

                        <div class="text-xs leading-snug">
                            <p class="font-bold {{ $entry['state'] === 'pending' ? 'text-gray-400' : 'text-[#1F1F1F]' }}">
                                {{ $entry['title'] }}
                            </p>
                            <p class="text-[11px] text-gray-500 mt-0.5">{{ $entry['time'] }}</p>
                            @if (!empty($entry['meta']))
                                <p class="text-[11px] text-gray-500 mt-0.5">{{ $entry['meta'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-mobile-layout>