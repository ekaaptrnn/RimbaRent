<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\CancelRequest;
use App\Services\CancelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffCancelController extends Controller
{
    protected CancelService $cancelService;

    public function __construct(CancelService $cancelService)
    {
        $this->cancelService = $cancelService;
    }

    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = CancelRequest::with(['booking.items.equipment', 'booking.package', 'booking.user', 'decidedBy'])
            ->latest();

        if (!empty($status)) {
            $query->where('status', $status);
        }

        $requests = $query->paginate(15)->withQueryString();

        return view('staff.cancels.index', compact('requests', 'status'));
    }

    public function decide(Request $request, string $id)
    {
        $request->validate([
            'action' => 'required|in:APPROVE,REJECT',
            'admin_note' => 'nullable|string',
        ]);

        try {
            $this->cancelService->decideCancelRequest(
                $id,
                Auth::id(),
                $request->input('action'),
                $request->input('admin_note')
            );

            $msg = $request->input('action') === 'APPROVE'
                ? 'Pengajuan pembatalan berhasil disetujui. Booking telah dibatalkan dan stok telah dilepas.'
                : 'Pengajuan pembatalan telah ditolak. Booking tetap berstatus CONFIRMED.';

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
