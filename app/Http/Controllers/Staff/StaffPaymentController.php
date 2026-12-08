<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StaffPaymentController extends Controller
{
    public function index()
    {
        $bookings = Booking::whereNotNull('payment_proof_path')
            ->where('payment_status', 'UNPAID')->latest()->paginate(20);
        return view('staff.payments.index', compact('bookings'));
    }

    public function approve(string $code)
    {
        try {
            $booking = DB::transaction(function () use ($code) {
                $booking = Booking::where('code', $code)->lockForUpdate()->firstOrFail();
                if (!$booking->payment_proof_path || $booking->status !== 'PENDING_PAYMENT' || $booking->payment_status !== 'UNPAID') {
                    throw new \RuntimeException('Bukti pembayaran belum tersedia atau booking tidak lagi menunggu verifikasi.');
                }
                if ($booking->expires_at && $booking->expires_at->isPast()) {
                    throw new \RuntimeException('Booking sudah melewati batas pembayaran.');
                }
                $booking->forceFill([
                    'status' => 'CONFIRMED', 'payment_status' => 'PAID',
                    'paid_at' => now(), 'payment_verified_at' => now(),
                ])->save();
                ActivityLog::create([
                    'id' => (string) Str::uuid(), 'actor_id' => Auth::id(),
                    'action' => 'PAYMENT_VERIFIED', 'entity' => 'Booking', 'entity_id' => $booking->id,
                    'detail' => "Memverifikasi pembayaran booking {$booking->code} melalui {$booking->payment_method}.",
                ]);
                return $booking;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
        return back()->with('success', "Pembayaran {$booking->code} terverifikasi dan booking dikonfirmasi.");
    }
}