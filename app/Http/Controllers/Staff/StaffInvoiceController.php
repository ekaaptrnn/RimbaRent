<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class StaffInvoiceController extends Controller
{
    public function show(string $code)
    {
        $booking = Booking::with(['items.equipment', 'package', 'user'])->where('code', $code)->firstOrFail();
        return view('staff.invoices.show', compact('booking'));
    }
}