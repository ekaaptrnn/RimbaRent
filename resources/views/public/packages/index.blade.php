
@extends('layouts.app')

@section('title', 'Paket Sewa Camping Hemat - RimbaRent')

@section('content')
<div class="bg-[#F0EDE3] border-b border-[#E3DFD3] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5">
            <div>
                <p class="text-xs font-bold tracking-[0.2em] uppercase text-[#55745B] mb-3">
                    RIMBARENT / CAMPING GEAR
                </p>
                <h1 class="text-3xl sm:text-4xl font-black text-[#18311E] tracking-tight">
                    Paket Camping Hemat
                </h1>
                <p class="text-sm text-gray-600 mt-3 max-w-xl leading-relaxed">
                    Perlengkapan camping lengkap dalam satu paket. Lebih praktis,
                    lebih hemat, dan siap menemani petualanganmu.
                </p>
            </div>

            <div class="border-l-2 border-[#C58B45] pl-4 py-1">
                <p class="text-[10px] font-bold tracking-widest text-gray-500 uppercase">
                    PILIHAN PERLENGKAPAN
                </p>
                <p class="text-lg font-black text-[#18311E]">
                    Siap untuk Berpetualang
                </p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($packages->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($packages as $pkg)
                <article class="bg-white rounded-2xl border border-[#E5E0D5] overflow-hidden flex flex-col shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

                    <!-- Typographic Package Header -->
                    <div class="relative overflow-hidden bg-[#18311E] px-6 py-7 text-[#F8F6F0] min-h-[190px]">
                        <div class="absolute -right-10 -top-12 w-44 h-44 rounded-full border border-white/10"></div>
                        <div class="absolute -right-2 -top-4 w-28 h-28 rounded-full border border-white/10"></div>

                        <div class="relative z-10">
                            <div class="flex items-center justify-between gap-3 mb-7">
                                <span class="text-[10px] font-bold tracking-[0.2em] text-[#D6B77A]">
                                    RIMBARENT / OUTDOOR
                                </span>
                                <span class="text-[10px] font-bold tracking-wider text-white/80 border border-white/25 px-2.5 py-1 rounded">
                                    PAKET {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>

                            <p class="text-[10px] uppercase tracking-[0.18em] text-[#D6B77A] mb-2">
                                CAMPING PACKAGE
                            </p>

                            <h2 class="text-2xl sm:text-3xl font-black leading-tight tracking-tight">
                                {{ $pkg->name }}
                            </h2>

                            <div class="flex items-center justify-between gap-3 mt-6 pt-4 border-t border-white/15">
                                <span class="text-[10px] text-white/70 uppercase tracking-wider">
                                    {{ $pkg->items->sum('qty') }} unit perlengkapan
                                </span>
                                <span class="text-[10px] font-bold text-[#D6B77A] tracking-wider">
                                    SIAP DISEWA
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Package Information -->
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#55745B]">
                                Rincian Paket
                            </span>
                            <span class="text-[10px] font-semibold text-gray-500 bg-[#F5F3ED] px-3 py-1.5 rounded-full">
                                Deposit {{ formatRupiah($pkg->deposit) }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600 leading-relaxed mb-6">
                            {{ $pkg->description }}
                        </p>

                        <div class="border-t border-[#EEEAE1] pt-5 mb-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xs font-extrabold text-[#18311E] uppercase tracking-wider">
                                    Isi Perlengkapan
                                </h3>
                                <span class="text-[10px] text-gray-400">
                                    {{ $pkg->items->count() }} jenis alat
                                </span>
                            </div>

                            <div class="space-y-2.5">
                                @foreach($pkg->items as $item)
                                    <div class="flex items-center justify-between gap-3 text-xs">
                                        <span class="text-gray-700 font-medium">
                                            {{ $item->equipment ? $item->equipment->name : 'Alat' }}
                                        </span>
                                        <span class="shrink-0 font-bold text-[#285337] bg-[#EDF3EC] px-2.5 py-1 rounded-md">
                                            {{ $item->qty }} unit
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-auto pt-5 border-t border-[#EEEAE1]">
                            <p class="text-[10px] uppercase tracking-wider text-gray-400 font-bold mb-1">
                                Harga Sewa per Hari
                            </p>

                            <div class="flex items-baseline gap-1.5 mb-5">
                                <span class="text-2xl sm:text-3xl font-black text-[#285337]">
                                    {{ formatRupiah($pkg->daily_rate) }}
                                </span>
                                <span class="text-xs text-gray-500">/ hari</span>
                            </div>

                            <a href="{{ route('reservation.index', ['package' => $pkg->id]) }}"
                               class="w-full text-center py-3.5 px-5 rounded-xl bg-[#285337] hover:bg-[#18311E] text-white font-bold text-sm transition duration-200 block">
                                Pilih & Sewa Paket Ini
                                <span class="ml-1">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-[#D8D4C8]">
            <p class="text-lg font-bold text-[#18311E]">Belum Ada Paket Tersedia</p>
            <p class="text-sm text-gray-500 mt-2">
                Silakan kunjungi kembali halaman ini nanti.
            </p>
        </div>
    @endif
</div>
@endsection
