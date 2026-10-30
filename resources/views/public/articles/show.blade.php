@extends('layouts.app')

@section('title', $article->title . ' - RimbaRent')

@section('content')
<div class="bg-cream-100/50 border-b border-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-forest-600">Beranda</a>
            <span>/</span>
            <a href="{{ route('articles.index') }}" class="hover:text-forest-600">Artikel</a>
            <span>/</span>
            <span class="text-gray-900 font-bold truncate">{{ $article->title }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <!-- Main Article Content -->
        <article class="lg:col-span-8 bg-white p-6 sm:p-10 rounded-3xl border border-gray-200/80 shadow-sm">
            @if($article->cover_url)
                <div class="w-full h-64 sm:h-80 rounded-2xl overflow-hidden mb-6 bg-gray-100 border border-gray-200">
                    <img src="{{ $article->cover_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            <div class="flex items-center gap-3 text-xs text-gray-500 mb-4 pb-4 border-b border-gray-100">
                <span class="font-bold text-forest-700 bg-forest-50 px-3 py-1 rounded-full">Outdoor Knowledge</span>
                <span>Dipublikasikan: <strong>{{ formatTanggalID($article->published_at) }}</strong></span>
                <span>Oleh: <strong>{{ $article->author ? $article->author->name : 'Admin' }}</strong></span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-black text-gray-900 tracking-tight leading-snug mb-6">
                {{ $article->title }}
            </h1>

            <div class="p-4 rounded-2xl bg-cream-50 border-l-4 border-forest-600 text-gray-700 text-sm italic mb-8">
                {{ $article->excerpt }}
            </div>

            <!-- Markdown Rendered Body -->
            <div class="prose prose-forest max-w-none text-gray-800 leading-relaxed space-y-4 text-sm sm:text-base">
                {!! $renderedHtml !!}
            </div>

            <div class="mt-12 pt-6 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('articles.index') }}" class="text-xs font-bold text-forest-600 hover:text-forest-800 flex items-center gap-1.5 transition">
                    &larr; Kembali ke Daftar Artikel
                </a>
                <a href="{{ route('reservation.index') }}" class="px-5 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs shadow-sm transition">
                    Sewa Alat Camping Sekarang
                </a>
            </div>
        </article>

        <!-- Sidebar Right -->
        <aside class="lg:col-span-4 space-y-6">
            <!-- Related Articles Card -->
            <div class="bg-white p-6 rounded-3xl border border-gray-200/80 shadow-sm">
                <h3 class="font-extrabold text-gray-900 text-base mb-4 pb-3 border-b border-gray-100">Artikel Terkait</h3>
                <div class="space-y-4">
                    @foreach($latest as $item)
                        <div class="group">
                            <span class="text-[10px] text-gray-400 block mb-1">{{ formatTanggalID($item->published_at) }}</span>
                            <h4 class="text-xs font-bold text-gray-800 group-hover:text-forest-600 transition leading-snug">
                                <a href="{{ route('articles.show', $item->slug) }}">{{ $item->title }}</a>
                            </h4>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Booking Promo Box -->
            <div class="rounded-3xl bg-forest-900 p-6 text-cream-100 shadow-md">
                <h4 class="font-bold text-base text-white mb-2">Butuh Perlengkapan Segera?</h4>
                <p class="text-xs text-cream-300 leading-relaxed mb-4">
                    Pesan perlengkapan camping Anda sekarang secara online. Praktis, bersih, dan bergaransi.
                </p>
                <a href="{{ route('reservation.index') }}" class="block text-center py-2.5 px-4 rounded-xl bg-rimbaAccent-500 hover:bg-rimbaAccent-600 text-white font-bold text-xs shadow transition">
                    Buka Form Reservasi
                </a>
            </div>
        </aside>
    </div>
</div>
@endsection
