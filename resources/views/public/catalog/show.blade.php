@extends('layouts.app')

@section('title', $equipment->name . ' - RimbaRent')

@php
    $rangeStart = $range['active'] ? $range['start']->toDateString() : '';
    $rangeEnd = $range['active'] ? $range['end']->toDateString() : '';
    $reserveUrl = route('reservation.index', array_filter([
        'equipment' => $equipment->id,
        'mulai' => $rangeStart ?: null,
        'selesai' => $rangeEnd ?: null,
    ]));
    // URL untuk JavaScript. Disimpan ke variabel dulu karena directive json Blade memecah argumen di tanda koma.
    $availabilityUrl = route('catalog.availability', $equipment->id);
    $defaultReserveUrl = route('reservation.index', ['equipment' => $equipment->id]);
@endphp

@section('content')
<div class="bg-cream-100/50 border-b border-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-forest-600">Beranda</a>
            <span>/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-forest-600">Katalog</a>
            <span>/</span>
            <span class="text-gray-900 font-bold truncate">{{ $equipment->name }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Visual, Spec & Calendar (left) -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm">
                <div class="w-full h-64 sm:h-80 rounded-2xl overflow-hidden mb-6 bg-gray-100 border border-gray-200 relative">
                    <img src="{{ $equipment->image_url ?: 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=800&q=80' }}"
                         alt="{{ $equipment->name }}"
                         class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 rounded-full bg-white/95 backdrop-blur-sm text-forest-900 text-xs font-bold shadow">
                            {{ $equipment->category ? $equipment->category->name : 'Outdoor' }}
                        </span>
                    </div>
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 mb-4">{{ $equipment->name }}</h1>

                <div class="prose prose-sm text-gray-600 max-w-none leading-relaxed mb-6">
                    <p>{{ $equipment->description }}</p>
                </div>

                <!-- Specifications -->
                <div class="border-t border-gray-100 pt-6">
                    <h3 class="text-sm font-bold text-gray-900 mb-4">Spesifikasi Sewa & Ketentuan Unit</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-gray-400 block mb-1">Kategori:</span>
                            <span class="font-bold text-gray-800 text-sm">{{ $equipment->category ? $equipment->category->name : '-' }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-gray-400 block mb-1">Total Unit Milik:</span>
                            <span class="font-bold text-gray-800 text-sm">{{ $equipment->total_stock }} Unit</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-gray-400 block mb-1">Tarif Harian:</span>
                            <span class="font-bold text-forest-700 text-sm">{{ formatRupiah($equipment->daily_rate) }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-gray-400 block mb-1">Uang Jaminan (Deposit):</span>
                            <span class="font-bold text-forest-700 text-sm">{{ formatRupiah($equipment->deposit) }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-gray-400 block mb-1">Nilai Ganti Rugi (Hilang):</span>
                            <span class="font-bold text-gray-800 text-sm">{{ formatRupiah($equipment->replacement_price) }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-gray-400 block mb-1">Estimasi Denda Rusak:</span>
                            <span class="font-bold text-gray-800 text-sm">± {{ formatRupiah((int) round($equipment->replacement_price * 0.1)) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live Availability Calendar -->
            <div id="kalender" class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm scroll-mt-28">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">Kalender Ketersediaan Stok</h2>
                        <p class="text-xs text-gray-500">Sisa unit per hari dari total {{ $equipment->total_stock }} unit. Klik tanggal ambil lalu tanggal kembali.</p>
                    </div>
                    <span id="calendarLoading" class="hidden text-xs font-semibold text-forest-600">Memuat...</span>
                </div>
                <div id="calendarContainer">
                    @include('public.catalog._calendar', ['equipment' => $equipment, 'calendar' => $calendar])
                </div>
            </div>

            <!-- Rental Policy -->
            <div class="bg-forest-50 p-6 rounded-2xl border border-forest-100 text-xs text-forest-900 space-y-2">
                <div class="font-bold flex items-center gap-2 text-forest-800">
                    <svg class="w-4 h-4 text-forest-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Kebijakan Sewa RimbaRent:
                </div>
                <p class="leading-relaxed">
                    1. Deposit dikembalikan penuh jika alat kembali dalam kondisi bersih, kering, dan lengkap (kondisi OK).<br>
                    2. Jika rusak, staf menetapkan denda sesuai tingkat kerusakan (default 10% nilai ganti rugi). Jika hilang, denda 100% nilai ganti rugi.<br>
                    3. Aktifkan <strong>Proteksi Sewa</strong> di form reservasi agar dana sewa bisa kembali jika jadwal mendaki batal.
                </p>
            </div>
        </div>

        <!-- Booking Card (right) -->
        <div class="lg:col-span-5">
            <div class="sticky top-28 space-y-6">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-lg space-y-6">
                    <div>
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-bold block mb-1">Tarif Sewa Harian:</span>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-forest-700">{{ formatRupiah($equipment->daily_rate) }}</span>
                            <span class="text-xs text-gray-500 font-semibold">/ unit / hari</span>
                        </div>
                    </div>

                    <!-- Date range checker -->
                    <form id="rangeForm" class="space-y-3" onsubmit="return false;">
                        <span class="text-xs font-bold text-gray-700 block">Cek tanggal sewa kamu:</span>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="rangeStart" class="block text-[11px] text-gray-500 mb-1">Tanggal ambil</label>
                                <input type="date" id="rangeStart" value="{{ $rangeStart }}" min="{{ now('Asia/Jakarta')->toDateString() }}"
                                       class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                            </div>
                            <div>
                                <label for="rangeEnd" class="block text-[11px] text-gray-500 mb-1">Tanggal kembali</label>
                                <input type="date" id="rangeEnd" value="{{ $rangeEnd }}" min="{{ now('Asia/Jakarta')->toDateString() }}"
                                       class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                            </div>
                        </div>
                        <button type="button" id="rangeCheckBtn" class="w-full py-2.5 rounded-xl border border-forest-600 text-forest-700 hover:bg-forest-50 font-bold text-xs transition">
                            Cek Ketersediaan
                        </button>
                    </form>

                    <div id="rangeResult" class="{{ $rangeStock ? '' : 'hidden' }} p-4 rounded-xl border text-xs space-y-1.5 {{ $rangeStock && $rangeStock['available'] <= 0 ? 'bg-red-50 border-red-200 text-red-800' : 'bg-emerald-50 border-emerald-200 text-emerald-900' }}">
                        @if($rangeStock)
                            <div class="font-bold text-sm">
                                {{ $rangeStock['available'] > 0 ? 'Tersedia ' . $rangeStock['available'] . ' dari ' . $rangeStock['total'] . ' unit' : 'Stok penuh di tanggal ini' }}
                            </div>
                            <div>{{ formatTanggalID($range['start']) }} s/d {{ formatTanggalID($range['end']) }} ({{ $range['days'] }} hari)</div>
                            <div>Estimasi sewa 1 unit: <strong>{{ formatRupiah($equipment->daily_rate * $range['days']) }}</strong> + deposit {{ formatRupiah($equipment->deposit) }}</div>
                        @endif
                    </div>

                    <div class="space-y-3">
                        <a id="reserveBtn" href="{{ $reserveUrl }}"
                           class="w-full py-4 rounded-xl text-white font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2 {{ $rangeStock && $rangeStock['available'] <= 0 ? 'bg-gray-400 pointer-events-none' : 'bg-forest-600 hover:bg-forest-700 shadow-forest-600/20' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span id="reserveBtnText">{{ $rangeStock && $rangeStock['available'] <= 0 ? 'Stok Penuh di Tanggal Ini' : 'Reservasi Alat Ini Sekarang' }}</span>
                        </a>
                        <a href="{{ route('catalog.index') }}" class="w-full py-3 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold text-xs transition text-center block">
                            Kembali ke Katalog
                        </a>
                    </div>

                    <!-- Price simulation -->
                    <div class="pt-5 border-t border-gray-100">
                        <span class="text-xs font-bold text-gray-700 block mb-2">Simulasi biaya sewa 1 unit</span>
                        <table class="w-full text-xs">
                            <tbody class="divide-y divide-gray-100">
                                @foreach([1, 2, 3, 5, 7] as $simDays)
                                    <tr>
                                        <td class="py-1.5 text-gray-500">{{ $simDays }} hari</td>
                                        <td class="py-1.5 text-right font-bold text-gray-800">{{ formatRupiah($equipment->daily_rate * $simDays) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <p class="text-[11px] text-gray-400 mt-2">Belum termasuk deposit {{ formatRupiah($equipment->deposit) }} (kembali setelah inspeksi) dan proteksi opsional 10%.</p>
                    </div>
                </div>

                @if($packages->count() > 0)
                    <div class="bg-white p-6 rounded-3xl border border-gray-200/80 shadow-sm space-y-3">
                        <span class="text-xs font-bold text-gray-700 block">Alat ini juga ada di paket hemat:</span>
                        @foreach($packages as $pkg)
                            <a href="{{ route('reservation.index', array_filter(['package' => $pkg->id, 'mulai' => $rangeStart ?: null, 'selesai' => $rangeEnd ?: null])) }}"
                               class="flex items-center justify-between p-3 rounded-xl border border-gray-100 hover:border-forest-400 bg-cream-50/40 transition">
                                <div>
                                    <div class="text-sm font-bold text-gray-900">{{ $pkg->name }}</div>
                                    <div class="text-[11px] text-gray-500">Berisi {{ optional($pkg->items->first())->qty ?? 1 }} unit alat ini</div>
                                </div>
                                <span class="text-sm font-black text-forest-700">{{ formatRupiah($pkg->daily_rate) }}<span class="text-[10px] font-normal text-gray-400">/hari</span></span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($related->count() > 0)
        <div class="mt-14">
            <h2 class="text-lg font-extrabold text-gray-900 mb-4">Alat Serupa</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($related as $item)
                    <a href="{{ route('catalog.show', $item->id) }}" class="bg-white rounded-2xl border border-gray-200/80 overflow-hidden hover:shadow-lg transition group">
                        <div class="h-32 bg-gray-100 overflow-hidden">
                            <img src="{{ $item->image_url ?: 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=600&q=80' }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="p-4">
                            <div class="text-sm font-bold text-gray-900 leading-snug">{{ $item->name }}</div>
                            <div class="text-xs font-bold text-forest-700 mt-1">{{ formatRupiah($item->daily_rate) }}/hari</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
(function () {
    const availabilityUrl = @json($availabilityUrl);
    const defaultReserveUrl = @json($defaultReserveUrl);
    const container = document.getElementById('calendarContainer');
    const loading = document.getElementById('calendarLoading');
    const startInput = document.getElementById('rangeStart');
    const endInput = document.getElementById('rangeEnd');
    const resultBox = document.getElementById('rangeResult');
    const reserveBtn = document.getElementById('reserveBtn');
    const reserveBtnText = document.getElementById('reserveBtnText');

    function rupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function highlightRange() {
        const start = startInput.value;
        const end = endInput.value || start;
        container.querySelectorAll('.calendar-day').forEach((btn) => {
            const date = btn.dataset.date;
            const inRange = start && date >= start && date <= end;
            btn.classList.toggle('outline', inRange);
            btn.classList.toggle('outline-2', inRange);
            btn.classList.toggle('outline-offset-1', inRange);
            btn.classList.toggle('outline-rimbaAccent-500', inRange);
        });
    }

    function setReserveButton(url, enabled, text) {
        reserveBtn.href = url;
        reserveBtnText.textContent = text;
        reserveBtn.classList.toggle('bg-gray-400', !enabled);
        reserveBtn.classList.toggle('pointer-events-none', !enabled);
        reserveBtn.classList.toggle('bg-forest-600', enabled);
        reserveBtn.classList.toggle('hover:bg-forest-700', enabled);
    }

    function showResult(html, ok) {
        resultBox.innerHTML = html;
        resultBox.classList.remove('hidden', 'bg-red-50', 'border-red-200', 'text-red-800', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-900');
        resultBox.classList.add(...(ok ? ['bg-emerald-50', 'border-emerald-200', 'text-emerald-900'] : ['bg-red-50', 'border-red-200', 'text-red-800']));
    }

    async function checkRange() {
        if (!startInput.value || !endInput.value) {
            return;
        }
        const params = new URLSearchParams({ tanggal_mulai: startInput.value, tanggal_selesai: endInput.value });
        try {
            const res = await fetch(availabilityUrl + '?' + params.toString(), { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (!res.ok) {
                showResult('<div class="font-bold">' + (data.message || 'Tanggal tidak valid.') + '</div>', false);
                setReserveButton(defaultReserveUrl, true, 'Reservasi Alat Ini Sekarang');
                return;
            }
            const ok = data.available > 0;
            showResult(
                '<div class="font-bold text-sm">' + (ok ? 'Tersedia ' + data.available + ' dari ' + data.total + ' unit' : 'Stok penuh di tanggal ini') + '</div>' +
                '<div>' + data.start_label + ' s/d ' + data.end_label + ' (' + data.days + ' hari)</div>' +
                '<div>Estimasi sewa 1 unit: <strong>' + rupiah(data.estimated_rent) + '</strong> + deposit ' + rupiah(data.deposit) + '</div>',
                ok
            );
            setReserveButton(data.reservation_url, ok, ok ? 'Reservasi Tanggal Ini' : 'Stok Penuh di Tanggal Ini');
        } catch (e) {
            console.error(e);
        }
    }

    async function loadMonth(month) {
        loading.classList.remove('hidden');
        try {
            const res = await fetch(availabilityUrl + '?bulan=' + encodeURIComponent(month), { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const data = await res.json();
                container.innerHTML = data.html;
                highlightRange();
            }
        } catch (e) {
            console.error(e);
        } finally {
            loading.classList.add('hidden');
        }
    }

    // Event delegation: isi kalender diganti saat pindah bulan
    container.addEventListener('click', (event) => {
        const nav = event.target.closest('.calendar-nav');
        if (nav) {
            event.preventDefault();
            loadMonth(nav.dataset.month);
            return;
        }

        const day = event.target.closest('.calendar-day');
        if (!day) {
            return;
        }

        const date = day.dataset.date;
        if (!startInput.value || endInput.value || date < startInput.value) {
            // Klik pertama (atau mulai ulang): tetapkan tanggal ambil
            startInput.value = date;
            endInput.value = '';
            resultBox.classList.add('hidden');
        } else {
            // Klik kedua: tetapkan tanggal kembali lalu cek stok rentang tersebut
            endInput.value = date;
            checkRange();
        }
        endInput.min = startInput.value;
        highlightRange();
    });

    startInput.addEventListener('change', () => {
        endInput.min = startInput.value;
        if (endInput.value && endInput.value < startInput.value) {
            endInput.value = startInput.value;
        }
        highlightRange();
    });
    endInput.addEventListener('change', highlightRange);
    document.getElementById('rangeCheckBtn').addEventListener('click', checkRange);

    highlightRange();
})();
</script>
@endpush
