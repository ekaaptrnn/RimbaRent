@extends('layouts.staff')

@section('title', 'Form Inspeksi Pengembalian ' . $booking->code . ' - RimbaRent Staff')
@section('page_title', 'Form Inspeksi Pengembalian')

@section('content')
<div class="space-y-6 max-w-5xl">
    <!-- Back button & Status -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('staff.inspections.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-forest-700 hover:text-forest-900 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Antrean Inspeksi
        </a>
        <div class="flex items-center gap-3">
            <span class="text-xs text-gray-500 font-medium">Status Saat Ini:</span>
            <x-status-badge :status="$booking->status" />
        </div>
    </div>

    <!-- Booking Summary Card -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 sm:p-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div>
                <span class="text-xs uppercase tracking-wider font-bold text-gray-400">Kode Booking</span>
                <p class="text-xl font-extrabold text-forest-900 font-mono mt-1">{{ $booking->code }}</p>
                <p class="text-xs text-gray-500 mt-0.5">{{ $booking->package ? $booking->package->name : 'Item Custom' }}</p>
            </div>
            <div>
                <span class="text-xs uppercase tracking-wider font-bold text-gray-400">Pemesan</span>
                <p class="text-sm font-bold text-gray-900 mt-1">{{ $booking->contact_name }}</p>
                <p class="text-xs text-gray-500">{{ $booking->contact_phone }}</p>
            </div>
            <div>
                <span class="text-xs uppercase tracking-wider font-bold text-gray-400">Waktu Pengembalian</span>
                <p class="text-sm font-bold text-gray-900 mt-1">{{ formatTanggalWaktuID($booking->returned_at) }}</p>
                <p class="text-xs text-gray-500">Jadwal: {{ formatTanggalID($booking->start_date) }} - {{ formatTanggalID($booking->end_date) }}</p>
            </div>
            <div class="bg-forest-50 rounded-2xl p-4 border border-forest-100 flex flex-col justify-center">
                <span class="text-xs font-bold text-forest-800 uppercase tracking-wider">Deposit Tersedia</span>
                <p class="text-xl font-extrabold text-forest-700 mt-0.5" id="display-deposit" data-deposit="{{ $booking->deposit }}">
                    {{ formatRupiah($booking->deposit) }}
                </p>
                <span class="text-[10px] text-forest-600 mt-0.5">Uang jaminan yang ditahan sistem</span>
            </div>
        </div>
    </div>

    <!-- Inspection Form -->
    <form action="{{ route('staff.inspections.submit', $booking->code) }}" method="POST" enctype="multipart/form-data" id="inspection-form" class="space-y-6">
        @csrf

        <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 sm:p-8 space-y-6">
            <div>
                <h3 class="text-base font-extrabold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-forest-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Pengecekan Kondisi Fisik Alat ({{ $booking->items->count() }} Macam Item)
                </h3>
                <p class="text-xs text-gray-500 mt-1">
                    Pilih status kondisi untuk tiap barang. Jika kondisi <span class="font-bold text-amber-600">RUSAK</span>, masukkan biaya perbaikan. Jika <span class="font-bold text-rose-600">HILANG</span>, denda otomatis dihitung berdasarkan harga ganti rugi.
                </p>
            </div>

            <div class="space-y-4">
                @foreach($booking->items as $idx => $item)
                    @php
                        $replacementVal = $item->equipment->replacement_price ?? 0;
                        $totalReplacement = $replacementVal * $item->qty;
                    @endphp
                    <div class="p-5 rounded-2xl border border-gray-200 bg-gray-50/50 space-y-4 item-row" data-index="{{ $idx }}" data-replacement="{{ $totalReplacement }}">
                        <input type="hidden" name="items[{{ $idx }}][item_id]" value="{{ $item->id }}">

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-200 pb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-forest-100 text-forest-800 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                    {{ $idx + 1 }}
                                </div>
                                <div>
                                    <h4 class="text-sm font-extrabold text-gray-900">{{ $item->equipment->name }}</h4>
                                    <p class="text-xs text-gray-500">
                                        Jumlah: <span class="font-bold text-gray-700">{{ $item->qty }} unit</span> | 
                                        Harga Penggantian: <span class="font-bold text-gray-700">{{ formatRupiah($replacementVal) }} / unit</span>
                                        (Total jika hilang: <span class="font-bold text-rose-600">{{ formatRupiah($totalReplacement) }}</span>)
                                    </p>
                                </div>
                            </div>

                            <!-- Condition Radio Buttons -->
                            <div class="flex items-center gap-2">
                                <label class="condition-label flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-emerald-300 bg-emerald-50 text-emerald-800 cursor-pointer text-xs font-bold transition hover:bg-emerald-100">
                                    <input type="radio" name="items[{{ $idx }}][condition]" value="OK" class="condition-radio text-emerald-600 focus:ring-emerald-500" checked onchange="handleConditionChange({{ $idx }})">
                                    <span>OK (Baik)</span>
                                </label>

                                <label class="condition-label flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-amber-300 bg-amber-50 text-amber-800 cursor-pointer text-xs font-bold transition hover:bg-amber-100">
                                    <input type="radio" name="items[{{ $idx }}][condition]" value="DAMAGED" class="condition-radio text-amber-600 focus:ring-amber-500" onchange="handleConditionChange({{ $idx }})">
                                    <span>DAMAGED (Rusak)</span>
                                </label>

                                <label class="condition-label flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-rose-300 bg-rose-50 text-rose-800 cursor-pointer text-xs font-bold transition hover:bg-rose-100">
                                    <input type="radio" name="items[{{ $idx }}][condition]" value="LOST" class="condition-radio text-rose-600 focus:ring-rose-500" onchange="handleConditionChange({{ $idx }})">
                                    <span>LOST (Hilang)</span>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Nominal Denda Kerusakan / Penggantian (Rp)</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2.5 text-xs font-bold text-gray-400">Rp</span>
                                    <input type="number" 
                                           id="fine-input-{{ $idx }}" 
                                           name="items[{{ $idx }}][fine_amount]" 
                                           value="0" 
                                           min="0" 
                                           class="w-full pl-9 pr-3 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500 bg-gray-100 transition" 
                                           readonly 
                                           oninput="recalculateTotals()">
                                </div>
                                <span class="text-[10px] text-gray-400 block mt-1" id="fine-hint-{{ $idx }}">Kondisi OK: Denda Rp 0</span>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Kondisi / Kerusakan Fisik</label>
                                <input type="text" 
                                       name="items[{{ $idx }}][note]" 
                                       placeholder="Contoh: Bersih lengkap / Sobek 5cm / Patah pasak 2pcs" 
                                       class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500 transition">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Foto Bukti Kondisi (opsional, maks. 5 MB)</label>
                                <input type="file" name="items[{{ $idx }}][evidence_file]" accept="image/jpeg,image/png,image/webp" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Handover overall note -->
            <div class="pt-4 border-t border-gray-100">
                <label class="block text-xs font-bold text-gray-800 mb-1">Catatan Serah Terima & Rekap Final (Opsional)</label>
                <textarea name="handover_note" rows="2" placeholder="Catatan tambahan untuk tanda terima pengembalian..." class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500 transition"></textarea>
            </div>
        </div>

        <!-- Real-time Settlement Summary Card -->
        <div class="bg-forest-900 text-cream-100 rounded-3xl p-6 sm:p-8 shadow-xl space-y-6">
            <h4 class="text-base font-extrabold text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-rimbaAccent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Rekapitulasi Penyelesaian Finansial (Live Calculation)
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2 pb-4 border-b border-forest-800">
                <div>
                    <span class="text-xs uppercase tracking-wider text-forest-300 font-semibold">Deposit Awal Tersedia</span>
                    <p class="text-xl font-extrabold text-white mt-1">{{ formatRupiah($booking->deposit) }}</p>
                </div>
                <div>
                    <span class="text-xs uppercase tracking-wider text-forest-300 font-semibold">Total Denda Diinput</span>
                    <p class="text-xl font-extrabold text-rimbaAccent-500 mt-1" id="total-fine-display">Rp 0</p>
                </div>
                <div>
                    <span class="text-xs uppercase tracking-wider text-forest-300 font-semibold" id="settlement-label">Sisa Deposit Dikembalikan</span>
                    <p class="text-xl font-extrabold text-emerald-400 mt-1" id="settlement-amount">{{ formatRupiah($booking->deposit) }}</p>
                </div>
            </div>

            <div id="shortage-alert" class="hidden p-4 rounded-2xl bg-rose-500/20 border border-rose-500/40 text-rose-200 text-xs">
                <p class="font-bold flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Perhatian: Denda melebihi deposit yang ditahan!
                </p>
                <p class="mt-1">
                    Deposit <span class="font-bold">{{ formatRupiah($booking->deposit) }}</span> terpotong habis. Pemesan memiliki tagihan kekurangan ganti rugi sebesar <span class="font-extrabold text-white" id="shortage-amount">Rp 0</span> yang wajib ditagihkan langsung di tempat.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
                <p class="text-xs text-forest-300">
                    Dengan menekan tombol di samping, status booking akan beralih menjadi <span class="font-bold text-white uppercase">COMPLETED</span> dan riwayat audit dicatat permanen.
                </p>

                <button type="submit" onclick="return confirm('Apakah Anda yakin data inspeksi sudah benar? Status booking akan diubah menjadi COMPLETED.')" class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-forest-600 hover:bg-forest-500 text-white font-extrabold text-sm shadow-lg transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Selesaikan Inspeksi & Simpan
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    const depositInitial = {{ (int) $booking->deposit }};

    function formatRupiahJs(number) {
        return 'Rp ' + number.toLocaleString('id-ID');
    }

    function handleConditionChange(idx) {
        const row = document.querySelector(`.item-row[data-index="${idx}"]`);
        const condition = row.querySelector(`input[name="items[${idx}][condition]"]:checked`).value;
        const fineInput = document.getElementById(`fine-input-${idx}`);
        const hint = document.getElementById(`fine-hint-${idx}`);
        const replacement = parseInt(row.getAttribute('data-replacement')) || 0;

        if (condition === 'OK') {
            fineInput.value = 0;
            fineInput.readOnly = true;
            fineInput.classList.add('bg-gray-100');
            fineInput.classList.remove('bg-white');
            hint.textContent = 'Kondisi OK: Denda Rp 0';
            hint.className = 'text-[10px] text-gray-400 block mt-1';
        } else if (condition === 'DAMAGED') {
            fineInput.readOnly = false;
            fineInput.classList.remove('bg-gray-100');
            fineInput.classList.add('bg-white');
            if (parseInt(fineInput.value) === 0) {
                fineInput.value = 25000; // sensible default suggestion for repair
            }
            fineInput.focus();
            hint.textContent = 'Kondisi Rusak: Masukkan nominal estimasi perbaikan / cuci / servis.';
            hint.className = 'text-[10px] text-amber-600 font-bold block mt-1';
        } else if (condition === 'LOST') {
            fineInput.value = replacement;
            fineInput.readOnly = true;
            fineInput.classList.add('bg-gray-100');
            fineInput.classList.remove('bg-white');
            hint.textContent = 'Kondisi Hilang: Dikenakan denda ganti rugi 100% senilai ' + formatRupiahJs(replacement);
            hint.className = 'text-[10px] text-rose-600 font-bold block mt-1';
        }

        recalculateTotals();
    }

    function recalculateTotals() {
        let totalFine = 0;
        const rows = document.querySelectorAll('.item-row');

        rows.forEach(row => {
            const idx = row.getAttribute('data-index');
            const fineInput = document.getElementById(`fine-input-${idx}`);
            const fineVal = parseInt(fineInput.value) || 0;
            totalFine += fineVal;
        });

        document.getElementById('total-fine-display').textContent = formatRupiahJs(totalFine);

        const settlementLabel = document.getElementById('settlement-label');
        const settlementAmount = document.getElementById('settlement-amount');
        const shortageAlert = document.getElementById('shortage-alert');
        const shortageAmount = document.getElementById('shortage-amount');

        if (totalFine <= depositInitial) {
            const refund = depositInitial - totalFine;
            settlementLabel.textContent = 'Sisa Deposit Dikembalikan';
            settlementAmount.textContent = formatRupiahJs(refund);
            settlementAmount.className = 'text-xl font-extrabold text-emerald-400 mt-1';
            shortageAlert.classList.add('hidden');
        } else {
            const shortage = totalFine - depositInitial;
            settlementLabel.textContent = 'Sisa Deposit Dikembalikan';
            settlementAmount.textContent = 'Rp 0 (Habis Terpotong)';
            settlementAmount.className = 'text-xl font-extrabold text-rose-400 mt-1';

            shortageAmount.textContent = formatRupiahJs(shortage);
            shortageAlert.classList.remove('hidden');
        }
    }

    // Initial check
    document.addEventListener('DOMContentLoaded', () => {
        recalculateTotals();
    });
</script>
@endsection
