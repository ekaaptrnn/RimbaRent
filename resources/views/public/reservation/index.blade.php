@extends('layouts.app')

@section('title', 'Form Reservasi Sewa Alat Camping - RimbaRent')

@php
    $hasOld = session()->hasOldInput();
    $rentalType = old('rental_type', $selectedPackageId ? 'package' : 'individual') === 'package' ? 'package' : 'individual';
    $checkedPackageId = old('package_id', $selectedPackageId ?? optional($packages->first())->id);
    $packageQty = (int) old('package_qty', 1) ?: 1;
    $protectionChecked = $hasOld ? (bool) old('protection') : true;

    // Jumlah alat dari input sebelumnya (kalau validasi gagal) atau dari tombol "Sewa" di katalog
    $oldQty = [];
    $oldItems = old('items');
    if (is_array($oldItems)) {
        foreach ($oldItems as $oldItem) {
            if (is_array($oldItem) && isset($oldItem['equipment_id']) && is_string($oldItem['equipment_id'])) {
                $oldQty[$oldItem['equipment_id']] = max(0, (int) ($oldItem['qty'] ?? 0));
            }
        }
    }

    $todayDate = now('Asia/Jakarta')->toDateString();
    $quoteUrl = route('reservation.quote');
    $availabilityUrl = route('reservation.availability');
@endphp

