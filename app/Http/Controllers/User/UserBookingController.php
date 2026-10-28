<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\CancelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBookingController extends Controller
{
    protected CancelService $cancelService;

    public function __construct(CancelService $cancelService)
    {
        $this->cancelService = $cancelService;
    }

    public function history()
    {
        $user = Auth::user();
        $bookings = $user->bookings()
            ->with(['items.equipment', 'package', 'cancelRequests'])
            ->latest()
            ->paginate(10);

        return view('user.bookings.history', compact('bookings'));
    }

    public function show(string $code)
    {
        $user = Auth::user();
        $booking = Booking::with(['items.equipment', 'package', 'cancelRequests.decidedBy'])
            ->where('code', $code)
            ->firstOrFail();

        if ($booking->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak untuk mengakses rincian reservasi ini.');
        }

        $refundEstimate = null;
        if ($booking->status === 'CONFIRMED') {
            $refundEstimate = $this->cancelService->estimateRefund($booking);
        }

        return view('user.bookings.show', compact('booking', 'refundEstimate'));
    }

    public function submitCancel(Request $request, string $code)
    {
        $request->validate([
            'reason' => 'required|string|min:10',
        ], [
            'reason.min' => 'Alasan pembatalan wajib diisi minimal 10 karakter.',
        ]);

        try {
            $this->cancelService->requestCancel($code, Auth::id(), $request->input('reason'));
            return back()->with('success', 'Pengajuan pembatalan berhasil dikirim dan sedang menunggu persetujuan staff.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
