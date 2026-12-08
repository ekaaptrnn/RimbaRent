$ErrorActionPreference = 'Stop'

if (-not (Test-Path '.\artisan')) {
    throw 'Jalankan script dari folder utama proyek rimbarenttes-test (folder yang berisi artisan).'
}

$source = Join-Path $PSScriptRoot 'StaffBookingController.php'
$target = Join-Path (Get-Location) 'app\Http\Controllers\Staff\StaffBookingController.php'

if (-not (Test-Path $source)) { throw 'StaffBookingController.php pengganti tidak ditemukan di folder script.' }
if (-not (Test-Path $target)) { throw 'Controller target tidak ditemukan di proyek.' }

$content = [System.IO.File]::ReadAllText($source)
$verifyCount = ([regex]::Matches($content, 'public function verifyIdentity\s*\(')).Count
$pickupCount = ([regex]::Matches($content, 'public function markPickedUp\s*\(')).Count
$guardCount = ([regex]::Matches($content, 'if\s*\(!\$booking->identity_verified\)')).Count

if ($verifyCount -ne 1 -or $pickupCount -ne 1 -or $guardCount -ne 1) {
    throw "File pengganti tidak lolos validasi (verifyIdentity=$verifyCount, markPickedUp=$pickupCount, identityGuard=$guardCount). Tidak ada file diubah."
}

$backupDir = Join-Path (Get-Location) ('.rimbarent-controller-backup-' + (Get-Date -Format 'yyyyMMdd-HHmmss'))
New-Item -ItemType Directory -Path $backupDir | Out-Null
Copy-Item -LiteralPath $target -Destination (Join-Path $backupDir 'StaffBookingController.php') -Force

try {
    Copy-Item -LiteralPath $source -Destination $target -Force
    & php -l $target
    if ($LASTEXITCODE -ne 0) { throw 'PHP syntax check gagal.' }
    Write-Host 'Controller berhasil diperbaiki. Backup lama:' $backupDir -ForegroundColor Green
} catch {
    Copy-Item -LiteralPath (Join-Path $backupDir 'StaffBookingController.php') -Destination $target -Force
    throw "Perbaikan gagal; file lama sudah dipulihkan dari backup. Detail: $($_.Exception.Message)"
}
