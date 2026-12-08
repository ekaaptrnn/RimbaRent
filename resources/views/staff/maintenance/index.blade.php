@extends('layouts.staff')
@section('title', 'Antrean Perawatan Alat - RimbaRent')
@section('page_title', 'Antrean Perawatan Alat')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border p-6">
        <h2 class="font-extrabold text-lg mb-1">Laporkan Alat Rusak / Perlu Servis</h2>
        <p class="text-xs text-gray-500 mb-4">Unit berstatus menunggu atau sedang diperbaiki otomatis tidak dihitung sebagai stok tersedia untuk reservasi.</p>
        <form method="POST" action="{{ route('staff.maintenance.store') }}" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-3">
            @csrf
            <select name="equipment_id" required class="border rounded-xl p-3 text-sm"><option value="">Pilih alat</option>@foreach($equipments as $equipment)<option value="{{ $equipment->id }}">{{ $equipment->name }} (stok {{ $equipment->total_stock }})</option>@endforeach</select>
            <input type="number" name="quantity" min="1" required placeholder="Jumlah unit" class="border rounded-xl p-3 text-sm">
            <textarea name="reason" required placeholder="Jelaskan kerusakan / kebutuhan servis" rows="2" class="border rounded-xl p-3 text-sm md:col-span-2"></textarea>
            <input type="file" name="photo" accept="image/*" class="border rounded-xl p-3 text-sm md:col-span-2">
            <button class="px-5 py-3 rounded-xl bg-forest-700 text-white font-bold text-sm md:col-span-2">Masukkan ke Antrean</button>
        </form>
    </div>
    <div class="bg-white rounded-2xl border overflow-hidden">
        <div class="p-5 border-b"><h2 class="font-extrabold">Daftar Perawatan</h2></div>
        @forelse($records as $record)
        <div class="p-5 border-b last:border-0 grid lg:grid-cols-[1fr_260px] gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2"><b>{{ $record->equipment->name }}</b><span class="text-xs rounded-full px-2 py-1 bg-amber-50 text-amber-800">{{ $record->status }}</span><span class="text-xs text-gray-500">{{ $record->quantity }} unit</span></div>
                <p class="text-sm text-gray-600">{{ $record->reason }}</p>
                <p class="text-xs text-gray-400">Dilaporkan {{ $record->created_at->format('d/m/Y H:i') }} oleh {{ $record->reporter->name ?? 'Staff' }}</p>
                @if($record->photo_path)<a target="_blank" class="text-xs text-forest-700 underline" href="{{ \Illuminate\Support\Facades\Storage::url($record->photo_path) }}">Lihat foto bukti</a>@endif
                @if($record->resolution_note)<p class="text-xs text-emerald-700">Catatan penyelesaian: {{ $record->resolution_note }}</p>@endif
            </div>
            <form method="POST" action="{{ route('staff.maintenance.update', $record->id) }}" class="space-y-2">
                @csrf @method('PATCH')
                <select name="status" class="w-full border rounded-lg p-2 text-xs"><option value="PENDING" {{ $record->status==='PENDING'?'selected':'' }}>Menunggu</option><option value="IN_PROGRESS" {{ $record->status==='IN_PROGRESS'?'selected':'' }}>Sedang diperbaiki</option><option value="RESOLVED" {{ $record->status==='RESOLVED'?'selected':'' }}>Selesai / kembali ke stok</option></select>
                <input name="resolution_note" value="{{ $record->resolution_note }}" placeholder="Catatan servis" class="w-full border rounded-lg p-2 text-xs">
                <button class="w-full rounded-lg bg-forest-700 text-white p-2 text-xs font-bold">Perbarui Status</button>
            </form>
        </div>
        @empty <p class="p-6 text-sm text-gray-500">Belum ada laporan perawatan.</p> @endforelse
        <div class="p-4">{{ $records->links() }}</div>
    </div>
</div>
@endsection