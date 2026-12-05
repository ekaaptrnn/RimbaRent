@extends('layouts.app')

@section('title', 'Status Booking: ' . $booking->code . ' - RimbaRent')

@php
    $hasCard = in_array($booking->status, ['CONFIRMED', 'PICKED_UP'], true);
    $latestCancel = $booking->cancelRequests->sortByDesc('created_at')->first();
@endphp

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <!-- Action Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <a href="{{ route('check-booking.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-800 flex items-center gap-1.5 transition">
            &larr; Cek Kode Lain
        </a>

        @if($hasCard)
            <a href="{{ route('check-booking.card', $booking->code) }}" target="_blank" rel="noopener"
               class="px-5 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs shadow-md transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Kartu Serah Terima
            </a>
        @endif
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-xl overflow-hidden p-8 sm:p-12 space-y-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-gray-200 gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Status Reservasi</span>
                    <x-status-badge :status="$booking->status" />
                </div>
                <h1 class="text-3xl font-black text-gray-900 font-mono tracking-tight">{{ $booking->code }}</h1>
                @if($booking->package)
                    <p class="text-xs text-gray-500 mt-1">{{ $booking->package->name }} &times; {{ $booking->package_qty }}</p>
                @endif
            </div>

            @if($qrSvg)
                <div class="flex flex-col items-center sm:items-end">
                    <div class="p-2 bg-white border-2 border-forest-600 rounded-2xl shadow-sm w-36 h-36 [&>svg]:w-full [&>svg]:h-full">
                        {!! $qrSvg !!}
                    </div>
                    <span class="text-[10px] font-mono text-gray-400 mt-1 font-bold">SCAN DI GERAI RIMBARENT</span>
                </div>
            @endif
        </div>

        <!-- Timeline -->
        <x-booking-timeline :booking="$booking" />

        <!-- Customer & Period Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 p-5 rounded-2xl bg-cream-50/60 border border-cream-200/80 text-xs">
            <div>
                <span class="text-gray-400 block mb-0.5 font-medium">Nama Pemesan:</span>
                <span class="font-bold text-gray-900 text-sm">{{ $booking->contact_name }}</span>
            </div>
            <div>
                <span class="text-gray-400 block mb-0.5 font-medium">Kontak WhatsApp:</span>
                <span class="font-bold text-gray-900 text-sm">{{ $booking->contact_phone }}</span>
            </div>
            <div>
                <span class="text-gray-400 block mb-0.5 font-medium">Tanggal Sewa (Ambil):</span>
                <span class="font-bold text-forest-700 text-sm">{{ formatTanggalID($booking->start_date) }}</span>
            </div>
            <div>
                <span class="text-gray-400 block mb-0.5 font-medium">Tanggal Selesai (Kembali):</span>
                <span class="font-bold text-forest-700 text-sm">{{ formatTanggalID($booking->end_date) }}</span>
            </div>
        </div>

        @if(!$hasCard)
            <!-- Status explanation -->
            <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-2">
                <div class="font-bold text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Penjelasan Status:
                </div>
                @if($booking->status === 'PENDING_PAYMENT')
                    <p>Pesanan menunggu pembayaran simulasi. Selesaikan sebelum <strong>{{ formatTanggalWaktuID($booking->expires_at) }}</strong> agar stok tidak dilepas.</p>
                    <div class="pt-2">
                        <a href="{{ route('reservation.success', $booking->code) }}" class="inline-block px-4 py-2 rounded-xl bg-forest-600 text-white font-bold text-xs shadow-sm">
                            Bayar Sekarang (Simulasi)
                        </a>
                    </div>
                @elseif($booking->status === 'RETURNED')
                    <p>Alat sudah dikembalikan ke basecamp dan sedang menunggu inspeksi fisik oleh staf.</p>
                @elseif($booking->status === 'COMPLETED')
                    <p>Sewa selesai. Inspeksi alat dan pengembalian uang jaminan (deposit) sudah diproses.</p>
                    @if($booking->fine_total > 0)
                        <p>Total denda: <strong>{{ formatRupiah($booking->fine_total) }}</strong>. Sisa deposit dikembalikan: <strong>{{ formatRupiah(max(0, $booking->deposit - $booking->fine_total)) }}</strong>.</p>
                    @endif
                @elseif($booking->status === 'CANCELLED')
                    <p>Pesanan ini sudah dibatalkan dan stok alat sudah dilepas.</p>
                    @if($latestCancel && $latestCancel->refund_amount > 0)
                        <p>Pengembalian dana tercatat: <strong>{{ formatRupiah($latestCancel->refund_amount) }}</strong>.</p>
                    @endif
                @elseif($booking->status === 'EXPIRED')
                    <p>Waktu pembayaran sudah lewat (kedaluwarsa). Silakan buat reservasi baru.</p>
                @endif
            </div>
        @else
            <div class="p-4 rounded-2xl bg-forest-50 border border-forest-200 text-forest-900 text-xs leading-relaxed">
                <strong>Siap diambil.</strong> Tunjukkan kartu serah terima (cetak atau dari HP) dan KTP asli ke petugas basecamp.
                Petugas akan memindai QR untuk membuka transaksi ini dan mencentang checklist alat bersama Anda.
                @if($latestCancel && $latestCancel->status === 'PENDING')
                    <span class="block mt-1 text-amber-700 font-semibold">Catatan: ada pengajuan pembatalan yang sedang ditinjau staff.</span>
                @endif
            </div>
        @endif

        <!-- Items -->
        <div class="space-y-3">
            <h3 class="text-base font-extrabold text-gray-900">Daftar Alat ({{ $booking->items->sum('qty') }} unit)</h3>
            <div class="overflow-x-auto rounded-2xl border border-gray-200">
                <table class="w-full text-xs text-left">
                    <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                        <tr>
                            <th class="p-3.5">Nama Perlengkapan</th>
                            <th class="p-3.5 text-center">Jumlah</th>
                            <th class="p-3.5 text-right">Tarif / Hari</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($booking->items as $item)
                            <tr>
                                <td class="p-3.5 font-semibold text-gray-900">{{ $item->equipment ? $item->equipment->name : 'Alat Camping' }}</td>
                                <td class="p-3.5 text-center font-bold text-forest-700">{{ $item->qty }} unit</td>
                                <td class="p-3.5 text-right text-gray-600">{{ $item->unit_price > 0 ? formatRupiah($item->unit_price) : '(Termasuk paket)' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Price Summary -->
        <div class="pt-6 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 text-xs">
            <div class="text-gray-500 space-y-1">
                <div>Subtotal Sewa ({{ $booking->days }} hari): <strong>{{ formatRupiah($booking->subtotal) }}</strong></div>
                <div>Deposit Jaminan: <strong>{{ formatRupiah($booking->deposit) }}</strong></div>
                @if($booking->protection)
                    <div class="text-forest-700 font-semibold">Proteksi Sewa: Aktif ({{ formatRupiah($booking->protection_fee) }})</div>
                @else
                    <div>Proteksi Sewa: Tidak aktif</div>
                @endif
            </div>

            <div class="text-right sm:border-l sm:border-gray-200 sm:pl-6">
                <span class="text-gray-400 font-medium block">Total Biaya:</span>
                <span class="text-2xl font-black text-forest-700">{{ formatRupiah($booking->total_price) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
