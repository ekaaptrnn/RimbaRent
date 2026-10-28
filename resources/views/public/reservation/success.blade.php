@extends('layouts.app')

@section('title', 'Reservasi Berhasil - ' . $booking->code)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl border border-gray-200/80 p-8 sm:p-12 shadow-xl text-center space-y-6">
        <div class="w-20 h-20 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>

        <div>
            <span class="text-xs uppercase tracking-widest font-extrabold text-forest-600 block mb-1">Reservasi Berhasil Dibuat</span>
            <h1 class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight">Kode Booking Anda</h1>
            <div class="inline-block mt-3 px-6 py-2.5 rounded-2xl bg-forest-50 border-2 border-forest-300 text-forest-900 text-2xl font-black tracking-wider">
                {{ $booking->code }}
            </div>
        </div>

        <!-- Status & Expiration Box -->
        <div class="p-4 rounded-2xl bg-cream-50 border border-cream-200 text-xs space-y-2 max-w-md mx-auto text-left">
            <div class="flex justify-between">
                <span class="text-gray-500">Status Pembayaran:</span>
                <span class="font-bold {{ $booking->payment_status === 'PAID' ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $booking->payment_status === 'PAID' ? 'LUNAS (CONFIRMED)' : 'MENUNGGU PEMBAYARAN' }}
                </span>
            </div>
            @if($booking->payment_status !== 'PAID')
                <div class="flex justify-between">
                    <span class="text-gray-500">Batas Waktu Bayar:</span>
                    <span class="font-bold text-red-600">{{ formatTanggalWaktuID($booking->expires_at) }}</span>
                </div>
            @endif
            <div class="flex justify-between">
                <span class="text-gray-500">Periode Sewa:</span>
                <span class="font-bold text-gray-900">{{ formatTanggalID($booking->start_date) }} s/d {{ formatTanggalID($booking->end_date) }} ({{ $booking->days }} Hari)</span>
            </div>
            <div class="flex justify-between pt-2 border-t border-cream-200 text-sm">
                <span class="font-bold text-gray-800">Total Pembayaran:</span>
                <span class="font-black text-forest-700">{{ formatRupiah($booking->total_price) }}</span>
            </div>
        </div>

        <!-- Simulation Pay Button or Action -->
        <div class="pt-4 max-w-md mx-auto space-y-3">
            @if($booking->status === 'PENDING_PAYMENT')
                <form method="POST" action="{{ route('reservation.pay', $booking->code) }}">
                    @csrf
                    <button type="submit" class="w-full py-4 rounded-2xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-sm shadow-lg shadow-forest-600/30 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Bayar Sekarang (Simulasi Sandbox)
                    </button>
                </form>
                <p class="text-[11px] text-gray-400">
                    Sistem ini menggunakan simulasi sandbox tanpa potongan uang riil. Klik tombol untuk mengonfirmasi pesanan.
                </p>
            @else
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Booking Anda telah Dikonfirmasi (Siap Diambil di Basecamp)
                </div>
            @endif

            <div class="flex gap-2 pt-2">
                <a href="{{ route('check-booking.index') }}?code={{ $booking->code }}" class="flex-1 py-3 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs hover:bg-gray-50 transition text-center">
                    Buka Kartu Pengambilan & QR
                </a>
                <a href="{{ route('home') }}" class="flex-1 py-3 rounded-xl bg-cream-200 text-forest-900 font-bold text-xs hover:bg-cream-300 transition text-center">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
