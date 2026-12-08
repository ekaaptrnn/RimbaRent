<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\Package;
use App\Models\BookingItem;
use App\Models\EquipmentMaintenance;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Checks available stock for an equipment in range [$startDate, $endDate]
     * Overlap formula: booking.start_date <= req.end_date AND booking.end_date >= req.start_date
     * Holding statuses: CONFIRMED, PICKED_UP, or (PENDING_PAYMENT where expires_at > now)
     */
    public function getAvailableStock(string $equipmentId, string $startDate, string $endDate): array
    {
        $equipment = Equipment::find($equipmentId);
        if (!$equipment || !$equipment->is_active) {
            return [
                'available' => 0,
                'total_stock' => 0,
                'used_stock' => 0,
                'equipment_name' => $equipment ? $equipment->name : 'Alat tidak ditemukan',
            ];
        }

        $now = Carbon::now('Asia/Jakarta');

        $usedStock = BookingItem::where('equipment_id', $equipmentId)
            ->whereHas('booking', function ($query) use ($startDate, $endDate, $now) {
                // whereDate: bandingkan TANGGAL saja. Di SQLite kolom date tersimpan "2027-01-10 00:00:00",
                // sehingga where('start_date', '<=', '2027-01-10') biasa salah di hari batas.
                $query->whereDate('start_date', '<=', $endDate)
                    ->whereDate('end_date', '>=', $startDate)
                    ->where(function ($q) use ($now) {
                        $q->whereIn('status', ['CONFIRMED', 'PICKED_UP'])
                            ->orWhere(function ($sub) use ($now) {
                                $sub->where('status', 'PENDING_PAYMENT')
                                    ->where('expires_at', '>', $now);
                            });
                    });
            })
            ->sum('qty');

        $maintenanceStock = (int) EquipmentMaintenance::where('equipment_id', $equipmentId)
            ->whereIn('status', ['PENDING', 'IN_PROGRESS'])
            ->sum('quantity');
        $available = max(0, $equipment->total_stock - $usedStock - $maintenanceStock);

        return [
            'available' => (int) $available,
            'total_stock' => (int) $equipment->total_stock,
            'used_stock' => (int) $usedStock,
            'maintenance_stock' => (int) ($maintenanceStock ?? 0),
            'equipment_name' => $equipment->name,
        ];
    }

    /**
     * Expands a package into its component equipment items
     */
    public function expandPackageToItems(string $packageId, int $packageQty = 1): array
    {
        $package = Package::with('items.equipment')->find($packageId);
        if (!$package) {
            throw new \Exception('Paket tidak ditemukan');
        }

        $items = [];
        foreach ($package->items as $item) {
            $items[] = [
                'equipment_id' => $item->equipment_id,
                'qty' => $item->qty * $packageQty,
                'equipment_name' => $item->equipment ? $item->equipment->name : 'Alat',
            ];
        }

        return $items;
    }

    /**
     * Checks stock in batch for multiple equipment items
     */
    public function checkBatchStock(array $items, string $startDate, string $endDate): array
    {
        $errors = [];

        foreach ($items as $item) {
            $stock = $this->getAvailableStock($item['equipment_id'], $startDate, $endDate);
            if ($stock['available'] < $item['qty']) {
                $errors[] = "Stok untuk \"{$stock['equipment_name']}\" tidak mencukupi untuk rentang tanggal tersebut. Dibutuhkan: {$item['qty']}, Tersedia: {$stock['available']}.";
            }
        }

        return [
            'is_valid' => count($errors) === 0,
            'errors' => $errors,
        ];
    }

    /**
     * Returns availability calendar for next N days
     */
    public function getAvailabilityCalendar(string $equipmentId, int $daysCount = 30): array
    {
        $result = [];
        $today = Carbon::today('Asia/Jakarta');

        for ($i = 0; $i < $daysCount; $i++) {
            $day = $today->copy()->addDays($i)->toDateString();
            $stock = $this->getAvailableStock($equipmentId, $day, $day);

            $result[] = [
                'date' => $day,
                'available' => $stock['available'],
                'is_full' => $stock['available'] <= 0,
            ];
        }

        return $result;
    }
}
