<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Automatically expires unpaid bookings whose expires_at is past
     */
    public function expireStaleBookings(): int
    {
        $now = Carbon::now('Asia/Jakarta');
        return Booking::where('status', 'PENDING_PAYMENT')
            ->where('expires_at', '<', $now)
            ->update(['status' => 'EXPIRED']);
    }

    /**
     * Generates unique booking code format RR-YYMMDD-XXXX
     */
    public function generateBookingCode(Carbon $startDate): string
    {
        $prefix = 'RR-' . $startDate->format('ymd') . '-';
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        for ($i = 0; $i < 10; $i++) {
            $random = '';
            for ($c = 0; $c < 4; $c++) {
                $random .= $chars[random_int(0, strlen($chars) - 1)];
            }
            $code = $prefix . $random;
            if (!Booking::where('code', $code)->exists()) {
                return $code;
            }
        }

        return $prefix . strtoupper(Str::random(4));
    }

    /**
     * Calculates quote (price, days, deposit, protection fee) without saving
     */
    public function quoteBooking(array $data): array
    {
        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);
        $days = (int) ($start->diffInDays($end) + 1);

        if ($days <= 0) {
            throw new \Exception('Tanggal selesai harus sama atau setelah tanggal mulai');
        }

        $subtotal = 0;
        $deposit = 0;
        $itemsSummary = [];
        $packageSummary = null;

        if (!empty($data['package_id'])) {
            $package = Package::with('items.equipment')->find($data['package_id']);
            if (!$package) {
                throw new \Exception('Paket tidak ditemukan');
            }

            $pkgQty = (int) ($data['package_qty'] ?? 1);
            $subtotal = $package->daily_rate * $pkgQty * $days;
            $deposit = $package->deposit * $pkgQty;

            $packageSummary = [
                'id' => $package->id,
                'name' => $package->name,
                'daily_rate' => $package->daily_rate,
                'qty' => $pkgQty,
            ];

            foreach ($package->items as $item) {
                $itemsSummary[] = [
                    'equipment_id' => $item->equipment_id,
                    'equipment_name' => $item->equipment ? $item->equipment->name : 'Alat',
                    'qty' => $item->qty * $pkgQty,
                    'unit_price' => 0,
                    'subtotal' => 0,
                ];
            }
        } elseif (!empty($data['items']) && is_array($data['items'])) {
            $equipmentIds = array_column($data['items'], 'equipment_id');
            $equipments = Equipment::whereIn('id', $equipmentIds)->get()->keyBy('id');

            foreach ($data['items'] as $item) {
                $eq = $equipments->get($item['equipment_id']);
                if (!$eq) continue;

                $qty = (int) $item['qty'];
                $itemSubtotal = $eq->daily_rate * $qty * $days;
                $subtotal += $itemSubtotal;
                $deposit += $eq->deposit * $qty;

                $itemsSummary[] = [
                    'equipment_id' => $eq->id,
                    'equipment_name' => $eq->name,
                    'qty' => $qty,
                    'unit_price' => $eq->daily_rate,
                    'subtotal' => $itemSubtotal,
                ];
            }
        } else {
            throw new \Exception('Harap pilih minimal satu alat atau satu paket sewa');
        }

        $protectionFee = !empty($data['protection']) ? (int) round($subtotal * 0.1) : 0;
        $totalPrice = $subtotal + $deposit + $protectionFee;

        return [
            'days' => $days,
            'subtotal' => $subtotal,
            'deposit' => $deposit,
            'protection_fee' => $protectionFee,
            'total_price' => $totalPrice,
            'items_summary' => $itemsSummary,
            'package_summary' => $packageSummary,
        ];
    }

    /**
     * Creates a new booking within database transaction with stock validation
     */
    public function createBooking(array $data, ?int $userId = null): Booking
    {
        $this->expireStaleBookings();

        $today = Carbon::today('Asia/Jakarta');
        $start = Carbon::parse($data['start_date'], 'Asia/Jakarta')->startOfDay();
        $end = Carbon::parse($data['end_date'], 'Asia/Jakarta')->startOfDay();

        if ($start->lt($today)) {
            throw new \Exception('Tanggal mulai sewa tidak boleh di masa lalu');
        }

        if ($end->lt($start)) {
            throw new \Exception('Tanggal selesai tidak boleh lebih awal dari tanggal mulai');
        }

        $days = (int) ($start->diffInDays($end) + 1);
        if ($days > 14) {
            throw new \Exception('Maksimal durasi sewa adalah 14 hari');
        }

        // Prepare items list to check stock
        $itemsToBook = [];
        if (!empty($data['package_id'])) {
            $isActivePackage = Package::where('id', $data['package_id'])->where('is_active', true)->exists();
            if (!$isActivePackage) {
                throw new \Exception('Paket tidak ditemukan atau sedang tidak disewakan');
            }

            $data['package_qty'] = max(1, (int) ($data['package_qty'] ?? 1));
            $expanded = $this->stockService->expandPackageToItems($data['package_id'], $data['package_qty']);
            foreach ($expanded as $exp) {
                $itemsToBook[] = [
                    'equipment_id' => $exp['equipment_id'],
                    'qty' => $exp['qty'],
                    'unit_price' => 0,
                ];
            }
        } elseif (!empty($data['items'])) {
            // Abaikan alat ber-qty 0 dan gabungkan alat yang sama,
            // supaya stoknya tidak dicek dua kali secara terpisah (bisa lolos padahal melebihi stok).
            $requested = [];
            foreach ($data['items'] as $item) {
                $equipmentId = $item['equipment_id'] ?? null;
                $qty = (int) ($item['qty'] ?? 0);
                if (empty($equipmentId) || $qty <= 0) {
                    continue;
                }
                $requested[$equipmentId] = ($requested[$equipmentId] ?? 0) + $qty;
            }

            if (empty($requested)) {
                throw new \Exception('Pilih setidaknya satu alat atau paket');
            }

            $equipments = Equipment::whereIn('id', array_keys($requested))->where('is_active', true)->get()->keyBy('id');
            foreach ($requested as $equipmentId => $qty) {
                $eq = $equipments->get($equipmentId);
                if (!$eq) throw new \Exception("Alat tidak ditemukan atau sedang tidak disewakan");
                $itemsToBook[] = [
                    'equipment_id' => (string) $equipmentId,
                    'qty' => $qty,
                    'unit_price' => $eq->daily_rate,
                ];
            }

            // Pakai daftar yang sudah dirapikan untuk perhitungan harga
            $data['items'] = array_map(fn ($i) => ['equipment_id' => $i['equipment_id'], 'qty' => $i['qty']], $itemsToBook);
        } else {
            throw new \Exception('Pilih setidaknya satu alat atau paket');
        }

        $quote = $this->quoteBooking($data);
        $code = $this->generateBookingCode($start);

        return DB::transaction(function () use ($data, $userId, $start, $end, $days, $quote, $code, $itemsToBook) {
            // Kunci baris alat yang dipesan (SELECT ... FOR UPDATE) supaya dua pelanggan yang
            // memesan unit terakhir pada detik yang sama diproses bergantian, bukan bersamaan.
            Equipment::whereIn('id', array_unique(array_column($itemsToBook, 'equipment_id')))
                ->lockForUpdate()
                ->get();

            // Lock and verify stock inside transaction
            $stockCheck = $this->stockService->checkBatchStock(
                array_map(fn($i) => ['equipment_id' => $i['equipment_id'], 'qty' => $i['qty']], $itemsToBook),
                $start->toDateString(),
                $end->toDateString()
            );

            if (!$stockCheck['is_valid']) {
                throw new \Exception(implode(' ', $stockCheck['errors']));
            }

            $booking = Booking::create([
                'id' => (string) Str::uuid(),
                'code' => $code,
                'user_id' => $userId,
                'contact_name' => $data['contact_name'],
                'contact_email' => strtolower(trim($data['contact_email'])),
                'contact_phone' => trim($data['contact_phone']),
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'days' => $days,
                'package_id' => $data['package_id'] ?? null,
                'package_qty' => (int) ($data['package_qty'] ?? 1),
                'subtotal' => $quote['subtotal'],
                'deposit' => $quote['deposit'],
                'protection' => !empty($data['protection']),
                'protection_fee' => $quote['protection_fee'],
                'total_price' => $quote['total_price'],
                'status' => 'PENDING_PAYMENT',
                'payment_status' => 'UNPAID',
                'expires_at' => Carbon::now('Asia/Jakarta')->addHour(),
            ]);

            foreach ($itemsToBook as $item) {
                BookingItem::create([
                    'id' => (string) Str::uuid(),
                    'booking_id' => $booking->id,
                    'equipment_id' => $item['equipment_id'],
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'condition' => 'OK',
                    'fine_amount' => 0,
                ]);
            }

            return $booking;
        });
    }

    /**
     * Dummy payment simulation: marks PENDING_PAYMENT as CONFIRMED and PAID
     */
    public function payBookingDummy(string $code): Booking
    {
        $this->expireStaleBookings();

        $booking = Booking::where('code', $code)->first();
        if (!$booking) {
            throw new \Exception('Booking tidak ditemukan');
        }

        if ($booking->status !== 'PENDING_PAYMENT') {
            throw new \Exception("Booking tidak dapat dibayar karena berstatus {$booking->status}");
        }

        $now = Carbon::now('Asia/Jakarta');
        if ($booking->expires_at && Carbon::parse($booking->expires_at)->lt($now)) {
            $booking->update(['status' => 'EXPIRED']);
            throw new \Exception('Waktu pembayaran telah kedaluwarsa. Stok telah dilepas.');
        }

        $booking->update([
            'status' => 'CONFIRMED',
            'payment_status' => 'PAID',
            'paid_at' => $now,
        ]);

        return $booking;
    }
}
