@extends('layouts.staff')
@section('title', 'Verifikasi Pembayaran - RimbaRent')
@section('page_title', 'Verifikasi Pembayaran')
@section('content')
<div class="bg-white rounded-2xl border overflow-hidden">
    <div class="p-5 border-b"><h2 class="font-extrabold">Bukti Pembayaran Menunggu Verifikasi</h2><p class="text-xs text-gray-500 mt-1">Pastikan nominal dan tujuan transfer sesuai sebelum menyetujui transaksi.</p></div>
    @forelse($bookings as $booking)
    <div class="p-5 border-b last:border-0 grid lg:grid-cols-[1fr_280px] gap-4">
        <div class="space-y-1 text-sm"><b>{{ $booking->code }} — {{ $booking->contact_name }}</b><p class="text-xs text-gray-500">{{ $booking->contact_email }} · {{ $booking->contact_phone }}</p><p>Metode: <b>{{ $booking->payment_method }}</b></p><p>Total: <b class="text-forest-700">Rp{{ number_format($booking->total_price,0,',','.') }}</b></p><p class="text-xs text-gray-400">Dikirim {{ $booking->updated_at->format('d/m/Y H:i') }}</p></div>
        <div class="space-y-2">
            <a
    href="{{ route('staff.payments.proof', $booking->code) }}"
    target="_blank"
    rel="noopener"
    class="block text-center rounded-xl border p-3 text-sm font-bold text-forest-700"
>
    Buka Bukti Pembayaran
</a>
            <form method="POST" action="{{ route('staff.payments.approve', $booking->code) }}" onsubmit="return confirm('Sudah memeriksa bukti dan nominal pembayaran?')">@csrf<button class="w-full rounded-xl bg-forest-700 text-white p-3 text-sm font-bold">Verifikasi & Konfirmasi Booking</button></form></div>
    </div>
    @empty <p class="p-6 text-sm text-gray-500">Tidak ada pembayaran yang menunggu verifikasi.</p> @endforelse
    <div class="p-4">{{ $bookings->links() }}</div>
</div>
@endsection