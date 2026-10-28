@extends('layouts.staff')

@section('title', 'Dashboard Operasional - RimbaRent')
@section('page_title', 'Dashboard Operasional')

@section('content')
<div class="space-y-8">
    <!-- 4 Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Sewa Hari Ini -->
        <div class="bg-white p-6 rounded-3xl border border-gray-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Sewa Aktif Hari Ini</span>
                <span class="text-3xl font-black text-forest-700">{{ $metrics['active_rentals_today'] }}</span>
                <span class="text-xs text-gray-500 block mt-1">Booking berjalan hari ini</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-forest-50 text-forest-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>

        <!-- Card 2: Pembatalan Menunggu -->
        <div class="bg-white p-6 rounded-3xl border border-gray-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Pembatalan Menunggu</span>
                <span class="text-3xl font-black text-amber-600">{{ $metrics['pending_cancels_count'] }}</span>
                <span class="text-xs text-gray-500 block mt-1">Perlu ditinjau staff</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- Card 3: Pendapatan Dummy Bulan Ini -->
        <div class="bg-white p-6 rounded-3xl border border-gray-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Pendapatan Dummy</span>
                <span class="text-2xl font-black text-gray-900">{{ formatRupiah($metrics['monthly_revenue_dummy']) }}</span>
                <span class="text-xs text-gray-500 block mt-1">Bulan {{ date('F Y') }} (netto)</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- Card 4: Total Alat Keluar -->
        <div class="bg-white p-6 rounded-3xl border border-gray-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Alat Sedang Tersewa</span>
                <span class="text-3xl font-black text-blue-600">{{ $metrics['equipment_checked_out_count'] }}</span>
                <span class="text-xs text-gray-500 block mt-1">Unit alat di lapangan</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>
    </div>

    <!-- 10 Latest Transactions Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 sm:p-8 space-y-6">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-black text-gray-900 tracking-tight">10 Transaksi Reservasi Terbaru</h2>
                <p class="text-xs text-gray-500">Pantau dan kelola serah terima alat secara langsung</p>
            </div>
            <a href="{{ route('staff.bookings.index') }}" class="text-xs font-bold text-forest-600 hover:underline">
                Lihat Semua Transaksi &rarr;
            </a>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Kode</th>
                        <th class="p-3.5">Nama Pemesan</th>
                        <th class="p-3.5">Periode Sewa</th>
                        <th class="p-3.5">Total Bayar</th>
                        <th class="p-3.5 text-center">Status Sewa</th>
                        <th class="p-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($metrics['recent_bookings'] as $b)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5 font-mono font-bold text-gray-900">
                                {{ $b->code }}
                            </td>
                            <td class="p-3.5 font-semibold text-gray-800">
                                {{ $b->contact_name }}
                                <div class="text-[10px] text-gray-400 font-normal">{{ $b->contact_phone }}</div>
                            </td>
                            <td class="p-3.5 text-gray-600">
                                {{ formatTanggalID($b->start_date) }} - {{ formatTanggalID($b->end_date) }} ({{ $b->days }}h)
                            </td>
                            <td class="p-3.5 font-black text-forest-700">
                                {{ formatRupiah($b->total_price) }}
                            </td>
                            <td class="p-3.5 text-center">
                                <x-status-badge :status="$b->status" />
                            </td>
                            <td class="p-3.5 text-right">
                                <a href="{{ route('staff.bookings.show', $b->code) }}" class="px-3 py-1.5 rounded-lg bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs transition inline-block">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-400">Belum ada transaksi di sistem.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
