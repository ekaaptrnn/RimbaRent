@extends('layouts.app')

@section('title', 'Detail Reservasi: ' . $booking->code . ' - RimbaRent')

@section('content')
<div class="bg-cream-100/50 border-b border-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
        <nav class="flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('user.bookings.history') }}" class="hover:text-forest-600">Riwayat Sewa</a>
            <span>/</span>
            <span class="text-gray-900 font-bold font-mono">{{ $booking->code }}</span>
        </nav>
        <a href="{{ route('check-booking.index') }}?code={{ $booking->code }}" class="text-xs font-bold text-forest-600 hover:underline flex items-center gap-1">
            Lihat Kartu Serah Terima & QR &rarr;
        </a>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Header Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Detail Booking</span>
                <x-status-badge :status="$booking->status" />
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-gray-900 font-mono">{{ $booking->code }}</h1>
            <p class="text-xs text-gray-500 mt-1">Dibuat pada {{ formatTanggalWaktuID($booking->created_at) }}</p>
        </div>

        <!-- Action / Cancel Button -->
        <div>
            @if($booking->status === 'CONFIRMED' && !$booking->cancelRequests->where('status', 'PENDING')->first())
                <button
                    onclick="document.getElementById('cancelModal').classList.remove('hidden')"
                    class="px-5 py-2.5 rounded-xl border border-red-300 text-red-600 hover:bg-red-50 font-bold text-xs transition shadow-xs"
                >
                    Ajukan Pembatalan Sewa
                </button>
            @endif
        </div>
    </div>

    <!-- Cancellation Status Card if requested -->
    @php
        $latestCancel = $booking->cancelRequests->first();
    @endphp
    @if($latestCancel)
        <div class="p-6 rounded-3xl border {{ $latestCancel->status === 'APPROVED' ? 'bg-emerald-50 border-emerald-200' : ($latestCancel->status === 'REJECTED' ? 'bg-red-50 border-red-200' : 'bg-amber-50 border-amber-200') }} space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-sm {{ $latestCancel->status === 'APPROVED' ? 'text-emerald-800' : ($latestCancel->status === 'REJECTED' ? 'text-red-800' : 'text-amber-800') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Status Pengajuan Pembatalan:
                    @if($latestCancel->status === 'PENDING')
                        <span>SEDANG DITINJAU OLEH STAFF</span>
                    @elseif($latestCancel->status === 'APPROVED')
                        <span>PEMBATALAN DISETUJUI</span>
                    @elseif($latestCancel->status === 'REJECTED')
                        <span>PEMBATALAN DITOLAK</span>
                    @endif
                </div>
                <span class="text-xs text-gray-500">{{ formatTanggalWaktuID($latestCancel->created_at) }}</span>
            </div>

            <p class="text-xs text-gray-700">
                <strong>Alasan Anda:</strong> "{{ $latestCancel->reason }}"
            </p>

            @if($latestCancel->admin_note)
                <div class="p-3.5 rounded-xl bg-white border border-gray-200 text-xs text-gray-700">
                    <strong>Catatan Petugas:</strong> {{ $latestCancel->admin_note }}
                    @if($latestCancel->refund_amount > 0)
                        <div class="mt-1 font-bold text-emerald-700">
                            Estimasi Pengembalian Dana (Refund): {{ formatRupiah($latestCancel->refund_amount) }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @endif

    <!-- Information Breakdown Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Rental Period & Contact -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-4 text-xs">
            <h3 class="text-sm font-bold text-gray-900 pb-2 border-b border-gray-100">Informasi Peminjaman</h3>
            <div class="space-y-2.5">
                <div class="flex justify-between">
                    <span class="text-gray-500">Nama Kontak:</span>
                    <span class="font-bold text-gray-900">{{ $booking->contact_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">WhatsApp / Telepon:</span>
                    <span class="font-bold text-gray-900">{{ $booking->contact_phone }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Alamat Email:</span>
                    <span class="font-bold text-gray-900">{{ $booking->contact_email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Rentang Tanggal Sewa:</span>
                    <span class="font-bold text-forest-700">{{ formatTanggalID($booking->start_date) }} - {{ formatTanggalID($booking->end_date) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Durasi:</span>
                    <span class="font-bold text-gray-900">{{ $booking->days }} Hari</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Status Pembayaran:</span>
                    <span class="font-bold {{ $booking->payment_status === 'PAID' ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $booking->payment_status }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Financial Breakdown -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-4 text-xs">
            <h3 class="text-sm font-bold text-gray-900 pb-2 border-b border-gray-100">Rincian Pembayaran</h3>
            <div class="space-y-2.5">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal Biaya Sewa:</span>
                    <span class="font-bold text-gray-900">{{ formatRupiah($booking->subtotal) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Uang Jaminan (Deposit):</span>
                    <span class="font-bold text-gray-900">{{ formatRupiah($booking->deposit) }}</span>
                </div>
                <div class="flex justify-between text-forest-700">
                    <span>Proteksi Sewa (10%):</span>
                    <span class="font-bold">{{ $booking->protection ? formatRupiah($booking->protection_fee) : 'Tidak Aktif (Rp 0)' }}</span>
                </div>

                @if($booking->fine_total > 0)
                    <div class="flex justify-between text-red-600 font-bold pt-2 border-t border-gray-100">
                        <span>Total Denda Kerusakan/Kehilangan:</span>
                        <span>- {{ formatRupiah($booking->fine_total) }}</span>
                    </div>
                    <div class="flex justify-between text-emerald-700 font-bold">
                        <span>Sisa Deposit Dikembalikan:</span>
                        <span>{{ formatRupiah(max(0, $booking->deposit - $booking->fine_total)) }}</span>
                    </div>
                @endif

                <div class="flex justify-between items-baseline pt-4 border-t border-gray-200">
                    <span class="text-sm font-extrabold text-gray-900">Total Dibayar:</span>
                    <span class="text-2xl font-black text-forest-700">{{ formatRupiah($booking->total_price) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Items List Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 p-6 sm:p-8 shadow-sm space-y-4">
        <h3 class="text-base font-extrabold text-gray-900">Daftar Alat yang Disewa</h3>
        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Nama Perlengkapan</th>
                        <th class="p-3.5 text-center">Jumlah Unit</th>
                        <th class="p-3.5 text-right">Tarif / Hari</th>
                        <th class="p-3.5 text-center">Kondisi Pengembalian</th>
                        <th class="p-3.5 text-right">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($booking->items as $item)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5 font-bold text-gray-900">
                                {{ $item->equipment ? $item->equipment->name : 'Alat Camping' }}
                            </td>
                            <td class="p-3.5 text-center font-bold text-forest-700">
                                {{ $item->qty }} unit
                            </td>
                            <td class="p-3.5 text-right font-medium text-gray-600">
                                {{ $item->unit_price > 0 ? formatRupiah($item->unit_price) : '(Termasuk Paket)' }}
                            </td>
                            <td class="p-3.5 text-center">
                                @if($item->condition === 'OK')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Baik (OK)</span>
                                @elseif($item->condition === 'DAMAGED')
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Rusak (DAMAGED)</span>
                                @elseif($item->condition === 'LOST')
                                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold">Hilang (LOST)</span>
                                @endif
                                @if($item->note)
                                    <div class="text-[10px] text-gray-400 mt-1 italic">{{ $item->note }}</div>
                                @endif
                            </td>
                            <td class="p-3.5 text-right font-bold text-red-600">
                                {{ $item->fine_amount > 0 ? formatRupiah($item->fine_amount) : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($booking->handover_note)
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 text-xs text-gray-600">
                <strong>Catatan Serah Terima / Inspeksi:</strong> {{ $booking->handover_note }}
            </div>
        @endif
    </div>
</div>

<!-- Cancellation Modal Dialog -->
@if($booking->status === 'CONFIRMED' && $refundEstimate)
    <div id="cancelModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">Pengajuan Pembatalan Sewa</h3>
                <button onclick="document.getElementById('cancelModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
            </div>

            <!-- Refund Explanation according to rules -->
            <div class="p-4 rounded-2xl bg-forest-50 border border-forest-200 text-xs space-y-2">
                <span class="font-bold text-forest-900 block text-sm">Estimasi Pengembalian Dana:</span>
                <p class="text-forest-800 leading-relaxed">{{ $refundEstimate['explanation'] }}</p>
                <div class="pt-2 border-t border-forest-200/80 flex items-baseline justify-between">
                    <span class="text-gray-600 font-semibold">Estimasi Dana Kembali:</span>
                    <span class="text-xl font-black text-forest-700">{{ formatRupiah($refundEstimate['refund_amount']) }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('user.bookings.cancel', $booking->code) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alasan Pembatalan (Wajib, minimal 10 karakter)</label>
                    <textarea
                        name="reason"
                        rows="3"
                        required
                        minlength="10"
                        placeholder="Contoh: Jadwal acara kantor dimajukan sehingga tidak bisa berangkat camping..."
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                    ></textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')" class="flex-1 py-3 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs shadow-md">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
