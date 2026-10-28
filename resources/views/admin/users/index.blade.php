@extends('layouts.staff')

@section('title', 'Manajemen Pengguna & Hak Akses - RimbaRent Admin')
@section('page_title', 'Manajemen Pengguna & Role')

@section('content')
<div class="space-y-6">
    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-gray-900">Kelola Akun Pengguna, Staff, dan Admin</h2>
            <p class="text-xs text-gray-500">Ubah role hak akses pengguna atau tambahkan personil staf baru dengan aman.</p>
        </div>

        <button onclick="openModal('add-user-modal')" class="px-4 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs shadow-sm transition flex items-center gap-1.5 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            + Tambah Pengguna Baru
        </button>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex-1 relative">
                <svg class="w-4 h-4 absolute left-3 top-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="cari" value="{{ $search ?? '' }}" placeholder="Cari nama, email, atau no handphone..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-gray-200 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500">
            </div>

            <div class="w-full sm:w-48">
                <select name="role" class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500">
                    <option value="">Semua Role</option>
                    <option value="USER" {{ ($role ?? '') === 'USER' ? 'selected' : '' }}>USER (Pelanggan)</option>
                    <option value="STAFF" {{ ($role ?? '') === 'STAFF' ? 'selected' : '' }}>STAFF (Operasional)</option>
                    <option value="ADMIN" {{ ($role ?? '') === 'ADMIN' ? 'selected' : '' }}>ADMIN (Administrator)</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 rounded-xl bg-forest-800 text-white font-bold text-xs hover:bg-forest-900 transition">
                    Filter
                </button>
                @if($search || $role)
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100 font-bold text-xs transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-6">
        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Nama & Kontak</th>
                        <th class="p-3.5">Email</th>
                        <th class="p-3.5 text-center">Role Akses</th>
                        <th class="p-3.5 text-center">Total Transaksi</th>
                        <th class="p-3.5">Bergabung</th>
                        <th class="p-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5">
                                <div class="font-extrabold text-gray-900 text-sm flex items-center gap-2">
                                    {{ $u->name }}
                                    @if($u->id === auth()->id())
                                        <span class="text-[9px] bg-forest-100 text-forest-800 px-1.5 py-0.5 rounded font-bold">Anda</span>
                                    @endif
                                </div>
                                <div class="text-[10px] text-gray-400 font-mono">{{ $u->phone ?: 'No HP belum diisi' }}</div>
                            </td>
                            <td class="p-3.5 text-gray-700 font-mono">
                                {{ $u->email }}
                            </td>
                            <td class="p-3.5 text-center">
                                @if($u->role === 'ADMIN')
                                    <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 font-extrabold text-[10px]">ADMIN</span>
                                @elseif($u->role === 'STAFF')
                                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-extrabold text-[10px]">STAFF</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 border border-gray-200 font-bold text-[10px]">USER</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center font-bold text-gray-800">
                                {{ $u->bookings_count }} booking
                            </td>
                            <td class="p-3.5 text-gray-500">
                                {{ formatTanggalID($u->created_at) }}
                            </td>
                            <td class="p-3.5 text-right space-x-1 whitespace-nowrap">
                                <!-- Change Role Modal Trigger -->
                                <button type="button" 
                                        onclick="openRoleModal({{ $u->id }}, '{{ $u->name }}', '{{ $u->role }}')"
                                        class="px-2.5 py-1.5 rounded-lg border border-gray-300 hover:bg-gray-100 text-gray-700 font-bold text-[11px] transition">
                                    Ubah Role
                                </button>

                                @if($u->id !== auth()->id() && $u->bookings_count === 0)
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-rose-200 hover:bg-rose-50 text-rose-600 font-bold text-[11px] transition">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-gray-400">
                                Tidak ada akun pengguna yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Modal: Tambah User -->
<div id="add-user-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h3 class="text-base font-extrabold text-gray-900">Tambah Pengguna Baru</h3>
            <button onclick="closeModal('add-user-modal')" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required placeholder="Nama lengkap..." class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Email</label>
                <input type="email" name="email" required placeholder="user@rimbarent.test" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp</label>
                <input type="tel" name="phone" placeholder="081234567890" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Password Awal</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter..." class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Role Akun</label>
                <select name="role" required class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                    <option value="USER">USER (Pelanggan Umum)</option>
                    <option value="STAFF" selected>STAFF (Operasional & Kasir)</option>
                    <option value="ADMIN">ADMIN (Full Access)</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeModal('add-user-modal')" class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest-600 hover:bg-forest-700 text-white text-xs font-bold">Buat Pengguna</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Ubah Role -->
<div id="role-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h3 class="text-sm font-extrabold text-gray-900">Ubah Role Pengguna</h3>
            <button onclick="closeModal('role-modal')" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
        </div>

        <p class="text-xs text-gray-500">Ubah hak akses untuk <strong id="role-user-name" class="text-gray-900"></strong>:</p>

        <form id="role-form" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <select id="role-select" name="role" required class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-800 focus:ring-2 focus:ring-forest-500">
                    <option value="USER">USER (Pelanggan)</option>
                    <option value="STAFF">STAFF (Operasional)</option>
                    <option value="ADMIN">ADMIN (Administrator)</option>
                </select>
            </div>

            <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-[11px] text-amber-800">
                <strong>Catatan Keamanan:</strong> Sistem mencegah penurunan role jika hanya tersisa 1 akun Admin.
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('role-modal')" class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest-600 hover:bg-forest-700 text-white text-xs font-bold">Simpan Role</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openRoleModal(userId, userName, currentRole) {
        document.getElementById('role-user-name').textContent = userName;
        document.getElementById('role-select').value = currentRole;
        document.getElementById('role-form').action = `/admin/pengguna/${userId}/role`;
        openModal('role-modal');
    }
</script>
@endsection
