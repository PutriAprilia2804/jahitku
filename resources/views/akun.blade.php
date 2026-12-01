@php
    $user = Auth::user();
    $profileSession = session('jahitku_profile', []);

    $displayName = $profileSession['name'] ?? ($user->name ?? 'Putri Aprilia');
    $displayEmail = $profileSession['email'] ?? ($user->email ?? 'Putriaprilia@gmail.com');
    $displayPhone = $profileSession['phone'] ?? ($user->phone ?? '081234567890');
    $displayAddress = $profileSession['address'] ?? ($user->address ?? 'Desa Talun Kenas, Kec. STM Hilir, Kab. Deli Serdang, Sumatera Utara');

    $wishlistData = $wishlistItems ?? [];
    $addressList = $addresses ?? [
        [
            'label' => 'Alamat Utama',
            'recipient' => $displayName,
            'detail' => $displayAddress,
        ],
    ];
    $faqList = $faqs ?? [
        [
            'q' => 'Berapa lama estimasi pengerjaan pakaian kustom?',
            'a' => 'Umumnya 5–10 hari kerja tergantung kerumitan model dan ketersediaan bahan.',
        ],
        [
            'q' => 'Bagaimana cara mengajukan permak pakaian?',
            'a' => 'Masuk ke menu Permak Pakaian, pilih layanan dan pakaian, unggah foto bila perlu, lalu atur antar/jemput.',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun - JahitKu</title>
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

        {{-- ================= KONTEN UTAMA AKUN ================= --}}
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

            {{-- Judul Halaman "Akun" --}}
            <div class="flex items-center justify-between mb-3.5">
                <h1 class="text-base font-bold text-marunFigma">Akun</h1>
                <button type="button"
                        onclick="openSection('edit-profil')"
                        class="text-[11px] font-bold text-marunFigma bg-kremFigma hover:bg-kremFigma/80 border border-marunFigma/30 px-3 py-1 rounded-full transition">
                    Edit Profil
                </button>
            </div>

            {{-- Notifikasi Berhasil Simpan Profil --}}
            @if (session('notif_profil'))
                <div class="mb-3 px-3 py-2 rounded-xl bg-notifPink border border-marunFigma/40 text-[11px] font-bold text-black">
                    {{ session('notif_profil') }}
                </div>
            @endif

            {{-- Profil Pengguna --}}
            <div class="flex items-center justify-between gap-3 mb-5">
                <div class="flex items-center gap-3.5 min-w-0">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=240&q=80"
                         alt="{{ $displayName }}"
                         class="w-16 h-16 rounded-full object-cover border border-marunFigma/30 shrink-0">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-black truncate">{{ $displayName }}</p>
                        <p class="text-xs text-stone-700 truncate">{{ $displayEmail }}</p>
                        <p class="text-[11px] text-stone-500 truncate mt-0.5">{{ $displayPhone }}</p>
                    </div>
                </div>
            </div>

            {{-- 6 Menu Utama --}}
            <div class="space-y-2.5">
                {{-- 1. Pesanan Saya --}}
                <a href="{{ route('pesanan.saya') }}"
                   class="w-full flex items-center justify-between border border-marunFigma/65 hover:bg-kremFigma/25 rounded-xl px-3.5 py-2.5 text-left transition">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                        </svg>
                        <span class="text-xs font-bold text-black">Pesanan Saya</span>
                    </div>
                    <svg class="w-4 h-4 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                {{-- 2. Alamat Saya --}}
                <button type="button"
                        onclick="openSection('alamat')"
                        class="w-full flex items-center justify-between border border-marunFigma/65 hover:bg-kremFigma/25 rounded-xl px-3.5 py-2.5 text-left transition">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="text-xs font-bold text-black">Alamat Saya</span>
                    </div>
                    <svg class="w-4 h-4 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                {{-- 3. Favorit (Wishlist) --}}
                <a href="{{ Route::has('wishlist') ? route('wishlist') : '#' }}"
                   @if (!Route::has('wishlist')) onclick="event.preventDefault(); openSection('favorit');" @endif
                   class="w-full flex items-center justify-between border border-marunFigma/65 hover:bg-kremFigma/25 rounded-xl px-3.5 py-2.5 text-left transition">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span class="text-xs font-bold text-black">Favorit</span>
                    </div>
                    <svg class="w-4 h-4 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                {{-- 4. Ulasan Saya --}}
                <a href="{{ route('ulasan') }}"
                   class="w-full flex items-center justify-between border border-marunFigma/65 hover:bg-kremFigma/25 rounded-xl px-3.5 py-2.5 text-left transition">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-6 8l-4-4V5a2 2 0 012-2h14a2 2 0 012 2v11a2 2 0 01-2 2H7z"/>
                        </svg>
                        <span class="text-xs font-bold text-black">Ulasan Saya</span>
                    </div>
                    <svg class="w-4 h-4 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                {{-- 5. Bantuan & FAQ --}}
                <button type="button"
                        onclick="openSection('bantuan')"
                        class="w-full flex items-center justify-between border border-marunFigma/65 hover:bg-kremFigma/25 rounded-xl px-3.5 py-2.5 text-left transition">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-xs font-bold text-black">Bantuan &amp; FAQ</span>
                    </div>
                    <svg class="w-4 h-4 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                {{-- 6. Pengaturan --}}
                <button type="button"
                        onclick="openSection('pengaturan')"
                        class="w-full flex items-center justify-between border border-marunFigma/65 hover:bg-kremFigma/25 rounded-xl px-3.5 py-2.5 text-left transition">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="text-xs font-bold text-black">Pengaturan</span>
                    </div>
                    <svg class="w-4 h-4 text-black shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- ================= DRAWER / MODAL DETAIL SUB-MENU ================= --}}
        <div id="account-modal"
             onclick="closeSection()"
             class="hidden fixed inset-0 z-40 flex items-end justify-center bg-black/35">
            <div onclick="event.stopPropagation()"
                 class="w-full max-w-[430px] bg-white border-t-2 border-marunFigma rounded-t-3xl px-4 pt-4 pb-8 shadow-2xl max-h-[82vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-3">
                    <h2 id="modal-title" class="text-sm font-bold text-marunFigma">Detail</h2>
                    <button type="button" onclick="closeSection()" class="text-xs font-bold text-marunFigma px-2 py-1">
                        Tutup ✕
                    </button>
                </div>

                {{-- Form Edit Profil --}}
                <div id="panel-edit-profil" class="panel-box hidden">
                    <form method="POST" action="{{ route('akun.profil.update') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold text-black mb-1">Nama Lengkap</label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $displayName) }}"
                                   required
                                   class="w-full border border-marunFigma/50 rounded-xl px-3 py-2 text-xs text-black focus:outline-none focus:border-marunFigma">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-black mb-1">Email</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email', $displayEmail) }}"
                                   required
                                   class="w-full border border-marunFigma/50 rounded-xl px-3 py-2 text-xs text-black focus:outline-none focus:border-marunFigma">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-black mb-1">No. WhatsApp / HP</label>
                            <input type="text"
                                   name="phone"
                                   value="{{ old('phone', $displayPhone) }}"
                                   class="w-full border border-marunFigma/50 rounded-xl px-3 py-2 text-xs text-black focus:outline-none focus:border-marunFigma">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-black mb-1">Alamat Utama</label>
                            <textarea name="address"
                                      rows="2"
                                      class="w-full border border-marunFigma/50 rounded-xl px-3 py-2 text-xs text-black focus:outline-none focus:border-marunFigma">{{ old('address', $displayAddress) }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full bg-marunFigma hover:bg-marunHover text-white text-xs font-bold py-2.5 rounded-full transition">
                            Simpan Perubahan Profil
                        </button>
                    </form>
                </div>

                {{-- Konten Alamat Saya --}}
                <div id="panel-alamat" class="panel-box hidden space-y-2.5">
                    @foreach ($addressList as $addr)
                        <div class="border border-marunFigma/40 rounded-xl p-3">
                            <p class="text-[10px] font-bold uppercase text-marunFigma">{{ $addr['label'] }}</p>
                            <p class="text-xs font-bold text-black mt-0.5">{{ $addr['recipient'] }}</p>
                            <p class="text-xs text-stone-700 mt-0.5">{{ $addr['detail'] }}</p>
                        </div>
                    @endforeach

                    <button type="button"
                            onclick="openSection('edit-profil')"
                            class="w-full border border-marunFigma text-marunFigma hover:bg-kremFigma/40 text-xs font-bold py-2 rounded-full transition">
                        Ubah Alamat
                    </button>
                </div>

                {{-- Konten Favorit --}}
                <div id="panel-favorit" class="panel-box hidden space-y-2.5">
                    @if (count($wishlistData) > 0)
                        @foreach ($wishlistData as $slug => $fav)
                            <div class="flex items-center justify-between border border-marunFigma/40 rounded-xl p-2.5">
                                <div>
                                    <p class="text-xs font-bold text-black">{{ $fav['name'] ?? $slug }}</p>
                                    <p class="text-[11px] text-marunFigma font-semibold">
                                        Rp {{ number_format((int) ($fav['price'] ?? 0), 0, ',', '.') }}
                                    </p>
                                </div>
                                @if (Route::has('produk.detail'))
                                    <a href="{{ route('produk.detail', $slug) }}"
                                       class="bg-marunFigma text-white text-[10px] font-bold px-3 py-1.5 rounded-full">
                                        Lihat
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <p class="text-xs text-stone-600 py-3">Belum ada produk favorit tersimpan.</p>
                    @endif
                </div>

                {{-- Konten Bantuan & FAQ --}}
                <div id="panel-bantuan" class="panel-box hidden space-y-2.5">
                    @foreach ($faqList as $faq)
                        <div class="border border-marunFigma/40 rounded-xl p-3">
                            <p class="text-xs font-bold text-black">{{ $faq['q'] }}</p>
                            <p class="text-xs text-stone-700 mt-1">{{ $faq['a'] }}</p>
                        </div>
                    @endforeach

                    <a href="{{ route('chat.room') }}"
                       class="block w-full text-center bg-marunFigma hover:bg-marunHover text-white text-xs font-bold py-2.5 rounded-full transition">
                        Chat Jahitku Official
                    </a>
                </div>

                {{-- Konten Pengaturan --}}
                <div id="panel-pengaturan" class="panel-box hidden space-y-3">
                    <button type="button"
                            onclick="openSection('edit-profil')"
                            class="w-full flex items-center justify-between border border-marunFigma/40 hover:bg-kremFigma/30 rounded-xl p-3 text-left transition">
                        <span class="text-xs font-bold text-black">Edit Profil &amp; Kontak</span>
                        <span class="text-[10px] font-bold text-marunFigma">Ubah →</span>
                    </button>

                    <div class="border border-marunFigma/40 rounded-xl p-3 flex items-center justify-between">
                        <span class="text-xs font-bold text-black">Notifikasi Pesanan &amp; Promo</span>
                        <span class="text-[10px] font-bold text-marunFigma bg-kremFigma px-2.5 py-1 rounded-full">Aktif</span>
                    </div>

                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full bg-marunFigma hover:bg-marunHover text-white text-xs font-bold py-2.5 rounded-full transition">
                                Keluar Akun
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- ================= BOTTOM NAVIGATION (5 MENU) ================= --}}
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

    <script>
        const titles = {
            'edit-profil': 'Edit Profil',
            alamat: 'Alamat Saya',
            favorit: 'Favorit',
            bantuan: 'Bantuan & FAQ',
            pengaturan: 'Pengaturan',
        };

        function openSection(key) {
            document.querySelectorAll('.panel-box').forEach(box => box.classList.add('hidden'));
            const target = document.getElementById('panel-' + key);
            if (target) {
                target.classList.remove('hidden');
            }
            document.getElementById('modal-title').textContent = titles[key] || 'Detail';
            document.getElementById('account-modal').classList.remove('hidden');
        }

        function closeSection() {
            document.getElementById('account-modal').classList.add('hidden');
        }
    </script>
</body>
</html>