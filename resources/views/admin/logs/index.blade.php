@extends('layouts.staff')

@section('title', 'Log Aktivitas & Audit Trail - RimbaRent Admin')
@section('page_title', 'Audit Trail Aktivitas Sistem')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-gray-900">Riwayat Audit Operasional (Activity Logs)</h2>
            <p class="text-xs text-gray-500">Mencatat setiap aksi perubahan status booking, serah terima alat, pembatalan, dan perubahan inventaris.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.logs.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="w-full sm:w-56">
                <select name="actor_id" class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500">
                    <option value="">Semua Personil (Actor)</option>
                    @foreach($actors as $act)
                        <option value="{{ $act->id }}" {{ ($actorId ?? '') == $act->id ? 'selected' : '' }}>
                            {{ $act->name }} ({{ $act->role }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1 relative">
                <svg class="w-4 h-4 absolute left-3 top-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="action" value="{{ $action ?? '' }}" placeholder="Cari aksi (contoh: BOOKING, CANCEL, EQUIPMENT, INSPECTION)..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-gray-200 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 rounded-xl bg-forest-800 text-white font-bold text-xs hover:bg-forest-900 transition">
                    Filter Log
                </button>
                @if($actorId || $action)
                    <a href="{{ route('admin.logs.index') }}" class="px-3 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100 font-bold text-xs transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Activity Log List -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-6">
        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Waktu & Tanggal</th>
                        <th class="p-3.5">Pelaksana (Actor)</th>
                        <th class="p-3.5">Aksi / Event</th>
                        <th class="p-3.5">Entitas Target</th>
                        <th class="p-3.5">Detail Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5 text-gray-500 whitespace-nowrap font-mono text-[11px]">
                                {{ formatTanggalWaktuID($log->created_at) }}
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                @if($log->actor)
                                    <span class="font-extrabold text-gray-900 block">{{ $log->actor->name }}</span>
                                    <span class="text-[10px] text-gray-400 uppercase font-semibold">{{ $log->actor->role }}</span>
                                @else
                                    <span class="font-bold text-gray-500 italic">Sistem Otomatis / Tamu</span>
                                @endif
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg bg-gray-100 font-mono font-bold text-gray-800 text-[10px]">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="text-gray-600 font-bold">{{ $log->entity }}</span>
                                @if($log->entity_id)
                                    <span class="text-[10px] text-gray-400 font-mono block">#{{ Str::limit($log->entity_id, 12) }}</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-gray-800 leading-relaxed">
                                {{ $log->detail }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-gray-400">
                                Tidak ada log aktivitas yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
