@extends('layouts.app')

@section('title', $equipment->name . ' - RimbaRent')

@section('content')
<div class="bg-cream-100/50 border-b border-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-forest-600">Beranda</a>
            <span>/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-forest-600">Katalog</a>
            <span>/</span>
            <span class="text-gray-900 font-bold truncate">{{ $equipment->name }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Visual & Spec Left -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm">
                <div class="w-full h-64 sm:h-80 rounded-2xl overflow-hidden mb-6 bg-gray-100 border border-gray-200 relative">
                    <img src="{{ $equipment->image_url ?: 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=800&q=80' }}" 
                         alt="{{ $equipment->name }}" 
                         class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 rounded-full bg-white/95 backdrop-blur-sm text-forest-900 text-xs font-bold shadow">
                            {{ $equipment->category ? $equipment->category->name : 'Outdoor' }}
                        </span>
                    </div>
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 mb-4">{{ $equipment->name }}</h1>

                <div class="prose prose-sm text-gray-600 max-w-none leading-relaxed mb-6">
                    <p>{{ $equipment->description }}</p>
                </div>

                <!-- Specifications Table -->
                <div class="border-t border-gray-100 pt-6">
                    <h3 class="text-sm font-bold text-gray-900 mb-4">Informasi Unit & Ketentuan</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-gray-400 block mb-1">Total Unit Milik:</span>
                            <span class="font-bold text-gray-800 text-sm">{{ $equipment->total_stock }} Unit</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-gray-400 block mb-1">Uang Jaminan (Deposit):</span>
                            <span class="font-bold text-forest-700 text-sm">{{ formatRupiah($equipment->deposit) }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-gray-400 block mb-1">Nilai Ganti Rugi:</span>
                            <span class="font-bold text-gray-800 text-sm">{{ formatRupiah($equipment->replacement_price) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rental Policy Tips -->
            <div class="bg-forest-50 p-6 rounded-2xl border border-forest-100 text-xs text-forest-900 space-y-2">
                <div class="font-bold flex items-center gap-2 text-forest-800">
                    <svg class="w-4 h-4 text-forest-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Kebijakan Sewa RimbaRent:
                </div>
                <p class="leading-relaxed">
                    1. Deposit dikembalikan penuh jika alat kembali dalam kondisi bersih, kering, dan lengkap (kondisi OK).<br>
                    2. Jika terjadi kerusakan/kehilangan, staf akan menetapkan denda sesuai persentase kerusakan atau harga penggantian yang tertera.<br>
                    3. Aktifkan fitur <strong>Proteksi Sewa</strong> pada form reservasi untuk jaminan pengembalian dana jika jadwal mendaki Anda batal.
                </p>
            </div>
        </div>

        <!-- Sticky Booking Action Card Right -->
        <div class="lg:col-span-5">
            <div class="sticky top-28 bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-lg space-y-6">
                <div>
                    <span class="text-xs text-gray-400 uppercase tracking-wider font-bold block mb-1">Tarif Sewa Harian:</span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-black text-forest-700">{{ formatRupiah($equipment->daily_rate) }}</span>
                        <span class="text-xs text-gray-500 font-semibold">/ unit / hari</span>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-cream-50 border border-cream-200/60 text-xs space-y-2">
                    <div class="flex justify-between text-gray-600">
                        <span>Status Ketersediaan:</span>
                        <span class="font-bold text-emerald-600">Aktif Disewakan</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Pengecekan Stok:</span>
                        <span class="font-medium text-gray-800">Real-time sesuai tanggal sewa</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Deposit Jaminan:</span>
                        <span class="font-bold text-gray-800">{{ formatRupiah($equipment->deposit) }}</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('reservation.index', ['equipment' => $equipment->id]) }}" class="w-full py-4 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-sm shadow-md shadow-forest-600/20 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Reservasi Alat Ini Sekarang
                    </a>
                    <a href="{{ route('catalog.index') }}" class="w-full py-3 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold text-xs transition text-center block">
                        Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
