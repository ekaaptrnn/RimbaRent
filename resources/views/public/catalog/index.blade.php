@extends('layouts.app')

@section('title', 'Katalog Perlengkapan Camping - RimbaRent')

@section('content')
<div class="bg-cream-100/60 border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">Katalog Perlengkapan Outdoor</h1>
        <p class="text-gray-600 text-sm mt-2">Pilih alat camping berkualitas dengan jaminan steril dan stok terawat.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Filter and Search Bar -->
    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-gray-200/80 shadow-sm mb-8">
        <form method="GET" action="{{ route('catalog.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            <!-- Search Input -->
            <div class="md:col-span-5 relative">
                <input
                    type="text"
                    name="cari"
                    value="{{ $search }}"
                    placeholder="Cari nama alat (misal: tenda, kompor, carrier)..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-forest-500"
                >
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <!-- Category Filter Dropdown -->
            <div class="md:col-span-4">
                <select name="kategori" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-forest-500 bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $selectedCategory == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="md:col-span-3 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-sm shadow transition">
                    Terapkan
                </button>
                @if(!empty($search) || !empty($selectedCategory))
                    <a href="{{ route('catalog.index') }}" class="py-2.5 px-4 rounded-xl border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold text-sm transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Equipments Grid -->
    @if($equipments->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-10">
            @foreach($equipments as $eq)
                <div class="bg-white rounded-2xl border border-gray-200/80 overflow-hidden flex flex-col justify-between hover:shadow-lg transition group">
                    <div>
                        <div class="h-44 w-full bg-gray-100 overflow-hidden relative">
                            <img src="{{ $eq->image_url ?: 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=600&q=80' }}" 
                                 alt="{{ $eq->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-sm text-forest-900 text-[11px] font-bold shadow-sm">
                                    {{ $eq->category ? $eq->category->name : 'Outdoor' }}
                                </span>
                            </div>
                            <div class="absolute top-3 right-3">
                                <span class="px-2 py-0.5 rounded-full bg-forest-900/80 backdrop-blur-sm text-cream-100 text-[10px] font-semibold">
                                    Stok: {{ $eq->total_stock }}
                                </span>
                            </div>
                        </div>

                        <div class="p-5">
                            <h3 class="font-bold text-gray-900 text-base mb-2 group-hover:text-forest-600 transition leading-snug">
                                <a href="{{ route('catalog.show', $eq->id) }}">{{ $eq->name }}</a>
                            </h3>

                            <p class="text-gray-500 text-xs line-clamp-2 leading-relaxed mb-4">
                                {{ $eq->description }}
                            </p>

                            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                                <span>Uang Jaminan:</span>
                                <span class="font-bold text-gray-700">{{ formatRupiah($eq->deposit) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 pt-0">
                        <div class="mb-4">
                            <span class="text-xs text-gray-400 block">Tarif Sewa:</span>
                            <span class="text-xl font-black text-forest-700">{{ formatRupiah($eq->daily_rate) }}<span class="text-xs font-normal text-gray-500">/hari</span></span>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('catalog.show', $eq->id) }}" class="text-center py-2 px-3 rounded-xl border border-gray-200 hover:border-forest-600 text-gray-800 text-xs font-bold transition">
                                Rincian
                            </a>
                            <a href="{{ route('reservation.index', ['equipment' => $eq->id]) }}" class="text-center py-2 px-3 rounded-xl bg-forest-600 hover:bg-forest-700 text-white text-xs font-bold shadow-sm transition">
                                Sewa
                            </a>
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
            <h3 class="text-lg font-bold text-gray-900 mb-1">Alat tidak ditemukan</h3>
            <p class="text-sm text-gray-500 mb-6">Coba gunakan kata kunci lain atau pilih kategori yang berbeda.</p>
            <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 rounded-xl bg-forest-600 text-white font-bold text-xs">
                Tampilkan Semua Alat
            </a>
        </div>
    @endif
</div>
@endsection
