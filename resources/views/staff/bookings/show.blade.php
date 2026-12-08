@extends('layouts.staff')

@section('title', 'Detail Booking ' . $booking->code . ' - RimbaRent Staff')
@section('page_title', 'Detail Transaksi ' . $booking->code)

@section('content')
<div class="space-y-6 max-w-5xl">
    <!-- Header with Quick Action Buttons -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kode Transaksi</span>
                <x-status-badge :status="$booking->status" />
            </div>
            <h1 class="text-3xl font-black text-gray-900 font-mono">{{ $booking->code }}</h1>
            <p class="text-xs text-gray-500 mt-1">Dibuat pada {{ formatTanggalWaktuID($booking->created_at) }}</p>
        </div>

        @if($booking->status === 'CONFIRMED' && !$booking->identity_verified)
            <form method="POST" action="{{ route('staff.bookings.verify-identity', $booking->code) }}" class="w-full rounded-xl bg-amber-50 border border-amber-200 p-3 space-y-2">
                @csrf
                <label class="flex items-start gap-2 text-xs font-bold text-amber-900"><input type="checkbox" name="identity_verified" value="1" required class="mt-0.5"> Saya sudah mencocokkan penyewa dengan KTP asli yang ditunjukkan langsung.</label>
                <input name="identity_verification_note" placeholder="Catatan verifikasi (opsional, jangan tulis NIK lengkap)" class="w-full border rounded-lg p-2 text-xs">
                <button class="px-3 py-2 rounded-lg bg-amber-600 text-white text-xs font-bold">Catat Verifikasi Identitas</button>
                @if($booking->identity_verified)<span class="text-xs text-emerald-700 font-bold">Identitas sudah diverifikasi.</span>@endif
            </form>
        @elseif($booking->identity_verified)
            <span class="text-xs font-bold text-emerald-700">Identitas penyewa sudah diverifikasi.</span>
        @endif
        @if($booking->status === 'CONFIRMED' && !$booking->identity_verified)
            <form method="POST" action="{{ route('staff.bookings.verify-identity', $booking->code) }}" class="w-full rounded-xl bg-amber-50 border border-amber-200 p-3 space-y-2">
                @csrf
                <label class="flex items-start gap-2 text-xs font-bold text-amber-900"><input type="checkbox" name="identity_verified" value="1" required class="mt-0.5"> Saya sudah mencocokkan penyewa dengan KTP asli yang ditunjukkan langsung.</label>
                <input name="identity_verification_note" placeholder="Catatan verifikasi (opsional, jangan tulis NIK lengkap)" class="w-full border rounded-lg p-2 text-xs">
                <button class="px-3 py-2 rounded-lg bg-amber-600 text-white text-xs font-bold">Catat Verifikasi Identitas</button>
                @if($booking->identity_verified)<span class="text-xs text-emerald-700 font-bold">Identitas sudah diverifikasi.</span>@endif
            </form>
        @elseif($booking->identity_verified)
            <span class="text-xs font-bold text-emerald-700">Identitas penyewa sudah diverifikasi.</span>
        @endif
        <div class="flex flex-wrap gap-2">
            @if($booking->status === 'CONFIRMED')
                <form method="POST" action="{{ route('staff.bookings.pickup', $booking->code) }}" onsubmit="return confirm('Tandai alat telah diserahkan dan diambil penyewa?')">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm">
                        Tandai Telah Diambil (PICKED_UP)
                    </button>
                </form>
            @elseif($booking->status === 'PICKED_UP')
                <form method="POST" action="{{ route('staff.bookings.return', $booking->code) }}" onsubmit="return confirm('Tandai alat telah dikembalikan oleh penyewa?')">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow-sm">
                        Tandai Dikembalikan (RETURNED)
                    </button>
                </form>
            @elseif($booking->status === 'RETURNED')
                <a href="{{ route('staff.inspections.show', $booking->code) }}" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-sm">
                    Mulai Inspeksi Alat & Denda
                </a>
            @endif

            <a href="{{ route('check-booking.index') }}?code={{ $booking->code }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs hover:bg-gray-50">
                Lihat Cetak Tiket & QR
            </a>
            <a href="{{ route('staff.bookings.invoice', $booking->code) }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-forest-300 text-forest-700 font-bold text-xs hover:bg-forest-50">Cetak Invoice</a>
            <a href="{{ route('staff.bookings.invoice', $booking->code) }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-forest-300 text-forest-700 font-bold text-xs hover:bg-forest-50">Cetak Invoice</a>
        </div>
    </div>

    <!-- Info Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Customer & Dates -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-3 text-xs">
            <h3 class="font-extrabold text-gray-900 text-sm pb-2 border-b border-gray-100">Data Peminjam & Jadwal</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-500">Nama Lengkap:</span>
                    <span class="font-bold text-gray-900">{{ $booking->contact_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">WhatsApp:</span>
                    <span class="font-bold text-gray-900">{{ $booking->contact_phone }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Email:</span>
                    <span class="font-bold text-gray-900">{{ $booking->contact_email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Tanggal Ambil:</span>
                    <span class="font-bold text-forest-700">{{ formatTanggalID($booking->start_date) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Tanggal Kembali:</span>
                    <span class="font-bold text-forest-700">{{ formatTanggalID($booking->end_date) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Durasi Sewa:</span>
                    <span class="font-bold text-gray-900">{{ $booking->days }} Hari</span>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-3 text-xs">
            <h3 class="font-extrabold text-gray-900 text-sm pb-2 border-b border-gray-100">Rincian Keuangan</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal Sewa:</span>
                    <span class="font-bold text-gray-900">{{ formatRupiah($booking->subtotal) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Uang Jaminan (Deposit):</span>
                    <span class="font-bold text-gray-900">{{ formatRupiah($booking->deposit) }}</span>
                </div>
                <div class="flex justify-between text-forest-700 font-semibold">
                    <span>Proteksi Sewa:</span>
                    <span>{{ $booking->protection ? formatRupiah($booking->protection_fee) : 'Tidak (Rp 0)' }}</span>
                </div>
                @if($booking->fine_total > 0)
                    <div class="flex justify-between text-red-600 font-bold">
                        <span>Denda Kerusakan / Kehilangan:</span>
                        <span>{{ formatRupiah($booking->fine_total) }}</span>
                    </div>
                @endif
                <div class="flex justify-between items-baseline pt-4 border-t border-gray-200">
                    <span class="text-sm font-black text-gray-900">Total Transaksi:</span>
                    <span class="text-2xl font-black text-forest-700">{{ formatRupiah($booking->total_price) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Items List -->
    <div class="bg-white rounded-3xl border border-gray-200/80 p-6 sm:p-8 shadow-sm space-y-4">
        <h3 class="font-extrabold text-gray-900 text-sm">Daftar Item Peminjaman</h3>
        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Nama Alat</th>
                        <th class="p-3.5 text-center">Qty</th>
                        <th class="p-3.5 text-right">Tarif/Hari</th>
                        <th class="p-3.5 text-center">Kondisi Inspeksi</th>
                        <th class="p-3.5 text-right">Denda Tercatat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($booking->items as $item)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5 font-bold text-gray-900">
                                {{ $item->equipment ? $item->equipment->name : 'Alat' }}
                            </td>
                            <td class="p-3.5 text-center font-bold text-forest-700">
                                {{ $item->qty }} unit
                            </td>
                            <td class="p-3.5 text-right text-gray-600">
                                {{ $item->unit_price > 0 ? formatRupiah($item->unit_price) : '(Paket)' }}
                            </td>
                            <td class="p-3.5 text-center">
                                @if($item->condition === 'OK')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">OK</span>
                                @elseif($item->condition === 'DAMAGED')
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">DAMAGED</span>
                                @elseif($item->condition === 'LOST')
                                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold">LOST</span>
                                @endif
                                @if($item->note)
                                    <div class="text-[10px] text-gray-400 italic mt-0.5">{{ $item->note }}</div>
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
    </div>
</div>
@endsection
