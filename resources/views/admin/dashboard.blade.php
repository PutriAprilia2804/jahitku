<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - JahitKu</title>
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
<body class="bg-stone-100 text-stone-800 antialiased">
    <div class="min-h-screen flex">

        {{-- Sidebar Desktop --}}
        <aside class="w-64 bg-marunFigma text-white flex flex-col justify-between shrink-0">
            <div class="p-6">
                <div class="flex items-center gap-2.5 pb-6 border-b border-white/15">
                    <svg class="w-8 h-6 text-kremFigma" viewBox="0 0 120 90" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M52 24C52 17.5 56.5 13 62 13C67.5 13 71.5 17 71.5 22C71.5 26.5 68 29 63 32L60 34"
                              stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                        <path d="M60 34L16 62C12.5 64.2 14 69.5 18.2 69.5H101.8C106 69.5 107.5 64.2 104 62L60 34Z"
                              stroke="currentColor" stroke-width="6" stroke-linejoin="round"/>
                    </svg>
                    <div>
                        <span class="font-brand text-base font-bold tracking-wider text-kremFigma block">JAHITKU</span>
                        <span class="text-[11px] text-white/75">Admin Dashboard</span>
                    </div>
                </div>

                <nav class="mt-6 space-y-1.5 text-sm">
                    <a href="#section-pesanan" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-white/15 text-kremFigma font-semibold">
                        <span>📦</span> Kelola Pesanan
                    </a>
                    <a href="#section-produk" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-white/90 font-medium transition">
                        <span>👗</span> Katalog Produk
                    </a>
                    <a href="#section-ulasan" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-white/90 font-medium transition">
                        <span>⭐</span> Ulasan Pelanggan
                    </a>
                </nav>
            </div>

            <div class="p-6 border-t border-white/15 space-y-2">
                <a href="{{ route('dashboard') }}"
                   class="block w-full text-center bg-kremFigma text-marunFigma text-xs font-bold py-2.5 rounded-xl hover:opacity-95 transition">
                    Lihat Aplikasi Customer →
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-center border border-white/30 text-white/85 text-xs font-semibold py-2 rounded-xl hover:bg-white/10 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten Utama Desktop --}}
        <main class="flex-1 p-8 overflow-y-auto">
            <div class="max-w-6xl mx-auto space-y-8">

                {{-- Top Header --}}
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-marunFigma">Dashboard Admin JahitKu</h1>
                        <p class="text-xs text-stone-500 mt-0.5">Kelola pesanan kustom, permak, produk katalog, dan ulasan pelanggan.</p>
                    </div>
                    <div class="bg-kremFigma border border-marunFigma/30 px-4 py-2 rounded-xl text-xs font-semibold text-marunFigma">
                        Admin: {{ 'MinJa' }}
                    </div>
                </div>

                @if (session('admin_notif'))
                    <div class="bg-notifPink border border-marunFigma text-marunFigma px-4 py-3 rounded-xl text-xs font-bold flex items-center justify-between">
                        <span>{{ session('admin_notif') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-marunFigma/70 hover:text-marunFigma">✕</button>
                    </div>
                @endif

                {{-- Kartu Statistik --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-sm">
                        <p class="text-xs text-stone-500 font-medium">Total Pesanan</p>
                        <p class="text-2xl font-bold text-marunFigma mt-1">{{ $stats['total_orders'] }}</p>
                    </div>
                    <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-sm">
                        <p class="text-xs text-stone-500 font-medium">Total Pendapatan</p>
                        <p class="text-2xl font-bold text-marunFigma mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-sm">
                        <p class="text-xs text-stone-500 font-medium">Produk Katalog</p>
                        <p class="text-2xl font-bold text-marunFigma mt-1">{{ $stats['total_products'] }}</p>
                    </div>
                    <div class="bg-white rounded-2xl p-5 border border-stone-200 shadow-sm">
                        <p class="text-xs text-stone-500 font-medium">Total Ulasan</p>
                        <p class="text-2xl font-bold text-marunFigma mt-1">{{ $stats['total_reviews'] }}</p>
                    </div>
                </div>

                {{-- SECTION 1: KELOLA PESANAN --}}
                <section id="section-pesanan" class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-stone-200 flex items-center justify-between bg-kremFigma/40">
                        <div>
                            <h2 class="text-base font-bold text-marunFigma">Daftar Pesanan Masuk</h2>
                            <p class="text-xs text-stone-500">Ubah status pesanan di sini — status & pelacakan di akun customer akan langsung ikut berubah.</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-stone-50 border-b border-stone-200 text-[11px] uppercase text-stone-500">
                                    <th class="py-3 px-4">Kode & Waktu</th>
                                    <th class="py-3 px-4">Pelanggan</th>
                                    <th class="py-3 px-4">Detail Item</th>
                                    <th class="py-3 px-4">Total</th>
                                    <th class="py-3 px-4">Update Status & Step Lacak</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 text-xs">
                                @forelse ($orders as $order)
                                    <tr class="hover:bg-stone-50/70 align-top">
                                        <td class="py-3.5 px-4">
                                            <p class="font-bold text-marunFigma">#{{ $order['code'] }}</p>
                                            <p class="text-[11px] text-stone-500 mt-0.5">{{ $order['ordered_at'] }}</p>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <p class="font-semibold text-stone-800">{{ $order['customer_name'] }}</p>
                                            <p class="text-[11px] text-stone-500">{{ $order['customer_email'] }}</p>
                                        </td>
                                        <td class="py-3.5 px-4 max-w-xs">
                                            <ul class="list-disc list-inside space-y-0.5 text-stone-700">
                                                @foreach ($order['items'] as $it)
                                                    <li>{{ $it }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td class="py-3.5 px-4 font-bold text-stone-900">
                                            Rp {{ number_format($order['total_amount'], 0, ',', '.') }}
                                            <span class="block text-[10px] font-normal text-stone-500">{{ $order['payment_method'] }}</span>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <form method="POST" action="{{ route('admin.pesanan.status', $order['id']) }}" class="flex flex-wrap items-center gap-2">
                                                @csrf
                                                <select name="status_group" class="border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs bg-white">
                                                    <option value="belum_bayar" @selected($order['status_group'] === 'belum_bayar')>Belum Bayar</option>
                                                    <option value="diproses" @selected($order['status_group'] === 'diproses')>Diproses / Dijahit</option>
                                                    <option value="dikirim" @selected($order['status_group'] === 'dikirim')>Dikirim</option>
                                                    <option value="selesai" @selected($order['status_group'] === 'selesai')>Selesai</option>
                                                    <option value="dibatalkan" @selected($order['status_group'] === 'dibatalkan')>Dibatalkan</option>
                                                </select>

                                                <select name="payment_status" class="border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs bg-white">
                                                    <option value="pending" @selected($order['payment_status'] === 'pending')>Pending</option>
                                                    <option value="paid" @selected($order['payment_status'] === 'paid')>Lunas (Paid)</option>
                                                    <option value="failed" @selected($order['payment_status'] === 'failed')>Gagal</option>
                                                </select>

                                                <select name="step" class="border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs bg-white" title="Tahap Lacak Pesanan">
                                                    <option value="1" @selected($order['step'] === 1)>Step 1: Diterima</option>
                                                    <option value="2" @selected($order['step'] === 2)>Step 2: Dijahit</option>
                                                    <option value="3" @selected($order['step'] === 3)>Step 3: Dikirim</option>
                                                    <option value="4" @selected($order['step'] === 4)>Step 4: Selesai</option>
                                                </select>

                                                <button type="submit"
                                                        class="bg-marunFigma hover:bg-marunHover text-white font-bold px-3 py-1.5 rounded-lg text-xs transition">
                                                    Simpan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-stone-400">Belum ada pesanan masuk dari customer.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- SECTION 2: KATALOG PRODUK --}}
                <section id="section-produk" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {{-- Form Tambah Produk --}}
                    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6">
                        <h2 class="text-base font-bold text-marunFigma mb-1">Tambah Produk Baru</h2>
                        <p class="text-xs text-stone-500 mb-4">Produk baru langsung tampil di katalog customer.</p>

                        <form method="POST" action="{{ route('admin.produk.simpan') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
                            @csrf
                            <div>
                                <label class="block font-semibold mb-1">Nama Produk</label>
                                <input type="text" name="name" required placeholder="Contoh: Kebaya Modern Tile"
                                       class="w-full border border-stone-300 rounded-lg px-3 py-2">
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block font-semibold mb-1">Kategori</label>
                                    <select name="category" class="w-full border border-stone-300 rounded-lg px-3 py-2 bg-white">
                                        <option value="wanita">Wanita</option>
                                        <option value="pria">Pria</option>
                                        <option value="bahan">Bahan Kain</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-semibold mb-1">Harga (Rp)</label>
                                    <input type="number" name="price" required min="1000" placeholder="220000"
                                           class="w-full border border-stone-300 rounded-lg px-3 py-2">
                                </div>
                            </div>

                            <div>
                                <label class="block font-semibold mb-1">Deskripsi Singkat</label>
                                <textarea name="description" rows="2" placeholder="Detail bahan dan model..."
                                          class="w-full border border-stone-300 rounded-lg px-3 py-2"></textarea>
                            </div>

                            <div>
                                <label class="block font-semibold mb-1">Foto Produk (Opsional)</label>
                                <input type="file" name="image_file" accept="image/png,image/jpeg"
                                       class="w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-kremFigma file:text-marunFigma file:font-semibold">
                            </div>

                            <button type="submit"
                                    class="w-full bg-marunFigma hover:bg-marunHover text-white font-bold py-2.5 rounded-xl transition">
                                + Tambah ke Katalog
                            </button>
                        </form>
                    </div>

                    {{-- Daftar Produk --}}
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-stone-200 bg-kremFigma/40">
                            <h2 class="text-base font-bold text-marunFigma">Daftar Produk Aktif ({{ count($products) }})</h2>
                        </div>
                        <div class="divide-y divide-stone-100 max-h-[380px] overflow-y-auto">
                            @foreach ($products as $prod)
                                @php
                                    $pImg = trim((string) ($prod['image'] ?? ''));
                                    $pSrc = \Illuminate\Support\Str::startsWith($pImg, ['http://', 'https://'])
                                        ? $pImg
                                        : asset(ltrim($pImg, '/'));
                                @endphp
                                <div class="flex items-center justify-between gap-4 px-6 py-3 text-xs">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $pSrc }}" alt="{{ $prod['name'] }}" class="w-12 h-12 rounded-lg object-cover bg-stone-100">
                                        <div>
                                            <p class="font-bold text-stone-800">{{ $prod['name'] }}</p>
                                            <p class="text-[11px] text-stone-500 uppercase">{{ $prod['category'] }} • {{ $prod['reviews'] }}</p>
                                        </div>
                                    </div>
                                    <p class="font-bold text-marunFigma">Rp {{ number_format((int) $prod['price'], 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                {{-- SECTION 3: ULASAN PELANGGAN --}}
                <section id="section-ulasan" class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-stone-200 bg-kremFigma/40">
                        <h2 class="text-base font-bold text-marunFigma">Moderasi Ulasan Pelanggan</h2>
                    </div>
                    <div class="divide-y divide-stone-100 text-xs">
                        @forelse ($reviews as $rev)
                            <div class="px-6 py-3.5 flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-bold text-stone-800">
                                        {{ $rev['author'] }}
                                        <span class="text-amber-500 ml-1">{{ str_repeat('★', $rev['rating']) }}</span>
                                        <span class="text-[11px] font-normal text-stone-400 ml-1">({{ $rev['time'] }})</span>
                                    </p>
                                    <p class="text-stone-600 mt-0.5">{{ $rev['comment'] }}</p>
                                </div>
                                <form method="POST" action="{{ route('admin.ulasan.hapus', $rev['id']) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:underline font-semibold">Hapus</button>
                                </form>
                            </div>
                        @empty
                            <p class="py-6 text-center text-stone-400">Belum ada ulasan tersimpan di database.</p>
                        @endforelse
                    </div>
                </section>

            </div>
        </main>
    </div>
</body>
</html>