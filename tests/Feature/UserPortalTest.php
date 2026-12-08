<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\CancelRequest;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Uji Portal Pengguna (/profil/*): riwayat, detail booking, dan pengajuan pembatalan.
 */
class UserPortalTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private User $otherUser;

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
            'total_stock' => 10,
            'daily_rate' => 50000,
            'deposit' => 100000,
            'replacement_price' => 500000,
            'is_active' => true,
        ]);

        $this->user = $this->makeUser('penyewa@mail.com');
        $this->otherUser = $this->makeUser('lain@mail.com');
    }

    public function test_history_only_lists_own_bookings_and_filters_by_status_group()
    {
        $active = $this->makeBooking($this->user, 'CONFIRMED');
        $done = $this->makeBooking($this->user, 'COMPLETED');
        $foreign = $this->makeBooking($this->otherUser, 'CONFIRMED');

        $this->actingAs($this->user)
            ->get(route('user.bookings.history'))
            ->assertOk()
            ->assertSee($active->code)
            ->assertSee($done->code)
            ->assertDontSee($foreign->code);

        $this->actingAs($this->user)
            ->get(route('user.bookings.history', ['status' => 'aktif']))
            ->assertOk()
            ->assertSee($active->code)
            ->assertDontSee($done->code);
    }

    public function test_user_cannot_open_someone_elses_booking()
    {
        $foreign = $this->makeBooking($this->otherUser, 'CONFIRMED');

        $this->actingAs($this->user)
            ->get(route('user.bookings.show', $foreign->code))
            ->assertForbidden();
    }

    public function test_cancel_reason_must_be_at_least_10_characters()
    {
        $booking = $this->makeBooking($this->user, 'CONFIRMED');

        $this->actingAs($this->user)
            ->post(route('user.bookings.cancel', $booking->code), ['reason' => 'batal   aja', 'agree' => '1'])
            ->assertSessionHasErrors('reason');

        $this->assertSame(0, CancelRequest::count());
    }

    public function test_cancel_requires_reading_the_refund_estimate()
    {
        $booking = $this->makeBooking($this->user, 'CONFIRMED');

        $this->actingAs($this->user)
            ->post(route('user.bookings.cancel', $booking->code), ['reason' => 'Jadwal kantor berubah mendadak'])
            ->assertSessionHasErrors('agree');
    }

    public function test_cancel_request_is_created_for_confirmed_booking()
    {
        $booking = $this->makeBooking($this->user, 'CONFIRMED');

        $this->actingAs($this->user)
            ->post(route('user.bookings.cancel', $booking->code), [
                'reason' => 'Jadwal kantor berubah mendadak',
                'agree' => '1',
            ])
            ->assertSessionHas('success');

        $this->assertSame(1, CancelRequest::where('booking_id', $booking->id)->where('status', 'PENDING')->count());
    }

    public function test_cannot_cancel_after_the_rental_start_date()
    {
        $booking = $this->makeBooking($this->user, 'CONFIRMED', '2027-01-03', '2027-01-06');

        $this->actingAs($this->user)
            ->post(route('user.bookings.cancel', $booking->code), [
                'reason' => 'Tidak jadi berangkat karena sakit',
                'agree' => '1',
            ])
            ->assertSessionHas('error');

        $this->assertSame(0, CancelRequest::count());
    }

    public function test_refund_estimate_follows_the_three_day_rule()
    {
        // Hari ini 5 Jan. Mulai 8 Jan = H-3 (refund 50%), mulai 9 Jan = H-4 (refund 100%)
        $threeDaysBefore = $this->makeBooking($this->user, 'CONFIRMED', '2027-01-08', '2027-01-09', true);
        $fourDaysBefore = $this->makeBooking($this->user, 'CONFIRMED', '2027-01-09', '2027-01-10', true);
        $noProtection = $this->makeBooking($this->user, 'CONFIRMED', '2027-01-20', '2027-01-21', false);

        $this->actingAs($this->user)
            ->get(route('user.bookings.show', $threeDaysBefore->code))
            ->assertOk()
            ->assertViewHas('refundEstimate', fn ($estimate) => $estimate['refund_amount'] === 125000);

        $this->actingAs($this->user)
            ->get(route('user.bookings.show', $fourDaysBefore->code))
            ->assertViewHas('refundEstimate', fn ($estimate) => $estimate['refund_amount'] === 250000);

        $this->actingAs($this->user)
            ->get(route('user.bookings.show', $noProtection->code))
            ->assertViewHas('refundEstimate', fn ($estimate) => $estimate['refund_amount'] === 100000);
    }

    private function makeUser(string $email): User
    {
        return User::create([
            'name' => 'Pengguna ' . $email,
            'email' => $email,
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'role' => 'USER',
        ]);
    }

    private function makeBooking(User $owner, string $status, string $start = '2027-01-15', string $end = '2027-01-16', bool $protection = false): Booking
    {
        $booking = Booking::create([
            'id' => (string) Str::uuid(),
            'code' => 'RR-' . Carbon::parse($start)->format('ymd') . '-' . Str::upper(Str::random(4)),
            'user_id' => $owner->id,
            'contact_name' => $owner->name,
            'contact_email' => $owner->email,
            'contact_phone' => $owner->phone,
            'start_date' => $start,
            'end_date' => $end,
            'days' => (int) Carbon::parse($start)->diffInDays(Carbon::parse($end)) + 1,
            'subtotal' => 100000,
            'deposit' => 100000,
            'protection' => $protection,
            'protection_fee' => $protection ? 50000 : 0,
            'total_price' => $protection ? 250000 : 200000,
            'status' => $status,
            'payment_status' => 'PAID',
            'paid_at' => Carbon::now('Asia/Jakarta')->subDay(),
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
