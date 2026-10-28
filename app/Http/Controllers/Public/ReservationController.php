<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\Booking;
use App\Services\BookingService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    protected BookingService $bookingService;
    protected StockService $stockService;

    public function __construct(BookingService $bookingService, StockService $stockService)
    {
        $this->bookingService = $bookingService;
        $this->stockService = $stockService;
    }

    public function index(Request $request)
    {
        $equipments = Equipment::where('is_active', true)->with('category')->get();
        $packages = Package::where('is_active', true)->with('items.equipment')->get();

        $selectedEquipmentId = $request->query('equipment');
        $selectedPackageId = $request->query('package');

        $user = Auth::user();

        return view('public.reservation.index', compact(
            'equipments',
            'packages',
            'selectedEquipmentId',
            'selectedPackageId',
            'user'
        ));
    }

    public function quote(Request $request)
    {
        try {
            $quote = $this->bookingService->quoteBooking($request->all());
            return response()->json($quote);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d',
            'contact_name' => 'required|string|min:2',
            'contact_email' => 'required|email',
            'contact_phone' => 'required|string|min:10',
            'protection' => 'nullable|boolean',
            'package_id' => 'nullable|string',
            'package_qty' => 'nullable|integer|min:1',
            'items' => 'nullable|array',
            'items.*.equipment_id' => 'required_with:items|string',
            'items.*.qty' => 'required_with:items|integer|min:1',
        ]);

        try {
            $userId = Auth::id();
            $booking = $this->bookingService->createBooking($request->all(), $userId);

            return redirect()->route('reservation.success', ['code' => $booking->code])
                ->with('success', 'Reservasi berhasil dibuat! Silakan lakukan pembayaran simulasi.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function success(string $code)
    {
        $booking = Booking::with(['items.equipment', 'package'])->where('code', $code)->firstOrFail();
        return view('public.reservation.success', compact('booking'));
    }

    public function payDummy(string $code)
    {
        try {
            $booking = $this->bookingService->payBookingDummy($code);
            return back()->with('success', 'Pembayaran simulasi berhasil! Reservasi sewa Anda kini berstatus CONFIRMED (Dikonfirmasi).');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
