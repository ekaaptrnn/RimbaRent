<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\BookingItem;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StaffEquipmentController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $selectedCat = $request->query('kategori');
        $search = $request->query('cari');

        $query = Equipment::with('category')->latest();

        if (!empty($selectedCat)) {
            $query->where('category_id', $selectedCat);
        }

        if (!empty($search)) {
            $query->where('name', 'like', "%{$search}%");
        }

        $equipments = $query->paginate(15)->withQueryString();

        return view('staff.equipments.index', compact('equipments', 'categories', 'selectedCat', 'search'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:2|max:255',
            'description' => 'required|string|min:5',
            'image_url' => 'nullable|string',
            'total_stock' => 'required|integer|min:0',
            'daily_rate' => 'required|integer|min:1000',
            'deposit' => 'required|integer|min:0',
            'replacement_price' => 'required|integer|min:1000',
            'is_active' => 'nullable|boolean',
        ]);

        $id = 'eq-' . Str::slug($data['name']) . '-' . Str::random(4);

        $equipment = Equipment::create(array_merge($data, [
            'id' => $id,
            'is_active' => $request->has('is_active'),
        ]));

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => Auth::id(),
            'action' => 'EQUIPMENT_CREATED',
            'entity' => 'Equipment',
            'entity_id' => $equipment->id,
            'detail' => "Menambahkan alat baru: {$equipment->name} (Stok: {$equipment->total_stock}).",
        ]);

        return back()->with('success', "Alat \"{$equipment->name}\" berhasil ditambahkan.");
    }

    public function update(Request $request, string $id)
    {
        $equipment = Equipment::findOrFail($id);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:2|max:255',
            'description' => 'required|string|min:5',
            'image_url' => 'nullable|string',
            'total_stock' => 'required|integer|min:0',
            'daily_rate' => 'required|integer|min:1000',
            'deposit' => 'required|integer|min:0',
            'replacement_price' => 'required|integer|min:1000',
            'is_active' => 'nullable|boolean',
        ]);

        // Validate stock decrease rule: cannot lower total_stock below currently held stock in future
        $now = Carbon::now('Asia/Jakarta');
        $currentlyHeld = (int) BookingItem::where('equipment_id', $id)
            ->whereHas('booking', function ($q) use ($now) {
                $q->where('end_date', '>=', $now->toDateString())
                    ->where(function ($sub) use ($now) {
                        $sub->whereIn('status', ['CONFIRMED', 'PICKED_UP'])
                            ->orWhere(function ($p) use ($now) {
                                $p->where('status', 'PENDING_PAYMENT')
                                  ->where('expires_at', '>', $now);
                            });
                    });
            })
            ->sum('qty');

        if ((int) $data['total_stock'] < $currentlyHeld) {
            return back()->withInput()->with('error', "Gagal memperbarui: Tidak dapat menurunkan stok total menjadi {$data['total_stock']}. Saat ini terdapat {$currentlyHeld} unit yang sedang tersewa/tertahan pada reservasi aktif.");
        }

        $equipment->update(array_merge($data, [
            'is_active' => $request->has('is_active'),
        ]));

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => Auth::id(),
            'action' => 'EQUIPMENT_UPDATED',
            'entity' => 'Equipment',
            'entity_id' => $equipment->id,
            'detail' => "Memperbarui data alat: {$equipment->name}.",
        ]);

        return back()->with('success', "Data alat \"{$equipment->name}\" berhasil diperbarui.");
    }

    public function destroy(string $id)
    {
        $equipment = Equipment::with('bookingItems')->findOrFail($id);

        if ($equipment->bookingItems->count() > 0) {
            // Soft delete
            $equipment->update(['is_active' => false]);

            ActivityLog::create([
                'id' => (string) Str::uuid(),
                'actor_id' => Auth::id(),
                'action' => 'EQUIPMENT_SOFT_DELETED',
                'entity' => 'Equipment',
                'entity_id' => $equipment->id,
                'detail' => "Menonaktifkan alat \"{$equipment->name}\" dari katalog publik (pernah dipakai dalam transaksi).",
            ]);

            return back()->with('success', "Alat \"{$equipment->name}\" berhasil dinonaktifkan dari katalog publik.");
        } else {
            // Hard delete
            $equipment->delete();

            ActivityLog::create([
                'id' => (string) Str::uuid(),
                'actor_id' => Auth::id(),
                'action' => 'EQUIPMENT_DELETED',
                'entity' => 'Equipment',
                'entity_id' => $id,
                'detail' => "Menghapus permanen alat \"{$equipment->name}\".",
            ]);

            return back()->with('success', "Alat \"{$equipment->name}\" berhasil dihapus permanen.");
        }
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|unique:categories,name',
        ]);

        Category::create([
            'id' => 'cat-' . Str::slug($data['name']),
            'name' => $data['name'],
        ]);

        return back()->with('success', "Kategori \"{$data['name']}\" berhasil ditambahkan.");
    }
}
