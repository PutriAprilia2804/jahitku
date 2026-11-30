@extends('layouts.app')

@section('title', 'JahitKu - Beranda')
@section('header_title', 'JahitKu')

@section('content')
    <div class="bg-marun text-krim rounded-2xl p-5 mb-4">
        <p class="text-xs uppercase tracking-wider text-krim/80 mb-1">Selamat Datang</p>
        <h1 class="text-xl font-bold leading-snug mb-2">Jahit Pas di Badan, Gaya Sesuai Maumu</h1>
        <p class="text-sm text-krim/90 mb-4">Pesan jahitan custom atau pilih katalog siap jahit langsung dari genggaman.</p>
        <a href="#custom-order" class="inline-block bg-krim text-marun font-semibold text-sm px-4 py-2.5 rounded-xl">
            Mulai Pesan Jahit
        </a>
    </div>

    <div class="bg-white rounded-2xl p-4 border border-stone-200/80">
        <h2 class="font-semibold text-marun mb-1">Status Fondasi</h2>
        <p class="text-sm text-stone-600">Bingkai mobile-first warna krem & marun sudah jalan di <code>jahitku.test</code>.</p>
    </div>
@endsection