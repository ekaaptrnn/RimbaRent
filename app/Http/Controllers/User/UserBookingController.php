<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\CancelBookingRequest;
use App\Models\Booking;
use App\Services\BookingService;
use App\Services\CancelService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBookingController extends Controller
{
    /** Tab filter di halaman riwayat: key => label + status yang masuk ke grup tersebut */
    public const STATUS_GROUPS = [
        'semua' => ['label' => 'Semua', 'statuses' => []],
        'menunggu' => ['label' => 'Menunggu Bayar', 'statuses' => ['PENDING_PAYMENT']],
        'aktif' => ['label' => 'Aktif', 'statuses' => ['CONFIRMED', 'PICKED_UP', 'RETURNED']],
        'selesai' => ['label' => 'Selesai', 'statuses' => ['COMPLETED']],
        'batal' => ['label' => 'Batal / Kedaluwarsa', 'statuses' => ['CANCELLED', 'EXPIRED']],
    ];

    protected CancelService $cancelService;
    protected BookingService $bookingService;

    public function __construct(CancelService $cancelService, BookingService $bookingService)
    {
        $this->cancelService = $cancelService;
        $this->bookingService = $bookingService;
    }

    public function history(Request $request)
    {
        // Booking belum dibayar yang lewat batas waktu ditandai EXPIRED dulu supaya status akurat
        $this->bookingService->expireStaleBookings();

        $user = Auth::user();
        $group = $request->query('status');
        $group = is_string($group) && array_key_exists($group, self::STATUS_GROUPS) ? $group : 'semua';
        $search = $request->query('cari');
        $search = is_string($search) ? strtoupper(trim($search)) : '';

        // Jumlah booking per status untuk angka di setiap tab
        $statusCounts = $user->bookings()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $groupCounts = [];
        foreach (self::STATUS_GROUPS as $key => $definition) {
            $groupCounts[$key] = $key === 'semua'
                ? (int) $statusCounts->sum()
                : (int) collect($definition['statuses'])->sum(fn ($status) => (int) ($statusCounts[$status] ?? 0));
        }

        $query = $user->bookings()
            ->with(['items.equipment', 'package', 'cancelRequests'])
            ->latest();

        if ($group !== 'semua') {
            $query->whereIn('status', self::STATUS_GROUPS[$group]['statuses']);
        }

        if ($search !== '') {
            $query->where('code', 'like', "%{$search}%");
        }

        $bookings = $query->paginate(10)->withQueryString();
        $groups = self::STATUS_GROUPS;

        return view('user.bookings.history', compact('bookings', 'groups', 'group', 'groupCounts', 'search'));
    }

    public function show(string $code)
    {
        $this->bookingService->expireStaleBookings();

        $booking = Booking::with(['items.equipment', 'package', 'cancelRequests.decidedBy'])
            ->where('code', $code)
            ->firstOrFail();

        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki hak untuk mengakses rincian reservasi ini.');
        }

        $latestCancel = $booking->cancelRequests->sortByDesc('created_at')->first();
        $cancelState = $this->cancelState($booking);

        // Estimasi refund memakai aturan 3 hari di CancelService (sumber kebenaran yang sama dengan staff)
        $refundEstimate = $booking->status === 'CONFIRMED'
            ? $this->cancelService->estimateRefund($booking)
            : null;

        return view('user.bookings.show', compact('booking', 'refundEstimate', 'latestCancel', 'cancelState'));
    }

    public function submitCancel(CancelBookingRequest $request, string $code)
    {
        $booking = Booking::with('cancelRequests')->where('code', $code)->firstOrFail();

        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki hak untuk membatalkan reservasi ini.');
        }

        $state = $this->cancelState($booking);
        if (!$state['allowed']) {
            return back()->with('error', $state['reason']);
        }

        try {
            $this->cancelService->requestCancel($booking->code, Auth::id(), $request->input('reason'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pengajuan pembatalan berhasil dikirim dan sedang menunggu persetujuan staff.');
    }

    /**
     * Apakah booking boleh diajukan pembatalan, beserta alasannya jika tidak boleh.
     *
     * @return array{allowed: bool, reason: ?string, days_before_start: int}
     */
    private function cancelState(Booking $booking): array
    {
        $today = Carbon::today('Asia/Jakarta');
        $start = Carbon::createFromFormat('Y-m-d', $booking->start_date->format('Y-m-d'), 'Asia/Jakarta')->startOfDay();
        $daysBeforeStart = (int) round($today->diffInDays($start, false));

        $reason = null;
        if ($booking->status !== 'CONFIRMED') {
            $reason = 'Pembatalan hanya bisa diajukan untuk booking yang sudah dibayar dan belum diambil (status Dikonfirmasi).';
        } elseif ($booking->cancelRequests->contains('status', 'PENDING')) {
            $reason = 'Pengajuan pembatalan sebelumnya masih ditinjau staff.';
        } elseif ($daysBeforeStart < 0) {
            $reason = 'Tanggal mulai sewa sudah lewat, pembatalan tidak bisa diajukan lagi.';
        }

        return [
            'allowed' => $reason === null,
            'reason' => $reason,
            'days_before_start' => $daysBeforeStart,
        ];
    }
}
