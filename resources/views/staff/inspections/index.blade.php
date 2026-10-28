@extends('layouts.staff')

@section('title', 'Antrean Inspeksi Pengembalian - RimbaRent Staff')
@section('page_title', 'Antrean Inspeksi Pengembalian')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-6 sm:p-8 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h2 class="text-base font-extrabold text-gray-900">Alat Masuk Menunggu Inspeksi (Status: RETURNED)</h2>
                <p class="text-xs text-gray-500">Periksa kelengkapan fisik, kebersihan, dan kerusakan untuk menghitung denda dan pengembalian uang jaminan (deposit).</p>
            </div>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Kode Booking</th>
                        <th class="p-3.5">Pemesan</th>
                        <th class="p-3.5">Waktu Pengembalian</th>
                        <th class="p-3.5">Deposit Tertahan</th>
                        <th class="p-3.5 text-center">Jumlah Item</th>
                        <th class="p-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($returnedBookings as $b)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5 font-mono font-bold text-gray-900 text-sm">
                                {{ $b->code }}
                            </td>
                            <td class="p-3.5">
                                <div class="font-bold text-gray-900">{{ $b->contact_name }}</div>
                                <div class="text-[10px] text-gray-400">{{ $b->contact_phone }}</div>
                            </td>
                            <td class="p-3.5 text-gray-600">
                                {{ formatTanggalWaktuID($b->returned_at) }}
                            </td>
                            <td class="p-3.5 font-bold text-forest-700">
                                {{ formatRupiah($b->deposit) }}
                            </td>
                            <td class="p-3.5 text-center font-bold text-gray-700">
                                {{ $b->items->sum('qty') }} unit
                            </td>
                            <td class="p-3.5 text-right">
                                <a href="{{ route('staff.inspections.show', $b->code) }}" class="px-4 py-2 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs shadow-sm transition inline-block">
                                    Mulai Inspeksi &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-gray-400">
                                <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Tidak ada antrean alat yang menunggu inspeksi. Semua pengembalian telah selesai!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">
            {{ $returnedBookings->links() }}
        </div>
    </div>
</div>
@endsection
