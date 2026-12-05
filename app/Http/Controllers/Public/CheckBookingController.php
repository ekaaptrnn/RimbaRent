<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckBookingRequest;
use App\Models\Booking;
use App\Services\BookingAccessService;
use App\Services\BookingService;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

class CheckBookingController extends Controller
{
    /** Pesan sengaja dibuat sama untuk kode salah maupun kontak salah, agar kode orang lain tidak bisa ditebak. */
    private const NOT_FOUND_MESSAGE = 'Data tidak ditemukan. Pastikan kode booking dan email/nomor HP sesuai dengan saat memesan.';

    /** Kartu serah terima (QR + checklist) hanya untuk booking yang sudah dibayar / sedang disewa. */
    public const CARD_STATUSES = ['CONFIRMED', 'PICKED_UP'];

    public function __construct(
        protected BookingAccessService $bookingAccess,
        protected BookingService $bookingService,
        protected QrCodeService $qrCode
    ) {
    }

    public function index(Request $request)
    {
        $prefillCode = is_string($request->query('code')) ? CheckBookingRequest::normalizeCode($request->query('code')) : '';

        return view('public.check-booking.index', compact('prefillCode'));
    }

    public function check(CheckBookingRequest $request)
    {
        $booking = Booking::where('code', $request->input('code'))->first();

        if (!$booking || !$this->bookingAccess->contactMatches($booking, (string) $request->input('contact'))) {
            return back()->withInput()->with('error', self::NOT_FOUND_MESSAGE);
        }

        // Kode + kontak cocok: browser ini boleh membuka status & kartu booking tersebut
        $this->bookingAccess->remember($booking->code);

        return redirect()->route('check-booking.show', $booking->code);
    }

    public function show(string $code)
    {
        $booking = $this->findAccessibleBooking($code);
        if (!$booking) {
            return $this->redirectToForm($code);
        }

        $booking->load(['items.equipment', 'package', 'cancelRequests']);
        $qrSvg = in_array($booking->status, self::CARD_STATUSES, true) ? $this->makeQrSvg($booking, 132) : null;

        return view('public.check-booking.result', compact('booking', 'qrSvg'));
    }

    /** Halaman kartu serah terima siap cetak (A4) dengan QR Code SVG. */
    public function card(string $code)
    {
        $booking = $this->findAccessibleBooking($code);
        if (!$booking) {
            return $this->redirectToForm($code);
        }

        if (!in_array($booking->status, self::CARD_STATUSES, true)) {
            return redirect()->route('check-booking.show', $booking->code)
                ->with('error', 'Kartu serah terima hanya tersedia untuk booking yang sudah dibayar (CONFIRMED) atau sedang disewa (PICKED_UP).');
        }

        $booking->load(['items.equipment', 'package']);
        $qrPayload = $this->qrPayload($booking);
        $qrSvg = $this->makeQrSvg($booking, 180);

        return view('public.check-booking.card', compact('booking', 'qrSvg', 'qrPayload'));
    }

    private function findAccessibleBooking(string $code): ?Booking
    {
        // Pastikan status yang tampil sudah benar (booking belum bayar yang lewat batas jadi EXPIRED)
        $this->bookingService->expireStaleBookings();

        $booking = Booking::where('code', CheckBookingRequest::normalizeCode($code))->first();
        if (!$booking || !$this->bookingAccess->canView($booking)) {
            return null;
        }

        return $booking;
    }

    private function redirectToForm(string $code)
    {
        return redirect()->route('check-booking.index', ['code' => $code])
            ->with('error', 'Masukkan kode booking beserta email atau nomor HP pemesan untuk melihat status booking.');
    }

    /** Isi QR: link transaksi di panel staff, jadi petugas cukup scan untuk membuka booking ini. */
    private function qrPayload(Booking $booking): string
    {
        return route('staff.bookings.show', $booking->code);
    }

    private function makeQrSvg(Booking $booking, int $size): string
    {
        try {
            return $this->qrCode->svg($this->qrPayload($booking), $size);
        } catch (\InvalidArgumentException $e) {
            // URL terlalu panjang (sangat jarang): cukup simpan kode booking-nya
            return $this->qrCode->svg($booking->code, $size);
        }
    }
}
