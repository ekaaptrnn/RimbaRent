$ErrorActionPreference = 'Stop'

if (-not (Test-Path '.\artisan') -or -not (Test-Path '.\routes\web.php')) {
    throw 'Jalankan script ini dari folder utama proyek RimbaRent (folder yang berisi artisan).'
}

$backupRoot = Join-Path (Get-Location) ('.rimbarent-backup-' + (Get-Date -Format 'yyyyMMdd-HHmmss'))
$script:StagedFiles = @{}

function Get-StagedOrDiskText([string]$RelativePath) {
    if ($script:StagedFiles.ContainsKey($RelativePath)) {
        return [string]$script:StagedFiles[$RelativePath]
    }
    $full = Join-Path (Get-Location) $RelativePath
    if (-not (Test-Path $full)) { throw "File tidak ditemukan: $RelativePath" }
    return [System.IO.File]::ReadAllText($full).Replace("`r`n", "`n")
}

function Save-TextFile([string]$RelativePath, [string]$Content) {
    $full = Join-Path (Get-Location) $RelativePath
    if (Test-Path $full) { throw "File sudah ada, script dihentikan agar tidak menimpa: $RelativePath" }
    if ($script:StagedFiles.ContainsKey($RelativePath)) { throw "Target sudah masuk staging: $RelativePath" }
    $script:StagedFiles[$RelativePath] = $Content.Replace("`r`n", "`n")
    Write-Host "+ [STAGED] $RelativePath" -ForegroundColor Green
}

function Replace-TextOnce([string]$RelativePath, [string]$OldText, [string]$NewText) {
    $content = Get-StagedOrDiskText $RelativePath
    $OldText = $OldText.Replace("`r`n", "`n")
    $NewText = $NewText.Replace("`r`n", "`n")
    $count = ([regex]::Matches($content, [regex]::Escape($OldText))).Count
    if ($count -ne 1) { throw "Marker pada $RelativePath ditemukan $count kali (seharusnya 1). Belum ada file yang diubah." }
    $script:StagedFiles[$RelativePath] = $content.Replace($OldText, $NewText)
    Write-Host "~ [STAGED] $RelativePath" -ForegroundColor Yellow
}

function Replace-TextBetweenOnce([string]$RelativePath, [string]$StartMarker, [string]$EndMarker, [string]$Replacement) {
    $content = Get-StagedOrDiskText $RelativePath
    $StartMarker = $StartMarker.Replace("`r`n", "`n")
    $EndMarker = $EndMarker.Replace("`r`n", "`n")
    $Replacement = $Replacement.Replace("`r`n", "`n").Trim("`n")
    $startCount = ([regex]::Matches($content, [regex]::Escape($StartMarker))).Count
    $endCount = ([regex]::Matches($content, [regex]::Escape($EndMarker))).Count
    if ($startCount -ne 1 -or $endCount -ne 1) {
        throw "Batas penggantian pada $RelativePath tidak unik (start=$startCount, end=$endCount). Belum ada file yang diubah."
    }
    $startIndex = $content.IndexOf($StartMarker, [System.StringComparison]::Ordinal)
    $replaceStart = $startIndex + $StartMarker.Length
    $endIndex = $content.IndexOf($EndMarker, $replaceStart, [System.StringComparison]::Ordinal)
    if ($endIndex -lt $replaceStart) { throw "Urutan batas penggantian pada $RelativePath tidak valid. Belum ada file yang diubah." }
    $updated = $content.Substring(0, $replaceStart) + "`n" + $Replacement + "`n" + $content.Substring($endIndex)
    $script:StagedFiles[$RelativePath] = $updated
    Write-Host "~ [STAGED RANGE] $RelativePath" -ForegroundColor Yellow
}

function Commit-StagedFiles {
    # Validate all targets again and back up every existing file before the first write.
    foreach ($relativePath in $script:StagedFiles.Keys) {
        $full = Join-Path (Get-Location) $relativePath
        $isNewFile = $script:NewFilePaths -contains $relativePath
        if ($isNewFile -and (Test-Path $full)) { throw "Target file baru sudah ada: $relativePath. Tidak ada perubahan yang diterapkan." }
        if (-not $isNewFile -and -not (Test-Path $full)) { throw "Target file lama hilang sebelum commit: $relativePath. Tidak ada perubahan yang diterapkan." }
    }

    New-Item -ItemType Directory -Path $backupRoot -Force | Out-Null
    foreach ($relativePath in $script:StagedFiles.Keys) {
        $full = Join-Path (Get-Location) $relativePath
        $isNewFile = $script:NewFilePaths -contains $relativePath
        if (-not $isNewFile) {
            $backup = Join-Path $backupRoot $relativePath
            $backupDir = Split-Path $backup -Parent
            New-Item -ItemType Directory -Path $backupDir -Force | Out-Null
            Copy-Item -LiteralPath $full -Destination $backup -Force
        }
    }

    foreach ($relativePath in $script:StagedFiles.Keys) {
        $full = Join-Path (Get-Location) $relativePath
        $dir = Split-Path $full -Parent
        if (-not (Test-Path $dir)) { New-Item -ItemType Directory -Path $dir -Force | Out-Null }
        [System.IO.File]::WriteAllText($full, [string]$script:StagedFiles[$relativePath], [System.Text.UTF8Encoding]::new($false))
        Write-Host "[APPLIED] $relativePath" -ForegroundColor Cyan
    }
}

