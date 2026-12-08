@extends('layouts.app')

@section('title', 'Detail Reservasi: ' . $booking->code . ' - RimbaRent')

@php
    $hasCard = in_array($booking->status, ['CONFIRMED', 'PICKED_UP'], true);
    $openCancelModal = $errors->has('reason') || $errors->has('agree');
    $daysBefore = $cancelState['days_before_start'];
    // Tier aturan 3 hari yang berlaku hari ini (hanya untuk penjelasan; angka refund dari CancelService)
    $activeTier = $booking->protection ? ($daysBefore > 3 ? 'full' : 'half') : 'deposit';
@endphp

@section('content')
<div class="bg-cream-100/50 border-b border-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-3">
        <nav class="flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('user.profile') }}" class="hover:text-forest-600">Profil</a>
            <span>/</span>
            <a href="{{ route('user.bookings.history') }}" class="hover:text-forest-600">Riwayat Sewa</a>
            <span>/</span>
            <span class="text-gray-900 font-bold font-mono">{{ $booking->code }}</span>
        </nav>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Header Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Detail Booking</span>
                    <x-status-badge :status="$booking->status" />
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 font-mono">{{ $booking->code }}</h1>
                <p class="text-xs text-gray-500 mt-1">Dibuat pada {{ formatTanggalWaktuID($booking->created_at) }}</p>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap gap-2">
                @if($booking->status === 'PENDING_PAYMENT')
                    <a href="{{ route('reservation.success', $booking->code) }}" class="px-5 py-2.5 rounded-xl bg-rimbaAccent-500 hover:bg-rimbaAccent-600 text-white font-bold text-xs shadow-md transition">
                        Lanjutkan Pembayaran
                    </a>
                @endif
                @if($hasCard)
                    <a href="{{ route('check-booking.card', $booking->code) }}" target="_blank" rel="noopener" class="px-5 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white font-bold text-xs shadow-md transition">
                        Cetak Kartu Serah Terima & QR
                    </a>
                @endif
                @if($cancelState['allowed'])
                    <button type="button" onclick="document.getElementById('cancelModal').classList.remove('hidden')"
                            class="px-5 py-2.5 rounded-xl border border-red-300 text-red-600 hover:bg-red-50 font-bold text-xs transition">
                        Ajukan Pembatalan
                    </button>
                @endif
            </div>
        </div>

        <x-booking-timeline :booking="$booking" />
    </div>

    <!-- Cancellation status (latest request) -->
    @if($latestCancel)
        <div class="p-6 rounded-3xl border {{ $latestCancel->status === 'APPROVED' ? 'bg-emerald-50 border-emerald-200' : ($latestCancel->status === 'REJECTED' ? 'bg-red-50 border-red-200' : 'bg-amber-50 border-amber-200') }} space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2 font-bold text-sm {{ $latestCancel->status === 'APPROVED' ? 'text-emerald-800' : ($latestCancel->status === 'REJECTED' ? 'text-red-800' : 'text-amber-800') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Status Pengajuan Pembatalan:
                    @if($latestCancel->status === 'PENDING')
                        <span>SEDANG DITINJAU STAFF</span>
                    @elseif($latestCancel->status === 'APPROVED')
                        <span>DISETUJUI</span>
                    @else
                        <span>DITOLAK</span>
                    @endif
                </div>
                <span class="text-xs text-gray-500">{{ formatTanggalWaktuID($latestCancel->created_at) }}</span>
            </div>

            <p class="text-xs text-gray-700"><strong>Alasan Anda:</strong> "{{ $latestCancel->reason }}"</p>

            @if($latestCancel->admin_note)
                <div class="p-3.5 rounded-xl bg-white border border-gray-200 text-xs text-gray-700">
                    <strong>Catatan Petugas:</strong> {{ $latestCancel->admin_note }}
                    @if($latestCancel->refund_amount > 0)
                        <div class="mt-1 font-bold text-emerald-700">Pengembalian Dana (Refund): {{ formatRupiah($latestCancel->refund_amount) }}</div>
                    @endif
                </div>
            @endif
        </div>
    @endif

    <!-- Information Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-4 text-xs">
            <h3 class="text-sm font-bold text-gray-900 pb-2 border-b border-gray-100">Informasi Peminjaman</h3>
            <div class="space-y-2.5">
                <div class="flex justify-between gap-4"><span class="text-gray-500">Nama Kontak:</span><span class="font-bold text-gray-900 text-right">{{ $booking->contact_name }}</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">WhatsApp / Telepon:</span><span class="font-bold text-gray-900">{{ $booking->contact_phone }}</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Email:</span><span class="font-bold text-gray-900 text-right break-all">{{ $booking->contact_email }}</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Rentang Tanggal:</span><span class="font-bold text-forest-700 text-right">{{ formatTanggalID($booking->start_date) }} - {{ formatTanggalID($booking->end_date) }}</span></div>
                <div class="flex justify-between gap-4"><span class="text-gray-500">Durasi:</span><span class="font-bold text-gray-900">{{ $booking->days }} Hari</span></div>
                @if($booking->package)
                    <div class="flex justify-between gap-4"><span class="text-gray-500">Paket:</span><span class="font-bold text-gray-900 text-right">{{ $booking->package->name }} &times; {{ $booking->package_qty }}</span></div>
                @endif
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Status Pembayaran:</span>
                    <span class="font-bold {{ $booking->payment_status === 'PAID' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $booking->payment_status }}</span>
                </div>
                @if($booking->status === 'CONFIRMED')
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-500">Waktu menuju hari ambil:</span>
                        <span class="font-bold text-gray-900">{{ $daysBefore > 0 ? 'H-' . $daysBefore : ($daysBefore === 0 ? 'Hari ini' : 'Sudah lewat') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/80 shadow-sm space-y-4 text-xs">
            <h3 class="text-sm font-bold text-gray-900 pb-2 border-b border-gray-100">Rincian Pembayaran</h3>
            <div class="space-y-2.5">
                <div class="flex justify-between text-gray-600"><span>Subtotal Biaya Sewa:</span><span class="font-bold text-gray-900">{{ formatRupiah($booking->subtotal) }}</span></div>
                <div class="flex justify-between text-gray-600"><span>Uang Jaminan (Deposit):</span><span class="font-bold text-gray-900">{{ formatRupiah($booking->deposit) }}</span></div>
                <div class="flex justify-between text-forest-700">
                    <span>Proteksi Sewa (10%):</span>
                    <span class="font-bold">{{ $booking->protection ? formatRupiah($booking->protection_fee) : 'Tidak Aktif (Rp 0)' }}</span>
                </div>

                @if($booking->fine_total > 0)
                    <div class="flex justify-between text-red-600 font-bold pt-2 border-t border-gray-100">
                        <span>Total Denda Kerusakan/Kehilangan:</span>
                        <span>- {{ formatRupiah($booking->fine_total) }}</span>
                    </div>
                    <div class="flex justify-between text-emerald-700 font-bold">
                        <span>Sisa Deposit Dikembalikan:</span>
                        <span>{{ formatRupiah(max(0, $booking->deposit - $booking->fine_total)) }}</span>
                    </div>
                    @if($booking->fine_total > $booking->deposit)
                        <div class="flex justify-between text-red-700 font-bold">
                            <span>Kekurangan yang harus dibayar:</span>
                            <span>{{ formatRupiah($booking->fine_total - $booking->deposit) }}</span>
                        </div>
                    @endif
                @endif

                <div class="flex justify-between items-baseline pt-4 border-t border-gray-200">
                    <span class="text-sm font-extrabold text-gray-900">Total Dibayar:</span>
                    <span class="text-2xl font-black text-forest-700">{{ formatRupiah($booking->total_price) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Items -->
    <div class="bg-white rounded-3xl border border-gray-200/80 p-6 sm:p-8 shadow-sm space-y-4">
        <h3 class="text-base font-extrabold text-gray-900">Daftar Alat yang Disewa</h3>
        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Nama Perlengkapan</th>
                        <th class="p-3.5 text-center">Jumlah</th>
                        <th class="p-3.5 text-right">Tarif / Hari</th>
                        <th class="p-3.5 text-center">Kondisi Pengembalian</th>
                        <th class="p-3.5 text-right">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($booking->items as $item)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5 font-bold text-gray-900">{{ $item->equipment ? $item->equipment->name : 'Alat Camping' }}</td>
                            <td class="p-3.5 text-center font-bold text-forest-700">{{ $item->qty }} unit</td>
                            <td class="p-3.5 text-right font-medium text-gray-600">{{ $item->unit_price > 0 ? formatRupiah($item->unit_price) : '(Termasuk Paket)' }}</td>
                            <td class="p-3.5 text-center">
                                @if(!in_array($booking->status, ['COMPLETED'], true))
                                    <span class="text-gray-400">Belum diinspeksi</span>
                                @elseif($item->condition === 'OK')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Baik (OK)</span>
                                @elseif($item->condition === 'DAMAGED')
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Rusak (DAMAGED)</span>
                                @elseif($item->condition === 'LOST')
                                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold">Hilang (LOST)</span>
                                @endif
                                @if($item->note)
                                    <div class="text-[10px] text-gray-400 mt-1 italic">{{ $item->note }}</div>
                                @endif
                            </td>
                            <td class="p-3.5 text-right font-bold text-red-600">{{ $item->fine_amount > 0 ? formatRupiah($item->fine_amount) : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($booking->handover_note)
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 text-xs text-gray-600">
                <strong>Catatan Serah Terima / Inspeksi:</strong> {{ $booking->handover_note }}
            </div>
        @endif
    </div>

    <!-- Cancellation policy (3-day rule) -->
    @if($booking->status === 'CONFIRMED')
        <div class="bg-white rounded-3xl border border-gray-200/80 p-6 sm:p-8 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-base font-extrabold text-gray-900">Kebijakan Pembatalan (Aturan 3 Hari)</h3>
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-gray-100 text-gray-700">
                    Hari ini: {{ $daysBefore > 0 ? 'H-' . $daysBefore . ' sebelum ambil' : ($daysBefore === 0 ? 'hari pengambilan' : 'tanggal sewa sudah lewat') }}
                </span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="p-4 rounded-2xl border-2 {{ $activeTier === 'full' ? 'border-forest-500 bg-forest-50' : 'border-gray-100 bg-gray-50/60 text-gray-500' }}">
                    <div class="font-extrabold mb-1">Proteksi aktif, batal &gt; 3 hari</div>
                    <div>Refund 100% dari total pembayaran.</div>
                </div>
                <div class="p-4 rounded-2xl border-2 {{ $activeTier === 'half' ? 'border-amber-500 bg-amber-50' : 'border-gray-100 bg-gray-50/60 text-gray-500' }}">
                    <div class="font-extrabold mb-1">Proteksi aktif, batal &le; 3 hari</div>
                    <div>Refund 50% dari total pembayaran.</div>
                </div>
                <div class="p-4 rounded-2xl border-2 {{ $activeTier === 'deposit' ? 'border-red-400 bg-red-50' : 'border-gray-100 bg-gray-50/60 text-gray-500' }}">
                    <div class="font-extrabold mb-1">Tanpa proteksi</div>
                    <div>Hanya uang deposit yang dikembalikan.</div>
                </div>
            </div>
            @if($refundEstimate)
                <p class="text-xs text-gray-600">
                    Jika diajukan hari ini, estimasi dana kembali: <strong class="text-forest-700">{{ formatRupiah($refundEstimate['refund_amount']) }}</strong>.
                    Keputusan akhir ada di staff setelah meninjau pengajuan.
                </p>
            @endif
            @if(!$cancelState['allowed'] && $cancelState['reason'])
                <p class="text-xs font-semibold text-amber-700">{{ $cancelState['reason'] }}</p>
            @endif
        </div>
    @endif
</div>

<!-- Cancellation Modal -->
@if($cancelState['allowed'] && $refundEstimate)
    <div id="cancelModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 {{ $openCancelModal ? '' : 'hidden' }}" role="dialog" aria-modal="true" aria-labelledby="cancelModalTitle">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 id="cancelModalTitle" class="text-lg font-bold text-gray-900">Pengajuan Pembatalan Sewa</h3>
                <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-xl font-bold" aria-label="Tutup">&times;</button>
            </div>

            <div class="p-4 rounded-2xl bg-forest-50 border border-forest-200 text-xs space-y-2">
                <span class="font-bold text-forest-900 block text-sm">Estimasi Pengembalian Dana ({{ $daysBefore > 0 ? 'H-' . $daysBefore : 'Hari H' }}):</span>
                <p class="text-forest-800 leading-relaxed">{{ $refundEstimate['explanation'] }}</p>
                <div class="pt-2 border-t border-forest-200/80 flex items-baseline justify-between">
                    <span class="text-gray-600 font-semibold">Estimasi Dana Kembali:</span>
                    <span class="text-xl font-black text-forest-700">{{ formatRupiah($refundEstimate['refund_amount']) }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('user.bookings.cancel', $booking->code) }}" class="space-y-4">
                @csrf
                <div>
                    <label for="cancelReason" class="block text-xs font-bold text-gray-700 mb-1.5">Alasan Pembatalan (wajib, minimal 10 karakter)</label>
                    <textarea
                        id="cancelReason"
                        name="reason"
                        rows="3"
                        required
                        minlength="10"
                        maxlength="500"
                        placeholder="Contoh: Jadwal acara kantor dimajukan sehingga tidak bisa berangkat camping..."
                        class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('reason') ? 'border-red-400' : 'border-gray-300' }} text-sm focus:ring-2 focus:ring-forest-500 focus:outline-none"
                    >{{ old('reason') }}</textarea>
                    <div class="flex justify-between mt-1 text-[11px]">
                        @error('reason')
                            <span class="text-red-600">{{ $message }}</span>
                        @else
                            <span class="text-gray-400">Jelaskan singkat alasan pembatalan.</span>
                        @enderror
                        <span id="reasonCounter" class="text-gray-400">0/500</span>
                    </div>
                </div>

                <label class="flex items-start gap-2 text-xs text-gray-700 cursor-pointer">
                    <input type="checkbox" name="agree" value="1" {{ old('agree') ? 'checked' : '' }} class="mt-0.5 h-4 w-4 rounded border-gray-300 text-forest-600 focus:ring-forest-500">
                    <span>Saya sudah membaca estimasi pengembalian dana di atas dan memahami bahwa keputusan akhir ada di staff.</span>
                </label>
                @error('agree')
                    <p class="text-[11px] text-red-600 -mt-2">{{ $message }}</p>
                @enderror

                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')" class="flex-1 py-3 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs shadow-md">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
(function () {
    const reason = document.getElementById('cancelReason');
    const counter = document.getElementById('reasonCounter');
    if (!reason || !counter) return;
    const update = () => {
        const length = reason.value.trim().replace(/\s+/g, ' ').length;
        counter.textContent = length + '/500';
        counter.className = length >= 10 ? 'text-emerald-600 font-semibold' : 'text-gray-400';
    };
    reason.addEventListener('input', update);
    update();
})();
</script>
@endpush
