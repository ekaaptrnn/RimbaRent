$ErrorActionPreference = 'Stop'
if (-not (Test-Path '.\artisan')) {
    throw 'Jalankan dari folder utama rimbarenttes-test (folder yang berisi artisan).'
}

$modified = @(
    'app\Services\StockService.php',
    'app\Http\Controllers\Staff\StaffInspectionController.php',
    'resources\views\staff\inspections\show.blade.php',
    'app\Http\Controllers\Staff\StaffBookingController.php',
    'resources\views\staff\bookings\show.blade.php'
)
$newFiles = @(
    'database\migrations\2026_12_08_000001_add_pending_rimbarent_features.php',
    'app\Models\EquipmentMaintenance.php',
    'app\Http\Controllers\Staff\StaffPackageController.php',
    'resources\views\staff\packages\index.blade.php',
    'app\Http\Controllers\Staff\StaffMaintenanceController.php',
    'resources\views\staff\maintenance\index.blade.php',
    'app\Http\Controllers\Public\PaymentProofController.php',
    'app\Http\Controllers\Staff\StaffPaymentController.php',
    'app\Http\Controllers\Staff\StaffInvoiceController.php',
    'resources\views\staff\payments\index.blade.php',
    'resources\views\staff\invoices\show.blade.php',
    'app\Http\Controllers\Staff\StaffReportExportController.php'
)

$backupDirs = Get-ChildItem -Force -Directory -Filter '.rimbarent-backup-*' | Sort-Object LastWriteTime -Descending
$backup = $null
foreach ($candidate in $backupDirs) {
    $allExist = $true
    foreach ($file in $modified) {
        if (-not (Test-Path (Join-Path $candidate.FullName $file))) { $allExist = $false; break }
    }
    if ($allExist) { $backup = $candidate; break }
}
if (-not $backup) {
    throw 'Tidak ditemukan backup lengkap untuk kelima file yang berubah. Tidak ada file yang diubah. Kirim daftar folder .rimbarent-backup-*.'
}

Write-Host "Backup yang dipakai: $($backup.Name)" -ForegroundColor Cyan
foreach ($file in $modified) {
    Copy-Item -LiteralPath (Join-Path $backup.FullName $file) -Destination (Join-Path (Get-Location) $file) -Force
}
foreach ($file in $newFiles) {
    $full = Join-Path (Get-Location) $file
    if (Test-Path $full) { Remove-Item -LiteralPath $full -Force }
}
Write-Host 'Pemulihan selesai. Lima file lama dikembalikan dan dua belas file baru yang belum terpasang dihapus.' -ForegroundColor Green
Write-Host 'Folder backup sengaja dibiarkan. Jangan dihapus dulu.' -ForegroundColor Yellow
