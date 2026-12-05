<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Uji Cek Booking publik & kartu serah terima ber-QR.
 */
class CheckBookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2027-01-05 10:00:00', 'Asia/Jakarta'));

        Category::create(['id' => 'cat-uji', 'name' => 'Kategori Uji']);
        Equipment::create([
            'id' => 'eq-tenda',
            'category_id' => 'cat-uji',
            'name' => 'Tenda Uji',
            'description' => 'Alat untuk pengujian',
            'total_stock' => 3,
            'daily_rate' => 50000,
            'deposit' => 100000,
            'replacement_price' => 500000,
            'is_active' => true,
        ]);
    }

    public function test_check_with_phone_number_in_any_format_opens_the_status_page()
    {
        $booking = $this->makeBooking('RR-270110-AB12');

        // Regresi bug lama: input nomor HP membuat error 500 (`!phoneMatch` tanpa tanda $)
        $this->post(route('check-booking.check'), [
            'code' => ' rr-270110-ab12 ',
            'contact' => '+62 812-3456-7890',
        ])
            ->assertRedirect(route('check-booking.show', 'RR-270110-AB12'))
            ->assertSessionHas('booking_access');
    }

    public function test_check_with_email_is_case_insensitive()
    {
        $this->makeBooking('RR-270110-CD34');

        $this->post(route('check-booking.check'), [
            'code' => 'RR-270110-CD34',
            'contact' => 'PENDAKI@Mail.com',
        ])->assertRedirect(route('check-booking.show', 'RR-270110-CD34'));
    }

    public function test_wrong_contact_gets_generic_not_found_message()
    {
        $this->makeBooking('RR-270110-EF56');

        $this->from(route('check-booking.index'))
            ->post(route('check-booking.check'), [
                'code' => 'RR-270110-EF56',
                'contact' => 'orang@lain.com',
            ])
            ->assertRedirect(route('check-booking.index'))
            ->assertSessionHas('error')
            ->assertSessionMissing('booking_access');
    }

    public function test_invalid_code_format_is_rejected()
    {
        $this->post(route('check-booking.check'), ['code' => 'ABC-123', 'contact' => 'pendaki@mail.com'])
            ->assertSessionHasErrors('code');

        // Format benar tapi tanggalnya tidak ada (bulan 13)
        $this->post(route('check-booking.check'), ['code' => 'RR-271332-AB12', 'contact' => 'pendaki@mail.com'])
            ->assertSessionHasErrors('code');
    }

    public function test_seeded_demo_code_format_is_accepted()
    {
        $this->makeBooking('RR-DEMO-001');

        $this->post(route('check-booking.check'), ['code' => 'RR-DEMO-001', 'contact' => '081234567890'])
            ->assertRedirect(route('check-booking.show', 'RR-DEMO-001'));
    }

    public function test_status_page_requires_verified_contact()
    {
        $booking = $this->makeBooking('RR-270110-GH78');

        $this->get(route('check-booking.show', $booking->code))
            ->assertRedirect(route('check-booking.index', ['code' => $booking->code]));

        $this->withSession(['booking_access' => [$booking->code]])
            ->get(route('check-booking.show', $booking->code))
            ->assertOk()
            ->assertSee($booking->code)
            ->assertSee('<svg', false);
    }

    public function test_handover_card_uses_inline_svg_qr_code()
    {
        $booking = $this->makeBooking('RR-270110-JK90');

        $this->withSession(['booking_access' => [$booking->code]])
            ->get(route('check-booking.card', $booking->code))
            ->assertOk()
            ->assertSee('Kartu Serah Terima Alat')
            ->assertSee('<svg', false)
            ->assertSee('Tenda Uji')
            ->assertDontSee('api.qrserver.com');
    }

    public function test_handover_card_is_not_available_before_payment()
    {
        $booking = $this->makeBooking('RR-270110-LM12', 'PENDING_PAYMENT');

        $this->withSession(['booking_access' => [$booking->code]])
            ->get(route('check-booking.card', $booking->code))
            ->assertRedirect(route('check-booking.show', $booking->code));
    }

    public function test_owner_can_open_the_card_without_entering_contact()
    {
        $owner = User::create([
            'name' => 'Pemilik Booking',
            'email' => 'pemilik@mail.com',
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'role' => 'USER',
        ]);
        $booking = $this->makeBooking('RR-270110-NP34', 'CONFIRMED', $owner->id);

        $this->actingAs($owner)
            ->get(route('check-booking.card', $booking->code))
            ->assertOk();
    }

    private function makeBooking(string $code, string $status = 'CONFIRMED', ?int $userId = null): Booking
    {
        $booking = Booking::create([
            'id' => (string) Str::uuid(),
            'code' => $code,
            'user_id' => $userId,
            'contact_name' => 'Pendaki Uji',
            'contact_email' => 'pendaki@mail.com',
            'contact_phone' => '081234567890',
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-12',
            'days' => 3,
            'subtotal' => 150000,
            'deposit' => 100000,
            'total_price' => 250000,
            'status' => $status,
            'payment_status' => $status === 'PENDING_PAYMENT' ? 'UNPAID' : 'PAID',
            'expires_at' => $status === 'PENDING_PAYMENT' ? Carbon::now('Asia/Jakarta')->addMinutes(30) : null,
        ]);

        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $booking->id,
            'equipment_id' => 'eq-tenda',
            'qty' => 1,
            'unit_price' => 50000,
        ]);

        return $booking;
    }
}
