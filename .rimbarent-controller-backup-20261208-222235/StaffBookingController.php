<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StaffBookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('cari');
        $startDate = $request->query('mulai');
        $endDate = $request->query('selesai');

        $query = Booking::with(['items.equipment', 'package', 'user'])->latest();

        if (!empty($status)) {
            $query->where('status', $status);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('contact_name', 'like', "%{$search}%")
                  ->orWhere('contact_email', 'like', "%{$search}%")
                  ->orWhere('contact_phone', 'like', "%{$search}%");
            });
        }

        if (!empty($startDate)) {
            $query->whereDate('start_date', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $query->whereDate('end_date', '<=', $endDate);
        }

        $bookings = $query->paginate(15)->withQueryString();

        return view('staff.bookings.index', compact('bookings', 'status', 'search', 'startDate', 'endDate'));
    }

    public function show(string $code)
    {
        $booking = Booking::with(['items.equipment', 'package', 'user', 'cancelRequests.decidedBy'])
            ->where('code', $code)
            ->firstOrFail();

        return view('staff.bookings.show', compact('booking'));
    }

    public function verifyIdentity(Request $request, string $code)
    {
        $booking = Booking::where('code', $code)->firstOrFail();
        if ($booking->status !== 'CONFIRMED') {
            return back()->with('error', 'Verifikasi identitas hanya tersedia untuk booking yang sudah dikonfirmasi.');
        }
        $data = $request->validate([
            'identity_verified' => 'required|accepted',
            'identity_verification_note' => 'nullable|string|max:500',
        ]);
        $booking->forceFill([
            'identity_verified' => true,
            'identity_verification_note' => $data['identity_verification_note'] ?? 'Identitas asli telah dicocokkan oleh staff.',
        ])->save();
        ActivityLog::create([
            'id' => (string) Str::uuid(), 'actor_id' => Auth::id(),
            'action' => 'IDENTITY_VERIFIED', 'entity' => 'Booking', 'entity_id' => $booking->id,
            'detail' => "Memverifikasi identitas penyewa untuk booking {$booking->code}.",
        ]);
        return back()->with('success', 'Verifikasi identitas berhasil dicatat. Booking dapat diproses untuk pengambilan.');
    }

    public function verifyIdentity(Request $request, string $code)
    {
        $booking = Booking::where('code', $code)->firstOrFail();
        if ($booking->status !== 'CONFIRMED') {
            return back()->with('error', 'Verifikasi identitas hanya tersedia untuk booking yang sudah dikonfirmasi.');
        }
        $data = $request->validate([
            'identity_verified' => 'required|accepted',
            'identity_verification_note' => 'nullable|string|max:500',
        ]);
        $booking->forceFill([
            'identity_verified' => true,
            'identity_verification_note' => $data['identity_verification_note'] ?? 'Identitas asli telah dicocokkan oleh staff.',
        ])->save();
        ActivityLog::create([
            'id' => (string) Str::uuid(), 'actor_id' => Auth::id(),
            'action' => 'IDENTITY_VERIFIED', 'entity' => 'Booking', 'entity_id' => $booking->id,
            'detail' => "Memverifikasi identitas penyewa untuk booking {$booking->code}.",
        ]);
        return back()->with('success', 'Verifikasi identitas berhasil dicatat. Booking dapat diproses untuk pengambilan.');
    }

    public function markPickedUp(string $code)
    {
        $booking = Booking::where('code', $code)->firstOrFail();

        if ($booking->status !== 'CONFIRMED') {
            return back()->with('error', 'Hanya booking berstatus CONFIRMED yang dapat ditandai Diambil.');
        }
        if (!$booking->identity_verified) {
            return back()->with('error', 'Cocokkan KTP asli penyewa dan catat verifikasi identitas sebelum menyerahkan alat.');
        }
        if (!$booking->identity_verified) {
            return back()->with('error', 'Cocokkan KTP asli penyewa dan catat verifikasi identitas sebelum menyerahkan alat.');
        }

        $booking->update([
            'status' => 'PICKED_UP',
            'picked_up_at' => Carbon::now('Asia/Jakarta'),
        ]);

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => Auth::id(),
            'action' => 'BOOKING_PICKED_UP',
            'entity' => 'Booking',
            'entity_id' => $booking->id,
            'detail' => "Menandai pengambilan alat untuk booking {$booking->code}.",
        ]);

        return back()->with('success', "Status booking {$booking->code} berhasil diubah menjadi Diambil (PICKED_UP).");
    }

    public function markReturned(string $code)
    {
        $booking = Booking::where('code', $code)->firstOrFail();

        if ($booking->status !== 'PICKED_UP') {
            return back()->with('error', 'Hanya booking berstatus PICKED_UP yang dapat ditandai Dikembalikan.');
        }

        $booking->update([
            'status' => 'RETURNED',
            'returned_at' => Carbon::now('Asia/Jakarta'),
        ]);

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => Auth::id(),
            'action' => 'BOOKING_RETURNED',
            'entity' => 'Booking',
            'entity_id' => $booking->id,
            'detail' => "Menandai pengembalian alat untuk booking {$booking->code}, siap diinspeksi.",
        ]);

        return redirect()->route('staff.inspections.show', ['code' => $booking->code])
            ->with('success', "Alat berhasil diterima kembali. Silakan lakukan inspeksi kondisi fisik barang.");
    }
}
