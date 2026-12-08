@extends('layouts.app')

@section('title', 'Reservasi Berhasil - ' . $booking->code)

@php
    $isPending = $booking->status === 'PENDING_PAYMENT';
    $canPrintCard = in_array($booking->status, ['CONFIRMED', 'PICKED_UP'], true);
    // expires_at disimpan dalam jam WIB oleh BookingService, jadi ditandai +07:00 untuk JavaScript
    $expiresIso = $booking->expires_at ? $booking->expires_at->format('Y-m-d\TH:i:s') . '+07:00' : null;
@endphp

@section('content')
<div class="max-w-3xl mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl border border-gray-200/80 p-8 sm:p-12 shadow-xl text-center space-y-6">
        <div class="w-20 h-20 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>

        <div>
            <span class="text-xs uppercase tracking-widest font-extrabold text-forest-600 block mb-1">Reservasi Berhasil Dibuat</span>
            <h1 class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight">Kode Booking Anda</h1>
            <div class="inline-flex items-center gap-3 mt-3 px-6 py-2.5 rounded-2xl bg-forest-50 border-2 border-forest-300 text-forest-900">
                <span id="bookingCode" class="text-2xl font-black tracking-wider font-mono">{{ $booking->code }}</span>
                <button type="button" id="copyCodeBtn" class="text-[11px] font-bold px-2 py-1 rounded-lg bg-white border border-forest-200 hover:bg-forest-100 transition">Salin</button>
            </div>
            <p class="text-xs text-gray-500 mt-2">Simpan kode ini. Status booking bisa dicek kapan saja lewat menu <strong>Cek Booking</strong>.</p>
        </div>

        <!-- Status & payment deadline -->
        <div class="p-4 rounded-2xl bg-cream-50 border border-cream-200 text-xs space-y-2 max-w-md mx-auto text-left">
            <div class="flex justify-between gap-4">
                <span class="text-gray-500">Status:</span>
                <x-status-badge :status="$booking->status" />
            </div>
            @if($isPending && $booking->expires_at)
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Batas Waktu Bayar:</span>
                    <span class="font-bold text-red-600">{{ formatTanggalWaktuID($booking->expires_at) }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Sisa Waktu:</span>
                    <span id="countdown" class="font-mono font-bold text-red-600" data-expires="{{ $expiresIso }}">--:--</span>
                </div>
            @endif
            <div class="flex justify-between gap-4">
                <span class="text-gray-500">Periode Sewa:</span>
                <span class="font-bold text-gray-900 text-right">{{ formatTanggalID($booking->start_date) }} s/d {{ formatTanggalID($booking->end_date) }} ({{ $booking->days }} Hari)</span>
            </div>
            @if($booking->package)
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Paket:</span>
                    <span class="font-bold text-gray-900 text-right">{{ $booking->package->name }} &times; {{ $booking->package_qty }}</span>
                </div>
            @endif

            <div class="pt-2 border-t border-cream-200 space-y-1">
                @foreach($booking->items as $item)
                    <div class="flex justify-between gap-4 text-gray-600">
                        <span>{{ $item->equipment ? $item->equipment->name : 'Alat Camping' }}</span>
                        <span class="font-semibold">{{ $item->qty }} unit</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-2 border-t border-cream-200 space-y-1">
                <div class="flex justify-between text-gray-600"><span>Subtotal sewa</span><span>{{ formatRupiah($booking->subtotal) }}</span></div>
                <div class="flex justify-between text-gray-600"><span>Deposit</span><span>{{ formatRupiah($booking->deposit) }}</span></div>
                @if($booking->protection)
                    <div class="flex justify-between text-forest-700"><span>Proteksi sewa (10%)</span><span>{{ formatRupiah($booking->protection_fee) }}</span></div>
                @endif
            </div>
            <div class="flex justify-between pt-2 border-t border-cream-200 text-sm">
                <span class="font-bold text-gray-800">Total Pembayaran:</span>
                <span class="font-black text-forest-700">{{ formatRupiah($booking->total_price) }}</span>
            </div>
        </div>

        <!-- Payment / next action -->
        <div class="pt-4 max-w-md mx-auto space-y-3">
            @if($isPending)
                @if($booking->payment_proof_path)
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold">Bukti pembayaran sudah dikirim melalui {{ $booking->payment_method }} dan sedang menunggu verifikasi staff.</div>
                @else
                    <form method="POST" enctype="multipart/form-data" action="{{ route('reservation.payment-proof', $booking->code) }}" class="text-left rounded-2xl border border-gray-200 p-4 space-y-3">
                        @csrf
                        <p class="text-sm font-extrabold text-gray-900">Kirim Bukti Pembayaran</p>
                        <label class="block text-xs font-bold text-gray-700">Metode pembayaran</label>
                        <select name="payment_method" required class="w-full rounded-xl border border-gray-300 p-3 text-sm"><option value="">Pilih metode</option><option value="TRANSFER">Transfer Bank</option><option value="QRIS">QRIS</option></select>
                        <label class="block text-xs font-bold text-gray-700">Foto bukti transfer / pembayaran (JPG/PNG, maks. 5 MB)</label>
                        <input type="file" name="proof" accept="image/jpeg,image/png,image/webp" required class="w-full rounded-xl border border-gray-300 p-3 text-xs">
                        <button type="submit" class="w-full py-4 rounded-2xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-sm">Kirim Bukti untuk Diverifikasi</button>
                    </form>
                @endif
            @elseif($canPrintCard)
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Booking dikonfirmasi. Bawa kartu serah terima & KTP saat mengambil alat.
                </div>
                <a href="{{ route('check-booking.card', $booking->code) }}" target="_blank" rel="noopener"
                   class="w-full py-4 rounded-2xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-sm shadow-lg shadow-forest-600/30 transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak Kartu Serah Terima (QR)
                </a>
            @else
                <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 text-gray-700 text-xs font-bold">
                    Status booking saat ini: {{ statusBadgeInfo($booking->status)['label'] }}.
                </div>
            @endif

            <div class="flex gap-2 pt-2">
                <a href="{{ route('check-booking.show', $booking->code) }}" class="flex-1 py-3 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs hover:bg-gray-50 transition text-center">
                    Lihat Status Booking
                </a>
                @auth
                    @if(auth()->user()->isUser())
                        <a href="{{ route('user.bookings.history') }}" class="flex-1 py-3 rounded-xl bg-cream-200 text-forest-900 font-bold text-xs hover:bg-cream-300 transition text-center">
                            Riwayat Sewa Saya
                        </a>
                    @endif
                @else
                    <a href="{{ route('home') }}" class="flex-1 py-3 rounded-xl bg-cream-200 text-forest-900 font-bold text-xs hover:bg-cream-300 transition text-center">
                        Kembali ke Beranda
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const copyBtn = document.getElementById('copyCodeBtn');
    if (copyBtn && navigator.clipboard) {
        copyBtn.addEventListener('click', async () => {
            await navigator.clipboard.writeText(document.getElementById('bookingCode').textContent.trim());
            copyBtn.textContent = 'Tersalin!';
            setTimeout(() => { copyBtn.textContent = 'Salin'; }, 1500);
        });
    }

    const countdown = document.getElementById('countdown');
    if (!countdown || !countdown.dataset.expires) return;
    const expiresAt = new Date(countdown.dataset.expires).getTime();
    const tick = () => {
        const remaining = Math.max(0, Math.floor((expiresAt - Date.now()) / 1000));
        const minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
        const seconds = String(remaining % 60).padStart(2, '0');
        countdown.textContent = remaining > 0 ? minutes + ':' + seconds : 'Waktu habis - booking akan kedaluwarsa';
        if (remaining <= 0) clearInterval(timer);
    };
    const timer = setInterval(tick, 1000);
    tick();
})();
</script>
@endpush