# Preflight: verify every quick marker. All full replacements are then staged in memory; disk writes happen only after every replacement succeeds.
$newFiles = @(
    'database/migrations/2026_12_08_000001_add_pending_rimbarent_features.php',
    'app/Models/EquipmentMaintenance.php',
    'app/Http/Controllers/Staff/StaffPackageController.php',
    'resources/views/staff/packages/index.blade.php',
    'app/Http/Controllers/Staff/StaffMaintenanceController.php',
    'resources/views/staff/maintenance/index.blade.php',
    'app/Http/Controllers/Public/PaymentProofController.php',
    'app/Http/Controllers/Staff/StaffPaymentController.php',
    'app/Http/Controllers/Staff/StaffInvoiceController.php',
    'resources/views/staff/payments/index.blade.php',
    'resources/views/staff/invoices/show.blade.php',
    'app/Http/Controllers/Staff/StaffReportExportController.php'
)
$script:NewFilePaths = $newFiles
foreach ($path in $newFiles) {
    if (Test-Path (Join-Path (Get-Location) $path)) { throw "File target sudah ada: $path. Tidak ada file yang diubah." }
}
$checks = @(
    @{ p='app/Services/StockService.php'; m='use App\Models\BookingItem;' },
    @{ p='app/Services/StockService.php'; m='        $available = max(0, $equipment->total_stock - $usedStock);' },
    @{ p='app/Services/StockService.php'; m="            'used_stock' => (int) `$usedStock," },
    @{ p='app/Http/Controllers/Staff/StaffInspectionController.php'; m='use App\Models\Booking;' },
    @{ p='app/Http/Controllers/Staff/StaffInspectionController.php'; m="            'items.*.note' => 'nullable|string'," },
    @{ p='app/Http/Controllers/Staff/StaffInspectionController.php'; m="        try {`n            `$result = `$this->inspectionService->inspectReturnedBooking(" },
    @{ p='resources/views/staff/inspections/show.blade.php'; m='<form action="{{ route(''staff.inspections.submit'', $booking->code) }}" method="POST" id="inspection-form" class="space-y-6">' },
    @{ p='resources/views/staff/inspections/show.blade.php'; m="                                       placeholder=`"Contoh: Bersih lengkap / Sobek 5cm / Patah pasak 2pcs`" `n                                       class=`"w-full px-3 py-2 rounded-xl border border-gray-300 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500 transition`">`n                            </div>`n" },
    @{ p='app/Http/Controllers/Staff/StaffBookingController.php'; m='    public function markPickedUp(string $code)' },
    @{ p='app/Http/Controllers/Staff/StaffBookingController.php'; m="        if (`$booking->status !== 'CONFIRMED') {`n            return back()->with('error', 'Hanya booking berstatus CONFIRMED yang dapat ditandai Diambil.');`n        }" },
    @{ p='resources/views/staff/bookings/show.blade.php'; m='        <div class="flex flex-wrap gap-2">' },
    @{ p='resources/views/staff/bookings/show.blade.php'; m="            <a href=`"{{ route('check-booking.index') }}?code={{ `$booking->code }}`" target=`"_blank`" class=`"px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs hover:bg-gray-50`">`n                Lihat Cetak Tiket & QR`n            </a>`n" },
    @{ p='resources/views/public/reservation/success.blade.php'; m="            @if(`$isPending)`n                <form method=`"POST`" action=`"{{ route('reservation.pay', `$booking->code) }}`">" },
    @{ p='routes/web.php'; m='use App\Http\Controllers\Public\CheckBookingController;' },
    @{ p='routes/web.php'; m='use App\Http\Controllers\Staff\StaffReportController;' },
    @{ p='routes/web.php'; m="Route::post('/reservasi/sukses/{code}/pay', [ReservationController::class, 'payDummy'])->name('reservation.pay');" },
    @{ p='routes/web.php'; m="    Route::get('/laporan', [StaffReportController::class, 'index'])->name('reports.index');" },
    @{ p='resources/views/layouts/staff.blade.php'; m='Artikel & Edukasi' },
    @{ p='resources/views/layouts/staff.blade.php'; m='text-cream-200">Artikel</a>' },
    @{ p='resources/views/staff/reports/index.blade.php'; m='    <!-- Charts Row 1: Line Chart & Doughnut Chart -->' }
)
foreach ($check in $checks) {
    $file = Join-Path (Get-Location) $check.p
    if (-not (Test-Path $file)) { throw "Preflight gagal: file tidak ditemukan $($check.p). Tidak ada file yang diubah." }
    $content = [System.IO.File]::ReadAllText($file).Replace("`r`n", "`n")
    $marker = ([string]$check.m).Replace("`r`n", "`n")
    if (([regex]::Matches($content, [regex]::Escape($marker))).Count -ne 1) {
        throw "Preflight gagal: marker pada $($check.p) tidak cocok dengan versi lokal. Tidak ada file yang diubah."
    }
}
Write-Host 'Preflight berhasil: versi file cocok dan semua target tersedia.' -ForegroundColor Green

