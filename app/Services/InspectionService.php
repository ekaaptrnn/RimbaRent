<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InspectionService
{
    /**
     * Inspects a RETURNED booking:
     * - Records condition & fines per item
     * - Marks booking COMPLETED
     * - Calculates returned deposit or shortage
     */
    public function inspectReturnedBooking(string $bookingId, int $staffUserId, array $itemsData, ?string $handoverNote = null): array
    {
        $booking = Booking::with('items.equipment')->find($bookingId);
        if (!$booking) {
            throw new \Exception('Booking tidak ditemukan');
        }

        if ($booking->status !== 'RETURNED') {
            throw new \Exception("Inspeksi hanya dapat dilakukan pada status RETURNED. Status saat ini: {$booking->status}");
        }

        $itemMap = collect($itemsData)->keyBy('item_id');
        $fineTotal = 0;

        return DB::transaction(function () use ($booking, $staffUserId, $itemMap, &$fineTotal, $handoverNote) {
            foreach ($booking->items as $bItem) {
                $inspect = $itemMap->get($bItem->id);
                if ($inspect) {
                    $condition = $inspect['condition'] ?? 'OK';
                    $fine = (int) ($inspect['fine_amount'] ?? 0);

                    if ($condition === 'LOST') {
                        $fine = $bItem->equipment->replacement_price * $bItem->qty;
                    } elseif ($condition === 'OK') {
                        $fine = 0;
                    }

                    $fineTotal += $fine;

                    $bItem->update([
                        'condition' => $condition,
                        'fine_amount' => $fine,
                        'note' => $inspect['note'] ?? null,
                    ]);
                }
            }

            $depositRefunded = max(0, $booking->deposit - $fineTotal);
            $userShortage = $fineTotal > $booking->deposit ? $fineTotal - $booking->deposit : 0;

            $defaultNote = "Inspeksi selesai. Total denda: Rp" . number_format($fineTotal, 0, ',', '.') .
                ". Deposit dikembalikan: Rp" . number_format($depositRefunded, 0, ',', '.') . ".";

            $booking->update([
                'status' => 'COMPLETED',
                'fine_total' => $fineTotal,
                'handover_note' => $handoverNote ?: $defaultNote,
            ]);

            ActivityLog::create([
                'id' => (string) Str::uuid(),
                'actor_id' => $staffUserId,
                'action' => 'INSPECTION_COMPLETED',
                'entity' => 'Booking',
                'entity_id' => $booking->id,
                'detail' => "Menyelesaikan inspeksi booking {$booking->code}. Total denda: Rp" . number_format($fineTotal, 0, ',', '.') .
                    ", Sisa deposit kembali: Rp" . number_format($depositRefunded, 0, ',', '.') . ".",
            ]);

            return [
                'booking' => $booking->fresh(['items.equipment']),
                'fine_total' => $fineTotal,
                'deposit' => $booking->deposit,
                'deposit_refunded' => $depositRefunded,
                'user_shortage' => $userShortage,
            ];
        });
    }
}
