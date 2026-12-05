@props(['booking'])

{{-- Progres status booking: Dipesan -> Dibayar -> Diambil -> Dikembalikan -> Selesai --}}
@php
    $flowIndex = ['PENDING_PAYMENT' => 0, 'CONFIRMED' => 1, 'PICKED_UP' => 2, 'RETURNED' => 3, 'COMPLETED' => 4];
    $steps = [
        ['label' => 'Dipesan', 'time' => $booking->created_at],
        ['label' => 'Dibayar', 'time' => $booking->paid_at],
        ['label' => 'Alat Diambil', 'time' => $booking->picked_up_at],
        ['label' => 'Dikembalikan', 'time' => $booking->returned_at],
        ['label' => 'Selesai', 'time' => null],
    ];
    $stopped = in_array($booking->status, ['CANCELLED', 'EXPIRED'], true);
    // Untuk booking batal/kedaluwarsa, tandai langkah yang sempat dilalui saja
    $reached = $stopped ? ($booking->paid_at ? 1 : 0) : ($flowIndex[$booking->status] ?? 0);
@endphp

<ol class="grid grid-cols-1 sm:grid-cols-5 gap-3 text-xs">
    @foreach($steps as $i => $step)
        @php
            $done = $i <= $reached;
            $isCurrent = !$stopped && $i === $reached;
        @endphp
        <li class="flex sm:flex-col items-center sm:items-start gap-3 sm:gap-2">
            <div class="flex items-center w-full gap-2">
                <span class="w-7 h-7 shrink-0 rounded-full flex items-center justify-center font-black text-[11px] border-2
                    {{ $done ? 'bg-forest-600 border-forest-600 text-white' : 'bg-white border-gray-300 text-gray-400' }}
                    {{ $isCurrent ? 'ring-4 ring-forest-100' : '' }}">
                    @if($done)
                        &check;
                    @else
                        {{ $i + 1 }}
                    @endif
                </span>
                @if(!$loop->last)
                    <span class="hidden sm:block h-0.5 flex-1 {{ $i < $reached ? 'bg-forest-500' : 'bg-gray-200' }}"></span>
                @endif
            </div>
            <div>
                <div class="font-bold {{ $done ? 'text-gray-900' : 'text-gray-400' }}">{{ $step['label'] }}</div>
                @if($done && $step['time'])
                    <div class="text-[10px] text-gray-500">{{ formatTanggalWaktuID($step['time']) }}</div>
                @endif
            </div>
        </li>
    @endforeach
</ol>

@if($stopped)
    <div class="mt-4 p-3 rounded-xl text-xs font-semibold {{ $booking->status === 'CANCELLED' ? 'bg-red-50 border border-red-200 text-red-800' : 'bg-gray-50 border border-gray-200 text-gray-700' }}">
        {{ $booking->status === 'CANCELLED' ? 'Booking ini dibatalkan. Stok alat sudah dilepas kembali.' : 'Booking kedaluwarsa karena tidak dibayar sebelum batas waktu. Stok alat sudah dilepas.' }}
    </div>
@endif
