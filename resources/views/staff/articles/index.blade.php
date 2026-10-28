@extends('layouts.staff')

@section('title', 'Manajemen Artikel & Edukasi - RimbaRent Staff')
@section('page_title', 'Artikel & Edukasi Camping')

@section('content')
<div class="space-y-6">
    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-gray-900">Kelola Artikel Panduan & Tips Outdoor</h2>
            <p class="text-xs text-gray-500">Tulis panduan mendaki, etika alam bebas (Leave No Trace), dan tips perawatan alat untuk pelanggan.</p>
        </div>

        <a href="{{ route('staff.articles.create') }}" class="px-4 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs shadow-sm transition flex items-center gap-1.5 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tulis Artikel Baru
        </a>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4">
        <form method="GET" action="{{ route('staff.articles.index') }}" class="flex items-center gap-3">
            <div class="flex-1 relative">
                <svg class="w-4 h-4 absolute left-3 top-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="cari" value="{{ $search ?? '' }}" placeholder="Cari judul atau ringkasan artikel..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-gray-200 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500">
            </div>

            <button type="submit" class="px-4 py-2 rounded-xl bg-forest-800 text-white font-bold text-xs hover:bg-forest-900 transition">
                Cari
            </button>
            @if($search)
                <a href="{{ route('staff.articles.index') }}" class="px-3 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100 font-bold text-xs transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Articles Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-6">
        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Judul & Ringkasan</th>
                        <th class="p-3.5">Penulis</th>
                        <th class="p-3.5 text-center">Status</th>
                        <th class="p-3.5">Waktu Terbit</th>
                        <th class="p-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($articles as $art)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $art->cover_url ?: 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=120&q=80' }}" alt="{{ $art->title }}" class="w-12 h-10 rounded-xl object-cover border border-gray-200 flex-shrink-0">
                                    <div>
                                        <div class="font-extrabold text-gray-900 text-sm hover:text-forest-700 transition">
                                            <a href="{{ route('public.articles.show', $art->slug) }}" target="_blank">
                                                {{ $art->title }}
                                            </a>
                                        </div>
                                        <div class="text-[10px] text-gray-400 line-clamp-1 max-w-md">{{ $art->excerpt }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3.5 text-gray-700 font-medium">
                                {{ $art->author->name ?? 'Staff RimbaRent' }}
                            </td>
                            <td class="p-3.5 text-center">
                                @if($art->published_at)
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">
                                        Published
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-gray-500">
                                {{ $art->published_at ? formatTanggalID($art->published_at) : 'Belum diterbitkan' }}
                            </td>
                            <td class="p-3.5 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('public.articles.show', $art->slug) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg border border-gray-200 hover:bg-gray-100 text-gray-600 font-bold text-[11px] transition inline-block">
                                    Lihat
                                </a>

                                <a href="{{ route('staff.articles.edit', $art->id) }}" class="px-2.5 py-1.5 rounded-lg border border-gray-300 hover:bg-gray-100 text-forest-700 font-bold text-[11px] transition inline-block">
                                    Edit
                                </a>

                                <form action="{{ route('staff.articles.destroy', $art->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel \'{{ $art->title }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-rose-200 hover:bg-rose-50 text-rose-600 font-bold text-[11px] transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-gray-400">
                                Belum ada artikel yang ditemukan. Klik "Tulis Artikel Baru" untuk membuat panduan pertama!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">
            {{ $articles->links() }}
        </div>
    </div>
</div>
@endsection
