@extends('layouts.app')

@section('title', 'Profil Saya - RimbaRent')

@section('content')
<div class="bg-cream-100/60 border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Profil Pengguna</h1>
        <p class="text-gray-600 text-sm mt-1">Kelola data identitas dan pengaturan akun RimbaRent Anda.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Edit Profile Form Left -->
        <div class="lg:col-span-7 space-y-8">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-6">
                <h2 class="text-lg font-bold text-gray-900 pb-3 border-b border-gray-100 flex items-center gap-2">
                    <svg class="w-5 h-5 text-forest-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Data Pribadi
                </h2>

                <form method="POST" action="{{ route('user.profile.update') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Email (Read-only)</label>
                        <input type="email" value="{{ $user->email }}" disabled class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 text-sm cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor WhatsApp / Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                    </div>

                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-sm shadow-sm transition">
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- Change Password Form -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-6">
                <h2 class="text-lg font-bold text-gray-900 pb-3 border-b border-gray-100 flex items-center gap-2">
                    <svg class="w-5 h-5 text-forest-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Ubah Password
                </h2>

                <form method="POST" action="{{ route('user.password.update') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Password Saat Ini</label>
                        <input type="password" name="current_password" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Password Baru (min 6 karakter)</label>
                        <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                    </div>

                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-sm shadow-sm transition">
                        Ganti Password
                    </button>
                </form>
            </div>
        </div>

        <!-- Recent Bookings Right -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Booking stats -->
            <div class="grid grid-cols-2 gap-3">
                @foreach([
                    ['label' => 'Total Booking', 'value' => $stats['total'], 'status' => 'semua', 'tone' => 'text-gray-900'],
                    ['label' => 'Menunggu Bayar', 'value' => $stats['menunggu'], 'status' => 'menunggu', 'tone' => 'text-amber-600'],
                    ['label' => 'Sedang Aktif', 'value' => $stats['aktif'], 'status' => 'aktif', 'tone' => 'text-forest-700'],
                    ['label' => 'Selesai', 'value' => $stats['selesai'], 'status' => 'selesai', 'tone' => 'text-emerald-700'],
                ] as $stat)
                    <a href="{{ route('user.bookings.history', ['status' => $stat['status']]) }}" class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-sm hover:border-forest-400 transition">
                        <span class="text-[11px] font-bold text-gray-400 uppercase block">{{ $stat['label'] }}</span>
                        <span class="text-2xl font-black {{ $stat['tone'] }}">{{ $stat['value'] }}</span>
                    </a>
                @endforeach
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h3 class="font-extrabold text-gray-900 text-base">Reservasi Terbaru</h3>
                    <a href="{{ route('user.bookings.history') }}" class="text-xs font-bold text-forest-600 hover:underline">
                        Semua Riwayat &rarr;
                    </a>
                </div>

                @if($recentBookings->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentBookings as $b)
                            <div class="p-4 rounded-2xl border border-gray-100 hover:border-forest-300 transition bg-cream-50/40 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono font-bold text-xs text-gray-900">{{ $b->code }}</span>
                                    <x-status-badge :status="$b->status" />
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ formatTanggalID($b->start_date) }} - {{ formatTanggalID($b->end_date) }} ({{ $b->days }} hari)
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-gray-100 text-xs">
                                    <span class="font-bold text-forest-700">{{ formatRupiah($b->total_price) }}</span>
                                    <a href="{{ route('user.bookings.show', $b->code) }}" class="text-forest-600 font-bold hover:underline">
                                        Rincian &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-xs text-gray-400">
                        Belum ada reservasi. <a href="{{ route('reservation.index') }}" class="text-forest-600 font-bold hover:underline">Mulai sewa</a> sekarang!
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