# 1) Database additions: inspection evidence, identity/payment verification, and maintenance queue.
Save-TextFile 'database/migrations/2026_12_08_000001_add_pending_rimbarent_features.php' @'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->boolean('identity_verified')->default(false)->after('handover_note');
            $table->text('identity_verification_note')->nullable()->after('identity_verified');
            $table->string('payment_method', 30)->nullable()->after('payment_status');
            $table->string('payment_proof_path')->nullable()->after('payment_method');
            $table->timestamp('payment_verified_at')->nullable()->after('payment_proof_path');
        });

        Schema::table('booking_items', function (Blueprint $table) {
            $table->string('evidence_path')->nullable()->after('note');
        });

        Schema::create('equipment_maintenances', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('equipment_id');
            $table->unsignedInteger('quantity');
            $table->text('reason');
            $table->string('photo_path')->nullable();
            $table->enum('status', ['PENDING', 'IN_PROGRESS', 'RESOLVED'])->default('PENDING');
            $table->text('resolution_note')->nullable();
            $table->unsignedBigInteger('reported_by_id')->nullable();
            $table->unsignedBigInteger('resolved_by_id')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->foreign('equipment_id')->references('id')->on('equipment')->onDelete('cascade');
            $table->foreign('reported_by_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('resolved_by_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['status', 'equipment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_maintenances');
        Schema::table('booking_items', function (Blueprint $table) {
            $table->dropColumn('evidence_path');
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'identity_verified', 'identity_verification_note',
                'payment_method', 'payment_proof_path', 'payment_verified_at',
            ]);
        });
    }
};
'@

Save-TextFile 'app/Models/EquipmentMaintenance.php' @'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenance extends Model
{
    protected $table = 'equipment_maintenances';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'equipment_id', 'quantity', 'reason', 'photo_path', 'status',
        'resolution_note', 'reported_by_id', 'resolved_by_id', 'resolved_at',
    ];

    protected $casts = ['quantity' => 'integer', 'resolved_at' => 'datetime'];

    public function equipment() { return $this->belongsTo(Equipment::class); }
    public function reporter() { return $this->belongsTo(User::class, 'reported_by_id'); }
    public function resolver() { return $this->belongsTo(User::class, 'resolved_by_id'); }
}
'@

# 2) Package management controller and view.
Save-TextFile 'app/Http/Controllers/Staff/StaffPackageController.php' @'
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
'@

