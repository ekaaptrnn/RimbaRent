<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StaffPackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('items.equipment')->latest()->get();
        $equipments = Equipment::where('is_active', true)->orderBy('name')->get();
        return view('staff.packages.index', compact('packages', 'equipments'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $package = Package::create([
            'id' => 'pkg-' . Str::slug($data['name']) . '-' . Str::lower(Str::random(5)),
            'name' => $data['name'], 'description' => $data['description'],
            'image_url' => $data['image_url'] ?? null,
            'daily_rate' => $data['daily_rate'], 'deposit' => $data['deposit'],
            'is_active' => $request->boolean('is_active'),
        ]);
        $package->items()->createMany($data['items']);
        return back()->with('success', 'Paket camping berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $package = Package::findOrFail($id);
        $data = $this->validated($request);
        $package->update([
            'name' => $data['name'], 'description' => $data['description'],
            'image_url' => $data['image_url'] ?? null,
            'daily_rate' => $data['daily_rate'], 'deposit' => $data['deposit'],
            'is_active' => $request->boolean('is_active'),
        ]);
        $package->items()->delete();
        $package->items()->createMany($data['items']);
        return back()->with('success', 'Paket camping berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        Package::findOrFail($id)->delete();
        return back()->with('success', 'Paket berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:150',
            'description' => 'required|string|min:5',
            'image_url' => 'nullable|string|max:2000',
            'daily_rate' => 'required|integer|min:0',
            'deposit' => 'required|integer|min:0',
            'items' => 'required|array',
            'items.*' => 'nullable|integer|min:0|max:99',
        ]);

        $data['items'] = collect($data['items'])
            ->filter(fn ($qty) => (int) $qty > 0)
            ->map(fn ($qty, $equipmentId) => [
                'equipment_id' => (string) $equipmentId,
                'qty' => (int) $qty,
            ])->values()->all();

        if (count($data['items']) === 0) {
            throw ValidationException::withMessages(['items' => 'Pilih minimal satu alat dan isi jumlahnya.']);
        }
        foreach ($data['items'] as $item) {
            if (!Equipment::whereKey($item['equipment_id'])->exists()) {
                throw ValidationException::withMessages(['items' => 'Salah satu alat pada paket tidak ditemukan.']);
            }
        }
        return $data;
    }
}