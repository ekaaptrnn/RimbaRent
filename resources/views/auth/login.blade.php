@extends('layouts.app')

@section('title', 'Masuk Akun - RimbaRent')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white p-8 sm:p-10 rounded-3xl border border-gray-200/80 shadow-xl space-y-6">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 bg-forest-50 text-forest-700 rounded-2xl flex items-center justify-center mx-auto mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
            </div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">Masuk ke RimbaRent</h1>
            <p class="text-xs text-gray-500">Kelola reservasi sewa dan pantau status barang Anda</p>
        </div>

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Email</label>
                <input
                    type="email"
                    id="loginEmail"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="nama@email.com"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Password</label>
                <input
                    type="password"
                    id="loginPassword"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                >
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer text-gray-600">
                    <input type="checkbox" name="remember" class="rounded text-forest-600 focus:ring-forest-500">
                    <span>Ingat Saya</span>
                </label>
                <a href="{{ route('check-booking.index') }}" class="text-forest-600 font-bold hover:underline">
                    Cek Booking Tanpa Login
                </a>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-sm shadow-md transition">
                Masuk ke Akun
            </button>
        </form>

        <!-- Quick Demo Account Filler Box -->
        <div class="p-4 rounded-2xl bg-cream-50 border border-cream-200 text-xs space-y-2.5">
            <span class="font-bold text-forest-900 block text-[11px] uppercase tracking-wider">
                Akun Demo Cepat (Klik untuk Isi Otomatis):
            </span>
            <div class="grid grid-cols-3 gap-2">
                <button
                    type="button"
                    onclick="fillLogin('admin@demo.test', 'Admin#2026')"
                    class="py-1.5 px-2 rounded-lg bg-white border border-gray-200 hover:border-purple-600 text-purple-700 font-bold text-[11px] transition shadow-xs"
                >
                    Admin
                </button>
                <button
                    type="button"
                    onclick="fillLogin('staff@demo.test', 'Staff#2026')"
                    class="py-1.5 px-2 rounded-lg bg-white border border-gray-200 hover:border-forest-600 text-forest-700 font-bold text-[11px] transition shadow-xs"
                >
                    Staff
                </button>
                <button
                    type="button"
                    onclick="fillLogin('user@demo.test', 'User#2026')"
                    class="py-1.5 px-2 rounded-lg bg-white border border-gray-200 hover:border-rimbaAccent-500 text-rimbaAccent-600 font-bold text-[11px] transition shadow-xs"
                >
                    User
                </button>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 text-center text-xs text-gray-500">
            Belum punya akun? <a href="{{ route('register') }}" class="text-forest-600 font-bold hover:underline">Daftar sekarang</a>
        </div>
    </div>
</div>

<script>
    function fillLogin(email, password) {
        document.getElementById('loginEmail').value = email;
        document.getElementById('loginPassword').value = password;
    }
</script>
@endsection
