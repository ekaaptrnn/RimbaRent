@extends('layouts.staff')

@section('title', 'Katalog & Manajemen Alat - RimbaRent Staff')
@section('page_title', 'Katalog & Manajemen Alat')

@section('content')
<div class="space-y-6">
    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-gray-900">Inventaris Alat Camping & Outdoor</h2>
            <p class="text-xs text-gray-500">Kelola stok unit, tarif sewa harian, biaya jaminan deposit, dan harga penggantian.</p>
        </div>

        <div class="flex items-center gap-2">
            <button onclick="openModal('add-category-modal')" class="px-4 py-2.5 rounded-xl border border-gray-300 hover:bg-gray-100 text-gray-700 font-bold text-xs transition flex items-center gap-1.5">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                + Kategori
            </button>
            <button onclick="openModal('add-equipment-modal')" class="px-4 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs shadow-sm transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                + Tambah Alat Baru
            </button>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4">
        <form method="GET" action="{{ route('staff.equipments.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex-1 relative">
                <svg class="w-4 h-4 absolute left-3 top-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="cari" value="{{ $search ?? '' }}" placeholder="Cari nama alat camping..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-gray-200 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500">
            </div>

            <div class="w-full sm:w-56">
                <select name="kategori" class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ ($selectedCat ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 rounded-xl bg-forest-800 text-white font-bold text-xs hover:bg-forest-900 transition">
                    Filter
                </button>
                @if($search || $selectedCat)
                    <a href="{{ route('staff.equipments.index') }}" class="px-3 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100 font-bold text-xs transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Equipment Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-6">
        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Nama Alat</th>
                        <th class="p-3.5">Kategori</th>
                        <th class="p-3.5 text-right">Tarif / Hari</th>
                        <th class="p-3.5 text-right">Deposit</th>
                        <th class="p-3.5 text-right">Harga Ganti Rugi</th>
                        <th class="p-3.5 text-center">Stok Fisik</th>
                        <th class="p-3.5 text-center">Status</th>
                        <th class="p-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($equipments as $eq)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $eq->image_url ?: 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=120&q=80' }}" alt="{{ $eq->name }}" class="w-10 h-10 rounded-xl object-cover border border-gray-200 flex-shrink-0">
                                    <div>
                                        <div class="font-extrabold text-gray-900">{{ $eq->name }}</div>
                                        <div class="text-[10px] text-gray-400 truncate max-w-xs">{{ Str::limit($eq->description, 55) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3.5">
                                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-700 font-semibold text-[10px]">
                                    {{ $eq->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right font-extrabold text-forest-700">
                                {{ formatRupiah($eq->daily_rate) }}
                            </td>
                            <td class="p-3.5 text-right font-medium text-gray-700">
                                {{ formatRupiah($eq->deposit) }}
                            </td>
                            <td class="p-3.5 text-right font-medium text-rose-600">
                                {{ formatRupiah($eq->replacement_price) }}
                            </td>
                            <td class="p-3.5 text-center">
                                <span class="px-2.5 py-1 rounded-full font-bold {{ $eq->total_stock > 3 ? 'bg-emerald-100 text-emerald-800' : ($eq->total_stock > 0 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ $eq->total_stock }} unit
                                </span>
                            </td>
                            <td class="p-3.5 text-center">
                                @if($eq->is_active)
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Publik</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 border border-gray-200 text-[10px] font-bold">Arsip/Nonaktif</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-right space-x-1 whitespace-nowrap">
                                <button type="button" 
                                        onclick="openEditModal({{ json_encode($eq) }})"
                                        class="px-2.5 py-1.5 rounded-lg border border-gray-300 hover:bg-gray-100 text-gray-700 font-bold text-[11px] transition">
                                    Edit
                                </button>

                                <form action="{{ route('staff.equipments.destroy', $eq->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus atau menonaktifkan alat {{ $eq->name }}?')">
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
                            <td colspan="8" class="p-12 text-center text-gray-400">
                                Belum ada alat dalam katalog yang cocok dengan pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">
            {{ $equipments->links() }}
        </div>
    </div>
</div>

<!-- Modal: Tambah Kategori -->
<div id="add-category-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h3 class="text-sm font-extrabold text-gray-900">Tambah Kategori Baru</h3>
            <button onclick="closeModal('add-category-modal')" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
        </div>

        <form action="{{ route('staff.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" required placeholder="Contoh: Lampu & Penerangan" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('add-category-modal')" class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest-600 hover:bg-forest-700 text-white text-xs font-bold">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Tambah Alat -->
<div id="add-equipment-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl space-y-5 my-8">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h3 class="text-base font-extrabold text-gray-900">Tambah Alat Camping Baru</h3>
            <button onclick="closeModal('add-equipment-modal')" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
        </div>

        <form action="{{ route('staff.equipments.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Alat</label>
                    <input type="text" name="name" required placeholder="Contoh: Tenda Dome Arpenaz 4.1" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Stok Total Unit</label>
                    <input type="number" name="total_stock" required min="1" value="5" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tarif Sewa / Hari (Rp)</label>
                    <input type="number" name="daily_rate" required min="1000" step="1000" placeholder="50000" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Uang Deposit (Rp)</label>
                    <input type="number" name="deposit" required min="0" step="1000" placeholder="100000" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Harga Ganti Rugi jika Hilang/Rusak Total (Rp)</label>
                    <input type="number" name="replacement_price" required min="1000" step="1000" placeholder="850000" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">URL Gambar (Opsional)</label>
                    <input type="url" name="image_url" placeholder="https://images.unsplash.com/..." class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi & Spesifikasi</label>
                    <textarea name="description" rows="3" required placeholder="Kapasitas, bobot, material, perlengkapan yang didapat..." class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500"></textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-forest-600 focus:ring-forest-500">
                        <span class="text-xs font-bold text-gray-800">Tampilkan di Katalog Publik</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeModal('add-equipment-modal')" class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest-600 hover:bg-forest-700 text-white text-xs font-bold">Simpan Alat</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Alat -->
<div id="edit-equipment-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl space-y-5 my-8">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h3 class="text-base font-extrabold text-gray-900">Edit Alat: <span id="edit-title"></span></h3>
            <button onclick="closeModal('edit-equipment-modal')" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
        </div>

        <form id="edit-equipment-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Alat</label>
                    <input type="text" id="edit-name" name="name" required class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kategori</label>
                    <select id="edit-category-id" name="category_id" required class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Stok Total Unit</label>
                    <input type="number" id="edit-total-stock" name="total_stock" required min="0" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                    <span class="text-[10px] text-gray-400 block mt-0.5">Tidak dapat diturunkan di bawah jumlah yang sedang tersewa aktif.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tarif Sewa / Hari (Rp)</label>
                    <input type="number" id="edit-daily-rate" name="daily_rate" required min="1000" step="1000" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Uang Deposit (Rp)</label>
                    <input type="number" id="edit-deposit" name="deposit" required min="0" step="1000" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Harga Ganti Rugi (Rp)</label>
                    <input type="number" id="edit-replacement-price" name="replacement_price" required min="1000" step="1000" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">URL Gambar</label>
                    <input type="url" id="edit-image-url" name="image_url" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi & Spesifikasi</label>
                    <textarea id="edit-description" name="description" rows="3" required class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500"></textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="edit-is-active" name="is_active" value="1" class="rounded text-forest-600 focus:ring-forest-500">
                        <span class="text-xs font-bold text-gray-800">Tampilkan di Katalog Publik</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeModal('edit-equipment-modal')" class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest-600 hover:bg-forest-700 text-white text-xs font-bold">Perbarui Alat</button>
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

    function openEditModal(equipment) {
        document.getElementById('edit-title').textContent = equipment.name;
        document.getElementById('edit-name').value = equipment.name;
        document.getElementById('edit-category-id').value = equipment.category_id;
        document.getElementById('edit-total-stock').value = equipment.total_stock;
        document.getElementById('edit-daily-rate').value = equipment.daily_rate;
        document.getElementById('edit-deposit').value = equipment.deposit;
        document.getElementById('edit-replacement-price').value = equipment.replacement_price;
        document.getElementById('edit-image-url').value = equipment.image_url || '';
        document.getElementById('edit-description').value = equipment.description;
        document.getElementById('edit-is-active').checked = !!equipment.is_active;

        const form = document.getElementById('edit-equipment-form');
        form.action = `/staff/alat/${equipment.id}`;

        openModal('edit-equipment-modal');
    }
</script>
@endsection
