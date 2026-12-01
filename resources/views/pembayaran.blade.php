@php
    $baseAmount = (int) ($subtotal ?? 625000);
    $initialVoucher = strtoupper(trim((string) request('voucher_code', '')));
    $initialDiscount = $initialVoucher === 'JAHITKU10' ? (int) round($baseAmount * 0.1) : 0;
    $displayAmount = max(0, $baseAmount - $initialDiscount);
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pembayaran - JahitKu</title>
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
    <div class="min-h-screen max-w-[430px] mx-auto bg-white shadow-xl flex flex-col justify-between relative pb-8">

        {{-- ================= POPUP "Pembayaran berhasil..." ================= --}}
        @if (session('payment_success'))
            <div id="success-modal"
                 onclick="this.remove()"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/20 px-6">
                <div onclick="event.stopPropagation()"
                     class="w-full max-w-[330px] bg-notifPink border-2 border-marunFigma rounded-2xl px-5 py-6 text-center shadow-2xl">
                    <div class="text-3xl leading-none mb-2">💸</div>
                    <p class="text-xs font-bold text-black">Pembayaran berhasil...</p>
                    <p class="text-[11px] text-black/80 mt-1.5">{{ session('payment_success') }}</p>
                    <div class="mt-4 flex items-center justify-center gap-2">
                        <a href="{{ route('dashboard') }}"
                           class="bg-marunFigma hover:bg-marunHover text-white text-[10px] font-bold px-4 py-2 rounded-full transition">
                            Ke Beranda
                        </a>
                        <button type="button"
                                onclick="document.getElementById('success-modal').remove()"
                                class="border border-marunFigma text-marunFigma text-[10px] font-bold px-4 py-2 rounded-full">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endif

        {{-- ================= HALAMAN LOADING "Menunggu Pembayaran..." ================= --}}
        <div id="payment-loading" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/25">
            <div class="w-full max-w-[430px] h-full bg-kremFigma flex flex-col items-center justify-center px-6 text-center">
                <div class="flex items-center justify-center gap-2 mb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-marunFigma animate-bounce"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-marunFigma/65 animate-bounce" style="animation-delay: 0.15s"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-marunFigma/40 animate-bounce" style="animation-delay: 0.3s"></span>
                </div>
                <p class="text-xs font-bold text-black">Menunggu Pembayaran...</p>
            </div>
        </div>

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

            {{-- Judul Pill "PEMBAYARAN" --}}
            <div class="relative flex items-center justify-center border border-marunFigma/70 rounded-full py-1.5 px-3 mb-4">
                <a href="{{ route('keranjang') }}" aria-label="Kembali" class="absolute left-3 text-marunFigma hover:opacity-75">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h1 class="text-[11px] font-bold tracking-wider text-marunFigma uppercase">PEMBAYARAN</h1>
            </div>

            <form id="payment-form" method="POST" action="{{ route('pembayaran.proses') }}" onsubmit="submitPaymentWithLoading(event)" class="space-y-4">
                @csrf
                <input type="hidden" id="payment-method-input" name="payment_method" value="Transfer Bank">
                <input type="hidden" id="payment-channel-input" name="payment_channel" value="BCA">
                <input type="hidden" id="subtotal-input" name="subtotal" value="{{ $baseAmount }}">

                <p class="text-xs font-bold text-black">Metode Pembayaran</p>

                <div class="space-y-2.5">
                    {{-- 1. Virtual Account --}}
                    <div onclick="selectMethod('Virtual Account', 'VA Otomatis', this)"
                         class="method-card cursor-pointer border border-marunFigma/60 rounded-xl px-3 py-2.5 transition bg-white">
                        <div class="flex items-center gap-2.5">
                            <span class="method-check w-5 h-5 rounded-full border border-stone-600 flex items-center justify-center text-[11px] text-stone-600">✓</span>
                            <span class="text-xs font-semibold text-black">Virtual Account</span>
                        </div>
                    </div>

                    {{-- 2. E-Wallet --}}
                    <div onclick="selectMethod('E-Wallet', 'OVO', this)"
                         class="method-card cursor-pointer border border-marunFigma/60 rounded-xl px-3 py-2.5 transition bg-white">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="method-check w-5 h-5 rounded-full border border-stone-600 flex items-center justify-center text-[11px] text-stone-600">✓</span>
                            <span class="text-xs font-semibold text-black">E - Wallet</span>
                        </div>
                        <div class="grid grid-cols-4 gap-1.5 pl-7">
                            @foreach (['OVO', 'DANA', 'GoPay', 'ShopeePay'] as $ew)
                                <button type="button"
                                        onclick="event.stopPropagation(); selectChannel('E-Wallet', '{{ $ew }}', this)"
                                        class="channel-btn border border-stone-300 rounded px-1.5 py-0.5 text-[10px] font-bold text-stone-800 hover:border-marunFigma">
                                    {{ $ew }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- 3. Transfer Bank (Aktif Default) --}}
                    <div onclick="selectMethod('Transfer Bank', 'BCA', this)"
                         class="method-card cursor-pointer border-2 border-marunFigma rounded-xl px-3 py-2.5 transition bg-kremFigma/20">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="method-check w-5 h-5 rounded-full bg-marunFigma text-white flex items-center justify-center text-[11px]">✓</span>
                            <span class="text-xs font-semibold text-black">Transfer Bank</span>
                        </div>
                        <div class="grid grid-cols-4 gap-1.5 pl-7">
                            @foreach (['BCA', 'Mandiri', 'PermataBank', 'BNI'] as $idx => $bk)
                                <button type="button"
                                        onclick="event.stopPropagation(); selectChannel('Transfer Bank', '{{ $bk }}', this)"
                                        class="channel-btn border rounded px-1.5 py-0.5 text-[10px] font-bold truncate {{ $idx === 0 ? 'border-marunFigma bg-white text-marunFigma' : 'border-stone-300 bg-white text-stone-800' }}">
                                    {{ $bk }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- 4. Kartu Kredit / Debit --}}
                    <div onclick="selectMethod('Kartu Kredit / Debit', 'VISA', this)"
                         class="method-card cursor-pointer border border-marunFigma/60 rounded-xl px-3 py-2.5 transition bg-white">
                        <div class="flex items-center gap-2.5 mb-1.5">
                            <span class="method-check w-5 h-5 rounded-full border border-stone-600 flex items-center justify-center text-[11px] text-stone-600">✓</span>
                            <span class="text-xs font-semibold text-black">Kartu Kredit / Debit</span>
                        </div>
                        <div class="flex items-center gap-2 pl-7">
                            <button type="button"
                                    onclick="event.stopPropagation(); selectChannel('Kartu Kredit / Debit', 'VISA', this)"
                                    class="channel-btn border border-stone-300 bg-white rounded px-2.5 py-0.5 text-[10px] font-extrabold text-blue-900">
                                VISA
                            </button>
                            <button type="button"
                                    onclick="event.stopPropagation(); selectChannel('Kartu Kredit / Debit', 'Mastercard', this)"
                                    class="channel-btn border border-stone-300 bg-white rounded px-2.5 py-0.5 text-[10px] font-bold text-red-700">
                                ●●
                            </button>
                        </div>
                    </div>

                    {{-- 5. QRIS --}}
                    <div onclick="selectMethod('QRIS', 'QRIS Instant', this)"
                         class="method-card cursor-pointer border border-marunFigma/60 rounded-xl px-3 py-2.5 transition bg-white">
                        <div class="flex items-center gap-2.5 mb-1.5">
                            <span class="method-check w-5 h-5 rounded-full border border-stone-600 flex items-center justify-center text-[11px] text-stone-600">✓</span>
                            <span class="text-xs font-semibold text-black">QRIS</span>
                        </div>
                        <div class="pl-7">
                            <span class="inline-block border border-stone-400 rounded px-2 py-0.5 text-[10px] font-extrabold tracking-tight text-black">
                                QRIS
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Kode Promo --}}
                <div>
                    <label for="promo-code" class="block text-xs font-bold text-black mb-1.5">Kode Promo</label>
                    <input id="promo-code"
                           name="voucher_code"
                           type="text"
                           value="{{ $initialVoucher }}"
                           oninput="updatePaymentTotal({{ $baseAmount }})"
                           placeholder="Masukkan Kode Voucher"
                           class="w-full border border-marunFigma/70 rounded px-3 py-2 text-xs text-black placeholder-stone-400 focus:outline-none focus:border-marunFigma">
                </div>

                {{-- Total Pembayaran --}}
                <div class="flex items-center justify-between pt-1">
                    <span class="text-xs font-bold text-black">Total Pembayaran</span>
                    <span id="payment-total-display" class="text-sm font-bold text-black">
                        Rp {{ number_format($displayAmount, 0, ',', '.') }}
                    </span>
                </div>

                {{-- Tombol BAYAR SEKARANG --}}
                <div class="pt-2 flex justify-center">
                    <button type="button"
                            id="btn-bayar-sekarang"
                            onclick="submitPaymentWithLoading(event)"
                            class="w-48 bg-marunFigma hover:bg-marunHover text-white text-xs font-bold tracking-wider py-2.5 rounded-full transition">
                        BAYAR SEKARANG
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script
        src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"
    ></script>

    <script>
        function selectMethod(method, defaultChannel, cardEl) {
            document.getElementById('payment-method-input').value = method;
            document.getElementById('payment-channel-input').value = defaultChannel;

            document.querySelectorAll('.method-card').forEach(card => {
                card.classList.remove('border-2', 'border-marunFigma', 'bg-kremFigma/20');
                card.classList.add('border', 'border-marunFigma/60', 'bg-white');

                const check = card.querySelector('.method-check');
                if (check) {
                    check.classList.remove('bg-marunFigma', 'text-white');
                    check.classList.add('border', 'border-stone-600', 'text-stone-600');
                }
            });

            cardEl.classList.remove('border', 'border-marunFigma/60', 'bg-white');
            cardEl.classList.add('border-2', 'border-marunFigma', 'bg-kremFigma/20');

            const activeCheck = cardEl.querySelector('.method-check');
            if (activeCheck) {
                activeCheck.classList.remove('border', 'border-stone-600', 'text-stone-600');
                activeCheck.classList.add('bg-marunFigma', 'text-white');
            }
        }

        function selectChannel(method, channel, btnEl) {
            const parentCard = btnEl.closest('.method-card');
            if (parentCard) {
                selectMethod(method, channel, parentCard);
            }
            document.getElementById('payment-channel-input').value = channel;

            document.querySelectorAll('.channel-btn').forEach(b => {
                b.classList.remove('border-marunFigma', 'text-marunFigma');
                b.classList.add('border-stone-300', 'text-stone-800');
            });
            btnEl.classList.remove('border-stone-300', 'text-stone-800');
            btnEl.classList.add('border-marunFigma', 'text-marunFigma');
        }

        function updatePaymentTotal(baseAmount) {
            const code = document.getElementById('promo-code').value.trim().toUpperCase();
            const discount = (code === 'JAHITKU10') ? Math.round(baseAmount * 0.1) : 0;
            const total = Math.max(0, baseAmount - discount);

            document.getElementById('payment-total-display').textContent =
                'Rp ' + total.toLocaleString('id-ID');
        }

        async function updateMidtransOrderStatus(orderCode, status, paymentType = null) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            await fetch('{{ route('pembayaran.midtrans.status') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    order_code: orderCode,
                    status: status,
                    payment_type: paymentType,
                }),
            });
        }

        async function submitPaymentWithLoading(event = null) {
            if (event) event.preventDefault();

            const loading = document.getElementById('payment-loading');
            const btn = document.getElementById('btn-bayar-sekarang');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            loading.classList.remove('hidden');
            if (btn) btn.disabled = true;

            const payload = {
                payment_method: document.getElementById('payment-method-input')?.value || 'Midtrans Snap',
                payment_channel: document.getElementById('payment-channel-input')?.value || null,
                voucher_code: document.getElementById('promo-code')?.value || '',
                subtotal: parseInt(document.getElementById('subtotal-input')?.value, 10) || {{ $baseAmount }},
            };

            try {
                const res = await fetch('{{ route('pembayaran.snap.token') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json();
                loading.classList.add('hidden');
                if (btn) btn.disabled = false;

                if (!res.ok || !data.snap_token) {
                    alert(data.message || 'Gagal membuat transaksi Midtrans.');
                    return;
                }

                if (!window.snap || typeof window.snap.pay !== 'function') {
                    alert('Popup Midtrans Snap belum termuat. Periksa koneksi internet dan Client Key Midtrans.');
                    return;
                }

                window.snap.pay(data.snap_token, {
                    onSuccess: async function(result) {
                        await updateMidtransOrderStatus(data.order_code, 'paid', result.payment_type || null);
                        window.location.href = '{{ route('pesanan.saya') }}';
                    },
                    onPending: async function(result) {
                        await updateMidtransOrderStatus(data.order_code, 'pending', result.payment_type || null);
                        window.location.href = '{{ route('pesanan.saya') }}';
                    },
                    onError: async function(result) {
                        await updateMidtransOrderStatus(data.order_code, 'failed', result?.payment_type || null);
                        alert('Pembayaran gagal atau ditolak.');
                    },
                    onClose: function() {
                        window.location.href = '{{ route('pesanan.saya') }}';
                    }
                });
            } catch (err) {
                loading.classList.add('hidden');
                if (btn) btn.disabled = false;
                alert('Terjadi kesalahan saat menghubungi server pembayaran.');
            }
        }
    </script>
</body>
</html>