<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingAccessService;
use Illuminate\Http\Request;

class PaymentProofController extends Controller
{
    public function store(Request $request, string $code, BookingAccessService $bookingAccess)
    {
        $booking = Booking::where('code', $code)->firstOrFail();
        if (!$bookingAccess->canView($booking)) {
            return redirect()->route('check-booking.index')->with('error', 'Buka booking dengan kode dan data pemesan terlebih dahulu.');
        }
        if ($booking->status !== 'PENDING_PAYMENT' || ($booking->expires_at && $booking->expires_at->isPast())) {
            return back()->with('error', 'Batas pembayaran booking ini sudah berakhir atau statusnya bukan menunggu pembayaran.');
        }
        $data = $request->validate([
            'payment_method' => 'required|in:TRANSFER,QRIS',
            'proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
        $path = $request->file('proof')->store('payment-proofs', 'public');
        $booking->forceFill(['payment_method' => $data['payment_method'], 'payment_proof_path' => $path])->save();
        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Status akan berubah setelah diverifikasi staff.');
    }
}