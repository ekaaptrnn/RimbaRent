@extends('layouts.staff')

@section('title', 'Kelola Pembatalan Sewa - RimbaRent Staff')
@section('page_title', 'Kelola Pengajuan Pembatalan')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white p-4 sm:p-6 rounded-3xl border border-gray-200/80 shadow-sm flex items-center justify-between">
        <div class="flex items-center gap-2">
            <a href="{{ route('staff.cancels.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ empty($status) ? 'bg-forest-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Semua Pengajuan
            </a>
            <a href="{{ route('staff.cancels.index', ['status' => 'PENDING']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $status === 'PENDING' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                Menunggu Review (PENDING)
            </a>
            <a href="{{ route('staff.cancels.index', ['status' => 'APPROVED']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $status === 'APPROVED' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                Disetujui (APPROVED)
            </a>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-6 sm:p-8 space-y-4">
        <div class="overflow-x-auto rounded-2xl border border-gray-200">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-3.5">Booking</th>
                        <th class="p-3.5">Pemohon</th>
                        <th class="p-3.5">Waktu Pengajuan</th>
                        <th class="p-3.5">Alasan Pembatalan</th>
                        <th class="p-3.5 text-center">Status</th>
                        <th class="p-3.5">Refund Dicatat</th>
                        <th class="p-3.5 text-right">Keputusan Staff</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($requests as $req)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3.5 font-mono font-bold text-gray-900">
                                <a href="{{ route('staff.bookings.show', $req->booking->code) }}" class="text-forest-700 hover:underline">
                                    {{ $req->booking->code }}
                                </a>
                                <div class="text-[10px] text-gray-400 font-normal">
                                    Total: {{ formatRupiah($req->booking->total_price) }}
                                </div>
                            </td>
                            <td class="p-3.5">
                                <div class="font-bold text-gray-900">{{ $req->booking->contact_name }}</div>
                                <div class="text-[10px] text-gray-500">{{ $req->booking->contact_phone }}</div>
                            </td>
                            <td class="p-3.5 text-gray-600">
                                {{ formatTanggalWaktuID($req->created_at) }}
                            </td>
                            <td class="p-3.5 text-gray-700 max-w-xs">
                                <span class="line-clamp-2 italic">"{{ $req->reason }}"</span>
                                @if($req->admin_note)
                                    <div class="text-[10px] text-gray-400 mt-1 not-italic">
                                        <strong>Catatan:</strong> {{ $req->admin_note }}
                                    </div>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                @if($req->status === 'PENDING')
                                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">PENDING</span>
                                @elseif($req->status === 'APPROVED')
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">APPROVED</span>
                                @elseif($req->status === 'REJECTED')
                                    <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-800 text-[10px] font-bold">REJECTED</span>
                                @endif
                            </td>
                            <td class="p-3.5 font-bold text-forest-700">
                                {{ $req->refund_amount > 0 ? formatRupiah($req->refund_amount) : '-' }}
                            </td>
                            <td class="p-3.5 text-right whitespace-nowrap">
                                @if($req->status === 'PENDING')
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Approve Button Modal -->
                                        <button
                                            onclick="openDecideModal('{{ $req->id }}', 'APPROVE', '{{ $req->booking->code }}')"
                                            class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs"
                                        >
                                            Setujui (Approve)
                                        </button>
                                        <!-- Reject Button Modal -->
                                        <button
                                            onclick="openDecideModal('{{ $req->id }}', 'REJECT', '{{ $req->booking->code }}')"
                                            class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white font-bold text-xs shadow-xs"
                                        >
                                            Tolak (Reject)
                                        </button>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400 italic">
                                        Oleh: {{ $req->decidedBy ? $req->decidedBy->name : 'Staff' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-400">Tidak ada pengajuan pembatalan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">
            {{ $requests->links() }}
        </div>
    </div>
</div>

<!-- Modal Decision -->
<div id="decideModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl space-y-5">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 id="decideModalTitle" class="text-base font-bold text-gray-900">Keputusan Pembatalan</h3>
            <button onclick="document.getElementById('decideModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 font-bold">&times;</button>
        </div>

        <form id="decideForm" method="POST" action="" class="space-y-4">
            @csrf
            <input type="hidden" name="action" id="decideAction">

            <div id="approveExplanation" class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 hidden">
                Jika disetujui, booking akan menjadi <strong>CANCELLED</strong>, estimasi pengembalian dana dihitung otomatis sesuai aturan proteksi, dan seluruh stok yang tertahan akan <strong>langsung dilepas kembali ke katalog</strong>.
            </div>

            <div id="rejectExplanation" class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800 hidden">
                Jika ditolak, booking akan tetap <strong>CONFIRMED</strong> dan stok tetap tertahan. Anda wajib memberikan alasan penolakan.
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Catatan Petugas (Admin Note)</label>
                <textarea
                    name="admin_note"
                    id="adminNoteInput"
                    rows="3"
                    placeholder="Tuliskan catatan persetujuan atau alasan penolakan kepada user..."
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-forest-500 focus:outline-none"
                ></textarea>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="document.getElementById('decideModal').classList.add('hidden')" class="flex-1 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs">
                    Batal
                </button>
                <button type="submit" id="submitDecideBtn" class="flex-1 py-2.5 rounded-xl text-white font-bold text-xs shadow-md">
                    Konfirmasi Keputusan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openDecideModal(requestId, action, code) {
        const form = document.getElementById('decideForm');
        form.action = '/staff/pembatalan/' + requestId + '/decide';
        document.getElementById('decideAction').value = action;

        const title = document.getElementById('decideModalTitle');
        const submitBtn = document.getElementById('submitDecideBtn');
        const approveExp = document.getElementById('approveExplanation');
        const rejectExp = document.getElementById('rejectExplanation');
        const noteInput = document.getElementById('adminNoteInput');

        if (action === 'APPROVE') {
            title.innerText = 'Setujui Pembatalan: ' + code;
            submitBtn.className = 'flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md';
            submitBtn.innerText = 'Ya, Setujui Pembatalan';
            approveExp.classList.remove('hidden');
            rejectExp.classList.add('hidden');
            noteInput.required = false;
        } else {
            title.innerText = 'Tolak Pembatalan: ' + code;
            submitBtn.className = 'flex-1 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs shadow-md';
            submitBtn.innerText = 'Tolak Pengajuan';
            approveExp.classList.add('hidden');
            rejectExp.classList.remove('hidden');
            noteInput.required = true;
        }

        document.getElementById('decideModal').classList.remove('hidden');
    }
</script>
@endsection