Save-TextFile 'resources/views/staff/packages/index.blade.php' @'
@extends('layouts.staff')
@section('title', 'Kelola Paket - RimbaRent')
@section('page_title', 'Kelola Paket Camping')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border p-6">
        <h2 class="font-extrabold text-lg mb-4">Tambah Paket Baru</h2>
        <form method="POST" action="{{ route('staff.packages.store') }}" class="space-y-4">
            @csrf
            <div class="grid md:grid-cols-2 gap-3">
                <input name="name" required placeholder="Nama paket" class="border rounded-xl p-3 text-sm" value="{{ old('name') }}">
                <input name="image_url" placeholder="URL gambar (opsional)" class="border rounded-xl p-3 text-sm" value="{{ old('image_url') }}">
                <input name="daily_rate" type="number" min="0" required placeholder="Tarif per hari" class="border rounded-xl p-3 text-sm" value="{{ old('daily_rate') }}">
                <input name="deposit" type="number" min="0" required placeholder="Deposit" class="border rounded-xl p-3 text-sm" value="{{ old('deposit', 0) }}">
            </div>
            <textarea name="description" required placeholder="Deskripsi paket" class="border rounded-xl p-3 w-full text-sm" rows="2">{{ old('description') }}</textarea>
            <div>
                <p class="text-sm font-bold mb-2">Komposisi paket — isi jumlah, 0 berarti tidak disertakan.</p>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-2">
                    @foreach($equipments as $equipment)
                    <label class="border rounded-xl p-3 flex items-center justify-between gap-2 text-sm">
                        <span>{{ $equipment->name }}</span>
                        <input type="number" name="items[{{ $equipment->id }}]" min="0" max="99" value="0" class="w-16 border rounded-lg p-1 text-center">
                    </label>
                    @endforeach
                </div>
            </div>
            <label class="text-sm"><input type="checkbox" name="is_active" value="1" checked> Aktif ditampilkan di katalog</label>
            <button class="px-5 py-3 rounded-xl bg-forest-700 text-white font-bold text-sm">Simpan Paket</button>
        </form>
    </div>

    <div class="space-y-4">
        <h2 class="font-extrabold text-lg">Daftar Paket ({{ $packages->count() }})</h2>
        @forelse($packages as $package)
        <div class="bg-white rounded-2xl border p-5 space-y-4">
            <div class="flex flex-wrap justify-between gap-3">
                <div><h3 class="font-extrabold">{{ $package->name }}</h3><p class="text-xs text-gray-500">{{ $package->items->map(fn($i) => ($i->equipment->name ?? 'Alat') . ' × ' . $i->qty)->join(', ') }}</p></div>
                <div class="text-right text-sm font-bold">Rp{{ number_format($package->daily_rate,0,',','.') }}/hari <span class="block text-xs {{ $package->is_active ? 'text-emerald-600' : 'text-gray-400' }}">{{ $package->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
            </div>
            <details><summary class="cursor-pointer text-sm font-bold text-forest-700">Edit paket</summary>
                <form method="POST" action="{{ route('staff.packages.update', $package->id) }}" class="mt-4 space-y-3">
                    @csrf @method('PUT')
                    <div class="grid md:grid-cols-2 gap-3">
                        <input name="name" required value="{{ $package->name }}" class="border rounded-xl p-3 text-sm">
                        <input name="image_url" value="{{ $package->image_url }}" placeholder="URL gambar" class="border rounded-xl p-3 text-sm">
                        <input name="daily_rate" type="number" min="0" required value="{{ $package->daily_rate }}" class="border rounded-xl p-3 text-sm">
                        <input name="deposit" type="number" min="0" required value="{{ $package->deposit }}" class="border rounded-xl p-3 text-sm">
                    </div>
                    <textarea name="description" required rows="2" class="border rounded-xl p-3 w-full text-sm">{{ $package->description }}</textarea>
                    @php($currentItems = $package->items->keyBy('equipment_id'))
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-2">
                        @foreach($equipments as $equipment)
                        <label class="border rounded-xl p-3 flex items-center justify-between gap-2 text-sm"><span>{{ $equipment->name }}</span><input type="number" name="items[{{ $equipment->id }}]" min="0" max="99" value="{{ $currentItems->get($equipment->id)->qty ?? 0 }}" class="w-16 border rounded-lg p-1 text-center"></label>
                        @endforeach
                    </div>
                    <label class="text-sm"><input type="checkbox" name="is_active" value="1" {{ $package->is_active ? 'checked' : '' }}> Aktif</label>
                    <button class="px-4 py-2 rounded-lg bg-forest-700 text-white text-sm font-bold">Simpan Perubahan</button>
                </form>
            </details>
            <form method="POST" action="{{ route('staff.packages.destroy', $package->id) }}" onsubmit="return confirm('Hapus paket ini?')">@csrf @method('DELETE')<button class="text-xs font-bold text-red-600">Hapus Paket</button></form>
        </div>
        @empty <div class="bg-white rounded-2xl border p-6 text-sm text-gray-500">Belum ada paket.</div> @endforelse
    </div>
</div>
@endsection
'@

# 3) Maintenance queue and controller.
Save-TextFile 'app/Http/Controllers/Staff/StaffMaintenanceController.php' @'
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
'@

Save-TextFile 'resources/views/staff/maintenance/index.blade.php' @'
@extends('layouts.staff')
@section('title', 'Antrean Perawatan Alat - RimbaRent')
@section('page_title', 'Antrean Perawatan Alat')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border p-6">
        <h2 class="font-extrabold text-lg mb-1">Laporkan Alat Rusak / Perlu Servis</h2>
        <p class="text-xs text-gray-500 mb-4">Unit berstatus menunggu atau sedang diperbaiki otomatis tidak dihitung sebagai stok tersedia untuk reservasi.</p>
        <form method="POST" action="{{ route('staff.maintenance.store') }}" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-3">
            @csrf
            <select name="equipment_id" required class="border rounded-xl p-3 text-sm"><option value="">Pilih alat</option>@foreach($equipments as $equipment)<option value="{{ $equipment->id }}">{{ $equipment->name }} (stok {{ $equipment->total_stock }})</option>@endforeach</select>
            <input type="number" name="quantity" min="1" required placeholder="Jumlah unit" class="border rounded-xl p-3 text-sm">
            <textarea name="reason" required placeholder="Jelaskan kerusakan / kebutuhan servis" rows="2" class="border rounded-xl p-3 text-sm md:col-span-2"></textarea>
            <input type="file" name="photo" accept="image/*" class="border rounded-xl p-3 text-sm md:col-span-2">
            <button class="px-5 py-3 rounded-xl bg-forest-700 text-white font-bold text-sm md:col-span-2">Masukkan ke Antrean</button>
        </form>
    </div>
    <div class="bg-white rounded-2xl border overflow-hidden">
        <div class="p-5 border-b"><h2 class="font-extrabold">Daftar Perawatan</h2></div>
        @forelse($records as $record)
        <div class="p-5 border-b last:border-0 grid lg:grid-cols-[1fr_260px] gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2"><b>{{ $record->equipment->name }}</b><span class="text-xs rounded-full px-2 py-1 bg-amber-50 text-amber-800">{{ $record->status }}</span><span class="text-xs text-gray-500">{{ $record->quantity }} unit</span></div>
                <p class="text-sm text-gray-600">{{ $record->reason }}</p>
                <p class="text-xs text-gray-400">Dilaporkan {{ $record->created_at->format('d/m/Y H:i') }} oleh {{ $record->reporter->name ?? 'Staff' }}</p>
                @if($record->photo_path)<a target="_blank" class="text-xs text-forest-700 underline" href="{{ \Illuminate\Support\Facades\Storage::url($record->photo_path) }}">Lihat foto bukti</a>@endif
                @if($record->resolution_note)<p class="text-xs text-emerald-700">Catatan penyelesaian: {{ $record->resolution_note }}</p>@endif
            </div>
            <form method="POST" action="{{ route('staff.maintenance.update', $record->id) }}" class="space-y-2">
                @csrf @method('PATCH')
                <select name="status" class="w-full border rounded-lg p-2 text-xs"><option value="PENDING" {{ $record->status==='PENDING'?'selected':'' }}>Menunggu</option><option value="IN_PROGRESS" {{ $record->status==='IN_PROGRESS'?'selected':'' }}>Sedang diperbaiki</option><option value="RESOLVED" {{ $record->status==='RESOLVED'?'selected':'' }}>Selesai / kembali ke stok</option></select>
                <input name="resolution_note" value="{{ $record->resolution_note }}" placeholder="Catatan servis" class="w-full border rounded-lg p-2 text-xs">
                <button class="w-full rounded-lg bg-forest-700 text-white p-2 text-xs font-bold">Perbarui Status</button>
            </form>
        </div>
        @empty <p class="p-6 text-sm text-gray-500">Belum ada laporan perawatan.</p> @endforelse
        <div class="p-4">{{ $records->links() }}</div>
    </div>
</div>
@endsection
'@

# 4) Payment proof submission, staff verification, and printable invoice.
Save-TextFile 'app/Http/Controllers/Public/PaymentProofController.php' @'
<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingAccessService;
use Illuminate\Http\Request;

class PaymentProofController extends Controller
{
    public function store(Request $request, string $code, BookingAccessService $bookingAccess)
    {
        $booking = Booking::where('code', $code)->firstOrFail();
        if (!$bookingAccess->canView($booking)) {
            return redirect()->route('check-booking.index')->with('error', 'Buka booking dengan kode dan data pemesan terlebih dahulu.');
        }
        if ($booking->status !== 'PENDING_PAYMENT' || ($booking->expires_at && $booking->expires_at->isPast())) {
            return back()->with('error', 'Batas pembayaran booking ini sudah berakhir atau statusnya bukan menunggu pembayaran.');
        }
        $data = $request->validate([
            'payment_method' => 'required|in:TRANSFER,QRIS',
            'proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
        $path = $request->file('proof')->store('payment-proofs', 'public');
        $booking->forceFill(['payment_method' => $data['payment_method'], 'payment_proof_path' => $path])->save();
        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Status akan berubah setelah diverifikasi staff.');
    }
}
'@

Save-TextFile 'app/Http/Controllers/Staff/StaffPaymentController.php' @'
<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StaffPaymentController extends Controller
{
    public function index()
    {
        $bookings = Booking::whereNotNull('payment_proof_path')
            ->where('payment_status', 'UNPAID')->latest()->paginate(20);
        return view('staff.payments.index', compact('bookings'));
    }

    public function approve(string $code)
    {
        try {
            $booking = DB::transaction(function () use ($code) {
                $booking = Booking::where('code', $code)->lockForUpdate()->firstOrFail();
                if (!$booking->payment_proof_path || $booking->status !== 'PENDING_PAYMENT' || $booking->payment_status !== 'UNPAID') {
                    throw new \RuntimeException('Bukti pembayaran belum tersedia atau booking tidak lagi menunggu verifikasi.');
                }
                if ($booking->expires_at && $booking->expires_at->isPast()) {
                    throw new \RuntimeException('Booking sudah melewati batas pembayaran.');
                }
                $booking->forceFill([
                    'status' => 'CONFIRMED', 'payment_status' => 'PAID',
                    'paid_at' => now(), 'payment_verified_at' => now(),
                ])->save();
                ActivityLog::create([
                    'id' => (string) Str::uuid(), 'actor_id' => Auth::id(),
                    'action' => 'PAYMENT_VERIFIED', 'entity' => 'Booking', 'entity_id' => $booking->id,
                    'detail' => "Memverifikasi pembayaran booking {$booking->code} melalui {$booking->payment_method}.",
                ]);
                return $booking;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
        return back()->with('success', "Pembayaran {$booking->code} terverifikasi dan booking dikonfirmasi.");
    }
}
'@

Save-TextFile 'app/Http/Controllers/Staff/StaffInvoiceController.php' @'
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
'@

Save-TextFile 'resources/views/staff/payments/index.blade.php' @'
@extends('layouts.staff')
@section('title', 'Verifikasi Pembayaran - RimbaRent')
@section('page_title', 'Verifikasi Pembayaran')
@section('content')
<div class="bg-white rounded-2xl border overflow-hidden">
    <div class="p-5 border-b"><h2 class="font-extrabold">Bukti Pembayaran Menunggu Verifikasi</h2><p class="text-xs text-gray-500 mt-1">Pastikan nominal dan tujuan transfer sesuai sebelum menyetujui transaksi.</p></div>
    @forelse($bookings as $booking)
    <div class="p-5 border-b last:border-0 grid lg:grid-cols-[1fr_280px] gap-4">
        <div class="space-y-1 text-sm"><b>{{ $booking->code }} — {{ $booking->contact_name }}</b><p class="text-xs text-gray-500">{{ $booking->contact_email }} · {{ $booking->contact_phone }}</p><p>Metode: <b>{{ $booking->payment_method }}</b></p><p>Total: <b class="text-forest-700">Rp{{ number_format($booking->total_price,0,',','.') }}</b></p><p class="text-xs text-gray-400">Dikirim {{ $booking->updated_at->format('d/m/Y H:i') }}</p></div>
        <div class="space-y-2"><a href="{{ \Illuminate\Support\Facades\Storage::url($booking->payment_proof_path) }}" target="_blank" class="block text-center rounded-xl border p-3 text-sm font-bold text-forest-700">Buka Bukti Pembayaran</a><form method="POST" action="{{ route('staff.payments.approve', $booking->code) }}" onsubmit="return confirm('Sudah memeriksa bukti dan nominal pembayaran?')">@csrf<button class="w-full rounded-xl bg-forest-700 text-white p-3 text-sm font-bold">Verifikasi & Konfirmasi Booking</button></form></div>
    </div>
    @empty <p class="p-6 text-sm text-gray-500">Tidak ada pembayaran yang menunggu verifikasi.</p> @endforelse
    <div class="p-4">{{ $bookings->links() }}</div>
</div>
@endsection
'@

Save-TextFile 'resources/views/staff/invoices/show.blade.php' @'
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Invoice {{ $booking->code }} - RimbaRent</title>
<style>
body{font-family:Arial,sans-serif;color:#1f2937;background:#f3f4f6;margin:0;padding:30px}.sheet{max-width:800px;margin:auto;background:white;padding:42px;border:1px solid #e5e7eb}.top{display:flex;justify-content:space-between;border-bottom:3px solid #2f5d3a;padding-bottom:18px}.brand{font-size:27px;font-weight:800;color:#2f5d3a}.muted{color:#6b7280;font-size:12px}.row{display:flex;justify-content:space-between;gap:20px;padding:8px 0;border-bottom:1px solid #eee}table{width:100%;border-collapse:collapse;margin-top:24px;font-size:13px}th,td{padding:11px;border-bottom:1px solid #e5e7eb;text-align:left}th{background:#f8fafc}.right{text-align:right}.total{font-size:18px;font-weight:800;color:#2f5d3a}.actions{text-align:center;margin:20px}.actions button{background:#2f5d3a;color:#fff;padding:12px 20px;border:0;border-radius:8px;font-weight:bold;cursor:pointer}@media print{body{background:white;padding:0}.sheet{border:0;padding:20px}.actions{display:none}}
</style></head><body><div class="actions"><button onclick="window.print()">Cetak / Simpan sebagai PDF</button></div><main class="sheet">
<div class="top"><div><div class="brand">RimbaRent</div><div class="muted">Rental Perlengkapan Outdoor</div><div class="muted">INVOICE PEMESANAN SEWA</div></div><div class="right"><b>INVOICE</b><div>{{ $booking->code }}</div><div class="muted">{{ $booking->created_at->format('d M Y') }}</div></div></div>
<h3>Informasi Penyewa</h3><div class="row"><span>Nama</span><b>{{ $booking->contact_name }}</b></div><div class="row"><span>Email / Telepon</span><b>{{ $booking->contact_email }} / {{ $booking->contact_phone }}</b></div><div class="row"><span>Periode Sewa</span><b>{{ $booking->start_date->format('d/m/Y') }} – {{ $booking->end_date->format('d/m/Y') }} ({{ $booking->days }} hari)</b></div><div class="row"><span>Status Pembayaran</span><b>{{ $booking->payment_status }}</b></div>
<table><thead><tr><th>Perlengkapan</th><th class="right">Jumlah</th><th class="right">Tarif/Hari</th></tr></thead><tbody>@foreach($booking->items as $item)<tr><td>{{ $item->equipment->name ?? 'Perlengkapan' }}</td><td class="right">{{ $item->qty }}</td><td class="right">{{ $item->unit_price ? 'Rp'.number_format($item->unit_price,0,',','.') : 'Termasuk paket' }}</td></tr>@endforeach</tbody></table>
<div style="max-width:360px;margin:22px 0 0 auto"><div class="row"><span>Subtotal sewa</span><b>Rp{{ number_format($booking->subtotal,0,',','.') }}</b></div><div class="row"><span>Deposit</span><b>Rp{{ number_format($booking->deposit,0,',','.') }}</b></div><div class="row"><span>Proteksi</span><b>Rp{{ number_format($booking->protection_fee,0,',','.') }}</b></div><div class="row total"><span>Total</span><span>Rp{{ number_format($booking->total_price,0,',','.') }}</span></div></div>
<p class="muted" style="margin-top:40px">Invoice dibuat oleh sistem RimbaRent. Simpan dokumen ini sebagai bukti transaksi. Invoice ini merupakan dokumen transaksi untuk keperluan administrasi penyewaan.</p>
</main></body></html>
'@

# 5) CSV export controller.
Save-TextFile 'app/Http/Controllers/Staff/StaffReportExportController.php' @'
<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StaffReportExportController extends Controller
{
    public function export(Request $request): StreamedResponse
    {
        $days = (int) $request->query('periode', 30);
        if (!in_array($days, [7, 30, 90], true)) $days = 30;
        $from = now('Asia/Jakarta')->subDays($days - 1)->startOfDay();
        $to = now('Asia/Jakarta')->endOfDay();
        $bookings = Booking::with('package')->whereBetween('created_at', [$from, $to])->orderBy('created_at')->get();
        $filename = 'laporan-rimbarent-' . $days . 'hari-' . now('Asia/Jakarta')->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($bookings) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Booking', 'Nama Pemesan', 'Email', 'Telepon', 'Paket', 'Tanggal Mulai', 'Tanggal Selesai', 'Hari', 'Subtotal', 'Deposit', 'Proteksi', 'Total', 'Status Booking', 'Status Pembayaran', 'Dibuat']);
            foreach ($bookings as $booking) {
                fputcsv($out, [
                    $booking->code, $booking->contact_name, $booking->contact_email, $booking->contact_phone,
                    $booking->package->name ?? 'Item Custom', $booking->start_date->format('Y-m-d'),
                    $booking->end_date->format('Y-m-d'), $booking->days, $booking->subtotal, $booking->deposit,
                    $booking->protection_fee, $booking->total_price, $booking->status, $booking->payment_status,
                    $booking->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
'@

# 6) Update stock logic so equipment in active maintenance is not bookable.
Replace-TextOnce 'app/Services/StockService.php' "use App\Models\BookingItem;" "use App\Models\BookingItem;`r`nuse App\Models\EquipmentMaintenance;"
$oldText = @'
        $available = max(0, $equipment->total_stock - $usedStock);
'@
$newText = @'
        $maintenanceStock = (int) EquipmentMaintenance::where('equipment_id', $equipmentId)
            ->whereIn('status', ['PENDING', 'IN_PROGRESS'])
            ->sum('quantity');
        $available = max(0, $equipment->total_stock - $usedStock - $maintenanceStock);
'@
Replace-TextOnce 'app/Services/StockService.php' $oldText $newText
$oldText = @'
            'used_stock' => (int) $usedStock,
'@
$newText = @'
            'used_stock' => (int) $usedStock,
            'maintenance_stock' => (int) ($maintenanceStock ?? 0),
'@
Replace-TextOnce 'app/Services/StockService.php' $oldText $newText

# 7) Inspection photo upload.
Replace-TextOnce 'app/Http/Controllers/Staff/StaffInspectionController.php' "use App\Models\Booking;" "use App\Models\Booking;`r`nuse App\Models\BookingItem;"
Replace-TextOnce 'app/Http/Controllers/Staff/StaffInspectionController.php' "            'items.*.note' => 'nullable|string'," "            'items.*.note' => 'nullable|string',`r`n            'items.*.evidence_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',"
$oldText = @'
        try {
            $result = $this->inspectionService->inspectReturnedBooking(
'@
$newText = @'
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
'@
Replace-TextOnce 'app/Http/Controllers/Staff/StaffInspectionController.php' $oldText $newText
Replace-TextOnce 'resources/views/staff/inspections/show.blade.php' '<form action="{{ route(''staff.inspections.submit'', $booking->code) }}" method="POST" id="inspection-form" class="space-y-6">' '<form action="{{ route(''staff.inspections.submit'', $booking->code) }}" method="POST" enctype="multipart/form-data" id="inspection-form" class="space-y-6">'
$oldText = @'
                                       placeholder="Contoh: Bersih lengkap / Sobek 5cm / Patah pasak 2pcs" 
                                       class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500 transition">
                            </div>
'@
$newText = @'
                                       placeholder="Contoh: Bersih lengkap / Sobek 5cm / Patah pasak 2pcs" 
                                       class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs text-gray-800 focus:ring-2 focus:ring-forest-500 focus:border-forest-500 transition">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Foto Bukti Kondisi (opsional, maks. 5 MB)</label>
                                <input type="file" name="items[{{ $idx }}][evidence_file]" accept="image/jpeg,image/png,image/webp" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs">
                            </div>
'@
Replace-TextOnce 'resources/views/staff/inspections/show.blade.php' $oldText $newText

# 8) Identity verification before the pickup action.
Replace-TextOnce 'app/Http/Controllers/Staff/StaffBookingController.php' '    public function markPickedUp(string $code)' @'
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
'@
$oldText = @'
        if ($booking->status !== 'CONFIRMED') {
            return back()->with('error', 'Hanya booking berstatus CONFIRMED yang dapat ditandai Diambil.');
        }
'@
$newText = @'
        if ($booking->status !== 'CONFIRMED') {
            return back()->with('error', 'Hanya booking berstatus CONFIRMED yang dapat ditandai Diambil.');
        }
        if (!$booking->identity_verified) {
            return back()->with('error', 'Cocokkan KTP asli penyewa dan catat verifikasi identitas sebelum menyerahkan alat.');
        }
'@
Replace-TextOnce 'app/Http/Controllers/Staff/StaffBookingController.php' $oldText $newText
Replace-TextOnce 'resources/views/staff/bookings/show.blade.php' '        <div class="flex flex-wrap gap-2">' @'
        @if($booking->status === 'CONFIRMED' && !$booking->identity_verified)
            <form method="POST" action="{{ route('staff.bookings.verify-identity', $booking->code) }}" class="w-full rounded-xl bg-amber-50 border border-amber-200 p-3 space-y-2">
                @csrf
                <label class="flex items-start gap-2 text-xs font-bold text-amber-900"><input type="checkbox" name="identity_verified" value="1" required class="mt-0.5"> Saya sudah mencocokkan penyewa dengan KTP asli yang ditunjukkan langsung.</label>
                <input name="identity_verification_note" placeholder="Catatan verifikasi (opsional, jangan tulis NIK lengkap)" class="w-full border rounded-lg p-2 text-xs">
                <button class="px-3 py-2 rounded-lg bg-amber-600 text-white text-xs font-bold">Catat Verifikasi Identitas</button>
                @if($booking->identity_verified)<span class="text-xs text-emerald-700 font-bold">Identitas sudah diverifikasi.</span>@endif
            </form>
        @elseif($booking->identity_verified)
            <span class="text-xs font-bold text-emerald-700">Identitas penyewa sudah diverifikasi.</span>
        @endif
        <div class="flex flex-wrap gap-2">
'@
$oldText = @'
            <a href="{{ route('check-booking.index') }}?code={{ $booking->code }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs hover:bg-gray-50">
                Lihat Cetak Tiket & QR
            </a>
'@
$newText = @'
            <a href="{{ route('check-booking.index') }}?code={{ $booking->code }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-bold text-xs hover:bg-gray-50">
                Lihat Cetak Tiket & QR
            </a>
            <a href="{{ route('staff.bookings.invoice', $booking->code) }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-forest-300 text-forest-700 font-bold text-xs hover:bg-forest-50">Cetak Invoice</a>
'@
Replace-TextOnce 'resources/views/staff/bookings/show.blade.php' $oldText $newText

# 9) Replace the pending-payment panel using stable surrounding Blade directives.
Replace-TextBetweenOnce 'resources/views/public/reservation/success.blade.php' '            @if($isPending)' '            @elseif($canPrintCard)' @'
                @if($booking->payment_proof_path)
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold">Bukti pembayaran sudah dikirim melalui {{ $booking->payment_method }} dan sedang menunggu verifikasi staff.</div>
                @else
                    <form method="POST" enctype="multipart/form-data" action="{{ route('reservation.payment-proof', $booking->code) }}" class="text-left rounded-2xl border border-gray-200 p-4 space-y-3">
                        @csrf
                        <p class="text-sm font-extrabold text-gray-900">Kirim Bukti Pembayaran</p>
                        <label class="block text-xs font-bold text-gray-700">Metode pembayaran</label>
                        <select name="payment_method" required class="w-full rounded-xl border border-gray-300 p-3 text-sm"><option value="">Pilih metode</option><option value="TRANSFER">Transfer Bank</option><option value="QRIS">QRIS</option></select>
                        <label class="block text-xs font-bold text-gray-700">Foto bukti transfer / pembayaran (JPG/PNG, maks. 5 MB)</label>
                        <input type="file" name="proof" accept="image/jpeg,image/png,image/webp" required class="w-full rounded-xl border border-gray-300 p-3 text-xs">
                        <button type="submit" class="w-full py-4 rounded-2xl bg-forest-600 hover:bg-forest-700 text-white font-extrabold text-sm">Kirim Bukti untuk Diverifikasi</button>
                    </form>
                @endif
'@

# 10) Route registrations and navigation links.
Replace-TextOnce 'routes/web.php' 'use App\Http\Controllers\Public\CheckBookingController;' @'
use App\Http\Controllers\Public\CheckBookingController;
use App\Http\Controllers\Public\PaymentProofController;
'@
Replace-TextOnce 'routes/web.php' 'use App\Http\Controllers\Staff\StaffReportController;' @'
use App\Http\Controllers\Staff\StaffReportController;
use App\Http\Controllers\Staff\StaffPackageController;
use App\Http\Controllers\Staff\StaffMaintenanceController;
use App\Http\Controllers\Staff\StaffPaymentController;
use App\Http\Controllers\Staff\StaffInvoiceController;
use App\Http\Controllers\Staff\StaffReportExportController;
'@
Replace-TextOnce 'routes/web.php' "Route::post('/reservasi/sukses/{code}/pay', [ReservationController::class, 'payDummy'])->name('reservation.pay');" "Route::post('/reservasi/sukses/{code}/bukti-bayar', [PaymentProofController::class, 'store'])->name('reservation.payment-proof');"
Replace-TextOnce 'routes/web.php' "    Route::get('/laporan', [StaffReportController::class, 'index'])->name('reports.index');" @'
    Route::get('/paket', [StaffPackageController::class, 'index'])->name('packages.index');
    Route::post('/paket', [StaffPackageController::class, 'store'])->name('packages.store');
    Route::put('/paket/{id}', [StaffPackageController::class, 'update'])->name('packages.update');
    Route::delete('/paket/{id}', [StaffPackageController::class, 'destroy'])->name('packages.destroy');

    Route::get('/perawatan', [StaffMaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/perawatan', [StaffMaintenanceController::class, 'store'])->name('maintenance.store');
    Route::patch('/perawatan/{id}', [StaffMaintenanceController::class, 'update'])->name('maintenance.update');

    Route::get('/pembayaran', [StaffPaymentController::class, 'index'])->name('payments.index');
    Route::post('/pembayaran/{code}/verifikasi', [StaffPaymentController::class, 'approve'])->name('payments.approve');
    Route::get('/transaksi/{code}/invoice', [StaffInvoiceController::class, 'show'])->name('bookings.invoice');
    Route::post('/transaksi/{code}/verifikasi-identitas', [StaffBookingController::class, 'verifyIdentity'])->name('bookings.verify-identity');
    Route::get('/laporan/export', [StaffReportExportController::class, 'export'])->name('reports.export');
    Route::get('/laporan', [StaffReportController::class, 'index'])->name('reports.index');
'@
Replace-TextOnce 'resources/views/layouts/staff.blade.php' @'
                Artikel & Edukasi
            </a>
'@ @'
                Artikel & Edukasi
            </a>
            <a href="{{ route('staff.packages.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.packages.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">Kelola Paket</a>
            <a href="{{ route('staff.maintenance.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.maintenance.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">Antrean Perawatan</a>
            <a href="{{ route('staff.payments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.payments.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">Verifikasi Pembayaran</a>
'@
Replace-TextOnce 'resources/views/layouts/staff.blade.php' 'text-cream-200">Artikel</a>' @'
text-cream-200">Artikel</a>
                    <a href="{{ route('staff.packages.index') }}" class="block py-2 text-cream-200">Kelola Paket</a>
                    <a href="{{ route('staff.maintenance.index') }}" class="block py-2 text-cream-200">Perawatan Alat</a>
                    <a href="{{ route('staff.payments.index') }}" class="block py-2 text-cream-200">Verifikasi Pembayaran</a>
'@
Replace-TextOnce 'resources/views/staff/reports/index.blade.php' '    <!-- Charts Row 1: Line Chart & Doughnut Chart -->' @'
    <div class="flex justify-end"><a href="{{ route('staff.reports.export', ['periode' => $days]) }}" class="inline-flex px-4 py-2 rounded-xl bg-forest-700 text-white text-xs font-bold">Unduh Laporan Excel (CSV)</a></div>

    <!-- Charts Row 1: Line Chart & Doughnut Chart -->
'@

Commit-StagedFiles

Write-Host ''
Write-Host 'Patch RimbaRent berhasil dipasang.' -ForegroundColor Green
Write-Host "Backup file lama: $backupRoot" -ForegroundColor Cyan
Write-Host 'Langkah berikutnya:' -ForegroundColor Cyan
Write-Host '  1. php artisan storage:link'
Write-Host '  2. php artisan migrate'
Write-Host '  3. php artisan route:list --path=staff'
Write-Host '  4. php artisan test'
Write-Host ''
Write-Host 'Catatan: invoice dibuat sebagai halaman cetak yang dapat disimpan ke PDF melalui dialog Print browser.' -ForegroundColor Yellow
