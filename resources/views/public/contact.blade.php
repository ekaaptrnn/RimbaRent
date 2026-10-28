@extends('layouts.app')

@section('title', 'Hubungi Kami - RimbaRent')

@section('content')
<div class="bg-cream-100/60 border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">Hubungi Basecamp RimbaRent</h1>
        <p class="text-gray-600 text-sm mt-2">Punya pertanyaan seputar ketersediaan alat, sewa rombongan, atau konsultasi perlengkapan? Tim kami siap membantu.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Contact Info Left -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-6">
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900 mb-4">Informasi Kontak</h2>
                    <p class="text-xs text-gray-500 leading-relaxed mb-6">
                        Silakan hubungi kami via WhatsApp untuk respon cepat mengenai ketersediaan mendadak atau kunjungi langsung basecamp operasional kami.
                    </p>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl bg-forest-50 text-forest-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <span class="font-bold text-gray-900 block text-sm">Alamat Basecamp:</span>
                            <span class="text-gray-600 leading-relaxed">Jl. Raya Hutan Rimba No. 45, Kawasan Wisata Alam, Indonesia</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl bg-forest-50 text-forest-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <span class="font-bold text-gray-900 block text-sm">WhatsApp / Telepon:</span>
                            <span class="text-gray-600">+62 812-3456-7890</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl bg-forest-50 text-forest-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <span class="font-bold text-gray-900 block text-sm">Email Resmi:</span>
                            <span class="text-gray-600">halo@rimbarent.test</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl bg-forest-50 text-forest-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <span class="font-bold text-gray-900 block text-sm">Jam Operasional:</span>
                            <span class="text-gray-600">Senin - Minggu: 08:00 - 21:00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form Right -->
        <div class="lg:col-span-7">
            <div class="bg-white p-8 sm:p-10 rounded-3xl border border-gray-200/80 shadow-sm">
                <h2 class="text-2xl font-black text-gray-900 mb-2">Kirim Pesan Pertanyaan</h2>
                <p class="text-gray-500 text-xs mb-8">Formulir ini dapat digunakan untuk mengirim saran, komplain, maupun permintaan sewa skala besar.</p>

                <form method="POST" action="{{ route('contact.submit') }}" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Email Kontak</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Subjek Pesan</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Contoh: Reservasi Rombongan Komunitas" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Pesan Anda</label>
                        <textarea name="message" rows="4" placeholder="Tuliskan detail pertanyaan atau kebutuhan Anda di sini..." required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-sm shadow-md transition">
                        Kirim Pesan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
