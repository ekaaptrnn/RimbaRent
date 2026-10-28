@extends('layouts.app')

@section('title', '403 Akses Ditolak - RimbaRent')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-16 px-4">
    <div class="max-w-md w-full text-center bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <div class="w-20 h-20 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">403</h1>
        <h2 class="text-xl font-bold text-gray-800 mb-4">Akses Ditolak</h2>
        <p class="text-gray-600 mb-8 leading-relaxed">
            Maaf, Anda tidak memiliki izin untuk mengakses halaman ini. Halaman ini hanya diperuntukkan bagi pengguna dengan hak akses tertentu.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('home') }}" class="px-5 py-2.5 bg-forest-600 hover:bg-forest-700 text-white font-medium rounded-xl transition shadow-sm">
                Kembali ke Beranda
            </a>
            @auth
                @if(auth()->user()->isStaffOrAdmin())
                    <a href="{{ route('staff.dashboard') }}" class="px-5 py-2.5 bg-cream-200 hover:bg-cream-300 text-forest-900 font-medium rounded-xl transition">
                        Panel Staff
                    </a>
                @else
                    <a href="{{ route('user.profile') }}" class="px-5 py-2.5 bg-cream-200 hover:bg-cream-300 text-forest-900 font-medium rounded-xl transition">
                        Area Profil
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="px-5 py-2.5 bg-cream-200 hover:bg-cream-300 text-forest-900 font-medium rounded-xl transition">
                    Masuk ke Akun
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection
