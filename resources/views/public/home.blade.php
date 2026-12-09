@extends('layouts.app')

@section('title', 'RimbaRent - Outfitter Persewaan Alat Camping & Ekspedisi Outdoor')

@push('styles')
<style>
    /* Dimensional Parallax & Depth Layers */
    .hero-stage {
        perspective: 1000px;
        transform-style: preserve-3d;
    }
    
    .topo-grid-overlay {
        background-image: 
            linear-gradient(to right, rgba(24, 49, 30, 0.04) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(24, 49, 30, 0.04) 1px, transparent 1px);
        background-size: 48px 48px;
    }

    .dark-topo-grid {
        background-image: 
            linear-gradient(to right, rgba(255, 255, 255, 0.04) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
        background-size: 40px 40px;
    }

    /* Architectural backdrop typography */
    .watermark-text {
        font-size: clamp(4rem, 14vw, 13rem);
        line-height: 0.85;
        letter-spacing: -0.04em;
        user-select: none;
        pointer-events: none;
    }

    /* Expedition card border texture */
    .field-card {
        background: #FFFFFF;
        border: 1px solid #E5E0D5;
        box-shadow: 0 4px 20px -2px rgba(24, 49, 30, 0.05);
    }
    .field-card:hover {
        border-color: #2F5D3A;
        box-shadow: 0 12px 30px -4px rgba(24, 49, 30, 0.12);
    }

    /* Stamp watermark */
    .qc-stamp {
        border: 2px dashed #2F5D3A;
        transform: rotate(-3deg);
    }

    /* Scrubber Tab transitions */
    .scrub-tab.active {
        background-color: #18311E;
        color: #FDFCF9;
        border-color: #18311E;
    }
</style>
@endpush

@section('content')

<!-- ========================================================================= -->
<!-- 1. DIMENSIONAL SCROLL-CRAFT HERO SECTION                                   -->
<!-- ========================================================================= -->
<section id="hero-scroll-stage" class="relative overflow-hidden bg-[#0F1E13] text-cream-100 min-h-[92vh] flex flex-col justify-between border-b border-forest-800">
    <!-- Layer 0: Background Mountain Silhouette & Mist Atmosphere -->
    <div id="hero-bg-layer" class="absolute inset-0 z-0 opacity-40 transition-transform duration-300 ease-out">
        <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=2000&q=80" 
             alt="Pegunungan Hutan Tropis" 
             class="w-full h-full object-cover object-center filter saturate-50 contrast-125">
        <div class="absolute inset-0 bg-gradient-to-t from-[#0F1E13] via-[#0F1E13]/70 to-transparent"></div>
        <div class="absolute inset-0 dark-topo-grid opacity-30"></div>
    </div>

    <!-- Layer 1: Occluded Architectural Backdrop Typography -->
    <div id="hero-type-layer" class="absolute inset-x-0 top-12 z-0 flex justify-center text-forest-800/25 font-black uppercase tracking-tighter watermark-text">
        RIMBA RENT
    </div>

    <!-- Header Cockpit / Status Banner -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 w-full">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-forest-800/80 pb-4 text-xs font-mono-tech">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-forest-900/90 border border-forest-700/60 text-emerald-400 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    BASECAMP OPERASIONAL
                </span>
                <span class="hidden sm:inline text-forest-400">LAT 7°45'S 110°26'E • ALT 2.891 MDPL</span>
            </div>
            <div class="flex items-center gap-4 text-forest-300">
                <span>QC STERIL: <strong class="text-white">BATCH 2026-A</strong></span>
                <span class="hidden md:inline text-forest-600">|</span>
                <span class="hidden md:inline">ESCROW REFUND: <strong class="text-rimbaAccent-500">100% GARANSI</strong></span>
            </div>
        </div>
    </div>

    <!-- Layer 2: Main Hero Content & Headline -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16 w-full my-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            
            <!-- Left Narrative & Core Call to Action -->
            <div class="lg:col-span-7 space-y-6 text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-forest-900/80 border border-forest-700 text-cream-200 text-xs font-mono-tech tracking-wider uppercase">
                    <span class="text-rimbaAccent-500 font-bold">●</span> Ekspedisi Gunung & Glamping Tropis
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-[1.08] text-balance">
                    Tak Perlu Beli Mahal <br class="hidden sm:block">
                    untuk Sampai ke <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-forest-200 to-rimbaAccent-500">Puncak</span>.
                </h1>

                <p class="text-sm sm:text-base text-forest-200/90 leading-relaxed max-w-xl font-normal">
                    Penyewaan perlengkapan gunung grade ekspedisi. Bersih, steril, diuji ketat menghadapi badai tropis, dengan sistem escrow deposit transparan dan jaminan perlindungan refund 100%.
                </p>

                <!-- Action Hub -->
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ route('reservation.index') }}" class="px-7 py-4 rounded-xl bg-forest-600 hover:bg-forest-500 text-white font-extrabold text-sm shadow-xl shadow-forest-900/40 transition flex items-center justify-center gap-2 border border-forest-400/30">
                        <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Mulai Reservasi Tanggal
                    </a>
                    <a href="{{ route('catalog.index') }}" class="px-6 py-4 rounded-xl bg-forest-900/80 hover:bg-forest-800 text-cream-200 hover:text-white font-bold text-sm transition flex items-center justify-center gap-2 border border-forest-700">
                        Jelajahi 14 Alat Ekspedisi &rarr;
                    </a>
                </div>

                <!-- Live Feature Micro-Pills -->
                <div class="grid grid-cols-3 gap-3 pt-6 border-t border-forest-800/60 max-w-lg text-left">
                    <div>
                        <div class="font-mono-tech text-base font-extrabold text-white">3.000mm</div>
                        <div class="text-[11px] text-forest-300">Tahan Badai & Hujan</div>
                    </div>
                    <div>
                        <div class="font-mono-tech text-base font-extrabold text-white">QR Code</div>
                        <div class="text-[11px] text-forest-300">Handover Cepat 3 Menit</div>
                    </div>
                    <div>
                        <div class="font-mono-tech text-base font-extrabold text-emerald-400">100% Refund</div>
                        <div class="text-[11px] text-forest-300">Proteksi Aturan 3 Hari</div>
                    </div>
                </div>
            </div>

            <!-- Right: Interactive Tactical Gear Scrubber (Scroll-Craft Core) -->
            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl bg-[#14261A]/95 border border-forest-700/80 p-6 sm:p-7 shadow-2xl relative overflow-hidden backdrop-blur-md">
                    <!-- Top Scrub Mode Selector -->
                    <div class="flex items-center justify-between pb-4 border-b border-forest-800">
                        <div>
                            <span class="text-[10px] uppercase font-mono-tech tracking-wider text-forest-400 block font-bold">MODE EKSPEDISI</span>
                            <span class="text-sm font-extrabold text-white" id="scrub-title">Solo Ultralight (Rinjani)</span>
                        </div>
                        <span class="text-xs font-mono-tech font-bold px-2.5 py-1 rounded bg-forest-900 border border-forest-700 text-rimbaAccent-500" id="scrub-price">
                            Rp 75.000 / hari
                        </span>
                    </div>

                    <!-- Interactive Mode Pills (Clickable & Scrubbable) -->
                    <div class="grid grid-cols-3 gap-1.5 p-1 bg-forest-950/80 rounded-xl my-4 border border-forest-800">
                        <button type="button" onclick="setExpeditionMode(0)" id="mode-btn-0" class="scrub-tab active py-2 px-1 text-center text-xs font-bold rounded-lg transition">
                            01 Solo
                        </button>
                        <button type="button" onclick="setExpeditionMode(1)" id="mode-btn-1" class="scrub-tab py-2 px-1 text-center text-xs font-bold rounded-lg text-forest-300 hover:text-white transition">
                            02 Duo
                        </button>
                        <button type="button" onclick="setExpeditionMode(2)" id="mode-btn-2" class="scrub-tab py-2 px-1 text-center text-xs font-bold rounded-lg text-forest-300 hover:text-white transition">
                            03 Family
                        </button>
                    </div>

                    
<!-- Typographic Package Preview -->
<div class="min-h-[190px] rounded-2xl overflow-hidden relative border border-forest-700/60 bg-[#18311E] p-5 sm:p-6 flex flex-col justify-between">
    <div class="absolute -right-10 -top-12 w-44 h-44 rounded-full border border-white/10"></div>
    <div class="absolute -right-2 -top-4 w-28 h-28 rounded-full border border-white/10"></div>

    <div class="relative z-10 flex items-center justify-between gap-3">
        <span class="text-[10px] font-bold tracking-[0.2em] text-[#D6B77A]">
            RIMBARENT / FIELD KIT
        </span>
        <span class="text-[10px] font-bold text-white/70 border border-white/25 px-2 py-1 rounded">
            2026
        </span>
    </div>

    <div class="relative z-10 py-5">
        <p class="text-[10px] uppercase tracking-[0.2em] text-[#D6B77A] mb-2">
            PILIHAN PAKET EKSPEDISI
        </p>
        <h3 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
            Perlengkapan Siap Berangkat
        </h3>
        <p class="text-xs text-forest-200 mt-2 leading-relaxed">
            Pilih Solo, Duo, atau Family untuk melihat rincian perlengkapan.
        </p>
    </div>

    <div class="relative z-10 flex items-center justify-between gap-3 pt-3 border-t border-white/15 text-[11px]">
        <span class="text-forest-200">
            Bobot: <strong class="text-white" id="scrub-weight">3.2 kg</strong>
        </span>
        <span class="text-emerald-400 font-bold" id="scrub-rating">
            ✓ Badai Tropis Teruji
        </span>
    </div>
</div>


                    <!-- Gear Manifest Breakdown -->
                    <div class="mt-4 space-y-2 text-xs">
                        <span class="text-[10px] font-mono-tech uppercase tracking-wider text-forest-400 block font-bold">MANIFEST PERALATAN TERMASUK:</span>
                        <div class="space-y-1.5" id="scrub-items">
                            <!-- Injected by JS -->
                        </div>
                    </div>

                    <!-- Action Link -->
                    <div class="pt-5 mt-4 border-t border-forest-800">
                        <a id="scrub-cta" href="{{ route('reservation.index', ['package' => 'pkg-solo']) }}" class="w-full py-3 rounded-xl bg-rimbaAccent-500 hover:bg-rimbaAccent-600 text-white font-extrabold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <span>Sewa Paket Ini Sekarang</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Quick Search & Date Dock -->
    <div class="relative z-10 bg-forest-950/90 border-t border-forest-800 py-4 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-3 text-forest-300 font-mono-tech">
                <span class="w-2 h-2 rounded-full bg-rimbaAccent-500"></span>
                <span>CEK CEPAT: Cek ketersediaan tanpa risiko bentrok tanggal sewa</span>
            </div>
            <form action="{{ route('catalog.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                <input type="date" name="tanggal_mulai" value="{{ date('Y-m-d', strtotime('+1 day')) }}" class="px-3 py-1.5 rounded-lg bg-forest-900 border border-forest-700 text-white text-xs font-mono-tech focus:ring-1 focus:ring-emerald-400">
                <span class="text-forest-400">s/d</span>
                <input type="date" name="tanggal_selesai" value="{{ date('Y-m-d', strtotime('+3 days')) }}" class="px-3 py-1.5 rounded-lg bg-forest-900 border border-forest-700 text-white text-xs font-mono-tech focus:ring-1 focus:ring-emerald-400">
                <button type="submit" class="px-4 py-1.5 rounded-lg bg-forest-600 hover:bg-forest-500 text-white font-bold text-xs transition">
                    Cari Unit Tersedia &rarr;
                </button>
            </form>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. KURASI KATEGORI TEKNIKAL OUTDOOR                                       -->
<!-- ========================================================================= -->
<section class="py-20 bg-[#F8F6F0] border-b border-[#E8E3D8] relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-mono-tech font-bold uppercase tracking-widest text-forest-600 block mb-1">INVENTARIS TERUJI LAPANGAN</span>
                <h2 class="text-3xl sm:text-4xl font-black text-gray-950 tracking-tight">Katalog Peralatan Berdasarkan Kategori</h2>
            </div>
            <p class="text-xs sm:text-sm text-gray-600 max-w-md">
                Setiap alat dirawat dan disterilisasi sebelum diserahterimakan, memenuhi standar keamanan pendakian gunung di Indonesia.
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @php
                $catSpecs = [
                    'cat-tenda' => ['icon' => 'M3 21h18M5 21V7l7-4 7 4v14', 'spec' => 'PU 3.000mm • Double Layer'],
                    'cat-carrier' => ['icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'spec' => 'Air-Comfort Backsystem'],
                    'cat-sleeping' => ['icon' => 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z', 'spec' => 'Comfort Limit s/d 0°C'],
                    'cat-masak' => ['icon' => 'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z', 'spec' => 'Anodized Food-Grade'],
                    'cat-penerangan' => ['icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z', 'spec' => 'IPX6 Waterproof • USB-C'],
                    'cat-aksesoris' => ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'spec' => 'Alloy 7075 Anti-Shock'],
                ];
            @endphp

            @foreach($categories as $cat)
                @php
                    $meta = $catSpecs[$cat->id] ?? ['icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'spec' => 'Standar Ekspedisi'];
                @endphp
                <a href="{{ route('catalog.index', ['kategori' => $cat->id]) }}" class="field-card p-5 rounded-2xl flex flex-col justify-between transition group">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-forest-50 text-forest-700 flex items-center justify-center mb-4 group-hover:bg-forest-600 group-hover:text-white transition shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $meta['icon'] }}"/></svg>
                        </div>
                        <h3 class="font-extrabold text-sm text-gray-900 group-hover:text-forest-700 transition leading-snug mb-1">
                            {{ $cat->name }}
                        </h3>
                        <p class="text-[10px] text-gray-500 font-mono-tech leading-tight">
                            {{ $meta['spec'] }}
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] font-mono-tech">
                        <span class="text-gray-400">{{ $cat->equipment_count }} Unit</span>
                        <span class="text-forest-600 font-bold group-hover:translate-x-1 transition">&rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. PAKET CAMPING FIELD MANIFEST STYLE                                     -->
