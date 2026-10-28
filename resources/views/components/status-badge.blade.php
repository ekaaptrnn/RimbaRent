@props(['status'])

@php
    $info = statusBadgeInfo($status);
@endphp

<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border {{ $info['bg'] }}">
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ $info['label'] }}
</span>
