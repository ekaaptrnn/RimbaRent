@extends('layouts.app')

@section('title', 'RimbaRent - Sewa Alat Camping & Outdoor Terlengkap')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-b from-cream-100 to-white pt-12 pb-20 border-b border-gray-100 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-forest-100 text-forest-800 text-xs font-bold border border-forest-200">
                    <span class="w-2 h-2 rounded-full bg-forest-600 animate-pulse"></span>
                    Persewaan Alat Camping & Glamping Terpercaya
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-gray-900 tracking-tight leading-tight">
                    Jelajahi Alam Liar dengan <span class="text-forest-600">Alat Terbaik</span> & Aman.
                </h1>

                <p class="text-base sm:text-lg text-gray-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Sewa tenda waterproof, carrier ergonomis, sleeping bag hangat, kompor portable, dan paket glamping lengkap. Kondisi bersih, siap pakai, dengan jaminan proteksi refund s/d 100%.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-2">
                    <a href="{{ route('reservation.index') }}" class="px-8 py-4 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-base shadow-lg shadow-forest-600/30 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Sewa Sekarang
                    </a>
                    <a href="{{ route('catalog.index') }}" class="px-8 py-4 rounded-xl bg-white border border-gray-300 hover:border-forest-600 hover:text-forest-600 text-gray-800 font-bold text-base transition flex items-center justify-center gap-2">
                        Jelajahi Katalog
                    </a>
                </div>

                <!-- USP Badges -->
                <div class="grid grid-cols-3 gap-4 pt-8 border-t border-gray-200/60 max-w-lg mx-auto lg:mx-0 text-left">
                    <div>
                        <div class="text-2xl font-black text-forest-700">100%</div>
                        <div class="text-xs text-gray-500 font-semibold">Alat Steril & Bersih</div>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-forest-700">QR Code</div>
                        <div class="text-xs text-gray-500 font-semibold">Serah Terima Cepat</div>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-forest-700">Proteksi</div>
                        <div class="text-xs text-gray-500 font-semibold">Garansi Refund Sewa</div>
                    </div>
                </div>
            </div>

            <!-- Hero Visual Graphic Card -->
            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl bg-forest-900 p-8 text-cream-100 shadow-2xl relative overflow-hidden">
                    <div class="absolute -right-12 -top-12 w-48 h-48 bg-forest-700/40 rounded-full blur-2xl"></div>
                    <div class="relative z-10 space-y-6">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full bg-rimbaAccent-500 text-white text-xs font-bold uppercase tracking-wider">Paket Favorit</span>
                            <span class="text-cream-300 text-xs font-bold">Mulai 75rb/hari</span>
                        </div>
                        <h3 class="text-2xl font-black text-white leading-snug">Paket Solo & Duo Camper Siap Berangkat</h3>
                        <p class="text-xs text-cream-300 leading-relaxed">
                            Sudah termasuk tenda alloy double layer, matras inflatable empuk, sleeping bag polar, kompor ultralight, dan nesting set.
                        </p>
                        <div class="space-y-2.5 pt-2">
                            <div class="flex items-center gap-2.5 text-xs text-cream-200">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Kapasitas 1-4 orang lengkap</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-cream-200">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Gratis checklist serah terima & QR Card</span>
                            </div>
                        </div>
                        <div class="pt-4">
                            <a href="{{ route('packages.index') }}" class="block text-center py-3 px-6 rounded-xl bg-white text-forest-900 font-extrabold text-sm hover:bg-cream-200 transition shadow">
                                Lihat Semua Paket
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Section -->
<section class="py-16 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Kategori Perlengkapan</h2>
            <p class="text-gray-500 text-sm mt-2">Pilih kategori alat sesuai kebutuhan pendakian atau camping Anda.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $cat)
                <a href="{{ route('catalog.index', ['kategori' => $cat->id]) }}" class="group p-5 rounded-2xl bg-cream-50 hover:bg-forest-600 border border-gray-100 hover:border-forest-600 transition text-center shadow-sm hover:shadow-md">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-white group-hover:bg-forest-700 text-forest-600 group-hover:text-white flex items-center justify-center transition shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h3 class="font-bold text-xs sm:text-sm text-gray-800 group-hover:text-white transition">{{ $cat->name }}</h3>
                    <span class="text-[11px] text-gray-400 group-hover:text-cream-200 mt-1 block">{{ $cat->equipment_count }} alat</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Packages -->
