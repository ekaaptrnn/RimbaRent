@extends('layouts.staff')

@section('title', 'Edit Artikel ' . $article->title . ' - RimbaRent Staff')
@section('page_title', 'Edit Artikel Edukasi')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('staff.articles.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-forest-700 hover:text-forest-900 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Artikel
        </a>

        @if($article->published_at)
            <a href="{{ route('public.articles.show', $article->slug) }}" target="_blank" class="text-xs font-bold text-forest-600 hover:text-forest-800 flex items-center gap-1">
                Buka di Web Publik &rarr;
            </a>
        @endif
    </div>

    <form action="{{ route('staff.articles.update', $article->id) }}" method="POST" class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="border-b border-gray-100 pb-4">
            <h2 class="text-base font-extrabold text-gray-900">Perbarui Konten Artikel</h2>
            <p class="text-xs text-gray-500">Slug URL: <span class="font-mono text-gray-700 bg-gray-100 px-2 py-0.5 rounded">{{ $article->slug }}</span></p>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Judul Artikel <span class="text-rose-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm font-bold text-gray-900 focus:ring-2 focus:ring-forest-500 focus:border-forest-500">
                @error('title') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Ringkasan / Excerpt Singkat <span class="text-rose-500">*</span></label>
                <textarea name="excerpt" rows="2" required class="w-full px-4 py-2 rounded-xl border border-gray-300 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500">{{ old('excerpt', $article->excerpt) }}</textarea>
                @error('excerpt') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">URL Cover / Foto Utama</label>
                <input type="url" name="cover_url" value="{{ old('cover_url', $article->cover_url) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500">
                @error('cover_url') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Isi Konten Lengkap <span class="text-rose-500">*</span></label>
                <textarea name="content" rows="12" required class="w-full px-4 py-3 rounded-xl border border-gray-300 text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500 leading-relaxed font-sans">{{ old('content', $article->content) }}</textarea>
                @error('content') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer p-3 rounded-xl border border-gray-200 bg-gray-50 hover:bg-gray-100 transition">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $article->published_at !== null) ? 'checked' : '' }} class="rounded text-forest-600 focus:ring-forest-500 w-4 h-4">
                    <div>
                        <span class="text-xs font-bold text-gray-800 block">Status Terbit (Published)</span>
                        <span class="text-[11px] text-gray-500 block">Diterbitkan pada: {{ $article->published_at ? formatTanggalWaktuID($article->published_at) : 'Belum pernah' }}</span>
                    </div>
                </label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
            <a href="{{ route('staff.articles.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-300 hover:bg-gray-100 text-gray-700 font-bold text-xs transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-xs shadow-sm transition">
                Perbarui Artikel
            </button>
        </div>
    </form>
</div>
@endsection
