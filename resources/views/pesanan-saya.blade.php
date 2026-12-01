@php
    $orderList = $orders ?? [];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pesanan Saya - JahitKu</title>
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

            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-3.5">
                <a href="{{ route('akun') }}" aria-label="Kembali" class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">PESANAN SAYA</h1>
            </div>

            {{-- 4 Tab Filter Status --}}
            <div class="grid grid-cols-4 gap-1.5 mb-3.5">
                @foreach (['semua' => 'Semua', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai'] as $key => $label)
                    <button type="button"
                            onclick="filterOrders('{{ $key }}', this)"
                            class="order-tab py-1 rounded-md text-[10px] transition {{ $key === 'semua' ? 'bg-marunFigma text-white font-bold' : 'bg-white text-black border border-stone-400 font-semibold' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- Daftar Kartu Pesanan (Klik untuk Lacak Pesanan) --}}
            <div class="space-y-2.5">
                @forelse ($orderList as $ord)
                    <div data-group="{{ $ord['status_group'] }}"
                         class="order-card border border-marunFigma/65 hover:bg-kremFigma/20 rounded-xl px-3.5 py-2.5 transition">
                        <a href="{{ route('lacak.pesanan', $ord['code']) }}" class="block">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-xs font-bold text-black">{{ $ord['code'] }}</p>
                                    <p class="text-[10px] text-stone-600 mt-0.5">{{ $ord['date_label'] }}</p>
                                </div>
                                <span class="{{ ($ord['status_group'] ?? '') === 'menunggu' ? 'bg-amber-200 text-black' : 'bg-lime-300 text-black' }} text-[10px] font-bold px-2.5 py-0.5 rounded-full shrink-0">
                                    {{ $ord['status_text'] }}
                                </span>
                            </div>
                            <p class="text-xs font-bold text-black mt-1.5">
                                Rp {{ number_format((int) $ord['total'], 0, ',', '.') }}
                            </p>
                        </a>

                        @if (($ord['status_group'] ?? '') === 'menunggu')
                            <div class="mt-2 pt-2 border-t border-stone-200 flex items-center justify-between gap-2">
                                <span class="text-[10px] text-stone-600">Belum diselesaikan</span>
                                <button type="button"
                                        onclick="bayarUlangPesanan('{{ $ord['code'] }}', {{ (int) $ord['total'] }}, this)"
                                        class="bg-marunFigma hover:bg-marunHover text-white text-[10px] font-bold px-3 py-1 rounded-full transition">
                                    Bayar Sekarang
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="border border-marunFigma/50 rounded-xl p-5 text-center text-xs text-stone-600">
                        Belum ada pesanan.
                    </div>
                @endforelse
            </div>
        </div>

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
            <a href="{{ route('notifikasi') }}" class="flex flex-col items-center gap-0.5 text-stone-700 hover:text-marunFigma">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0h6z"/>
                </svg>
                <span>Notifikasi</span>
            </a>
            <a href="{{ route('akun') }}" class="flex flex-col items-center gap-0.5 text-marunFigma font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Akun</span>
            </a>
        </nav>
    </div>

    <script
        src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"
    ></script>

    <script>
        function filterOrders(group, btn) {
            document.querySelectorAll('.order-tab').forEach(tab => {
                tab.classList.remove('bg-marunFigma', 'text-white', 'font-bold');
                tab.classList.add('bg-white', 'text-black', 'border', 'border-stone-400', 'font-semibold');
            });
            btn.classList.remove('bg-white', 'text-black', 'border', 'border-stone-400', 'font-semibold');
            btn.classList.add('bg-marunFigma', 'text-white', 'font-bold');

            document.querySelectorAll('.order-card').forEach(card => {
                const g = card.getAttribute('data-group');
                card.style.display = (group === 'semua' || g === group) ? '' : 'none';
            });
        }

        async function bayarUlangPesanan(orderCode, amount, btnEl = null) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            if (btnEl) btnEl.disabled = true;

            try {
                const res = await fetch('{{ route('pembayaran.snap.token') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        order_code: orderCode,
                        subtotal: Math.max(1000, parseInt(amount, 10) || 10000),
                    }),
                });

                const data = await res.json();
                if (btnEl) btnEl.disabled = false;

                if (!res.ok || !data.snap_token) {
                    alert(data.message || 'Gagal membuka pembayaran Midtrans.');
                    return;
                }

                if (!window.snap || typeof window.snap.pay !== 'function') {
                    alert('Popup Midtrans Snap belum termuat.');
                    return;
                }

                window.snap.pay(data.snap_token, {
                    onSuccess: async function(result) {
                        await fetch('{{ route('pembayaran.midtrans.status') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                order_code: data.order_code,
                                status: 'paid',
                                payment_type: result.payment_type || null,
                            }),
                        });
                        window.location.reload();
                    },
                    onPending: function() {
                        window.location.reload();
                    },
                    onError: function() {
                        alert('Pembayaran gagal diproses.');
                    },
                    onClose: function() {
                        window.location.reload();
                    }
                });
            } catch (e) {
                if (btnEl) btnEl.disabled = false;
                alert('Terjadi kesalahan jaringan.');
            }
        }
    </script>
</body>
</html>