@section('content')
<div class="bg-cream-100/60 border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">Formulir Reservasi Sewa</h1>
        <p class="text-gray-600 text-sm mt-2">Pilih tanggal, pilih alat atau paket, lalu sistem langsung mengecek stok dan menghitung biayanya.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form id="bookingForm" method="POST" action="{{ route('reservation.store') }}">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Left: form steps -->
            <div class="lg:col-span-8 space-y-8">
                <!-- 1. Rental type & dates -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-6">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 pb-4 border-b border-gray-100">
                        <span class="w-7 h-7 rounded-lg bg-forest-600 text-white flex items-center justify-center text-xs font-black">1</span>
                        Tipe Penyewaan & Tanggal
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="rental-type-card cursor-pointer border-2 rounded-2xl p-4 flex items-center gap-3 transition" data-type="individual">
                            <input type="radio" name="rental_type" value="individual" class="text-forest-600 focus:ring-forest-500" {{ $rentalType === 'individual' ? 'checked' : '' }}>
                            <div>
                                <span class="font-bold text-gray-900 block text-sm">Alat Satuan (Custom)</span>
                                <span class="text-gray-500 text-xs">Pilih alat sesuai daftar kebutuhanmu</span>
                            </div>
                        </label>

                        <label class="rental-type-card cursor-pointer border-2 rounded-2xl p-4 flex items-center gap-3 transition" data-type="package">
                            <input type="radio" name="rental_type" value="package" class="text-forest-600 focus:ring-forest-500" {{ $rentalType === 'package' ? 'checked' : '' }}>
                            <div>
                                <span class="font-bold text-gray-900 block text-sm">Paket Hemat</span>
                                <span class="text-gray-500 text-xs">Paket bundling lengkap lebih terjangkau</span>
                            </div>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4 border-t border-gray-100">
                        <div>
                            <label for="startDate" class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Mulai Sewa (Ambil Alat)</label>
                            <input type="date" id="startDate" name="start_date" required
                                   value="{{ old('start_date', $defaultStart) }}" min="{{ $todayDate }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        </div>
                        <div>
                            <label for="endDate" class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Selesai Sewa (Kembalikan Alat)</label>
                            <input type="date" id="endDate" name="end_date" required
                                   value="{{ old('end_date', $defaultEnd) }}" min="{{ $todayDate }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        </div>
                    </div>
                    <p class="text-[11px] text-gray-500 -mt-2">Durasi dihitung inklusif (ambil 5 Des, kembali 7 Des = 3 hari). Maksimal 14 hari.</p>
                </div>

                <!-- 2a. Package selector -->
                <div id="packageSection" class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-4 {{ $rentalType === 'package' ? '' : 'hidden' }}">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 pb-4 border-b border-gray-100">
                        <span class="w-7 h-7 rounded-lg bg-forest-600 text-white flex items-center justify-center text-xs font-black">2</span>
                        Pilih Paket Camping
                    </h2>

                    <div class="space-y-3">
                        @forelse($packages as $pkg)
                            <label class="package-card p-4 rounded-2xl border border-gray-200 hover:border-forest-600 cursor-pointer transition block">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-start gap-3">
                                        <input type="radio" name="package_id" value="{{ $pkg->id }}" class="package-field mt-1 text-forest-600 focus:ring-forest-500"
                                               {{ $checkedPackageId === $pkg->id ? 'checked' : '' }}>
                                        <div>
                                            <div class="font-bold text-gray-900 text-sm">{{ $pkg->name }}</div>
                                            <div class="text-xs text-gray-500">Deposit: {{ formatRupiah($pkg->deposit) }}</div>
                                            <div class="flex flex-wrap gap-1.5 mt-2">
                                                @foreach($pkg->items as $component)
                                                    <span class="px-2 py-0.5 rounded-md bg-gray-50 border border-gray-100 text-[10px] text-gray-600">
                                                        {{ $component->qty }}x {{ $component->equipment ? $component->equipment->name : 'Alat' }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="text-base font-black text-forest-700">{{ formatRupiah($pkg->daily_rate) }}</span>
                                        <span class="text-xs text-gray-400 block">/hari</span>
                                    </div>
                                </div>
                            </label>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada paket aktif.</p>
                        @endforelse
                    </div>

                    <div class="pt-3 flex items-center justify-between text-xs">
                        <label for="packageQty" class="font-bold text-gray-700">Jumlah Paket (maks. 5):</label>
                        <input type="number" id="packageQty" name="package_qty" value="{{ $packageQty }}" min="1" max="5"
                               class="package-field w-20 px-3 py-1.5 rounded-xl border border-gray-300 text-center font-bold">
                    </div>
                </div>

                <!-- 2b. Individual equipment selector -->
                <div id="individualSection" class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-4 {{ $rentalType === 'individual' ? '' : 'hidden' }}">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 pb-4 border-b border-gray-100">
                        <span class="w-7 h-7 rounded-lg bg-forest-600 text-white flex items-center justify-center text-xs font-black">2</span>
                        Pilih Perlengkapan Satuan
                    </h2>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text" id="itemSearch" placeholder="Cari alat..." autocomplete="off"
                               class="flex-1 px-4 py-2 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        <select id="itemCategory" class="px-4 py-2 rounded-xl border border-gray-300 text-sm bg-white focus:ring-2 focus:ring-forest-500 focus:outline-none">
                            <option value="">Semua kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="max-h-[28rem] overflow-y-auto space-y-3 pr-1">
                        @foreach($equipments as $idx => $eq)
                            @php
                                $initialQty = $oldQty[$eq->id] ?? ($selectedEquipmentId === $eq->id ? 1 : 0);
                            @endphp
                            <div class="item-row p-3.5 rounded-2xl border border-gray-200 flex items-center justify-between gap-4 transition"
                                 data-id="{{ $eq->id }}"
                                 data-name="{{ strtolower($eq->name) }}"
                                 data-category="{{ $eq->category_id }}"
                                 data-total="{{ $eq->total_stock }}">
                                <div class="flex-1 min-w-0">
                                    <span class="text-[10px] font-bold text-forest-600 uppercase">{{ $eq->category ? $eq->category->name : '' }}</span>
                                    <h4 class="font-bold text-gray-900 text-sm truncate">{{ $eq->name }}</h4>
                                    <div class="text-xs text-gray-500 flex flex-wrap items-center gap-x-3 gap-y-1 mt-0.5">
                                        <span class="text-forest-700 font-bold">{{ formatRupiah($eq->daily_rate) }}/hari</span>
                                        <span>Deposit: {{ formatRupiah($eq->deposit) }}</span>
                                        <span class="avail-badge px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-[10px] font-bold">Total {{ $eq->total_stock }} unit</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <input type="hidden" name="items[{{ $idx }}][equipment_id]" value="{{ $eq->id }}" class="item-field">
                                    <button type="button" class="qty-btn w-8 h-8 rounded-lg border border-gray-300 text-gray-700 font-bold hover:bg-gray-50" data-step="-1" aria-label="Kurangi">&minus;</button>
                                    <input type="number" name="items[{{ $idx }}][qty]" value="{{ $initialQty }}" min="0" max="{{ $eq->total_stock }}"
                                           class="item-field item-qty w-14 px-2 py-1.5 rounded-xl border border-gray-300 text-center font-bold text-sm" aria-label="Jumlah {{ $eq->name }}">
                                    <button type="button" class="qty-btn w-8 h-8 rounded-lg border border-gray-300 text-gray-700 font-bold hover:bg-gray-50" data-step="1" aria-label="Tambah">+</button>
                                </div>
                            </div>
                        @endforeach
                        <p id="itemEmpty" class="hidden text-center text-sm text-gray-400 py-6">Tidak ada alat yang cocok dengan pencarian.</p>
                    </div>
                </div>

                <!-- 3. Contact -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-5">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 pb-4 border-b border-gray-100">
                        <span class="w-7 h-7 rounded-lg bg-forest-600 text-white flex items-center justify-center text-xs font-black">3</span>
                        Data Pemesan
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label for="contactName" class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap (sesuai KTP)</label>
                            <input type="text" id="contactName" name="contact_name" value="{{ old('contact_name', $user?->name) }}" required maxlength="100"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        </div>
                        <div>
                            <label for="contactEmail" class="block text-xs font-bold text-gray-700 mb-1.5">Email Aktif (untuk cek booking)</label>
                            <input type="email" id="contactEmail" name="contact_email" value="{{ old('contact_email', $user?->email) }}" required maxlength="150"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        </div>
                        <div>
                            <label for="contactPhone" class="block text-xs font-bold text-gray-700 mb-1.5">Nomor WhatsApp / HP</label>
                            <input type="tel" id="contactPhone" name="contact_phone" value="{{ old('contact_phone', $user?->phone) }}" required placeholder="081234567890"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        </div>
                    </div>
                    @guest
                        <p class="text-[11px] text-gray-500">Tanpa akun pun bisa. Simpan kode booking-nya; status bisa dicek kapan saja lewat menu <strong>Cek Booking</strong> dengan email/HP ini.</p>
                    @endguest
                </div>

                <!-- 4. Protection add-on -->
                <div class="p-6 rounded-3xl bg-forest-50/70 border-2 border-forest-200/80 space-y-3">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" id="protectionCheckbox" name="protection" value="1" {{ $protectionChecked ? 'checked' : '' }}
                               class="mt-1 h-4 w-4 rounded text-forest-600 focus:ring-forest-500 border-gray-300">
                        <div>
                            <span class="font-extrabold text-forest-900 text-sm block">
                                Tambahkan Proteksi Sewa (+10% dari subtotal sewa)
                            </span>
                            <span class="text-xs text-forest-700 leading-relaxed block mt-1">
                                Jika batal <strong>lebih dari 3 hari</strong> sebelum tanggal mulai, dana kembali <strong>100%</strong>; jika <strong>3 hari atau kurang</strong>, kembali <strong>50%</strong>.
                                Tanpa proteksi, hanya uang deposit yang dikembalikan saat batal.
                            </span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Right: live summary -->
            <div class="lg:col-span-4 lg:sticky lg:top-28">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-xl space-y-5">
                    <h3 class="text-base font-extrabold text-gray-900 pb-3 border-b border-gray-100 flex items-center justify-between">
                        <span>Ringkasan Estimasi</span>
                        <span id="daysCountBadge" class="px-2.5 py-0.5 rounded-full bg-forest-100 text-forest-800 text-xs font-bold">- Hari</span>
                    </h3>

                    <div id="summaryLines" class="space-y-1.5 text-xs text-gray-600">
                        <p class="text-gray-400">Belum ada alat dipilih.</p>
                    </div>

                    <div class="space-y-3 text-xs pt-3 border-t border-gray-100">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal Sewa:</span>
                            <span id="subtotalText" class="font-bold text-gray-900 text-sm">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Uang Jaminan (Deposit):</span>
                            <span id="depositText" class="font-bold text-gray-900 text-sm">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-forest-700" id="protectionRow">
                            <span>Biaya Proteksi (10%):</span>
                            <span id="protectionText" class="font-bold text-sm">Rp 0</span>
                        </div>
                        <div class="pt-4 border-t border-gray-200 flex justify-between items-baseline">
                            <span class="font-extrabold text-gray-900 text-sm">Total Bayar:</span>
                            <span id="totalPriceText" class="text-2xl font-black text-forest-700">Rp 0</span>
                        </div>
                    </div>

                    <div id="stockStatus" class="hidden p-3 rounded-xl border text-xs"></div>

                    <div class="text-[11px] text-gray-400 leading-tight">
                        * Deposit dikembalikan setelah alat diinspeksi staff dalam kondisi baik. Pembayaran (simulasi) harus selesai dalam 1 jam, jika tidak booking kedaluwarsa dan stok dilepas.
                    </div>

                    <button type="submit" id="submitBtn"
                            class="w-full py-4 rounded-xl bg-forest-600 hover:bg-forest-700 disabled:bg-gray-300 disabled:cursor-not-allowed disabled:shadow-none text-white font-extrabold text-sm shadow-lg shadow-forest-600/30 transition flex items-center justify-center gap-2">
                        Konfirmasi & Reservasi Sekarang
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const QUOTE_URL = @json($quoteUrl);
    const AVAILABILITY_URL = @json($availabilityUrl);
    const TODAY = @json($todayDate);
    const MAX_DAYS = 14;
    const CSRF = document.querySelector('#bookingForm input[name="_token"]').value;

    const form = document.getElementById('bookingForm');
    const startInput = document.getElementById('startDate');
    const endInput = document.getElementById('endDate');
    const packageSection = document.getElementById('packageSection');
    const individualSection = document.getElementById('individualSection');
    const protectionCheckbox = document.getElementById('protectionCheckbox');
    const submitBtn = document.getElementById('submitBtn');
    const stockStatus = document.getElementById('stockStatus');
    const summaryLines = document.getElementById('summaryLines');
    const rows = Array.from(document.querySelectorAll('.item-row'));

    let quoteTimer = null;
    let quoteRequestId = 0;
    let availabilityRequestId = 0;

    const rupiah = (value) => 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    const escapeHtml = (text) => String(text).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    function addDays(dateString, days) {
        const d = new Date(dateString + 'T00:00:00');
        d.setDate(d.getDate() + days);
        const pad = (n) => String(n).padStart(2, '0');
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    }

    function dayCount() {
        if (!startInput.value || !endInput.value) return 0;
        const diff = (new Date(endInput.value + 'T00:00:00') - new Date(startInput.value + 'T00:00:00')) / 86400000;
        return Math.round(diff) + 1;
    }

    function currentType() {
        const checked = form.querySelector('input[name="rental_type"]:checked');
        return checked ? checked.value : 'individual';
    }

    function setStatus(message, tone) {
        if (!message) {
            stockStatus.classList.add('hidden');
            return;
        }
        const tones = {
            error: 'bg-red-50 border-red-200 text-red-800',
            ok: 'bg-emerald-50 border-emerald-200 text-emerald-800',
            info: 'bg-gray-50 border-gray-200 text-gray-600',
        };
        stockStatus.className = 'p-3 rounded-xl border text-xs ' + (tones[tone] || tones.info);
        stockStatus.innerHTML = message;
    }

    // Bagian yang disembunyikan juga di-disable supaya input-nya TIDAK ikut terkirim
    function applyRentalType() {
        const isPackage = currentType() === 'package';
        packageSection.classList.toggle('hidden', !isPackage);
        individualSection.classList.toggle('hidden', isPackage);
        packageSection.querySelectorAll('.package-field').forEach((input) => { input.disabled = !isPackage; });
        individualSection.querySelectorAll('.item-field').forEach((input) => { input.disabled = isPackage; });
        document.querySelectorAll('.rental-type-card').forEach((card) => {
            const active = card.dataset.type === currentType();
            card.classList.toggle('border-forest-600', active);
            card.classList.toggle('bg-forest-50/60', active);
            card.classList.toggle('border-gray-200', !active);
        });
        scheduleQuote();
    }

    function syncDates() {
        startInput.min = TODAY;
        if (startInput.value) {
            endInput.min = startInput.value;
            endInput.max = addDays(startInput.value, MAX_DAYS - 1);
            if (endInput.value && endInput.value < startInput.value) endInput.value = startInput.value;
            if (endInput.value && endInput.value > endInput.max) endInput.value = endInput.max;
        }
        const days = dayCount();
        document.getElementById('daysCountBadge').textContent = days > 0 ? days + ' Hari' : '- Hari';
    }

    function filterItems() {
        const keyword = document.getElementById('itemSearch').value.trim().toLowerCase();
        const category = document.getElementById('itemCategory').value;
        let visible = 0;
        rows.forEach((row) => {
            const match = (!keyword || row.dataset.name.includes(keyword)) && (!category || row.dataset.category === category);
            row.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        document.getElementById('itemEmpty').classList.toggle('hidden', visible > 0);
    }

    function highlightSelectedRows() {
        rows.forEach((row) => {
            const qty = parseInt(row.querySelector('.item-qty').value || '0', 10);
            row.classList.toggle('border-forest-500', qty > 0);
            row.classList.toggle('bg-forest-50/40', qty > 0);
        });
    }

    async function loadAvailability() {
        if (!startInput.value || !endInput.value) return;
        const requestId = ++availabilityRequestId;
        const params = new URLSearchParams({ mulai: startInput.value, selesai: endInput.value });
        try {
            const res = await fetch(AVAILABILITY_URL + '?' + params.toString(), { headers: { 'Accept': 'application/json' } });
            if (requestId !== availabilityRequestId) return; // ada request yang lebih baru
            if (!res.ok) return;
            const data = await res.json();
            rows.forEach((row) => {
                const info = data.items[row.dataset.id];
                const badge = row.querySelector('.avail-badge');
                const qtyInput = row.querySelector('.item-qty');
                if (!info) return;
                qtyInput.max = Math.max(0, info.available);
                badge.className = 'avail-badge px-2 py-0.5 rounded-full text-[10px] font-bold ';
                if (info.available <= 0) {
                    badge.className += 'bg-red-100 text-red-700';
                    badge.textContent = 'Penuh di tanggal ini';
                } else if (info.level === 'limited') {
                    badge.className += 'bg-amber-100 text-amber-800';
                    badge.textContent = 'Sisa ' + info.available + ' unit';
                } else {
                    badge.className += 'bg-emerald-100 text-emerald-800';
                    badge.textContent = 'Tersedia ' + info.available + '/' + info.total + ' unit';
                }
            });
        } catch (e) {
            console.error(e);
        }
    }

    function buildPayload() {
        const payload = {
            rental_type: currentType(),
            start_date: startInput.value,
            end_date: endInput.value,
            protection: protectionCheckbox.checked,
        };
        if (payload.rental_type === 'package') {
            const selected = form.querySelector('input[name="package_id"]:checked');
            payload.package_id = selected ? selected.value : null;
            payload.package_qty = parseInt(document.getElementById('packageQty').value || '1', 10);
        } else {
            payload.items = rows
                .map((row) => ({ equipment_id: row.dataset.id, qty: parseInt(row.querySelector('.item-qty').value || '0', 10) }))
                .filter((item) => item.qty > 0);
        }
        return payload;
    }

    function renderSummary(data) {
        document.getElementById('daysCountBadge').textContent = data.days + ' Hari';
        document.getElementById('subtotalText').textContent = rupiah(data.subtotal);
        document.getElementById('depositText').textContent = rupiah(data.deposit);
        document.getElementById('protectionText').textContent = rupiah(data.protection_fee);
        document.getElementById('totalPriceText').textContent = rupiah(data.total_price);
        document.getElementById('protectionRow').classList.toggle('opacity-40', !protectionCheckbox.checked);

        let html = '';
        if (data.package_summary) {
            html += '<div class="flex justify-between gap-2 font-semibold text-gray-800"><span>' + escapeHtml(data.package_summary.name) + ' &times; ' + data.package_summary.qty + '</span><span class="whitespace-nowrap">' + rupiah(data.subtotal) + '</span></div>';
            html += '<div class="text-[11px] text-gray-400">Isi: ' + data.items_summary.map((i) => i.qty + 'x ' + escapeHtml(i.equipment_name)).join(', ') + '</div>';
        } else {
            data.items_summary.forEach((item) => {
                html += '<div class="flex justify-between gap-2"><span>' + escapeHtml(item.equipment_name) + ' &times; ' + item.qty + ' &times; ' + data.days + ' hr</span><span class="font-semibold text-gray-800 whitespace-nowrap">' + rupiah(item.subtotal) + '</span></div>';
            });
        }
        summaryLines.innerHTML = html || '<p class="text-gray-400">Belum ada alat dipilih.</p>';
    }

    function resetSummary() {
        ['subtotalText', 'depositText', 'protectionText', 'totalPriceText'].forEach((id) => { document.getElementById(id).textContent = 'Rp 0'; });
        summaryLines.innerHTML = '<p class="text-gray-400">Belum ada alat dipilih.</p>';
    }

    async function calculateLiveQuote() {
        const requestId = ++quoteRequestId;
        submitBtn.disabled = true;
        try {
            const res = await fetch(QUOTE_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify(buildPayload()),
            });
            if (requestId !== quoteRequestId) return;
            const data = await res.json();

            if (!res.ok) {
                resetSummary();
                setStatus(escapeHtml(data.message || 'Data reservasi belum lengkap.'), 'info');
                return;
            }

            renderSummary(data);
            if (data.is_valid) {
                const lines = data.availability.map((row) => '&check; ' + escapeHtml(row.name) + ': butuh ' + row.requested + ', sisa ' + row.available).join('<br>');
                setStatus('<strong>Stok aman untuk tanggal ini.</strong><br>' + lines, 'ok');
                submitBtn.disabled = false;
            } else {
                setStatus('<strong>' + escapeHtml(data.message) + '</strong>', 'error');
            }
        } catch (e) {
            console.error(e);
            setStatus('Gagal menghitung estimasi. Periksa koneksi lalu coba lagi.', 'error');
        }
    }

    function scheduleQuote() {
        clearTimeout(quoteTimer);
        quoteTimer = setTimeout(calculateLiveQuote, 250);
    }

    // ---- Event listeners ----
    form.querySelectorAll('input[name="rental_type"]').forEach((radio) => radio.addEventListener('change', applyRentalType));
    [startInput, endInput].forEach((input) => input.addEventListener('change', () => {
        syncDates();
        loadAvailability();
        scheduleQuote();
    }));
    protectionCheckbox.addEventListener('change', scheduleQuote);
    form.querySelectorAll('input[name="package_id"]').forEach((radio) => radio.addEventListener('change', scheduleQuote));
    document.getElementById('packageQty').addEventListener('input', scheduleQuote);
    document.getElementById('itemSearch').addEventListener('input', filterItems);
    document.getElementById('itemCategory').addEventListener('change', filterItems);

    individualSection.addEventListener('click', (event) => {
        const btn = event.target.closest('.qty-btn');
        if (!btn) return;
        const input = btn.parentElement.querySelector('.item-qty');
        const max = input.max === '' ? 99 : parseInt(input.max, 10);
        const next = Math.min(max, Math.max(0, parseInt(input.value || '0', 10) + parseInt(btn.dataset.step, 10)));
        input.value = next;
        highlightSelectedRows();
        scheduleQuote();
    });
    individualSection.querySelectorAll('.item-qty').forEach((input) => input.addEventListener('input', () => {
        highlightSelectedRows();
        scheduleQuote();
    }));

    // Cegah klik ganda saat submit
    form.addEventListener('submit', () => {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Memproses reservasi...';
    });

    // ---- Init ----
    // Tombol baru aktif setelah estimasi & cek stok berhasil (tanpa JavaScript, server tetap memvalidasi)
    submitBtn.disabled = true;
    syncDates();
    applyRentalType();
    highlightSelectedRows();
    loadAvailability();
})();
</script>
@endpush
