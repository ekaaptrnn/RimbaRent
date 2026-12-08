<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Equipment;
use App\Models\Category;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Package;
use App\Models\PackageItem;
use App\Services\StockService;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

/**
 * Uji rumus overlap stok & engine reservasi (Orang 1).
 *
 * Rumus: booking dianggap bentrok jika booking.start_date <= req.end AND booking.end_date >= req.start.
 * Status yang menahan stok: CONFIRMED, PICKED_UP, dan PENDING_PAYMENT yang belum kedaluwarsa.
 */
class StockBookingTest extends TestCase
{
    use RefreshDatabase;

    protected StockService $stockService;
    protected BookingService $bookingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stockService = app(StockService::class);
        $this->bookingService = app(BookingService::class);

        // Waktu dibekukan supaya test tidak bergantung pada tanggal hari ini
        $this->travelTo(Carbon::parse('2027-01-05 10:00:00', 'Asia/Jakarta'));
    }

    /**
     * Test stock availability under overlap and non-overlap conditions
     */
    public function test_stock_overlap_formula()
    {
        // 1. Create dummy category and equipment with stock = 2
        $category = Category::firstOrCreate(['id' => 'cat-test'], ['name' => 'Kategori Uji']);
        $equipment = Equipment::create([
            'id' => 'eq-tenda-uji',
            'category_id' => $category->id,
            'name' => 'Tenda Uji Stok',
            'description' => 'Tenda untuk pengujian stok overlap',
            'total_stock' => 2,
            'daily_rate' => 50000,
            'deposit' => 100000,
            'replacement_price' => 500000,
            'is_active' => true,
        ]);

        $user = User::firstOrCreate(['email' => 'tester@test.com'], [
            'name' => 'Tester',
            'password' => bcrypt('password'),
            'role' => 'USER',
        ]);

        // Booking 1: 10 Nov - 13 Nov, 1 unit (CONFIRMED)
        $b1 = Booking::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'code' => 'RR-TEST-001',
            'user_id' => $user->id,
            'contact_name' => 'Tester 1',
            'contact_phone' => '08123456789',
            'contact_email' => 'tester1@test.com',
            'start_date' => '2026-11-10',
            'end_date' => '2026-11-13',
            'days' => 4,
            'status' => 'CONFIRMED',
            'payment_status' => 'PAID',
            'subtotal' => 200000,
            'deposit' => 100000,
            'total_price' => 300000,
        ]);

        BookingItem::create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'booking_id' => $b1->id,
            'equipment_id' => $equipment->id,
            'qty' => 1,
            'unit_price' => 50000,
        ]);

        // Scenario A: Overlapping dates (11 Nov - 12 Nov) -> available should be 2 - 1 = 1
        $availOverlap = $this->stockService->getAvailableStock($equipment->id, '2026-11-11', '2026-11-12');
        $this->assertEquals(1, $availOverlap['available']);

        // Scenario B: Non-overlapping dates before (05 Nov - 08 Nov) -> available should be 2
        $availBefore = $this->stockService->getAvailableStock($equipment->id, '2026-11-05', '2026-11-08');
        $this->assertEquals(2, $availBefore['available']);

        // Scenario C: Non-overlapping dates after (15 Nov - 18 Nov) -> available should be 2
        $availAfter = $this->stockService->getAvailableStock($equipment->id, '2026-11-15', '2026-11-18');
        $this->assertEquals(2, $availAfter['available']);

        // Scenario D: CANCELLED booking must release stock
        $b1->update(['status' => 'CANCELLED']);
        $availCancelled = $this->stockService->getAvailableStock($equipment->id, '2026-11-11', '2026-11-12');
        $this->assertEquals(2, $availCancelled['available'], 'Cancelled booking must immediately release stock');

        // Clean up
        $b1->items()->delete();
        $b1->delete();
        $equipment->delete();
        $category->delete();
    }

    public function test_boundary_dates_are_inclusive()
    {
        $tent = $this->makeEquipment('eq-boundary', 3);
        $this->makeBooking($tent, '2027-01-10', '2027-01-13', 1, 'CONFIRMED');

        // Hari terakhir booking (13) dan hari pertama booking (10) tetap dihitung bentrok
        $this->assertSame(2, $this->available($tent, '2027-01-13', '2027-01-15'));
        $this->assertSame(2, $this->available($tent, '2027-01-08', '2027-01-10'));

        // Sehari setelah / sebelum rentang booking: tidak bentrok
        $this->assertSame(3, $this->available($tent, '2027-01-14', '2027-01-16'));
        $this->assertSame(3, $this->available($tent, '2027-01-05', '2027-01-09'));
    }

    public function test_pending_payment_holds_stock_only_until_it_expires()
    {
        $tent = $this->makeEquipment('eq-pending', 2);
        $booking = $this->makeBooking($tent, '2027-01-10', '2027-01-12', 2, 'PENDING_PAYMENT', [
            'payment_status' => 'UNPAID',
            'expires_at' => Carbon::now('Asia/Jakarta')->addMinutes(30),
        ]);

        $this->assertSame(0, $this->available($tent, '2027-01-11', '2027-01-11'), 'Booking belum bayar (belum kedaluwarsa) menahan stok');

        $booking->update(['expires_at' => Carbon::now('Asia/Jakarta')->subMinute()]);

        $this->assertSame(2, $this->available($tent, '2027-01-11', '2027-01-11'), 'Booking belum bayar yang kedaluwarsa melepas stok');
    }

    public function test_finished_cancelled_and_expired_bookings_release_stock()
    {
        $tent = $this->makeEquipment('eq-release', 1);

        foreach (['RETURNED', 'COMPLETED', 'CANCELLED', 'EXPIRED'] as $status) {
            $this->makeBooking($tent, '2027-01-10', '2027-01-12', 1, $status);
        }

        $this->assertSame(1, $this->available($tent, '2027-01-10', '2027-01-12'));

        // Satu booking PICKED_UP (alat sedang dibawa) langsung menahan stok
        $this->makeBooking($tent, '2027-01-11', '2027-01-11', 1, 'PICKED_UP');
        $this->assertSame(0, $this->available($tent, '2027-01-10', '2027-01-12'));
    }

    public function test_create_booking_calculates_days_price_deposit_and_protection_fee()
    {
        $tent = $this->makeEquipment('eq-price', 5, 50000, 100000);

        $booking = $this->bookingService->createBooking($this->bookingData([
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-12',
            'protection' => true,
            'items' => [['equipment_id' => $tent->id, 'qty' => 2]],
        ]));

        // 3 hari inklusif x 2 unit x Rp50.000 = Rp300.000; deposit 2 x Rp100.000; proteksi 10% subtotal
        $this->assertSame(3, $booking->days);
        $this->assertSame(300000, $booking->subtotal);
        $this->assertSame(200000, $booking->deposit);
        $this->assertSame(30000, $booking->protection_fee);
        $this->assertSame(530000, $booking->total_price);
        $this->assertSame('PENDING_PAYMENT', $booking->status);
        $this->assertMatchesRegularExpression('/^RR-270110-[A-Z0-9]{4}$/', $booking->code);
        $this->assertSame(3, $this->available($tent, '2027-01-10', '2027-01-12'));
    }

    public function test_create_booking_rejects_overlapping_booking_when_stock_is_insufficient()
    {
        $tent = $this->makeEquipment('eq-last-unit', 1);

        $this->bookingService->createBooking($this->bookingData([
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-12',
            'items' => [['equipment_id' => $tent->id, 'qty' => 1]],
        ]));

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('tidak mencukupi');

        // Tanggal 12 beririsan dengan booking pertama -> harus ditolak
        $this->bookingService->createBooking($this->bookingData([
            'start_date' => '2027-01-12',
            'end_date' => '2027-01-14',
            'items' => [['equipment_id' => $tent->id, 'qty' => 1]],
        ]));
    }

    public function test_same_equipment_listed_twice_is_merged_before_the_stock_check()
    {
        $tent = $this->makeEquipment('eq-merge', 3);

        $booking = $this->bookingService->createBooking($this->bookingData([
            'items' => [
                ['equipment_id' => $tent->id, 'qty' => 1],
                ['equipment_id' => $tent->id, 'qty' => 1],
                ['equipment_id' => $tent->id, 'qty' => 0],
            ],
        ]));

        $this->assertCount(1, $booking->items);
        $this->assertSame(2, $booking->items->first()->qty);

        // 2 + 2 = 4 unit > sisa 1 unit -> harus ditolak walaupun tiap baris hanya 2
        $this->expectException(\Exception::class);
        $this->bookingService->createBooking($this->bookingData([
            'items' => [
                ['equipment_id' => $tent->id, 'qty' => 2],
                ['equipment_id' => $tent->id, 'qty' => 2],
            ],
        ]));
    }

    public function test_package_is_expanded_into_component_stock()
    {
        $tent = $this->makeEquipment('eq-pkg-tent', 2);
        $mat = $this->makeEquipment('eq-pkg-mat', 5);
        $package = $this->makePackage('pkg-uji', [$tent->id => 1, $mat->id => 2]);

        // 2 paket = 2 tenda + 4 matras
        $booking = $this->bookingService->createBooking($this->bookingData([
            'package_id' => $package->id,
            'package_qty' => 2,
        ]));

        $this->assertSame($package->id, $booking->package_id);
        $this->assertSame(0, $this->available($tent, '2027-01-10', '2027-01-12'));
        $this->assertSame(1, $this->available($mat, '2027-01-10', '2027-01-12'));

        // Paket ketiga butuh 1 tenda lagi padahal sudah habis -> ditolak
        $this->expectException(\Exception::class);
        $this->bookingService->createBooking($this->bookingData([
            'package_id' => $package->id,
            'package_qty' => 1,
        ]));
    }

    public function test_rental_longer_than_14_days_is_rejected()
    {
        $tent = $this->makeEquipment('eq-long', 2);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('14 hari');

        $this->bookingService->createBooking($this->bookingData([
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-24', // 15 hari inklusif
            'items' => [['equipment_id' => $tent->id, 'qty' => 1]],
        ]));
    }

    // ------------------------------------------------------------------
    // Helper
    // ------------------------------------------------------------------

    private function makeEquipment(string $id, int $stock, int $dailyRate = 50000, int $deposit = 100000): Equipment
    {
        Category::firstOrCreate(['id' => 'cat-test'], ['name' => 'Kategori Uji']);

        return Equipment::create([
            'id' => $id,
            'category_id' => 'cat-test',
            'name' => 'Alat Uji ' . $id,
            'description' => 'Alat untuk pengujian stok',
            'total_stock' => $stock,
            'daily_rate' => $dailyRate,
            'deposit' => $deposit,
            'replacement_price' => 500000,
            'is_active' => true,
        ]);
    }

    /**
     * @param  array<string, int>  $components  equipment_id => qty per paket
     */
    private function makePackage(string $id, array $components): Package
    {
        $package = Package::create([
            'id' => $id,
            'name' => 'Paket Uji ' . $id,
            'description' => 'Paket untuk pengujian stok',
            'daily_rate' => 100000,
            'deposit' => 50000,
            'is_active' => true,
        ]);

        foreach ($components as $equipmentId => $qty) {
            PackageItem::create(['package_id' => $id, 'equipment_id' => $equipmentId, 'qty' => $qty]);
        }

        return $package;
    }

    private function makeBooking(Equipment $equipment, string $start, string $end, int $qty, string $status, array $extra = []): Booking
    {
        $booking = Booking::create(array_merge([
            'id' => (string) Str::uuid(),
            'code' => 'RR-T' . Str::upper(Str::random(8)),
            'contact_name' => 'Penguji',
            'contact_email' => 'penguji@test.com',
            'contact_phone' => '081200000000',
            'start_date' => $start,
            'end_date' => $end,
            'days' => (int) Carbon::parse($start)->diffInDays(Carbon::parse($end)) + 1,
            'subtotal' => 0,
            'deposit' => 0,
            'total_price' => 0,
            'status' => $status,
            'payment_status' => $status === 'PENDING_PAYMENT' ? 'UNPAID' : 'PAID',
        ], $extra));

        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $booking->id,
            'equipment_id' => $equipment->id,
            'qty' => $qty,
            'unit_price' => $equipment->daily_rate,
        ]);

        return $booking;
    }

    private function bookingData(array $overrides = []): array
    {
        return array_merge([
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-12',
            'contact_name' => 'Pendaki Uji',
            'contact_email' => 'pendaki@test.com',
            'contact_phone' => '081234567890',
            'protection' => false,
        ], $overrides);
    }

    private function available(Equipment $equipment, string $start, string $end): int
    {
        return $this->stockService->getAvailableStock($equipment->id, $start, $end)['available'];
    }
}
