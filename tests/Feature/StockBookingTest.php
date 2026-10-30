<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Equipment;
use App\Models\Category;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Services\StockService;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
}
