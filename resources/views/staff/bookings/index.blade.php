@extends('layouts.staff')

@section('title', 'Kelola Transaksi Sewa - RimbaRent')
@section('page_title', 'Kelola Transaksi Sewa')

@section('content')
<div class="space-y-6">
    <!-- Filter and Search Bar -->
    <div class="bg-white p-6 rounded-3xl border border-gray-200/80 shadow-sm">
        <form method="GET" action="{{ route('staff.bookings.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-center">
            <div class="lg:col-span-4">
                <label class="block text-xs font-bold text-gray-500 mb-1">Pencarian</label>
                <input
                    type="text"
                    name="cari"
                    value="{{ $search }}"
                    placeholder="Cari kode, nama pemesan, email, HP..."
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500 focus:outline-none"
                >
            </div>

            <div class="lg:col-span-3">
                <label class="block text-xs font-bold text-gray-500 mb-1">Status Booking</label>
                <select name="status" class="w-full px-4 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500 focus:outline-none bg-white">
                    <option value="">Semua Status</option>
                    @foreach(['PENDING_PAYMENT', 'CONFIRMED', 'PICKED_UP', 'RETURNED', 'COMPLETED', 'CANCELLED', 'EXPIRED'] as $st)
                        <option value="{{ $st }}" {{ $status == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-gray-500 mb-1">Mulai Dari</label>
                <input type="date" name="mulai" value="{{ $startDate }}" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
            </div>

            <div class="lg:col-span-3 flex items-end gap-2 pt-5">
                <button type="submit" class="flex-1 py-2 px-4 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs shadow transition">
                    Filter Data
                </button>
                @if($search || $status || $startDate || $endDate)
                    <a href="{{ route('staff.bookings.index') }}" class="py-2 px-4 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs hover:bg-gray-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-6 sm:p-8 space-y-4">
        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Kode</th>
                        <th class="p-3.5">Pemesan</th>
                        <th class="p-3.5">Periode Sewa</th>
                        <th class="p-3.5 text-center">Status</th>
                        <th class="p-3.5">Total Bayar</th>
                        <th class="p-3.5 text-right">Aksi Serah Terima</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($bookings as $b)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5 font-mono font-bold text-gray-900 text-sm">
                                <a href="{{ route('staff.bookings.show', $b->code) }}" class="text-forest-700 hover:underline">
                                    {{ $b->code }}
                                </a>
                            </td>
                            <td class="p-3.5">
                                <div class="font-bold text-gray-900">{{ $b->contact_name }}</div>
                                <div class="text-[11px] text-gray-500">{{ $b->contact_phone }} &bull; {{ $b->contact_email }}</div>
                            </td>
                            <td class="p-3.5 text-gray-600">
                                {{ formatTanggalID($b->start_date) }} - {{ formatTanggalID($b->end_date) }}
                                <span class="text-gray-400 block text-[10px]">({{ $b->days }} hari sewa)</span>
                            </td>
                            <td class="p-3.5 text-center">
                                <x-status-badge :status="$b->status" />
                            </td>
                            <td class="p-3.5 font-black text-forest-700">
                                {{ formatRupiah($b->total_price) }}
                            </td>
                            <td class="p-3.5 text-right space-x-1.5 whitespace-nowrap">
                                @if($b->status === 'CONFIRMED')
                                    <form method="POST" action="{{ route('staff.bookings.pickup', $b->code) }}" class="inline" onsubmit="return confirm('Tandai alat telah diambil penyewa?')">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs">
                                            Tandai Diambil
                                        </button>
                                    </form>
                                @elseif($b->status === 'PICKED_UP')
                                    <form method="POST" action="{{ route('staff.bookings.return', $b->code) }}" class="inline" onsubmit="return confirm('Tandai alat telah dikembalikan dan siap diinspeksi?')">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs shadow-xs">
                                            Tandai Kembali
                                        </button>
                                    </form>
                                @elseif($b->status === 'RETURNED')
                                    <a href="{{ route('staff.inspections.show', $b->code) }}" class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs inline-block shadow-xs">
                                        Inspeksi
                                    </a>
                                @endif

                                <a href="{{ route('staff.bookings.show', $b->code) }}" class="px-3 py-1.5 rounded-lg border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold text-xs inline-block">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-400">Tidak ada data transaksi yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">
            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection
