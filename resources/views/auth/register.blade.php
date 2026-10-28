@extends('layouts.app')

@section('title', 'Daftar Akun Baru - RimbaRent')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white p-8 sm:p-10 rounded-3xl border border-gray-200/80 shadow-xl space-y-6">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 bg-forest-50 text-forest-700 rounded-2xl flex items-center justify-center mx-auto mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Daftar Akun RimbaRent</h1>
            <p class="text-xs text-gray-500">Nikmati kemudahan sewa, cek status, dan riwayat booking</p>
        </div>

        <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Contoh: Eka Putra"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="nama@email.com"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor WhatsApp / HP</label>
                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    required
                    placeholder="081234567890"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Password</label>
                <input
                    type="password"
                    name="password"
                    required
                    placeholder="Minimal 6 karakter"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                    placeholder="Ulangi password"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                >
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-sm shadow-md transition">
                Daftar Sekarang
            </button>
        </form>

        <div class="pt-4 border-t border-gray-100 text-center text-xs text-gray-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-forest-600 font-bold hover:underline">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection
