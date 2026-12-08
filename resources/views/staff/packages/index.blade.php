@extends('layouts.staff')
@section('title', 'Kelola Paket - RimbaRent')
@section('page_title', 'Kelola Paket Camping')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border p-6">
        <h2 class="font-extrabold text-lg mb-4">Tambah Paket Baru</h2>
        <form method="POST" action="{{ route('staff.packages.store') }}" class="space-y-4">
            @csrf
            <div class="grid md:grid-cols-2 gap-3">
                <input name="name" required placeholder="Nama paket" class="border rounded-xl p-3 text-sm" value="{{ old('name') }}">
                <input name="image_url" placeholder="URL gambar (opsional)" class="border rounded-xl p-3 text-sm" value="{{ old('image_url') }}">
                <input name="daily_rate" type="number" min="0" required placeholder="Tarif per hari" class="border rounded-xl p-3 text-sm" value="{{ old('daily_rate') }}">
                <input name="deposit" type="number" min="0" required placeholder="Deposit" class="border rounded-xl p-3 text-sm" value="{{ old('deposit', 0) }}">
            </div>
            <textarea name="description" required placeholder="Deskripsi paket" class="border rounded-xl p-3 w-full text-sm" rows="2">{{ old('description') }}</textarea>
            <div>
                <p class="text-sm font-bold mb-2">Komposisi paket — isi jumlah, 0 berarti tidak disertakan.</p>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-2">
                    @foreach($equipments as $equipment)
                    <label class="border rounded-xl p-3 flex items-center justify-between gap-2 text-sm">
                        <span>{{ $equipment->name }}</span>
                        <input type="number" name="items[{{ $equipment->id }}]" min="0" max="99" value="0" class="w-16 border rounded-lg p-1 text-center">
                    </label>
                    @endforeach
                </div>
            </div>
            <label class="text-sm"><input type="checkbox" name="is_active" value="1" checked> Aktif ditampilkan di katalog</label>
            <button class="px-5 py-3 rounded-xl bg-forest-700 text-white font-bold text-sm">Simpan Paket</button>
        </form>
    </div>

    <div class="space-y-4">
        <h2 class="font-extrabold text-lg">Daftar Paket ({{ $packages->count() }})</h2>
        @forelse($packages as $package)
        <div class="bg-white rounded-2xl border p-5 space-y-4">
            <div class="flex flex-wrap justify-between gap-3">
                <div><h3 class="font-extrabold">{{ $package->name }}</h3><p class="text-xs text-gray-500">{{ $package->items->map(fn($i) => ($i->equipment->name ?? 'Alat') . ' × ' . $i->qty)->join(', ') }}</p></div>
                <div class="text-right text-sm font-bold">Rp{{ number_format($package->daily_rate,0,',','.') }}/hari <span class="block text-xs {{ $package->is_active ? 'text-emerald-600' : 'text-gray-400' }}">{{ $package->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
            </div>
            <details><summary class="cursor-pointer text-sm font-bold text-forest-700">Edit paket</summary>
                <form method="POST" action="{{ route('staff.packages.update', $package->id) }}" class="mt-4 space-y-3">
                    @csrf @method('PUT')
                    <div class="grid md:grid-cols-2 gap-3">
                        <input name="name" required value="{{ $package->name }}" class="border rounded-xl p-3 text-sm">
                        <input name="image_url" value="{{ $package->image_url }}" placeholder="URL gambar" class="border rounded-xl p-3 text-sm">
                        <input name="daily_rate" type="number" min="0" required value="{{ $package->daily_rate }}" class="border rounded-xl p-3 text-sm">
                        <input name="deposit" type="number" min="0" required value="{{ $package->deposit }}" class="border rounded-xl p-3 text-sm">
                    </div>
                    <textarea name="description" required rows="2" class="border rounded-xl p-3 w-full text-sm">{{ $package->description }}</textarea>
                    @php($currentItems = $package->items->keyBy('equipment_id'))
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-2">
                        @foreach($equipments as $equipment)
                        <label class="border rounded-xl p-3 flex items-center justify-between gap-2 text-sm"><span>{{ $equipment->name }}</span><input type="number" name="items[{{ $equipment->id }}]" min="0" max="99" value="{{ $currentItems->get($equipment->id)->qty ?? 0 }}" class="w-16 border rounded-lg p-1 text-center"></label>
                        @endforeach
                    </div>
                    <label class="text-sm"><input type="checkbox" name="is_active" value="1" {{ $package->is_active ? 'checked' : '' }}> Aktif</label>
                    <button class="px-4 py-2 rounded-lg bg-forest-700 text-white text-sm font-bold">Simpan Perubahan</button>
                </form>
            </details>
            <form method="POST" action="{{ route('staff.packages.destroy', $package->id) }}" onsubmit="return confirm('Hapus paket ini?')">@csrf @method('DELETE')<button class="text-xs font-bold text-red-600">Hapus Paket</button></form>
        </div>
        @empty <div class="bg-white rounded-2xl border p-6 text-sm text-gray-500">Belum ada paket.</div> @endforelse
    </div>
</div>
@endsection