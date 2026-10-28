@extends('layouts.app')

@section('title', 'Status Booking: ' . $booking->code . ' - RimbaRent')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <!-- Action Top Bar -->
    <div class="flex items-center justify-between mb-6 no-print">
        <a href="{{ route('check-booking.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-800 flex items-center gap-1.5 transition">
            &larr; Cek Kode Lain
        </a>

        @if(in_array($booking->status, ['CONFIRMED', 'PICKED_UP']))
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs shadow-md transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Kartu Serah Terima
            </button>
        @endif
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-xl overflow-hidden p-8 sm:p-12 space-y-8 print:border-none print:shadow-none print:p-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-gray-200 gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Kartu Reservasi & Serah Terima</span>
                    <x-status-badge :status="$booking->status" />
                </div>
                <h1 class="text-3xl font-black text-gray-900 font-mono tracking-tight">{{ $booking->code }}</h1>
            </div>

            <!-- QR Code Section -->
            @if(in_array($booking->status, ['CONFIRMED', 'PICKED_UP']))
                <div class="flex flex-col items-center sm:items-end">
                    <div class="p-2.5 bg-white border-2 border-forest-600 rounded-2xl shadow-sm">
                        <!-- Standard dynamic QR Code generator API -->
                        <img
                            src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data={{ urlencode($booking->code) }}"
                            alt="QR Code {{ $booking->code }}"
                            class="w-28 h-28"
                        >
                    </div>
                    <span class="text-[10px] font-mono text-gray-400 mt-1 font-bold">SCAN DI GERAI RIMBARENT</span>
                </div>
            @endif
        </div>

        <!-- Customer & Period Info Grid -->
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

        @if(!in_array($booking->status, ['CONFIRMED', 'PICKED_UP']))
            <!-- Non-eligible Status Notice -->
            <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-2">
                <div class="font-bold text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Penjelasan Status:
                </div>
                @if($booking->status === 'PENDING_PAYMENT')
                    <p>Pesanan Anda sedang menunggu pembayaran simulasi. Silakan selesaikan pembayaran sebelum <strong>{{ formatTanggalWaktuID($booking->expires_at) }}</strong> agar stok tidak kedaluwarsa.</p>
                    <div class="pt-2">
                        <a href="{{ route('reservation.success', $booking->code) }}" class="inline-block px-4 py-2 rounded-xl bg-forest-600 text-white font-bold text-xs shadow-sm">
                            Bayar Sekarang (Simulasi)
                        </a>
                    </div>
                @elseif($booking->status === 'RETURNED')
                    <p>Alat telah diserahkan kembali ke basecamp RimbaRent dan saat ini sedang menunggu antrean inspeksi fisik oleh staf kami.</p>
                @elseif($booking->status === 'COMPLETED')
                    <p>Sewa telah selesai. Seluruh inspeksi alat dan pengembalian uang jaminan (deposit) telah diproses.</p>
                @elseif($booking->status === 'CANCELLED')
                    <p>Pesanan ini telah dibatalkan dan ketersediaan stok telah dilepas.</p>
                @elseif($booking->status === 'EXPIRED')
                    <p>Waktu pembayaran telah melebihi batas (kedaluwarsa). Silakan buat reservasi baru.</p>
                @endif
            </div>
        @else
            <!-- Handover Checklist Section (Checklist Serah Terima) -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-gray-900">Checklist Serah Terima Fisik Alat</h3>
                    <span class="text-xs text-gray-500 font-medium">Beri centang saat serah terima barang</span>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-gray-200">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                            <tr>
                                <th class="p-3.5">Nama Perlengkapan</th>
                                <th class="p-3.5 text-center">Jumlah Unit</th>
                                <th class="p-3.5 text-center w-32 border-l border-gray-200 bg-forest-50/50">Diambil [ &check; ]</th>
                                <th class="p-3.5 text-center w-32 border-l border-gray-200 bg-cream-50/50">Kembali [ &check; ]</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($booking->items as $item)
                                <tr class="hover:bg-gray-50/50">
                                    <td class="p-3.5 font-semibold text-gray-900">
                                        {{ $item->equipment ? $item->equipment->name : 'Alat Camping' }}
                                    </td>
                                    <td class="p-3.5 text-center font-bold text-forest-700">
                                        {{ $item->qty }} unit
                                    </td>
                                    <!-- Blank Checkbox Column for Physical Verification -->
                                    <td class="p-3.5 text-center border-l border-gray-200">
                                        <div class="w-6 h-6 border-2 border-gray-400 rounded mx-auto"></div>
                                    </td>
                                    <td class="p-3.5 text-center border-l border-gray-200">
                                        <div class="w-6 h-6 border-2 border-gray-400 rounded mx-auto"></div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Signature Footer for Print -->
                <div class="grid grid-cols-2 gap-8 pt-8 text-center text-xs text-gray-700 print-only">
                    <div class="space-y-16">
                        <span>Penyewa / Pengambil</span>
                        <div class="border-b border-gray-400 w-48 mx-auto"></div>
                        <span class="font-bold">({{ $booking->contact_name }})</span>
                    </div>
                    <div class="space-y-16">
                        <span>Petugas Basecamp RimbaRent</span>
                        <div class="border-b border-gray-400 w-48 mx-auto"></div>
                        <span class="font-bold">( Staf Operasional )</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Price Summary Breakdown -->
        <div class="pt-6 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 text-xs">
            <div class="text-gray-500 space-y-1">
                <div>Subtotal Sewa: <strong>{{ formatRupiah($booking->subtotal) }}</strong></div>
                <div>Deposit Jaminan: <strong>{{ formatRupiah($booking->deposit) }}</strong></div>
                @if($booking->protection)
                    <div class="text-forest-700 font-semibold">Proteksi Sewa: Aktif ({{ formatRupiah($booking->protection_fee) }})</div>
                @endif
            </div>

            <div class="text-right sm:border-l sm:border-gray-200 sm:pl-6">
                <span class="text-gray-400 font-medium block">Total Biaya Sewa:</span>
                <span class="text-2xl font-black text-forest-700">{{ formatRupiah($booking->total_price) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
