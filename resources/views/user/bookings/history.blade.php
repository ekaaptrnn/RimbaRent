@extends('layouts.app')

@section('title', 'Riwayat Sewa Saya - RimbaRent')

@section('content')
<div class="bg-cream-100/60 border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Riwayat Penyewaan Saya</h1>
        <p class="text-gray-600 text-sm mt-1">Daftar seluruh transaksi peminjaman alat camping Anda di RimbaRent.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($bookings->count() > 0)
        <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                        <tr>
                            <th class="p-4">Kode Booking</th>
                            <th class="p-4">Tanggal Sewa</th>
                            <th class="p-4">Durasi</th>
                            <th class="p-4">Total Biaya</th>
                            <th class="p-4 text-center">Status Sewa</th>
                            <th class="p-4 text-center">Status Pembatalan</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($bookings as $b)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="p-4 font-mono font-bold text-gray-900 text-sm">
                                    {{ $b->code }}
                                </td>
                                <td class="p-4 text-gray-600">
                                    {{ formatTanggalID($b->start_date) }} s/d {{ formatTanggalID($b->end_date) }}
                                </td>
                                <td class="p-4 text-gray-600">
                                    {{ $b->days }} Hari
                                </td>
                                <td class="p-4 font-bold text-forest-700 text-sm">
                                    {{ formatRupiah($b->total_price) }}
                                </td>
                                <td class="p-4 text-center">
                                    <x-status-badge :status="$b->status" />
                                </td>
                                <td class="p-4 text-center">
                                    @php
                                        $latestCancel = $b->cancelRequests->first();
                                    @endphp
                                    @if($latestCancel)
                                        @if($latestCancel->status === 'PENDING')
                                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Batal: Menunggu Review</span>
                                        @elseif($latestCancel->status === 'APPROVED')
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Batal: Disetujui</span>
                                        @elseif($latestCancel->status === 'REJECTED')
                                            <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold">Batal: Ditolak</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="p-4 text-right">
                                    <a href="{{ route('user.bookings.show', $b->code) }}" class="px-3.5 py-1.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs transition inline-block">
                                        Rincian
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $bookings->links() }}
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-3xl border border-gray-200 p-8">
            <div class="w-16 h-16 bg-cream-100 text-forest-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Riwayat Sewa</h3>
            <p class="text-sm text-gray-500 mb-6">Mulai rencanakan liburan camping seru Anda bersama RimbaRent.</p>
            <a href="{{ route('reservation.index') }}" class="px-6 py-3 rounded-xl bg-forest-600 text-white font-bold text-sm shadow-md transition">
                Sewa Alat Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
