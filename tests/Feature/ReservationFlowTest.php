<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\PackageItem;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Uji alur reservasi dari sisi penyewa (form /reservasi, estimasi live, halaman sukses).
 */
class ReservationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2027-01-05 10:00:00', 'Asia/Jakarta'));

        Category::create(['id' => 'cat-uji', 'name' => 'Kategori Uji']);
        $this->makeEquipment('eq-tenda', 'Tenda Uji', 2, 50000, 100000);
        $this->makeEquipment('eq-kompor', 'Kompor Uji', 5, 15000, 20000);

        Package::create([
            'id' => 'pkg-uji',
            'name' => 'Paket Uji',
            'description' => 'Paket untuk pengujian',
            'daily_rate' => 60000,
            'deposit' => 80000,
            'is_active' => true,
        ]);
        PackageItem::create(['package_id' => 'pkg-uji', 'equipment_id' => 'eq-tenda', 'qty' => 1]);
        PackageItem::create(['package_id' => 'pkg-uji', 'equipment_id' => 'eq-kompor', 'qty' => 2]);
    }

    public function test_reservation_page_renders_with_prefilled_dates()
    {
        $this->get(route('reservation.index', ['equipment' => 'eq-tenda', 'mulai' => '2027-01-10', 'selesai' => '2027-01-12']))
            ->assertOk()
            ->assertSee('Formulir Reservasi Sewa')
            ->assertSee('value="2027-01-10"', false)
            ->assertSee('Tenda Uji');
    }

    public function test_individual_rental_ignores_hidden_package_and_zero_quantity_items()
    {
        $response = $this->post(route('reservation.store'), $this->formData([
            'rental_type' => 'individual',
            'package_id' => 'pkg-uji', // radio paket yang tersembunyi ikut terkirim
            'package_qty' => 1,
            'items' => [
                ['equipment_id' => 'eq-tenda', 'qty' => 0],
                ['equipment_id' => 'eq-kompor', 'qty' => 2],
            ],
        ]));

        $booking = Booking::with('items')->first();
        $this->assertNotNull($booking, 'Booking harus berhasil dibuat');
        $response->assertRedirect(route('reservation.success', $booking->code));
        $response->assertSessionHas('booking_access');

        $this->assertNull($booking->package_id);
        $this->assertCount(1, $booking->items);
        $this->assertSame('eq-kompor', $booking->items->first()->equipment_id);
        $this->assertSame(2, $booking->items->first()->qty);
        // 3 hari x 2 unit x Rp15.000 = Rp90.000, proteksi 10% = Rp9.000, deposit 2 x Rp20.000
        $this->assertSame(90000, $booking->subtotal);
        $this->assertSame(9000, $booking->protection_fee);
        $this->assertSame(139000, $booking->total_price);
    }

    public function test_package_rental_books_every_component()
    {
        $this->post(route('reservation.store'), $this->formData([
            'rental_type' => 'package',
            'package_id' => 'pkg-uji',
            'package_qty' => 1,
            'items' => [
                ['equipment_id' => 'eq-tenda', 'qty' => 1], // input alat satuan yang tersembunyi diabaikan
            ],
        ]))->assertRedirect();

        $booking = Booking::with('items')->first();
        $this->assertNotNull($booking);
        $this->assertSame('pkg-uji', $booking->package_id);

        $bookedUnits = $booking->items->pluck('qty', 'equipment_id')->all();
        ksort($bookedUnits);
        $this->assertSame(['eq-kompor' => 2, 'eq-tenda' => 1], $bookedUnits);
    }

    public function test_reservation_requires_at_least_one_item()
    {
        $this->post(route('reservation.store'), $this->formData([
            'rental_type' => 'individual',
            'items' => [
                ['equipment_id' => 'eq-tenda', 'qty' => 0],
                ['equipment_id' => 'eq-kompor', 'qty' => 0],
            ],
        ]))->assertSessionHasErrors('items');

        $this->assertSame(0, Booking::count());
    }

    public function test_rental_longer_than_14_days_fails_validation()
    {
        $this->post(route('reservation.store'), $this->formData([
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-24',
            'items' => [['equipment_id' => 'eq-kompor', 'qty' => 1]],
        ]))->assertSessionHasErrors('end_date');

        $this->assertSame(0, Booking::count());
    }

    public function test_start_date_in_the_past_fails_validation()
    {
        $this->post(route('reservation.store'), $this->formData([
            'start_date' => '2027-01-04',
            'end_date' => '2027-01-06',
            'items' => [['equipment_id' => 'eq-kompor', 'qty' => 1]],
        ]))->assertSessionHasErrors('start_date');
    }

    public function test_reservation_is_rejected_when_stock_is_already_booked()
    {
        $this->bookEquipment('eq-tenda', 2, '2027-01-11', '2027-01-11');

        $this->from(route('reservation.index'))
            ->post(route('reservation.store'), $this->formData([
                'items' => [['equipment_id' => 'eq-tenda', 'qty' => 1]],
            ]))
            ->assertRedirect(route('reservation.index'))
            ->assertSessionHas('error');

        $this->assertSame(1, Booking::count(), 'Booking baru tidak boleh tersimpan');
    }

    public function test_quote_returns_totals_and_stock_status()
    {
        $this->postJson(route('reservation.quote'), [
            'rental_type' => 'individual',
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-12',
            'protection' => true,
            'items' => [
                ['equipment_id' => 'eq-tenda', 'qty' => 1],
                ['equipment_id' => 'eq-kompor', 'qty' => 0],
            ],
        ])
            ->assertOk()
            ->assertJsonPath('days', 3)
            ->assertJsonPath('subtotal', 150000)
            ->assertJsonPath('deposit', 100000)
            ->assertJsonPath('protection_fee', 15000)
            ->assertJsonPath('total_price', 265000)
            ->assertJsonPath('is_valid', true)
            ->assertJsonPath('availability.0.available', 2);
    }

    public function test_quote_flags_stock_shortage()
    {
        $this->bookEquipment('eq-tenda', 2, '2027-01-12', '2027-01-13');

        $response = $this->postJson(route('reservation.quote'), [
            'rental_type' => 'package',
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-12',
            'package_id' => 'pkg-uji',
            'package_qty' => 1,
        ]);

        $response->assertOk()->assertJsonPath('is_valid', false);

        $rows = collect($response->json('availability'))->keyBy('equipment_id');
        $this->assertSame(0, $rows['eq-tenda']['available']);
        $this->assertFalse($rows['eq-tenda']['ok']);
        $this->assertTrue($rows['eq-kompor']['ok']);
    }

    public function test_availability_endpoint_lists_remaining_units_per_equipment()
    {
        $this->bookEquipment('eq-kompor', 3, '2027-01-10', '2027-01-10');

        $this->getJson(route('reservation.availability', ['mulai' => '2027-01-10', 'selesai' => '2027-01-11']))
            ->assertOk()
            ->assertJsonPath('days', 2)
            ->assertJsonPath('items.eq-kompor.available', 2)
            ->assertJsonPath('items.eq-tenda.available', 2);
    }

    public function test_success_page_is_only_open_for_the_browser_that_owns_the_booking()
    {
        $booking = $this->bookEquipment('eq-kompor', 1, '2027-01-10', '2027-01-11', 'PENDING_PAYMENT');

        $this->get(route('reservation.success', $booking->code))
            ->assertRedirect(route('check-booking.index', ['code' => $booking->code]));

        $this->withSession(['booking_access' => [$booking->code]])
            ->get(route('reservation.success', $booking->code))
            ->assertOk()
            ->assertSee($booking->code);
    }

    // ------------------------------------------------------------------
    // Helper
    // ------------------------------------------------------------------

    private function makeEquipment(string $id, string $name, int $stock, int $dailyRate, int $deposit): Equipment
    {
        return Equipment::create([
            'id' => $id,
            'category_id' => 'cat-uji',
            'name' => $name,
            'description' => 'Alat untuk pengujian',
            'total_stock' => $stock,
            'daily_rate' => $dailyRate,
            'deposit' => $deposit,
            'replacement_price' => 300000,
            'is_active' => true,
        ]);
    }

    private function bookEquipment(string $equipmentId, int $qty, string $start, string $end, string $status = 'CONFIRMED'): Booking
    {
        $booking = Booking::create([
            'id' => (string) Str::uuid(),
            'code' => 'RR-' . Carbon::parse($start)->format('ymd') . '-' . Str::upper(Str::random(4)),
            'contact_name' => 'Penyewa Lain',
            'contact_email' => 'lain@test.com',
            'contact_phone' => '081299999999',
            'start_date' => $start,
            'end_date' => $end,
            'days' => (int) Carbon::parse($start)->diffInDays(Carbon::parse($end)) + 1,
            'subtotal' => 0,
            'deposit' => 0,
            'total_price' => 0,
            'status' => $status,
            'payment_status' => $status === 'PENDING_PAYMENT' ? 'UNPAID' : 'PAID',
            'expires_at' => $status === 'PENDING_PAYMENT' ? Carbon::now('Asia/Jakarta')->addMinutes(30) : null,
        ]);

        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $booking->id,
            'equipment_id' => $equipmentId,
            'qty' => $qty,
            'unit_price' => 0,
        ]);

        return $booking;
    }

    private function formData(array $overrides = []): array
    {
        return array_merge([
            'rental_type' => 'individual',
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-12',
            'contact_name' => 'Pendaki Uji',
            'contact_email' => 'Pendaki@Test.com',
            'contact_phone' => '0812-3456-7890',
            'protection' => '1',
        ], $overrides);
    }
}
