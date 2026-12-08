@extends('layouts.app')

@section('title', 'Katalog Perlengkapan Camping - RimbaRent')

@php
    $rangeStart = $range['active'] ? $range['start']->toDateString() : null;
    $rangeEnd = $range['active'] ? $range['end']->toDateString() : null;
    // Nilai input tanggal yang diketik user (dipakai lagi kalau rentangnya tidak valid)
    $inputStart = $rangeStart ?? (is_string(request('tanggal_mulai')) ? request('tanggal_mulai') : '');
    $inputEnd = $rangeEnd ?? (is_string(request('tanggal_selesai')) ? request('tanggal_selesai') : '');
    $hasFilter = $search !== '' || !empty($selectedCategory) || $range['active'] || $range['error'] || $sort !== 'rekomendasi';
@endphp

@section('content')
<div class="bg-cream-100/60 border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">Katalog Perlengkapan Outdoor</h1>
        <p class="text-gray-600 text-sm mt-2">Pilih tanggal sewa untuk melihat sisa unit yang benar-benar tersedia, lalu langsung reservasi.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Filter, Search, Date Range -->
    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-gray-200/80 shadow-sm mb-6">
        <form method="GET" action="{{ route('catalog.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <!-- Search Input -->
                <div class="md:col-span-5">
                    <label for="cari" class="block text-[11px] font-bold text-gray-500 uppercase mb-1.5">Cari alat</label>
                    <div class="relative">
                        <input
                            type="text"
                            id="cari"
                            name="cari"
                            value="{{ $search }}"
                            placeholder="Misal: tenda, kompor, carrier..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-forest-500"
                        >
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="md:col-span-4">
                    <label for="kategori" class="block text-[11px] font-bold text-gray-500 uppercase mb-1.5">Kategori</label>
                    <select id="kategori" name="kategori" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-forest-500 bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $selectedCategory == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort -->
                <div class="md:col-span-3">
                    <label for="urut" class="block text-[11px] font-bold text-gray-500 uppercase mb-1.5">Urutkan</label>
                    <select id="urut" name="urut" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-forest-500 bg-white">
                        @foreach($sortOptions as $value => $label)
                            <option value="{{ $value }}" {{ $sort === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end pt-4 border-t border-gray-100">
                <div class="md:col-span-3">
                    <label for="tanggal_mulai" class="block text-[11px] font-bold text-gray-500 uppercase mb-1.5">Tanggal ambil</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $inputStart }}" min="{{ now('Asia/Jakarta')->toDateString() }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-forest-500">
                </div>
                <div class="md:col-span-3">
                    <label for="tanggal_selesai" class="block text-[11px] font-bold text-gray-500 uppercase mb-1.5">Tanggal kembali</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ $inputEnd }}" min="{{ now('Asia/Jakarta')->toDateString() }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-forest-500">
                </div>
                <div class="md:col-span-3">
                    <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 py-2.5 cursor-pointer">
                        <input type="checkbox" name="tersedia" value="1" {{ $onlyAvailable ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-forest-600 focus:ring-forest-500">
                        Hanya yang tersedia
                    </label>
                </div>
                <div class="md:col-span-3 flex items-center gap-2">
                    <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-sm shadow transition">
                        Terapkan
                    </button>
                    @if($hasFilter)
                        <a href="{{ route('catalog.index') }}" class="py-2.5 px-4 rounded-xl border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold text-sm transition">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Date range info / error -->
    @if($range['error'])
        <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm font-medium">
            {{ $range['error'] }} Ketersediaan per tanggal belum ditampilkan.
        </div>
    @elseif($range['active'])
        <div class="mb-6 p-4 rounded-xl bg-forest-50 border border-forest-200 text-forest-900 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <span>
                Menampilkan sisa unit untuk <strong>{{ formatTanggalID($range['start']) }}</strong> s/d <strong>{{ formatTanggalID($range['end']) }}</strong>
                ({{ $range['days'] }} hari).
            </span>
            <span class="text-xs text-forest-700">Angka dihitung dari booking aktif yang tanggalnya beririsan.</span>
        </div>
    @endif

    <div class="flex items-center justify-between mb-4 text-xs text-gray-500">
        <span>{{ $equipments->total() }} alat ditemukan</span>
    </div>

    <!-- Equipments Grid -->
    @if($equipments->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-10">
            @foreach($equipments as $eq)
                @php
                    $av = $availability[$eq->id] ?? null;
                    $isFull = $av && $av['available'] <= 0;
                    $rentParams = array_filter([
                        'equipment' => $eq->id,
                        'mulai' => $rangeStart,
                        'selesai' => $rangeEnd,
                    ]);
                @endphp
                <div class="bg-white rounded-2xl border {{ $isFull ? 'border-red-200' : 'border-gray-200/80' }} overflow-hidden flex flex-col justify-between hover:shadow-lg transition group">
                    <div>
                        <div class="h-44 w-full bg-gray-100 overflow-hidden relative">
                            <img src="{{ $eq->image_url ?: 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=600&q=80' }}"
                                 alt="{{ $eq->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300 {{ $isFull ? 'grayscale' : '' }}">
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-sm text-forest-900 text-[11px] font-bold shadow-sm">
                                    {{ $eq->category ? $eq->category->name : 'Outdoor' }}
                                </span>
                            </div>
                            <div class="absolute top-3 right-3">
                                @if($av)
                                    @if($av['level'] === 'full')
                                        <span class="px-2 py-0.5 rounded-full bg-red-600 text-white text-[10px] font-bold shadow">Penuh di tanggal ini</span>
                                    @elseif($av['level'] === 'limited')
                                        <span class="px-2 py-0.5 rounded-full bg-amber-500 text-white text-[10px] font-bold shadow">Sisa {{ $av['available'] }} unit</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-bold shadow">Tersedia {{ $av['available'] }}/{{ $av['total'] }}</span>
                                    @endif
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-forest-900/80 backdrop-blur-sm text-cream-100 text-[10px] font-semibold">
                                        Total {{ $eq->total_stock }} unit
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="p-5">
                            <h3 class="font-bold text-gray-900 text-base mb-2 group-hover:text-forest-600 transition leading-snug">
                                <a href="{{ route('catalog.show', array_filter(['id' => $eq->id, 'tanggal_mulai' => $rangeStart, 'tanggal_selesai' => $rangeEnd])) }}">{{ $eq->name }}</a>
                            </h3>

                            <p class="text-gray-500 text-xs line-clamp-2 leading-relaxed mb-4">
                                {{ $eq->description }}
                            </p>

                            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                                <span>Uang Jaminan:</span>
                                <span class="font-bold text-gray-700">{{ formatRupiah($eq->deposit) }}</span>
                            </div>
                            @if($range['active'])
                                <div class="mt-1.5 flex items-center justify-between text-xs text-gray-500">
                                    <span>Biaya {{ $range['days'] }} hari / unit:</span>
                                    <span class="font-bold text-forest-700">{{ formatRupiah($eq->daily_rate * $range['days']) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 pt-0">
                        <div class="mb-4">
                            <span class="text-xs text-gray-400 block">Tarif Sewa:</span>
                            <span class="text-xl font-black text-forest-700">{{ formatRupiah($eq->daily_rate) }}<span class="text-xs font-normal text-gray-500">/hari</span></span>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('catalog.show', array_filter(['id' => $eq->id, 'tanggal_mulai' => $rangeStart, 'tanggal_selesai' => $rangeEnd])) }}" class="text-center py-2 px-3 rounded-xl border border-gray-200 hover:border-forest-600 text-gray-800 text-xs font-bold transition">
                                Rincian
                            </a>
                            @if($isFull)
                                <span class="text-center py-2 px-3 rounded-xl bg-gray-200 text-gray-500 text-xs font-bold cursor-not-allowed" title="Stok habis untuk tanggal ini">
                                    Penuh
                                </span>
                            @else
                                <a href="{{ route('reservation.index', $rentParams) }}" class="text-center py-2 px-3 rounded-xl bg-forest-600 hover:bg-forest-700 text-white text-xs font-bold shadow-sm transition">
                                    Sewa
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pt-6">
            {{ $equipments->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-16 bg-white rounded-2xl border border-gray-200 p-8">
            <div class="w-16 h-16 bg-cream-100 text-forest-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            @if($range['active'] && $onlyAvailable)
                <h3 class="text-lg font-bold text-gray-900 mb-1">Semua alat penuh di tanggal ini</h3>
                <p class="text-sm text-gray-500 mb-6">Coba geser tanggal sewa atau hilangkan centang "Hanya yang tersedia".</p>
            @else
                <h3 class="text-lg font-bold text-gray-900 mb-1">Alat tidak ditemukan</h3>
                <p class="text-sm text-gray-500 mb-6">Coba gunakan kata kunci lain atau pilih kategori yang berbeda.</p>
            @endif
            <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 rounded-xl bg-forest-600 text-white font-bold text-xs">
                Tampilkan Semua Alat
            </a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Tanggal kembali tidak boleh sebelum tanggal ambil
    (function () {
        const start = document.getElementById('tanggal_mulai');
        const end = document.getElementById('tanggal_selesai');
        if (!start || !end) return;
        const sync = () => {
            if (start.value) {
                end.min = start.value;
                if (end.value && end.value < start.value) end.value = start.value;
            }
        };
        start.addEventListener('change', sync);
        sync();
    })();
</script>
@endpush
