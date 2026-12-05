<?php

namespace App\Services;

use App\Models\Equipment;
use Carbon\Carbon;

/**
 * Logika halaman katalog publik (Orang 1): filter tanggal, badge ketersediaan,
 * dan kalender stok bulanan per alat.
 *
 * Semua angka stok diambil dari StockService::getAvailableStock() supaya katalog,
 * kalender, dan proses booking selalu memakai rumus overlap yang sama persis.
 */
class CatalogService
{
    public const MAX_RENTAL_DAYS = 14;
    public const CALENDAR_MONTHS_AHEAD = 5;

    private const MONTH_NAMES = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function __construct(protected StockService $stockService)
    {
    }

    /**
     * Validasi rentang tanggal opsional dari query string (?tanggal_mulai=&tanggal_selesai=).
     *
     * @return array{active: bool, start: ?Carbon, end: ?Carbon, days: int, error: ?string}
     */
    public function parseDateRange(mixed $startInput, mixed $endInput): array
    {
        $result = ['active' => false, 'start' => null, 'end' => null, 'days' => 0, 'error' => null];

        // Query string bisa berupa array kalau diutak-atik; anggap kosong saja.
        $startInput = is_string($startInput) ? trim($startInput) : null;
        $endInput = is_string($endInput) ? trim($endInput) : null;

        if (blank($startInput) && blank($endInput)) {
            return $result;
        }

        if (blank($startInput) || blank($endInput)) {
            $result['error'] = 'Lengkapi tanggal mulai dan tanggal selesai untuk mengecek ketersediaan.';
            return $result;
        }

        $start = $this->toDate($startInput);
        $end = $this->toDate($endInput);

        if (!$start || !$end) {
            $result['error'] = 'Format tanggal tidak valid.';
            return $result;
        }

        if ($start->lt(Carbon::today('Asia/Jakarta'))) {
            $result['error'] = 'Tanggal mulai tidak boleh di masa lalu.';
            return $result;
        }

        if ($end->lt($start)) {
            $result['error'] = 'Tanggal selesai harus sama atau setelah tanggal mulai.';
            return $result;
        }

        $days = $this->countDays($start, $end);
        if ($days > self::MAX_RENTAL_DAYS) {
            $result['error'] = 'Maksimal durasi sewa adalah ' . self::MAX_RENTAL_DAYS . ' hari.';
            return $result;
        }

        return ['active' => true, 'start' => $start, 'end' => $end, 'days' => $days, 'error' => null];
    }

    /**
     * Ketersediaan beberapa alat sekaligus untuk rentang tanggal yang sama.
     *
     * @param  iterable<Equipment>  $equipments
     * @return array<string, array{available: int, total: int, used: int, level: string}>
     */
    public function availabilityMap(iterable $equipments, Carbon $start, Carbon $end): array
    {
        $map = [];
        foreach ($equipments as $equipment) {
            $map[$equipment->id] = $this->rangeAvailability($equipment, $start, $end);
        }

        return $map;
    }

    /**
     * @return array{available: int, total: int, used: int, level: string}
     */
    public function rangeAvailability(Equipment $equipment, Carbon $start, Carbon $end): array
    {
        $stock = $this->stockService->getAvailableStock($equipment->id, $start->toDateString(), $end->toDateString());

        return [
            'available' => $stock['available'],
            'total' => $stock['total_stock'],
            'used' => $stock['used_stock'],
            'level' => $this->level($stock['available'], $stock['total_stock']),
        ];
    }

    /**
     * Kategori warna badge: full (habis), limited (tinggal sedikit), available (aman).
     */
    public function level(int $available, int $total): string
    {
        if ($available <= 0) {
            return 'full';
        }

        if ($available <= max(1, intdiv($total, 4))) {
            return 'limited';
        }

        return 'available';
    }

