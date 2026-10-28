@extends('layouts.app')

@section('title', '404 - Halaman Tidak Ditemukan | RimbaRent')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-16 px-4">
    <div class="max-w-md w-full text-center space-y-6">
        <div class="relative w-28 h-28 mx-auto flex items-center justify-center rounded-3xl bg-forest-100 text-forest-800 shadow-inner">
            <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span class="absolute -bottom-2 bg-forest-900 text-cream-100 text-xs font-black px-3 py-1 rounded-full uppercase tracking-widest">Error 404</span>
        </div>

        <div class="space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">Tersesat di Jalur Pendakian?</h1>
            <p class="text-sm text-gray-600 leading-relaxed">
                Halaman atau jalur yang Anda tuju sepertinya tidak ada di peta kami, atau mungkin sudah dipindahkan ke pos lain.
            </p>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('public.home') }}" class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-sm shadow-md transition">
                Kembali ke Beranda
            </a>
            <a href="{{ route('public.catalog.index') }}" class="w-full sm:w-auto px-6 py-3 rounded-2xl border border-gray-300 hover:bg-gray-100 text-gray-800 font-bold text-sm transition">
                Jelajahi Katalog Alat
            </a>
        </div>
    </div>
</div>
@endsection
