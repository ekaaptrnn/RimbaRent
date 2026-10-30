@extends('layouts.app')

@section('title', 'Paket Sewa Camping Hemat - RimbaRent')

@section('content')
<div class="bg-cream-100/60 border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">Paket Camping Hemat</h1>
        <p class="text-gray-600 text-sm mt-2">Dapatkan paket lengkap dengan harga sewa harian yang jauh lebih murah dibanding sewa satuan.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($packages as $pkg)
            <div class="bg-white rounded-3xl border border-gray-200/80 overflow-hidden flex flex-col justify-between hover:shadow-xl transition relative group">
                <div>
                    @if($pkg->image_url)
                        <div class="h-48 w-full bg-gray-100 overflow-hidden relative">
                            <img src="{{ $pkg->image_url }}" alt="{{ $pkg->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 rounded-full bg-white/95 backdrop-blur-sm text-forest-800 text-xs font-bold shadow-sm">
                                    Paket Siap Kemah
                                </span>
                            </div>
                        </div>
                    @endif

                    <div class="p-6 sm:p-8 pb-0">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs text-gray-400 font-semibold">Deposit: {{ formatRupiah($pkg->deposit) }}</span>
                        </div>

                        <h2 class="text-2xl font-black text-gray-900 mb-2">{{ $pkg->name }}</h2>
                        <p class="text-gray-500 text-xs leading-relaxed mb-6">{{ $pkg->description }}</p>

                        <!-- Items Breakdown List -->
                        <div class="space-y-3 pt-6 border-t border-gray-100 mb-8">
                            <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Daftar Komponen Paket:</span>
                            @foreach($pkg->items as $item)
                                <div class="flex items-center justify-between text-xs text-gray-700 p-2.5 rounded-xl bg-gray-50/80">
                                    <span class="font-medium">{{ $item->equipment ? $item->equipment->name : 'Alat' }}</span>
                                    <span class="font-extrabold text-forest-700 bg-white px-2.5 py-0.5 rounded-md border border-gray-100">{{ $item->qty }} unit</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8 pt-6 border-t border-gray-100">
                    <div class="mb-4">
                        <span class="text-xs text-gray-400 block font-medium">Harga Paket Sewa:</span>
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-3xl font-black text-forest-700">{{ formatRupiah($pkg->daily_rate) }}</span>
                            <span class="text-xs text-gray-500">/ hari</span>
                        </div>
                    </div>

                    <a href="{{ route('reservation.index', ['package' => $pkg->id]) }}" class="w-full text-center py-3.5 px-6 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-sm shadow-md shadow-forest-600/20 transition block">
                        Pilih & Sewa Paket Ini
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
