<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\CancelRequest;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CancelService
{
    /**
     * Estimates refund according to rules in AGENTS.md:
     * - With protection:
     *   - Cancelled > 3 days before start_date: 100% total_price
     *   - Cancelled <= 3 days: 50% total_price
     * - Without protection:
     *   - Only deposit refunded (refund = deposit)
     */
    public function estimateRefund(Booking $booking, ?Carbon $now = null): array
    {
        $now = $now ?: Carbon::now('Asia/Jakarta')->startOfDay();
        $start = Carbon::parse($booking->start_date, 'Asia/Jakarta')->startOfDay();
        $diffDays = $now->diffInDays($start, false);

        if ($booking->protection) {
            if ($diffDays > 3) {
                return [
                    'refund_amount' => (int) $booking->total_price,
                    'explanation' => 'Proteksi Sewa Aktif (> 3 hari sebelum mulai): Pengembalian dana 100% dari total biaya.',
                    'is_full' => true,
                    'days_remaining' => (int) $diffDays,
                ];
            } else {
                $half = (int) round($booking->total_price * 0.5);
                return [
                    'refund_amount' => $half,
                    'explanation' => 'Proteksi Sewa Aktif (<= 3 hari sebelum mulai): Pengembalian dana 50% dari total biaya.',
                    'is_full' => false,
                    'days_remaining' => (int) $diffDays,
                ];
            }
        } else {
            return [
                'refund_amount' => (int) $booking->deposit,
                'explanation' => 'Tanpa Proteksi Sewa: Hanya uang deposit (jaminan) yang dikembalikan.',
                'is_full' => false,
                'days_remaining' => (int) $diffDays,
            ];
        }
    }

    /**
     * User requests cancellation for a CONFIRMED booking
     */
    public function requestCancel(string $bookingCode, int $userId, string $reason): CancelRequest
    {
        $booking = Booking::with('cancelRequests')->where('code', $bookingCode)->first();
        if (!$booking) {
            throw new \Exception('Booking tidak ditemukan');
        }

        if ($booking->user_id !== $userId) {
            throw new \Exception('Anda tidak memiliki izin membatalkan booking ini');
        }

        if ($booking->status !== 'CONFIRMED') {
            throw new \Exception('Hanya booking berstatus CONFIRMED yang dapat dibatalkan');
        }

        $pending = $booking->cancelRequests->where('status', 'PENDING')->first();
        if ($pending) {
            throw new \Exception('Pengajuan pembatalan untuk booking ini sudah ada dan sedang ditinjau');
        }

        return CancelRequest::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $booking->id,
            'reason' => $reason,
            'status' => 'PENDING',
        ]);
    }

    /**
     * Staff/Admin decides on cancellation request
     */
    public function decideCancelRequest(string $requestId, int $staffUserId, string $action, ?string $adminNote = null): CancelRequest
    {
        $request = CancelRequest::with('booking')->find($requestId);
        if (!$request) {
            throw new \Exception('Pengajuan pembatalan tidak ditemukan');
        }

        if ($request->status !== 'PENDING') {
            throw new \Exception('Pengajuan ini sudah pernah diputuskan sebelumnya');
        }

        $booking = $request->booking;

        if ($action === 'APPROVE') {
            $estimate = $this->estimateRefund($booking);
            $refundAmount = $estimate['refund_amount'];
            $paymentStatus = $refundAmount >= $booking->total_price ? 'REFUNDED' : 'PARTIAL_REFUND';

            return DB::transaction(function () use ($request, $booking, $refundAmount, $paymentStatus, $staffUserId, $adminNote) {
                $request->update([
                    'status' => 'APPROVED',
                    'refund_amount' => $refundAmount,
                    'admin_note' => $adminNote ?: 'Pembatalan disetujui sesuai ketentuan proteksi dan kebijakan sewa.',
                    'decided_by_id' => $staffUserId,
                    'decided_at' => Carbon::now('Asia/Jakarta'),
                ]);

                // Released holding stock!
                $booking->update([
                    'status' => 'CANCELLED',
                    'payment_status' => $paymentStatus,
                ]);

                ActivityLog::create([
                    'id' => (string) Str::uuid(),
                    'actor_id' => $staffUserId,
                    'action' => 'CANCEL_APPROVED',
                    'entity' => 'Booking',
                    'entity_id' => $booking->id,
                    'detail' => "Menyetujui pembatalan booking {$booking->code}. Estimasi refund dicatat: Rp" . number_format($refundAmount, 0, ',', '.') . '.',
                ]);

                return $request;
            });
        } else {
            if (empty($adminNote) || strlen(trim($adminNote)) < 5) {
                throw new \Exception('Catatan penolakan wajib diisi minimal 5 karakter');
            }

            return DB::transaction(function () use ($request, $booking, $staffUserId, $adminNote) {
                $request->update([
                    'status' => 'REJECTED',
                    'admin_note' => $adminNote,
                    'decided_by_id' => $staffUserId,
                    'decided_at' => Carbon::now('Asia/Jakarta'),
                ]);

                ActivityLog::create([
                    'id' => (string) Str::uuid(),
                    'actor_id' => $staffUserId,
                    'action' => 'CANCEL_REJECTED',
                    'entity' => 'Booking',
                    'entity_id' => $booking->id,
                    'detail' => "Menolak pembatalan booking {$booking->code}. Alasan: {$adminNote}",
                ]);

                return $request;
            });
        }
    }
}