    /**
     * Ambil bulan dari ?bulan=YYYY-MM, dibatasi dari bulan ini s/d 5 bulan ke depan.
     */
    public function parseMonth(mixed $value): Carbon
    {
        $current = Carbon::today('Asia/Jakarta')->startOfMonth();

        if (!is_string($value) || !preg_match('/^(\d{4})-(\d{2})$/', $value, $match)) {
            return $current;
        }

        $month = (int) $match[2];
        if ($month < 1 || $month > 12) {
            return $current;
        }

        $requested = Carbon::create((int) $match[1], $month, 1, 0, 0, 0, 'Asia/Jakarta');
        $last = $current->copy()->addMonthsNoOverflow(self::CALENDAR_MONTHS_AHEAD);

        if ($requested->lt($current) || $requested->gt($last)) {
            return $current;
        }

        return $requested;
    }

    /**
     * Kalender satu bulan (Senin s/d Minggu) berisi sisa unit per hari untuk satu alat.
     *
     * @return array{month: string, label: string, prev: ?string, next: ?string, total_stock: int, weeks: array<int, array<int, array<string, mixed>>>}
     */
    public function monthlyCalendar(Equipment $equipment, Carbon $month): array
    {
        $today = Carbon::today('Asia/Jakarta');
        $firstDay = $month->copy()->startOfMonth()->startOfDay();
        $lastDay = $month->copy()->endOfMonth()->startOfDay();

        // Grid dimulai hari Senin dan diakhiri hari Minggu
        $gridStart = $firstDay->copy()->subDays($firstDay->dayOfWeekIso - 1);
        $gridEnd = $lastDay->copy()->addDays(7 - $lastDay->dayOfWeekIso);

        $weeks = [];
        $week = [];
        for ($day = $gridStart->copy(); $day->lte($gridEnd); $day->addDay()) {
            $inMonth = $day->month === $firstDay->month;
            $isPast = $day->lt($today);

            $cell = [
                'date' => $day->toDateString(),
                'day' => $day->day,
                'in_month' => $inMonth,
                'is_past' => $isPast,
                'is_today' => $day->isSameDay($today),
                'available' => null,
                'level' => $isPast ? 'past' : 'outside',
            ];

            if ($inMonth && !$isPast) {
                $stock = $this->stockService->getAvailableStock($equipment->id, $cell['date'], $cell['date']);
                $cell['available'] = $stock['available'];
                $cell['level'] = $this->level($stock['available'], $stock['total_stock']);
            }

            $week[] = $cell;
            if (count($week) === 7) {
                $weeks[] = $week;
                $week = [];
            }
        }

        $currentMonth = $today->copy()->startOfMonth();
        $lastMonth = $currentMonth->copy()->addMonthsNoOverflow(self::CALENDAR_MONTHS_AHEAD);

        return [
            'month' => $firstDay->format('Y-m'),
            'label' => self::MONTH_NAMES[$firstDay->month] . ' ' . $firstDay->year,
            'prev' => $firstDay->gt($currentMonth) ? $firstDay->copy()->subMonthNoOverflow()->format('Y-m') : null,
            'next' => $firstDay->lt($lastMonth) ? $firstDay->copy()->addMonthNoOverflow()->format('Y-m') : null,
            'total_stock' => (int) $equipment->total_stock,
            'weeks' => $weeks,
        ];
    }

    /** Jumlah hari sewa inklusif: 5 s/d 7 Des = 3 hari. */
    public function countDays(Carbon $start, Carbon $end): int
    {
        return (int) round($start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay(), false)) + 1;
    }

    private function toDate(?string $value): ?Carbon
    {
        if (!is_string($value) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $match)) {
            return null;
        }

        if (!checkdate((int) $match[2], (int) $match[3], (int) $match[1])) {
            return null;
        }

        return Carbon::create((int) $match[1], (int) $match[2], (int) $match[3], 0, 0, 0, 'Asia/Jakarta');
    }
}
