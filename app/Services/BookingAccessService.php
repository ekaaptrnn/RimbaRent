<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

/**
 * Menentukan siapa yang boleh membuka halaman status & kartu serah terima sebuah booking.
 *
 * Boleh membuka jika salah satu terpenuhi:
 * 1. Login sebagai STAFF/ADMIN (petugas outlet).
 * 2. Login sebagai USER pemilik booking.
 * 3. Browser ini sudah membuktikan kepemilikan: baru saja membuat booking, atau lolos
 *    cek booking publik (kode + email/HP cocok). Bukti disimpan di session.
 */
class BookingAccessService
{
    private const SESSION_KEY = 'booking_access';
    private const MAX_REMEMBERED = 20;

    /** Simpan kode booking yang sudah terverifikasi di session browser ini. */
    public function remember(string $code): void
    {
        $codes = session()->get(self::SESSION_KEY, []);
        $codes = is_array($codes) ? $codes : [];

        $codes = array_values(array_unique(array_merge([$code], $codes)));
        session()->put(self::SESSION_KEY, array_slice($codes, 0, self::MAX_REMEMBERED));
    }

    public function canView(Booking $booking): bool
    {
        $user = Auth::user();
        if ($user) {
            if ($user->isStaffOrAdmin()) {
                return true;
            }
            if ($booking->user_id !== null && (int) $booking->user_id === (int) $user->id) {
                return true;
            }
        }

        $codes = session()->get(self::SESSION_KEY, []);

        return is_array($codes) && in_array($booking->code, $codes, true);
    }

    /**
     * Cocokkan input cek booking dengan data pemesan.
     * Input berisi "@" dianggap email (tidak peka huruf besar/kecil), selain itu dianggap nomor HP.
     */
    public function contactMatches(Booking $booking, string $contact): bool
    {
        $contact = trim($contact);
        if ($contact === '') {
            return false;
        }

        if (str_contains($contact, '@')) {
            return strtolower(trim((string) $booking->contact_email)) === strtolower($contact);
        }

        $phone = self::normalizePhone($contact);

        return strlen($phone) >= 8 && self::normalizePhone($booking->contact_phone) === $phone;
    }

    /**
     * Samakan format nomor HP: "+62 812-3456-7890", "6281234567890", dan "081234567890"
     * semuanya menjadi "081234567890".
     */
    public static function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';

        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        if (str_starts_with($digits, '8')) {
            return '0' . $digits;
        }

        return $digits;
    }
}
