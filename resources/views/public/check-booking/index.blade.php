@extends('layouts.app')

@section('title', 'Cek Status Reservasi & Tiket Sewa - RimbaRent')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl border border-gray-200/80 p-8 sm:p-12 shadow-lg space-y-6">
        <div class="text-center space-y-2">
            <div class="w-16 h-16 bg-forest-50 text-forest-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Cek Status Reservasi</h1>
            <p class="text-gray-500 text-xs sm:text-sm">
                Masukkan kode reservasi beserta email atau nomor telepon yang digunakan saat memesan untuk melihat tiket dan kartu pengambilan dengan QR code.
            </p>
        </div>

        <form method="POST" action="{{ route('check-booking.check') }}" class="space-y-4 pt-2">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Kode Reservasi Booking</label>
                <input
                    type="text"
                    name="code"
                    value="{{ old('code', request('code')) }}"
                    placeholder="Contoh: RR-261028-XXXX atau RR-DEMO-001"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm font-mono uppercase focus:ring-2 focus:ring-forest-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Email ATAU Nomor Telepon Pemesan</label>
                <input
                    type="text"
                    name="contact"
                    value="{{ old('contact') }}"
                    placeholder="Masukkan alamat email atau nomor telepon"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                >
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Periksa Status Reservasi
            </button>
        </form>

        <div class="pt-4 border-t border-gray-100 text-center">
            <span class="text-xs text-gray-400">
                Punya akun RimbaRent? <a href="{{ route('login') }}" class="text-forest-600 font-bold hover:underline">Masuk</a> untuk melihat seluruh riwayat sewa Anda.
            </span>
        </div>
    </div>
</div>
@endsection
