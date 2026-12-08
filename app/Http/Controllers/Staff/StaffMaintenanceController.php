<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Equipment;
use App\Models\EquipmentMaintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StaffMaintenanceController extends Controller
{
    public function index()
    {
        $equipments = Equipment::where('is_active', true)->orderBy('name')->get();
        $records = EquipmentMaintenance::with(['equipment', 'reporter', 'resolver'])->latest()->paginate(20);
        return view('staff.maintenance.index', compact('equipments', 'records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|min:5|max:2000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
        $equipment = Equipment::findOrFail($data['equipment_id']);
        $activeMaintenance = EquipmentMaintenance::where('equipment_id', $equipment->id)
            ->whereIn('status', ['PENDING', 'IN_PROGRESS'])->sum('quantity');
        if ($activeMaintenance + $data['quantity'] > $equipment->total_stock) {
            return back()->withErrors(['quantity' => 'Jumlah unit perawatan melebihi stok yang tersedia.'])->withInput();
        }
        $path = $request->file('photo')?->store('maintenance-evidence', 'public');
        EquipmentMaintenance::create([
            'id' => (string) Str::uuid(), 'equipment_id' => $equipment->id,
            'quantity' => $data['quantity'], 'reason' => $data['reason'],
            'photo_path' => $path, 'reported_by_id' => Auth::id(), 'status' => 'PENDING',
        ]);
        ActivityLog::create([
            'id' => (string) Str::uuid(), 'actor_id' => Auth::id(),
            'action' => 'MAINTENANCE_REPORTED', 'entity' => 'EquipmentMaintenance',
            'entity_id' => $equipment->id, 'detail' => "Melaporkan perawatan {$equipment->name}: {$data['quantity']} unit.",
        ]);
        return back()->with('success', 'Unit berhasil masuk antrean perawatan dan sementara dikeluarkan dari stok sewa.');
    }

    public function update(Request $request, string $id)
    {
        $record = EquipmentMaintenance::findOrFail($id);
        $data = $request->validate([
            'status' => 'required|in:PENDING,IN_PROGRESS,RESOLVED',
            'resolution_note' => 'nullable|string|max:2000',
        ]);
        $record->forceFill([
            'status' => $data['status'], 'resolution_note' => $data['resolution_note'] ?? null,
            'resolved_by_id' => $data['status'] === 'RESOLVED' ? Auth::id() : null,
            'resolved_at' => $data['status'] === 'RESOLVED' ? now() : null,
        ])->save();
        ActivityLog::create([
            'id' => (string) Str::uuid(), 'actor_id' => Auth::id(),
            'action' => 'MAINTENANCE_UPDATED', 'entity' => 'EquipmentMaintenance',
            'entity_id' => $record->id, 'detail' => "Status perawatan {$record->equipment->name} diubah menjadi {$data['status']}.",
        ]);
        return back()->with('success', 'Status perawatan diperbarui. Unit kembali masuk stok sewa setelah status RESOLVED.');
    }
}