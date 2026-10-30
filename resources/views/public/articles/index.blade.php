@extends('layouts.app')

@section('title', 'Artikel & Panduan Outdoor - RimbaRent')

@section('content')
<div class="bg-cream-100/60 border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">Artikel & Tips Pendakian</h1>
        <p class="text-gray-600 text-sm mt-2">Kumpulan panduan perawatan alat, etika lingkungan, dan tips keselamatan berkemah.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-10">
        @foreach($articles as $art)
            <article class="bg-white rounded-3xl border border-gray-200/80 overflow-hidden flex flex-col justify-between hover:shadow-xl transition group">
                <div>
                    @if($art->cover_url)
                        <div class="h-48 w-full bg-gray-100 overflow-hidden relative">
                            <img src="{{ $art->cover_url }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                    @endif

                    <div class="p-6 sm:p-8">
                        <div class="flex items-center gap-2 text-xs text-gray-400 mb-4">
                            <span class="font-medium">{{ formatTanggalID($art->published_at) }}</span>
                            <span>&bull;</span>
                            <span class="text-forest-600 font-bold">{{ $art->author ? $art->author->name : 'Admin' }}</span>
                        </div>

                        <h2 class="text-xl font-bold text-gray-900 mb-3 leading-snug group-hover:text-forest-600 transition">
                            <a href="{{ route('articles.show', $art->slug) }}">{{ $art->title }}</a>
                        </h2>

                        <p class="text-gray-600 text-xs sm:text-sm leading-relaxed mb-6">
                            {{ $art->excerpt }}
                        </p>
                    </div>
                </div>

                <div class="p-6 sm:p-8 pt-0 border-t border-gray-100 flex items-center justify-between">
                    <a href="{{ route('articles.show', $art->slug) }}" class="text-xs font-bold text-forest-600 hover:text-forest-800 flex items-center gap-1.5 transition">
                        Baca Selengkapnya
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    <!-- Pagination -->
    <div>
        {{ $articles->links() }}
    </div>
</div>
@endsection
