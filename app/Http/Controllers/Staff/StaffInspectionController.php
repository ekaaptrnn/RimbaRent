<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Services\InspectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffInspectionController extends Controller
{
    protected InspectionService $inspectionService;

    public function __construct(InspectionService $inspectionService)
    {
        $this->inspectionService = $inspectionService;
    }

    public function index()
    {
        $returnedBookings = Booking::with(['items.equipment', 'package', 'user'])
            ->where('status', 'RETURNED')
            ->latest('returned_at')
            ->paginate(15);

        return view('staff.inspections.index', compact('returnedBookings'));
    }

    public function show(string $code)
    {
        $booking = Booking::with(['items.equipment', 'package', 'user'])
            ->where('code', $code)
            ->firstOrFail();

        return view('staff.inspections.show', compact('booking'));
    }

    public function submit(Request $request, string $code)
    {
        $booking = Booking::where('code', $code)->firstOrFail();

        $request->validate([
            'items' => 'required|array',
            'items.*.item_id' => 'required|string',
            'items.*.condition' => 'required|in:OK,DAMAGED,LOST',
            'items.*.fine_amount' => 'nullable|integer|min:0',
            'items.*.note' => 'nullable|string',
            'items.*.evidence_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'handover_note' => 'nullable|string',
        ]);

        try {
            // Simpan foto bukti kerusakan per item sebelum menyelesaikan inspeksi.
            foreach ($request->input('items', []) as $index => $itemData) {
                $file = $request->file("items.$index.evidence_file");
                if ($file && !empty($itemData['item_id'])) {
                    $item = BookingItem::where('booking_id', $booking->id)->where('id', $itemData['item_id'])->first();
                    if ($item) {
                        $item->forceFill(['evidence_path' => $file->store('inspection-evidence', 'public')])->save();
                    }
                }
            }
            $result = $this->inspectionService->inspectReturnedBooking(
                $booking->id,
                Auth::id(),
                $request->input('items'),
                $request->input('handover_note')
            );

            $summary = "Inspeksi selesai! Total Denda: " . formatRupiah($result['fine_total']) .
                       ", Sisa Deposit Dikembalikan: " . formatRupiah($result['deposit_refunded']);
            if ($result['user_shortage'] > 0) {
                $summary .= " (Kekurangan Denda yang harus dibayar user: " . formatRupiah($result['user_shortage']) . ")";
            }

            return redirect()->route('staff.bookings.show', ['code' => $booking->code])
                ->with('success', $summary);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
