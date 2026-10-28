<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\CancelRequest;
use App\Models\Equipment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Operational metrics for Staff & Admin dashboard
     */
    public function getDashboardMetrics(): array
    {
        $today = Carbon::today('Asia/Jakarta');

        // 1. Sewa hari ini (aktif overlap hari ini dengan status CONFIRMED atau PICKED_UP)
        $activeRentalsToday = Booking::where('start_date', '<=', $today->toDateString())
            ->where('end_date', '>=', $today->toDateString())
            ->whereIn('status', ['CONFIRMED', 'PICKED_UP'])
            ->count();

        // 2. Pembatalan menunggu
        $pendingCancelsCount = CancelRequest::where('status', 'PENDING')->count();

        // 3. Pendapatan dummy bulan ini (total_price dari booking PAID dikurangi refund)
        $startOfMonth = $today->copy()->startOfMonth();

        $grossRevenue = (int) Booking::where('paid_at', '>=', $startOfMonth)
            ->whereIn('payment_status', ['PAID', 'PARTIAL_REFUND'])
            ->sum('total_price');

        $totalRefunds = (int) CancelRequest::where('decided_at', '>=', $startOfMonth)
            ->where('status', 'APPROVED')
            ->sum('refund_amount');

        $monthlyRevenueDummy = max(0, $grossRevenue - $totalRefunds);

        // 4. Total alat sedang keluar (status PICKED_UP)
        $equipmentCheckedOutCount = (int) BookingItem::whereHas('booking', function ($q) {
            $q->where('status', 'PICKED_UP');
        })->sum('qty');

        // 5. 10 Transaksi terbaru
        $recentBookings = Booking::with(['items.equipment', 'package', 'cancelRequests'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return [
            'active_rentals_today' => $activeRentalsToday,
            'pending_cancels_count' => $pendingCancelsCount,
            'monthly_revenue_dummy' => $monthlyRevenueDummy,
            'equipment_checked_out_count' => $equipmentCheckedOutCount,
            'recent_bookings' => $recentBookings,
        ];
    }

    /**
     * Chart analytics for 7, 30, or 90 days
     */
    public function getReportChartsData(int $periodDays = 30): array
    {
        $endDate = Carbon::today('Asia/Jakarta')->endOfDay();
        $startDate = $endDate->copy()->subDays($periodDays - 1)->startOfDay();

        // 1. Rentals count per day
        $bookings = Booking::whereBetween('created_at', [$startDate, $endDate])
            ->select('created_at', 'status')
            ->get();

        $dailyMap = [];
        for ($i = 0; $i < $periodDays; $i++) {
            $d = $startDate->copy()->addDays($i)->toDateString();
            $dailyMap[$d] = 0;
        }

        foreach ($bookings as $b) {
            $key = $b->created_at->toDateString();
            if (isset($dailyMap[$key])) {
                $dailyMap[$key]++;
            }
        }

        $rentalsPerDay = [];
        foreach ($dailyMap as $date => $count) {
            $c = Carbon::parse($date);
            $rentalsPerDay[] = [
                'date' => $date,
                'count' => $count,
                'label' => $c->format('d/m'),
            ];
        }

        // 2. Cancellation vs Completed
        $completedCount = Booking::where('status', 'COMPLETED')
            ->where('created_at', '>=', $startDate)
            ->count();

        $cancelledCount = Booking::where('status', 'CANCELLED')
            ->where('created_at', '>=', $startDate)
            ->count();

        $ongoingCount = Booking::whereIn('status', ['CONFIRMED', 'PICKED_UP'])
            ->where('created_at', '>=', $startDate)
            ->count();

        $statusDistribution = [
            ['name' => 'Selesai (Completed)', 'value' => $completedCount, 'color' => '#2F5D3A'],
            ['name' => 'Dibatalkan (Cancelled)', 'value' => $cancelledCount, 'color' => '#DC2626'],
            ['name' => 'Sedang Berjalan', 'value' => $ongoingCount, 'color' => '#E07A2F'],
        ];

        // 3. Equipment Utilization Rate
        // Formula: (total unit-days rented in period) / (equipment.total_stock * periodDays) * 100%
        $allEquipments = Equipment::where('is_active', true)->get();
        $periodBookings = Booking::with('items')
            ->where('start_date', '<=', $endDate->toDateString())
            ->where('end_date', '>=', $startDate->toDateString())
            ->whereIn('status', ['CONFIRMED', 'PICKED_UP', 'RETURNED', 'COMPLETED'])
            ->get();

        $equipmentUnitDays = [];
        foreach ($allEquipments as $eq) {
            $equipmentUnitDays[$eq->id] = 0;
        }

        foreach ($periodBookings as $b) {
            $bStart = Carbon::parse($b->start_date);
            $bEnd = Carbon::parse($b->end_date);

            $effStart = $bStart->gt($startDate) ? $bStart : $startDate;
            $effEnd = $bEnd->lt($endDate) ? $bEnd : $endDate;
            $overlapDays = max(1, (int) ($effStart->diffInDays($effEnd) + 1));

            foreach ($b->items as $item) {
                if (isset($equipmentUnitDays[$item->equipment_id])) {
                    $equipmentUnitDays[$item->equipment_id] += ($item->qty * $overlapDays);
                }
            }
        }

        $equipmentUtilization = [];
        foreach ($allEquipments as $eq) {
            $unitDays = $equipmentUnitDays[$eq->id] ?? 0;
            $capacity = $eq->total_stock * $periodDays;
            $rate = $capacity > 0 ? min(100, (int) round(($unitDays / $capacity) * 100)) : 0;

            $equipmentUtilization[] = [
                'equipment_id' => $eq->id,
                'equipment_name' => $eq->name,
                'utilization_rate' => $rate,
                'unit_days_rented' => $unitDays,
                'total_stock' => $eq->total_stock,
            ];
        }

        usort($equipmentUtilization, fn($a, $b) => $b['utilization_rate'] <=> $a['utilization_rate']);

        return [
            'rentals_per_day' => $rentalsPerDay,
            'status_distribution' => $statusDistribution,
            'equipment_utilization' => $equipmentUtilization,
        ];
    }
}
