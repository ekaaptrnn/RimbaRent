@extends('layouts.app')

@section('title', 'Riwayat Sewa Saya - RimbaRent')

@section('content')
<div class="bg-cream-100/60 border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Riwayat Penyewaan Saya</h1>
            <p class="text-gray-600 text-sm mt-1">Pantau status pembayaran, pengambilan, pengembalian, dan pembatalan sewa Anda.</p>
        </div>
        <a href="{{ route('reservation.index') }}" class="px-5 py-2.5 rounded-xl bg-rimbaAccent-500 hover:bg-rimbaAccent-600 text-white text-sm font-bold shadow-md transition text-center">
            + Sewa Lagi
        </a>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <!-- Status tabs + search -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            @foreach($groups as $key => $definition)
                <a href="{{ route('user.bookings.history', array_filter(['status' => $key === 'semua' ? null : $key, 'cari' => $search ?: null])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold border transition {{ $group === $key ? 'bg-forest-600 border-forest-600 text-white' : 'bg-white border-gray-200 text-gray-700 hover:border-forest-400' }}">
                    {{ $definition['label'] }}
                    <span class="ml-1 px-1.5 py-0.5 rounded-md text-[10px] {{ $group === $key ? 'bg-white/20' : 'bg-gray-100 text-gray-600' }}">{{ $groupCounts[$key] }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('user.bookings.history') }}" class="flex gap-2">
            @if($group !== 'semua')
                <input type="hidden" name="status" value="{{ $group }}">
            @endif
            <input type="text" name="cari" value="{{ $search }}" placeholder="Cari kode booking..."
                   class="w-56 px-4 py-2 rounded-xl border border-gray-300 text-sm font-mono uppercase focus:ring-2 focus:ring-forest-500 focus:outline-none">
            <button type="submit" class="px-4 py-2 rounded-xl bg-white border border-gray-300 hover:border-forest-500 text-sm font-bold text-gray-700">Cari</button>
        </form>
    </div>

    @if($bookings->count() > 0)
        <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                        <tr>
                            <th class="p-4">Kode Booking</th>
                            <th class="p-4">Isi Sewa</th>
                            <th class="p-4">Tanggal Sewa</th>
                            <th class="p-4">Total Biaya</th>
                            <th class="p-4 text-center">Status Sewa</th>
                            <th class="p-4 text-center">Pembatalan</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($bookings as $b)
                            @php
                                $latestCancel = $b->cancelRequests->sortByDesc('created_at')->first();
                            @endphp
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="p-4 font-mono font-bold text-gray-900 text-sm whitespace-nowrap">
                                    {{ $b->code }}
                                    <span class="block text-[10px] font-sans font-normal text-gray-400">{{ formatTanggalID($b->created_at) }}</span>
                                </td>
                                <td class="p-4 text-gray-700">
                                    @if($b->package)
                                        <span class="font-semibold">{{ $b->package->name }}</span> &times; {{ $b->package_qty }}
                                    @else
                                        {{ $b->items->count() }} jenis alat ({{ $b->items->sum('qty') }} unit)
                                    @endif
                                    <span class="block text-[10px] text-gray-400 truncate max-w-[14rem]">
                                        {{ $b->items->map(fn ($item) => $item->equipment ? $item->equipment->name : 'Alat')->take(3)->implode(', ') }}{{ $b->items->count() > 3 ? ', ...' : '' }}
                                    </span>
                                </td>
                                <td class="p-4 text-gray-600 whitespace-nowrap">
                                    {{ formatTanggalID($b->start_date) }} s/d {{ formatTanggalID($b->end_date) }}
                                    <span class="block text-[10px] text-gray-400">{{ $b->days }} hari</span>
                                </td>
                                <td class="p-4 font-bold text-forest-700 text-sm whitespace-nowrap">
                                    {{ formatRupiah($b->total_price) }}
                                </td>
                                <td class="p-4 text-center">
                                    <x-status-badge :status="$b->status" />
                                </td>
                                <td class="p-4 text-center">
                                    @if($latestCancel)
                                        @if($latestCancel->status === 'PENDING')
                                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Menunggu Review</span>
                                        @elseif($latestCancel->status === 'APPROVED')
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Disetujui</span>
                                        @elseif($latestCancel->status === 'REJECTED')
                                            <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold">Ditolak</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="p-4 text-right whitespace-nowrap space-x-1">
                                    @if($b->status === 'PENDING_PAYMENT')
                                        <a href="{{ route('reservation.success', $b->code) }}" class="px-3 py-1.5 rounded-xl bg-rimbaAccent-500 hover:bg-rimbaAccent-600 text-white font-bold text-xs transition inline-block">Bayar</a>
                                    @elseif(in_array($b->status, ['CONFIRMED', 'PICKED_UP'], true))
                                        <a href="{{ route('check-booking.card', $b->code) }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-xl border border-forest-600 text-forest-700 hover:bg-forest-50 font-bold text-xs transition inline-block">Kartu QR</a>
                                    @endif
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
            @if($group !== 'semua' || $search !== '')
                <h3 class="text-lg font-bold text-gray-900 mb-1">Tidak ada booking yang cocok</h3>
                <p class="text-sm text-gray-500 mb-6">Coba pilih tab lain atau hapus kata kunci pencarian.</p>
                <a href="{{ route('user.bookings.history') }}" class="px-6 py-3 rounded-xl bg-forest-600 text-white font-bold text-sm shadow-md transition">Tampilkan Semua</a>
            @else
                <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Riwayat Sewa</h3>
                <p class="text-sm text-gray-500 mb-6">Mulai rencanakan liburan camping seru Anda bersama RimbaRent.</p>
                <a href="{{ route('reservation.index') }}" class="px-6 py-3 rounded-xl bg-forest-600 text-white font-bold text-sm shadow-md transition">
                    Sewa Alat Sekarang
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
