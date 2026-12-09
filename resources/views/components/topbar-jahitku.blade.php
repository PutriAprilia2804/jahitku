@props([
    'title' => 'JahitKu',
    'backUrl' => url('/'),
])

<header class="sticky top-0 z-30 bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between">
    <div class="flex items-center gap-3 min-w-0">
        <a href="{{ $backUrl }}" class="w-8 h-8 rounded-full border border-[#5E1418]/25 text-[#5E1418] hover:bg-[#5E1418]/5 flex items-center justify-center shrink-0 transition" aria-label="Kembali">
            <span class="text-sm font-bold">&larr;</span>
        </a>
        <h1 class="text-base font-bold text-[#5E1418] truncate">{{ $title }}</h1>
    </div>

    <span class="text-xs font-extrabold tracking-widest uppercase text-[#5E1418] shrink-0">
        JAHITKU
    </span>
</header>