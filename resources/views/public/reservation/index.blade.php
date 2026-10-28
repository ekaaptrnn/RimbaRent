@extends('layouts.app')

@section('title', 'Form Reservasi Sewa Alat Camping - RimbaRent')

@section('content')
<div class="bg-cream-100/60 border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">Formulir Reservasi Sewa</h1>
        <p class="text-gray-600 text-sm mt-2">Pilih alat, tentukan tanggal pendakian, dan amankan perlengkapan Anda dengan proteksi sewa.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form id="bookingForm" method="POST" action="{{ route('reservation.store') }}">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Form Left / Main Controls -->
            <div class="lg:col-span-8 space-y-8">
                <!-- 1. Rent Type Switcher -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-forest-600 text-white flex items-center justify-center text-xs font-black">1</span>
                            Tipe Penyewaan
                        </h2>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer border-2 rounded-2xl p-4 flex items-center gap-3 transition" id="labelTypeIndividual">
                            <input type="radio" name="rental_type" value="individual" class="text-forest-600 focus:ring-forest-500" {{ empty($selectedPackageId) ? 'checked' : '' }} onchange="toggleRentalType()">
                            <div>
                                <span class="font-bold text-gray-900 block text-sm">Alat Satuan (Custom)</span>
                                <span class="text-gray-500 text-xs">Pilih alat camping sesuai daftar kebutuhanmu</span>
                            </div>
                        </label>

                        <label class="cursor-pointer border-2 rounded-2xl p-4 flex items-center gap-3 transition" id="labelTypePackage">
                            <input type="radio" name="rental_type" value="package" class="text-forest-600 focus:ring-forest-500" {{ !empty($selectedPackageId) ? 'checked' : '' }} onchange="toggleRentalType()">
                            <div>
                                <span class="font-bold text-gray-900 block text-sm">Paket Hemat</span>
                                <span class="text-gray-500 text-xs">Paket bundling lengkap lebih terjangkau</span>
                            </div>
                        </label>
                    </div>

                    <!-- Date Selection Range -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4 border-t border-gray-100">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Mulai Sewa (Ambil Alat)</label>
                            <input
                                type="date"
                                id="startDate"
                                name="start_date"
                                value="{{ old('start_date', date('Y-m-d', strtotime('+1 day'))) }}"
                                min="{{ date('Y-m-d') }}"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                                onchange="calculateLiveQuote()"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Tanggal Selesai Sewa (Kembalikan Alat)</label>
                            <input
                                type="date"
                                id="endDate"
                                name="end_date"
                                value="{{ old('end_date', date('Y-m-d', strtotime('+3 days'))) }}"
                                min="{{ date('Y-m-d') }}"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                                onchange="calculateLiveQuote()"
                            >
                        </div>
                    </div>
                </div>

                <!-- 2. Package Selector Section -->
                <div id="packageSection" class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-4 {{ empty($selectedPackageId) ? 'hidden' : '' }}">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 pb-4 border-b border-gray-100">
                        <span class="w-7 h-7 rounded-lg bg-forest-600 text-white flex items-center justify-center text-xs font-black">2</span>
                        Pilih Paket Camping
                    </h2>

                    <div class="space-y-3">
                        @foreach($packages as $pkg)
                            <label class="p-4 rounded-2xl border border-gray-200 hover:border-forest-600 flex items-center justify-between cursor-pointer transition block">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="package_id" value="{{ $pkg->id }}" class="text-forest-600 focus:ring-forest-500" {{ $selectedPackageId == $pkg->id || $loop->first ? 'checked' : '' }} onchange="calculateLiveQuote()">
                                    <div>
                                        <div class="font-bold text-gray-900 text-sm">{{ $pkg->name }}</div>
                                        <div class="text-xs text-gray-500">Deposit: {{ formatRupiah($pkg->deposit) }}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-base font-black text-forest-700">{{ formatRupiah($pkg->daily_rate) }}</span>
                                    <span class="text-xs text-gray-400">/hari</span>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div class="pt-3 flex items-center justify-between text-xs">
                        <span class="font-bold text-gray-700">Jumlah Paket:</span>
                        <input type="number" id="packageQty" name="package_qty" value="1" min="1" max="5" class="w-20 px-3 py-1.5 rounded-xl border border-gray-300 text-center font-bold" onchange="calculateLiveQuote()">
                    </div>
                </div>

                <!-- 2. Individual Equipment Selector Section -->
                <div id="individualSection" class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-4 {{ !empty($selectedPackageId) ? 'hidden' : '' }}">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 pb-4 border-b border-gray-100">
                        <span class="w-7 h-7 rounded-lg bg-forest-600 text-white flex items-center justify-center text-xs font-black">2</span>
                        Pilih Perlengkapan Satuan
                    </h2>

                    <div class="max-h-96 overflow-y-auto space-y-3 pr-2">
                        @foreach($equipments as $idx => $eq)
                            <div class="p-3.5 rounded-2xl border border-gray-200 flex items-center justify-between gap-4">
                                <div class="flex-1 min-w-0">
                                    <span class="text-[10px] font-bold text-forest-600 uppercase">{{ $eq->category ? $eq->category->name : '' }}</span>
                                    <h4 class="font-bold text-gray-900 text-sm truncate">{{ $eq->name }}</h4>
                                    <div class="text-xs text-gray-500 flex items-center gap-3 mt-0.5">
                                        <span class="text-forest-700 font-bold">{{ formatRupiah($eq->daily_rate) }}/hari</span>
                                        <span>Deposit: {{ formatRupiah($eq->deposit) }}</span>
                                        <span>Total Unit: {{ $eq->total_stock }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <input type="hidden" name="items[{{ $idx }}][equipment_id]" value="{{ $eq->id }}">
                                    <label class="text-[11px] text-gray-500 font-medium">Qty:</label>
                                    <input
                                        type="number"
                                        name="items[{{ $idx }}][qty]"
                                        value="{{ $selectedEquipmentId == $eq->id ? 1 : 0 }}"
                                        min="0"
                                        max="{{ $eq->total_stock }}"
                                        class="w-16 px-2.5 py-1.5 rounded-xl border border-gray-300 text-center font-bold text-sm eq-qty-input"
                                        onchange="calculateLiveQuote()"
                                    >
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Customer Contact Info -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-5">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 pb-4 border-b border-gray-100">
                        <span class="w-7 h-7 rounded-lg bg-forest-600 text-white flex items-center justify-center text-xs font-black">3</span>
                        Data Pemesan
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap</label>
                            <input type="text" name="contact_name" value="{{ old('contact_name', $user?->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Email Aktif (untuk cek tiket sewa)</label>
                            <input type="email" name="contact_email" value="{{ old('contact_email', $user?->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor WhatsApp / HP</label>
                            <input type="text" name="contact_phone" value="{{ old('contact_phone', $user?->phone) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- 4. Rent Protection Add-on -->
                <div class="p-6 rounded-3xl bg-forest-50/70 border-2 border-forest-200/80 space-y-3">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input
                            type="checkbox"
                            id="protectionCheckbox"
                            name="protection"
                            value="1"
                            checked
                            class="mt-1 h-4 w-4 rounded text-forest-600 focus:ring-forest-500 border-gray-300"
                            onchange="calculateLiveQuote()"
                        >
                        <div>
                            <span class="font-extrabold text-forest-900 text-sm block">
                                Tambahkan Proteksi Sewa (+10% dari subtotal sewa)
                            </span>
                            <span class="text-xs text-forest-700 leading-relaxed block mt-1">
                                Nikmati garansi <strong>pengembalian dana 100%</strong> jika Anda membatalkan pesanan lebih dari 3 hari sebelum tanggal mulai sewa, dan <strong>50%</strong> jika membatalkan dalam 3 hari. Tanpa proteksi ini, dana sewa yang sudah dibayar tidak dapat dikembalikan (hanya deposit jaminan yang kembali).
                            </span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Sticky Live Price Summary Right -->
            <div class="lg:col-span-4 sticky top-28">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-xl space-y-6">
                    <h3 class="text-base font-extrabold text-gray-900 pb-3 border-b border-gray-100 flex items-center justify-between">
                        <span>Ringkasan Estimasi</span>
                        <span id="daysCountBadge" class="px-2.5 py-0.5 rounded-full bg-forest-100 text-forest-800 text-xs font-bold">3 Hari</span>
                    </h3>

                    <div class="space-y-3 text-xs">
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

                    <div class="text-[11px] text-gray-400 leading-tight">
                        * Uang jaminan (deposit) akan dikembalikan penuh setelah alat selesai diinspeksi staff dalam kondisi baik.
                    </div>

                    <button
                        type="submit"
                        class="w-full py-4 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-sm shadow-lg shadow-forest-600/30 transition flex items-center justify-center gap-2"
                    >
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
    function toggleRentalType() {
        const type = document.querySelector('input[name="rental_type"]:checked').value;
        const indSection = document.getElementById('individualSection');
        const pkgSection = document.getElementById('packageSection');

        if (type === 'package') {
            indSection.classList.add('hidden');
            pkgSection.classList.remove('hidden');
            // reset individual inputs
            document.querySelectorAll('.eq-qty-input').forEach(i => i.value = 0);
        } else {
            indSection.classList.remove('hidden');
            pkgSection.classList.add('hidden');
        }
        calculateLiveQuote();
    }

    async function calculateLiveQuote() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        const protection = document.getElementById('protectionCheckbox').checked;
        const type = document.querySelector('input[name="rental_type"]:checked').value;

        let payload = {
            start_date: startDate,
            end_date: endDate,
            protection: protection,
        };

        if (type === 'package') {
            const selectedPkg = document.querySelector('input[name="package_id"]:checked');
            payload.package_id = selectedPkg ? selectedPkg.value : null;
            payload.package_qty = parseInt(document.getElementById('packageQty').value || 1);
        } else {
            const items = [];
            document.querySelectorAll('.eq-qty-input').forEach((input) => {
                const qty = parseInt(input.value || 0);
                if (qty > 0) {
                    const hiddenInput = input.closest('div').querySelector('input[type="hidden"]');
                    if (hiddenInput) {
                        items.push({ equipment_id: hiddenInput.value, qty: qty });
                    }
                }
            });
            payload.items = items;
        }

        try {
            const res = await fetch("{{ route('reservation.quote') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify(payload)
            });

            if (res.ok) {
                const data = await res.json();
                document.getElementById('daysCountBadge').innerText = data.days + ' Hari';
                document.getElementById('subtotalText').innerText = formatRupiahJs(data.subtotal);
                document.getElementById('depositText').innerText = formatRupiahJs(data.deposit);
                document.getElementById('protectionText').innerText = formatRupiahJs(data.protection_fee);
                document.getElementById('totalPriceText').innerText = formatRupiahJs(data.total_price);
            }
        } catch (e) {
            console.error(e);
        }
    }

    function formatRupiahJs(val) {
        return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', () => {
        calculateLiveQuote();
    });
</script>
@endpush