<section class="py-16 bg-cream-50/50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row items-center justify-between mb-12 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Paket Camping Unggulan</h2>
                <p class="text-gray-500 text-sm mt-1">Lebih hemat dan praktis tanpa bingung memilih alat satu per satu.</p>
            </div>
            <a href="{{ route('packages.index') }}" class="text-forest-600 hover:text-forest-800 font-bold text-sm flex items-center gap-1.5 transition">
                Lihat Semua Paket &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($featuredPackages as $pkg)
                <div class="bg-white rounded-2xl border border-gray-200/80 p-6 flex flex-col justify-between hover:shadow-lg transition">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-3 py-1 rounded-full bg-forest-100 text-forest-800 text-xs font-bold">Paket Lengkap</span>
                            <span class="text-xs text-gray-400 font-semibold">Deposit {{ formatRupiah($pkg->deposit) }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $pkg->name }}</h3>
                        <p class="text-gray-600 text-xs leading-relaxed mb-6">{{ $pkg->description }}</p>

                        <div class="space-y-2 mb-6 pt-4 border-t border-gray-100">
                            <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Item Termasuk:</div>
                            @foreach($pkg->items as $item)
                                <div class="flex items-center justify-between text-xs text-gray-700">
                                    <span>{{ $item->equipment ? $item->equipment->name : 'Alat' }}</span>
                                    <span class="font-bold text-forest-700">{{ $item->qty }} unit</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-gray-400 block">Tarif Sewa:</span>
                            <span class="text-xl font-black text-forest-700">{{ formatRupiah($pkg->daily_rate) }}<span class="text-xs font-normal text-gray-500">/hari</span></span>
                        </div>
                        <a href="{{ route('reservation.index', ['package' => $pkg->id]) }}" class="px-5 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs shadow-sm transition">
                            Sewa Paket
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4 Steps Guide (Langkah Reservasi) -->
<section class="py-16 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold uppercase tracking-widest text-rimbaAccent-600 block mb-2">Alur Reservasi Mudah</span>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">4 Langkah Praktis Menyewa di RimbaRent</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
            <!-- Step 1 -->
            <div class="text-center p-6 rounded-2xl bg-cream-50/60 border border-cream-200/80">
                <div class="w-14 h-14 rounded-2xl bg-forest-600 text-white flex items-center justify-center mx-auto mb-5 text-xl font-black shadow-md shadow-forest-600/20">
                    1
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Pilih Alat / Paket</h3>
                <p class="text-gray-500 text-xs leading-relaxed">
                    Tentukan alat camping satuan atau pilih paket hemat yang sesuai dengan jumlah anggota tim.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="text-center p-6 rounded-2xl bg-cream-50/60 border border-cream-200/80">
                <div class="w-14 h-14 rounded-2xl bg-forest-600 text-white flex items-center justify-center mx-auto mb-5 text-xl font-black shadow-md shadow-forest-600/20">
                    2
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Tentukan Tanggal & Bayar</h3>
                <p class="text-gray-500 text-xs leading-relaxed">
                    Sistem otomatis mengecek stok per tanggal overlap. Lakukan pembayaran simulasi dalam 1 jam.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="text-center p-6 rounded-2xl bg-cream-50/60 border border-cream-200/80">
                <div class="w-14 h-14 rounded-2xl bg-forest-600 text-white flex items-center justify-center mx-auto mb-5 text-xl font-black shadow-md shadow-forest-600/20">
                    3
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Ambil Alat dengan QR</h3>
                <p class="text-gray-500 text-xs leading-relaxed">
                    Tunjukkan Kartu Pengambilan & QR Code saat mengambil alat di basecamp. Checklist fisik dicek bersama.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="text-center p-6 rounded-2xl bg-cream-50/60 border border-cream-200/80">
                <div class="w-14 h-14 rounded-2xl bg-forest-600 text-white flex items-center justify-center mx-auto mb-5 text-xl font-black shadow-md shadow-forest-600/20">
                    4
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Kembalikan & Refund Deposit</h3>
                <p class="text-gray-500 text-xs leading-relaxed">
                    Setelah pendakian selesai, kembalikan alat. Staff menginspeksi dan uang jaminan (deposit) langsung dikembalikan.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Recent Articles -->
<section class="py-16 bg-cream-50/40 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row items-center justify-between mb-12 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Artikel & Tips Pendakian</h2>
                <p class="text-gray-500 text-sm mt-1">Panduan lengkap agar petualangan camping Anda aman, nyaman, dan beretika.</p>
            </div>
            <a href="{{ route('articles.index') }}" class="text-forest-600 hover:text-forest-800 font-bold text-sm flex items-center gap-1.5 transition">
                Semua Artikel &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($recentArticles as $art)
                <article class="bg-white rounded-2xl border border-gray-200/80 overflow-hidden hover:shadow-md transition flex flex-col justify-between">
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                            <span>{{ formatTanggalID($art->published_at) }}</span>
                            <span>&bull;</span>
                            <span class="text-forest-600 font-semibold">{{ $art->author ? $art->author->name : 'Admin' }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2 leading-snug hover:text-forest-600 transition">
                            <a href="{{ route('articles.show', $art->slug) }}">{{ $art->title }}</a>
                        </h3>
                        <p class="text-gray-600 text-xs leading-relaxed">{{ $art->excerpt }}</p>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('articles.show', $art->slug) }}" class="text-xs font-bold text-forest-600 hover:text-forest-800 flex items-center gap-1 transition">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
