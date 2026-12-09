
@extends('layouts.app')

@section('title', 'Artikel & Panduan Outdoor - RimbaRent')

@section('content')
<div class="bg-[#F0EDE3] border-b border-[#E3DFD3] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5">
            <div>
                <p class="text-xs font-bold tracking-[0.2em] uppercase text-[#55745B] mb-3">
                    RIMBARENT / JOURNAL
                </p>
                <h1 class="text-3xl sm:text-4xl font-black text-[#18311E] tracking-tight">
                    Artikel & Tips Pendakian
                </h1>
                <p class="text-sm text-gray-600 mt-3 max-w-xl leading-relaxed">
                    Temukan wawasan, panduan, dan tips praktis untuk mempersiapkan
                    perjalanan outdoor yang aman dan menyenangkan.
                </p>
            </div>

            <div class="border-l-2 border-[#C58B45] pl-4 py-1">
                <p class="text-[10px] font-bold tracking-widest text-gray-500 uppercase">
                    RIMBARENT JOURNAL
                </p>
                <p class="text-lg font-black text-[#18311E]">
                    Wawasan untuk Petualang
                </p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($articles->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 mb-10">
            @foreach($articles as $art)
                <article class="bg-white rounded-2xl border border-[#E5E0D5] overflow-hidden flex flex-col shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

                    <!-- Typographic Article Header -->
                    <div class="relative overflow-hidden bg-[#18311E] px-6 py-7 text-[#F8F6F0] min-h-[210px] flex flex-col justify-between">
                        <div class="absolute -right-10 -top-12 w-44 h-44 rounded-full border border-white/10"></div>
                        <div class="absolute -right-2 -top-4 w-28 h-28 rounded-full border border-white/10"></div>

                        <div class="relative z-10">
                            <div class="flex items-center justify-between gap-3 mb-8">
                                <span class="text-[10px] font-bold tracking-[0.2em] text-[#D6B77A]">
                                    RIMBARENT JOURNAL
                                </span>
                                <span class="text-[10px] font-bold tracking-wider text-white/80 border border-white/25 px-2.5 py-1 rounded">
                                    ARTIKEL {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>

                            <p class="text-[10px] uppercase tracking-[0.18em] text-[#D6B77A] mb-3">
                                PANDUAN & TIPS OUTDOOR
                            </p>

                            <h2 class="text-xl sm:text-2xl font-black leading-snug tracking-tight">
                                {{ $art->title }}
                            </h2>
                        </div>

                        <div class="relative z-10 flex items-center justify-between gap-3 mt-6 pt-4 border-t border-white/15">
                            <span class="text-[10px] text-white/70 uppercase tracking-wider">
                                WAWASAN PETUALANG
                            </span>
                            <span class="text-[10px] font-bold text-[#D6B77A] tracking-wider">
                                BACA & PELAJARI
                            </span>
                        </div>
                    </div>

                    <!-- Article Information -->
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] text-gray-400 mb-4">
                            <span>{{ formatTanggalID($art->published_at) }}</span>
                            <span class="text-[#C58B45]">•</span>
                            <span class="font-bold text-[#55745B]">
                                {{ $art->author ? $art->author->name : 'Admin' }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600 leading-relaxed mb-7">
                            {{ $art->excerpt }}
                        </p>

                        <div class="mt-auto pt-5 border-t border-[#EEEAE1]">
                            <a href="{{ route('articles.show', $art->slug) }}"
                               class="inline-flex items-center gap-2 text-sm font-bold text-[#285337] hover:text-[#C58B45] transition">
                                Baca Selengkapnya
                                <span class="text-base">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div>
            {{ $articles->links() }}
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-[#D8D4C8]">
            <p class="text-lg font-bold text-[#18311E]">Belum Ada Artikel</p>
            <p class="text-sm text-gray-500 mt-2">
                Artikel dan tips baru akan ditampilkan di sini.
            </p>
        </div>
    @endif
</div>
@endsection
