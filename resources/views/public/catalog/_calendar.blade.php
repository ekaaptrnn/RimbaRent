{{-- Kalender ketersediaan bulanan. Dipakai di halaman detail alat dan endpoint AJAX catalog.availability --}}
@php
    $levelClasses = [
        'available' => 'bg-emerald-50 border-emerald-200 text-emerald-800 hover:border-emerald-500',
        'limited' => 'bg-amber-50 border-amber-300 text-amber-800 hover:border-amber-500',
        'full' => 'bg-red-50 border-red-200 text-red-700 hover:border-red-400',
    ];
@endphp
<div data-calendar-month="{{ $calendar['month'] }}">
    <div class="flex items-center justify-between mb-4">
        @if($calendar['prev'])
            <a href="{{ route('catalog.show', ['id' => $equipment->id, 'bulan' => $calendar['prev']]) }}#kalender"
               data-month="{{ $calendar['prev'] }}"
               class="calendar-nav w-9 h-9 rounded-lg border border-gray-200 hover:border-forest-500 flex items-center justify-center text-gray-700 transition"
               aria-label="Bulan sebelumnya">&lsaquo;</a>
        @else
            <span class="w-9 h-9 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300">&lsaquo;</span>
        @endif

        <h3 class="text-sm font-extrabold text-gray-900">{{ $calendar['label'] }}</h3>

        @if($calendar['next'])
            <a href="{{ route('catalog.show', ['id' => $equipment->id, 'bulan' => $calendar['next']]) }}#kalender"
               data-month="{{ $calendar['next'] }}"
               class="calendar-nav w-9 h-9 rounded-lg border border-gray-200 hover:border-forest-500 flex items-center justify-center text-gray-700 transition"
               aria-label="Bulan berikutnya">&rsaquo;</a>
        @else
            <span class="w-9 h-9 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300">&rsaquo;</span>
        @endif
    </div>

    <div class="grid grid-cols-7 gap-1.5 text-center">
        @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayName)
            <div class="text-[10px] font-bold text-gray-400 uppercase pb-1">{{ $dayName }}</div>
        @endforeach

        @foreach($calendar['weeks'] as $week)
            @foreach($week as $cell)
                @if(!$cell['in_month'])
                    <div class="h-14"></div>
                @elseif($cell['is_past'])
                    <div class="h-14 rounded-lg bg-gray-50 border border-gray-100 text-gray-300 flex flex-col items-center justify-center">
                        <span class="text-xs font-bold">{{ $cell['day'] }}</span>
                    </div>
                @else
                    <button type="button"
                            data-date="{{ $cell['date'] }}"
                            data-available="{{ $cell['available'] }}"
                            title="{{ formatTanggalID($cell['date']) }}: {{ $cell['available'] }} unit tersedia"
                            class="calendar-day h-14 rounded-lg border flex flex-col items-center justify-center transition {{ $levelClasses[$cell['level']] ?? '' }} {{ $cell['is_today'] ? 'ring-2 ring-forest-500' : '' }}">
                        <span class="text-xs font-bold">{{ $cell['day'] }}</span>
                        <span class="text-[10px] font-semibold leading-tight">{{ $cell['available'] > 0 ? $cell['available'] . ' unit' : 'Penuh' }}</span>
                    </button>
                @endif
            @endforeach
        @endforeach
    </div>

    <div class="flex flex-wrap items-center gap-4 mt-4 text-[11px] text-gray-500">
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-100 border border-emerald-300"></span> Tersedia</span>
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-100 border border-amber-300"></span> Tinggal sedikit</span>
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-red-100 border border-red-300"></span> Penuh</span>
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded ring-2 ring-forest-500"></span> Hari ini</span>
    </div>
</div>
