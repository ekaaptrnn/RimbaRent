<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StaffPaymentController extends Controller
{
    public function index()
    {
        $bookings = Booking::whereNotNull('payment_proof_path')
            ->where('payment_status', 'UNPAID')
            ->latest()
            ->paginate(20);

        return view('staff.payments.index', compact('bookings'));
    }

    /**
     * Menampilkan bukti pembayaran melalui route yang dilindungi
     * middleware STAFF dan ADMIN.
     */
    public function proof(string $code)
    {
        $booking = Booking::where('code', $code)->firstOrFail();

        $path = $booking->payment_proof_path;

        abort_if(
            empty($path),
            404,
            'Bukti pembayaran tidak ditemukan.'
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($path),
            404,
            'File bukti pembayaran tidak ditemukan.'
        );

        // Batasi jenis file yang boleh ditampilkan.
        $mime = $disk->mimeType($path);

        abort_unless(
            in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true),
            404,
            'Format bukti pembayaran tidak valid.'
        );

        // File dikirim melalui server, bukan URL publik.
        return $disk->response(
            $path,
            null,
            [
                'Content-Type' => $mime,
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, max-age=0',
            ],
            'inline'
        );
    }

    public function approve(string $code)
    {
        try {
            $booking = DB::transaction(function () use ($code) {
                $booking = Booking::where('code', $code)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    !$booking->payment_proof_path ||
                    $booking->status !== 'PENDING_PAYMENT' ||
                    $booking->payment_status !== 'UNPAID'
                ) {
                    throw new \RuntimeException(
                        'Bukti pembayaran belum tersedia atau booking tidak lagi menunggu verifikasi.'
                    );
                }

                if ($booking->expires_at && $booking->expires_at->isPast()) {
                    throw new \RuntimeException(
                        'Booking sudah melewati batas pembayaran.'
                    );
                }

                $booking->forceFill([
                    'status' => 'CONFIRMED',
                    'payment_status' => 'PAID',
                    'paid_at' => now(),
                    'payment_verified_at' => now(),
                ])->save();

                ActivityLog::create([
                    'id' => (string) Str::uuid(),
                    'actor_id' => Auth::id(),
                    'action' => 'PAYMENT_VERIFIED',
                    'entity' => 'Booking',
                    'entity_id' => $booking->id,
                    'detail' => "Memverifikasi pembayaran booking {$booking->code} melalui {$booking->payment_method}.",
                ]);

                return $booking;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with(
            'success',
            "Pembayaran {$booking->code} terverifikasi dan booking dikonfirmasi."
        );
    }
}
