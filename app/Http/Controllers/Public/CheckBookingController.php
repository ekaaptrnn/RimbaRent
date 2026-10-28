<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class CheckBookingController extends Controller
{
    public function index()
    {
        return view('public.check-booking.index');
    }

    public function check(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'contact' => 'required|string',
        ]);

        $code = strtoupper(trim($request->input('code')));
        $contact = strtolower(trim($request->input('contact')));

        $booking = Booking::with(['items.equipment', 'package'])
            ->where('code', $code)
            ->first();

        if (!$booking) {
            return back()->withInput()->with('error', 'Data reservasi tidak ditemukan. Pastikan kode booking dan kontak benar.');
        }

        $emailMatch = strtolower(trim($booking->contact_email)) === $contact;
        $phoneMatch = trim($booking->contact_phone) === $contact;

        if (!$emailMatch && !phoneMatch) {
            return back()->withInput()->with('error', 'Data reservasi tidak ditemukan. Pastikan kode booking dan kontak benar.');
        }

        return view('public.check-booking.result', compact('booking'));
    }
}