<!-- ========================================================================= -->
<section class="py-20 bg-white border-b border-[#E8E3D8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-mono-tech font-bold uppercase tracking-widest text-rimbaAccent-600 block mb-1">PILIHAN FAVORIT PENDAKI</span>
                <h2 class="text-3xl sm:text-4xl font-black text-gray-950 tracking-tight">Paket Ekspedisi Siap Berangkat</h2>
            </div>
            <a href="{{ route('packages.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-forest-700 hover:text-forest-900 font-mono-tech transition">
                <span>LIHAT SEMUA DETAIL PAKET</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($featuredPackages as $pkg)
                <div class="field-card rounded-3xl overflow-hidden flex flex-col justify-between transition group">
                    <div>
                        
<!-- Typographic Package Header -->
<div class="relative overflow-hidden bg-[#18311E] px-6 py-6 min-h-[185px] flex flex-col justify-between text-cream-100">
    <div class="absolute -right-10 -top-12 w-40 h-40 rounded-full border border-white/10"></div>

    <div class="relative z-10 flex items-center justify-between gap-3">
        <span class="text-[10px] font-bold tracking-[0.2em] text-[#D6B77A]">
            RIMBARENT / CAMPING GEAR
        </span>
        <span class="text-[10px] font-bold border border-white/25 px-2 py-1 rounded">
            PAKET {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
        </span>
    </div>

    <div class="relative z-10 py-5">
        <p class="text-[10px] tracking-[0.18em] text-[#D6B77A] mb-2">
            EXPEDITION PACKAGE
        </p>
        <h3 class="text-2xl font-black leading-snug break-words">
            {{ $pkg->name }}
        </h3>
    </div>

    <div class="relative z-10 flex justify-between gap-3 pt-3 border-t border-white/15 text-[10px]">
        <span class="text-white/70">
            {{ $pkg->items->sum('qty') }} Unit Perlengkapan
        </span>
        <span class="text-[#D6B77A] font-bold">
            Deposit {{ formatRupiah($pkg->deposit) }}
        </span>
    </div>
</div>

                        <!-- Card Body -->
                        <div class="p-6 sm:p-7">
                            <h3 class="text-xl font-extrabold text-gray-950 mb-2 leading-snug group-hover:text-forest-700 transition">
                                {{ $pkg->name }}
                            </h3>
                            <p class="text-gray-600 text-xs leading-relaxed mb-6">
                                {{ $pkg->description }}
                            </p>

                            <!-- Breakdown List with Genuine Counts -->
                            <div class="p-4 rounded-2xl bg-[#F8F6F0] border border-[#E8E3D8] space-y-2 mb-6">
                                <div class="text-[10px] font-mono-tech uppercase tracking-wider text-forest-700 font-bold mb-2 flex items-center justify-between">
                                    <span>Komponen Peralatan:</span>
                                    <span>{{ $pkg->items->sum('qty') }} Barang</span>
                                </div>
                                @foreach($pkg->items->take(5) as $item)
                                    <div class="flex items-center justify-between text-xs text-gray-800">
                                        <span class="truncate max-w-[200px]">{{ $item->equipment ? $item->equipment->name : 'Item' }}</span>
                                        <span class="font-mono-tech font-bold text-forest-800">{{ $item->qty }}x</span>
                                    </div>
                                @endforeach
                                @if($pkg->items->count() > 5)
                                    <div class="text-[10px] text-gray-400 font-mono-tech pt-1">
                                        + {{ $pkg->items->count() - 5 }} perlengkapan pelengkap lainnya
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Action Price -->
                    <div class="p-6 sm:p-7 pt-0 border-t border-gray-100 flex items-center justify-between mt-auto">
                        <div>
                            <span class="text-[10px] font-mono-tech text-gray-400 block uppercase">Tarif Sewa:</span>
                            <div class="flex items-baseline gap-1">
                                <span class="text-2xl font-black text-forest-800 font-mono-tech">{{ formatRupiah($pkg->daily_rate) }}</span>
                                <span class="text-xs text-gray-500">/hari</span>
                            </div>
                        </div>
                        <a href="{{ route('reservation.index', ['package' => $pkg->id]) }}" class="px-5 py-3 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-xs shadow-md transition">
                            Sewa Paket
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 4. PROTOKOL SERAH TERIMA & ESKROW JAMINAN (LOGBOOK EXPEDITION PROTOCOL)    -->
<!-- ========================================================================= -->
<section class="py-20 bg-[#F4F1EA] border-b border-[#E0DACD]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-mono-tech font-bold uppercase tracking-widest text-forest-700 block mb-2">TRANSPARANSI KUSTODI PERALATAN</span>
            <h2 class="text-3xl sm:text-4xl font-black text-gray-950 tracking-tight">Protokol 4 Langkah Sewa Tanpa Was-was</h2>
            <p class="text-xs sm:text-sm text-gray-600 mt-2">
                Dirancang agar kedua belah pihak terlindungi: stok unit dijamin tidak double-booking, dan deposit tersimpan aman di rekening escrow.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Step 1 -->
            <div class="bg-white p-6 rounded-2xl border border-[#E0DACD] shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-mono-tech text-2xl font-black text-forest-700">01</span>
                        <span class="text-[10px] font-mono-tech bg-forest-50 text-forest-800 px-2 py-0.5 rounded font-bold">REAL-TIME</span>
                    </div>
                    <h3 class="font-extrabold text-base text-gray-900 mb-2">Kunci Stok & Jadwal</h3>
                    <p class="text-gray-600 text-xs leading-relaxed">
                        Sistem mendeteksi irisan tanggal sewa secara matematis. Unit yang Anda booking langsung dikunci sehingga tidak bisa direbut pemesan lain.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-[10px] text-gray-400 font-mono-tech">
                    Rumus: Start &le; Req.End AND End &ge; Req.Start
                </div>
            </div>

            <!-- Step 2 -->
            <div class="bg-white p-6 rounded-2xl border border-[#E0DACD] shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-mono-tech text-2xl font-black text-forest-700">02</span>
                        <span class="text-[10px] font-mono-tech bg-emerald-50 text-emerald-800 px-2 py-0.5 rounded font-bold">ESCROW</span>
                    </div>
                    <h3 class="font-extrabold text-base text-gray-900 mb-2">Deposit & Proteksi</h3>
                    <p class="text-gray-600 text-xs leading-relaxed">
                        Uang jaminan (deposit) dicatat transparan terpisah dari biaya sewa. Opsi proteksi pembatalan menjamin refund hingga 100%.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-[10px] text-gray-400 font-mono-tech">
                    Garansi Aturan 3 Hari Pembatalan
                </div>
            </div>

            <!-- Step 3 -->
            <div class="bg-white p-6 rounded-2xl border border-[#E0DACD] shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-mono-tech text-2xl font-black text-forest-700">03</span>
                        <span class="text-[10px] font-mono-tech bg-amber-50 text-amber-800 px-2 py-0.5 rounded font-bold">QR CODE</span>
                    </div>
                    <h3 class="font-extrabold text-base text-gray-900 mb-2">Handover Basecamp</h3>
                    <p class="text-gray-600 text-xs leading-relaxed">
                        Tunjukkan kartu sewa digital ber-QR Code di outlet. Anda dan staf memeriksa lembar checklist fisik bersama sebelum dibawa mendaki.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-[10px] text-gray-400 font-mono-tech">
                    Checklist Fisik & Kelengkapan Steril
                </div>
            </div>

            <!-- Step 4 -->
            <div class="bg-white p-6 rounded-2xl border border-[#E0DACD] shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-mono-tech text-2xl font-black text-forest-700">04</span>
                        <span class="text-[10px] font-mono-tech bg-blue-50 text-blue-800 px-2 py-0.5 rounded font-bold">REFUND</span>
                    </div>
                    <h3 class="font-extrabold text-base text-gray-900 mb-2">Inspeksi & Pencairan</h3>
                    <p class="text-gray-600 text-xs leading-relaxed">
                        Saat alat kembali, staf menginspeksi kondisi fisik. Jika lengkap dan baik, uang jaminan deposit langsung dicairkan tanpa potongan.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-[10px] text-gray-400 font-mono-tech">
                    Sistem Inspeksi Adil & Tercatat di Audit Log
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 5. JURNAL RIMBA & EDUKASI ALAM BEBAS                                      -->
<!-- ========================================================================= -->
<section class="py-20 bg-white border-b border-[#E8E3D8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-mono-tech font-bold uppercase tracking-widest text-forest-700 block mb-1">FIELD KNOWLEDGE & LEAVE NO TRACE</span>
                <h2 class="text-3xl sm:text-4xl font-black text-gray-950 tracking-tight">Jurnal Rimba: Panduan & Tips Lapangan</h2>
            </div>
            <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-forest-700 hover:text-forest-900 font-mono-tech transition">
                <span>BACA SEMUA JURNAL</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($recentArticles as $art)
                <article class="field-card rounded-3xl overflow-hidden flex flex-col justify-between transition group">
                    <div>
                        
<!-- Typographic Article Header -->
<div class="relative overflow-hidden bg-[#18311E] px-6 py-6 min-h-[185px] flex flex-col justify-between text-cream-100">
    <div class="absolute -right-10 -top-12 w-40 h-40 rounded-full border border-white/10"></div>

    <div class="relative z-10 flex items-center justify-between gap-3">
        <span class="text-[10px] font-bold tracking-[0.2em] text-[#D6B77A]">
            RIMBARENT JOURNAL
        </span>
        <span class="text-[10px] font-bold border border-white/25 px-2 py-1 rounded">
            ARTIKEL
        </span>
    </div>

    <div class="relative z-10 py-5">
        <p class="text-[10px] tracking-[0.18em] text-[#D6B77A] mb-2">
            FIELD KNOWLEDGE
        </p>
        <h3 class="text-xl font-black leading-snug break-words">
            {{ $art->title }}
        </h3>
    </div>

    <div class="relative z-10 pt-3 border-t border-white/15 flex justify-between gap-3 text-[10px]">
        <span class="text-white/70">
            {{ formatTanggalID($art->published_at) }}
        </span>
        <span class="text-[#D6B77A] font-bold">
            PANDUAN OUTDOOR
        </span>
    </div>
</div>


                        <div class="p-6 sm:p-7">
                            <h3 class="text-lg font-extrabold text-gray-950 mb-2 leading-snug group-hover:text-forest-700 transition">
                                <a href="{{ route('articles.show', $art->slug) }}">{{ $art->title }}</a>
                            </h3>
                            <p class="text-gray-600 text-xs leading-relaxed mb-4">
                                {{ $art->excerpt }}
                            </p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-7 pt-0 border-t border-gray-100 flex items-center justify-between text-xs font-mono-tech">
                        <span class="text-gray-400">Oleh: {{ $art->author ? $art->author->name : 'Staff Basecamp' }}</span>
                        <a href="{{ route('articles.show', $art->slug) }}" class="font-bold text-forest-700 hover:text-forest-900 flex items-center gap-1">
                            Baca Jurnal &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- JAVASCRIPT MICRO-INTERACTIONS (SCROLL PARALLAX & TACTICAL SCRUBBER)       -->
<!-- ========================================================================= -->
<script>
    // 1. Data for the Tactical Gear Expedition Scrubber
    const expeditionModes = [
        {
            title: "Solo Ultralight (Rinjani / Merbabu)",
            price: "Rp 75.000 / hari",
            weight: "3.2 kg (Ringkas di Punggung)",
            rating: "✓ Badai Tropis Teruji",
            image: "/images/packages/paket-solo.jpg",
            cta: "/reservasi?package=pkg-solo",
            items: [
                { name: "Tenda Dome 2P Alloy Waterproof", qty: "1 unit" },
                { name: "Carrier 45L Ultralight Trek", qty: "1 unit" },
                { name: "Sleeping Bag Polar Tebal", qty: "1 unit" },
                { name: "Kompor Ultralight Windproof", qty: "1 unit" },
                { name: "Headlamp LED 500 Lumens", qty: "1 unit" }
            ]
        },
        {
            title: "Duo Explorer (Semeru / Lawu)",
            price: "Rp 120.000 / hari",
            weight: "6.8 kg (Bagi 2 Orang)",
            rating: "✓ Suhu Ekstrem 0°C",
            image: "/images/packages/paket-duo.jpg",
            cta: "/reservasi?package=pkg-duo",
            items: [
                { name: "Tenda Dome 2P Double Layer", qty: "1 unit" },
                { name: "Carrier 60L Ekspedisi Pro", qty: "1 unit" },
                { name: "Sleeping Bag Polar Tebal", qty: "2 unit" },
                { name: "Nesting Cookware 4-in-1", qty: "1 unit" },
                { name: "Lentera Tenda Retro USB-C", qty: "1 unit" }
            ]
        },
        {
            title: "Family Basecamp (Cibodas / Bromo)",
            price: "Rp 210.000 / hari",
            weight: "14.5 kg (Kapasitas 4 Orang)",
            rating: "✓ Glamping & Badai Hujan",
            image: "/images/packages/paket-family.jpg",
            cta: "/reservasi?package=pkg-family",
            items: [
                { name: "Tenda Dome 4P Double Layer", qty: "1 unit" },
                { name: "Flysheet 3x4m Waterproof 3.000mm", qty: "1 unit" },
                { name: "Sleeping Bag Polar Tebal", qty: "4 unit" },
                { name: "Matras Inflatable Otomatis", qty: "4 unit" },
                { name: "2x Kompor Lipat & Nesting Set", qty: "Lengkap" }
            ]
        }
    ];

    function setExpeditionMode(index) {
        const mode = expeditionModes[index];
        if (!mode) return;

        // Update active tab buttons
        for (let i = 0; i < 3; i++) {
            const btn = document.getElementById(`mode-btn-${i}`);
            if (i === index) {
                btn.className = "scrub-tab active py-2 px-1 text-center text-xs font-bold rounded-lg transition";
            } else {
                btn.className = "scrub-tab py-2 px-1 text-center text-xs font-bold rounded-lg text-forest-300 hover:text-white transition";
            }
        }

        // Update content elements with subtle fade
        const titleEl = document.getElementById('scrub-title');
        const priceEl = document.getElementById('scrub-price');
        const weightEl = document.getElementById('scrub-weight');
        const ratingEl = document.getElementById('scrub-rating');
        const ctaEl = document.getElementById('scrub-cta');
        const itemsEl = document.getElementById('scrub-items');

        titleEl.textContent = mode.title;
        priceEl.textContent = mode.price;
        weightEl.textContent = mode.weight;
        ratingEl.textContent = mode.rating;
        ctaEl.href = mode.cta;

        // Render item list
        itemsEl.innerHTML = mode.items.map(it => `
            <div class="flex items-center justify-between text-forest-200">
                <span>• ${it.name}</span>
                <span class="font-mono-tech text-white font-bold">${it.qty}</span>
            </div>
        `).join('');
    }

    // Initialize with mode 0
    document.addEventListener('DOMContentLoaded', function () {
        setExpeditionMode(0);

        // 2. Controlled Scroll Parallax for Hero Depth
        const bgLayer = document.getElementById('hero-bg-layer');
        const typeLayer = document.getElementById('hero-type-layer');

        let lastKnownScrollPosition = 0;
        let ticking = false;

        function updateParallax(scrollPos) {
            if (scrollPos < 900) {
                if (bgLayer) {
                    bgLayer.style.transform = `translateY(${scrollPos * 0.25}px) scale(${1 + scrollPos * 0.0003})`;
                }
                if (typeLayer) {
                    typeLayer.style.transform = `translateY(${scrollPos * 0.12}px)`;
                }
            }
        }

        window.addEventListener('scroll', function () {
            lastKnownScrollPosition = window.scrollY;
            if (!ticking) {
                window.requestAnimationFrame(function () {
                    updateParallax(lastKnownScrollPosition);
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });
    });
</script>

@endsection
