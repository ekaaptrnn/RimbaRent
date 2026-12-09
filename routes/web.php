<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\CatalogController;
use App\Http\Controllers\Public\PackageController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\ReservationController;
use App\Http\Controllers\Public\CheckBookingController;
use App\Http\Controllers\Public\PaymentProofController;

// Auth Controllers
use App\Http\Controllers\Auth\AuthController;

// User Controllers
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\UserBookingController;

// Staff Controllers
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Staff\StaffBookingController;
use App\Http\Controllers\Staff\StaffCancelController;
use App\Http\Controllers\Staff\StaffInspectionController;
use App\Http\Controllers\Staff\StaffEquipmentController;
use App\Http\Controllers\Staff\StaffArticleController;
use App\Http\Controllers\Staff\StaffReportController;
use App\Http\Controllers\Staff\StaffPackageController;
use App\Http\Controllers\Staff\StaffMaintenanceController;
use App\Http\Controllers\Staff\StaffPaymentController;
use App\Http\Controllers\Staff\StaffInvoiceController;
use App\Http\Controllers\Staff\StaffReportExportController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminLogController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{id}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/katalog/{id}/ketersediaan', [CatalogController::class, 'availability'])->name('catalog.availability');

Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');

Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/reservasi', [ReservationController::class, 'index'])->name('reservation.index');
Route::get('/reservasi/ketersediaan', [ReservationController::class, 'availability'])->name('reservation.availability');
Route::post('/reservasi/quote', [ReservationController::class, 'quote'])->name('reservation.quote');
Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservation.store');
Route::get('/reservasi/sukses/{code}', [ReservationController::class, 'success'])->name('reservation.success');
Route::post('/reservasi/sukses/{code}/bukti-bayar', [PaymentProofController::class, 'store'])->name('reservation.payment-proof');

Route::get('/cek-booking', [CheckBookingController::class, 'index'])->name('check-booking.index');
// Dibatasi 10 percobaan per menit agar kode booking tidak bisa ditebak dengan brute force
Route::post('/cek-booking', [CheckBookingController::class, 'check'])->middleware('throttle:10,1')->name('check-booking.check');
Route::get('/cek-booking/{code}', [CheckBookingController::class, 'show'])->name('check-booking.show');
Route::get('/cek-booking/{code}/kartu', [CheckBookingController::class, 'card'])->name('check-booking.card');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| User Profile Area (Role: USER)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:USER'])->prefix('profil')->name('user.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('profile');
    Route::post('/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/password', [ProfileController::class, 'changePassword'])->name('password.update');

    Route::get('/riwayat', [UserBookingController::class, 'history'])->name('bookings.history');
    Route::get('/booking/{code}', [UserBookingController::class, 'show'])->name('bookings.show');
    Route::post('/booking/{code}/cancel', [UserBookingController::class, 'submitCancel'])->name('bookings.cancel');
});

/*
|--------------------------------------------------------------------------
| Staff & Admin Panel (Role: STAFF, ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:STAFF,ADMIN'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/', [StaffDashboardController::class, 'index'])->name('dashboard');

    Route::get('/transaksi', [StaffBookingController::class, 'index'])->name('bookings.index');
    Route::get('/transaksi/{code}', [StaffBookingController::class, 'show'])->name('bookings.show');
    Route::post('/transaksi/{code}/pickup', [StaffBookingController::class, 'markPickedUp'])->name('bookings.pickup');
    Route::post('/transaksi/{code}/return', [StaffBookingController::class, 'markReturned'])->name('bookings.return');

    Route::get('/pembatalan', [StaffCancelController::class, 'index'])->name('cancels.index');
    Route::post('/pembatalan/{id}/decide', [StaffCancelController::class, 'decide'])->name('cancels.decide');

    Route::get('/inspeksi', [StaffInspectionController::class, 'index'])->name('inspections.index');
    Route::get('/inspeksi/{code}', [StaffInspectionController::class, 'show'])->name('inspections.show');
    Route::post('/inspeksi/{code}/submit', [StaffInspectionController::class, 'submit'])->name('inspections.submit');

    Route::get('/alat', [StaffEquipmentController::class, 'index'])->name('equipments.index');
    Route::post('/alat', [StaffEquipmentController::class, 'store'])->name('equipments.store');
    Route::put('/alat/{id}', [StaffEquipmentController::class, 'update'])->name('equipments.update');
    Route::delete('/alat/{id}', [StaffEquipmentController::class, 'destroy'])->name('equipments.destroy');
    Route::post('/kategori', [StaffEquipmentController::class, 'storeCategory'])->name('categories.store');

    Route::get('/artikel', [StaffArticleController::class, 'index'])->name('articles.index');
    Route::get('/artikel/buat', [StaffArticleController::class, 'create'])->name('articles.create');
    Route::post('/artikel', [StaffArticleController::class, 'store'])->name('articles.store');
    Route::get('/artikel/{id}/edit', [StaffArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/artikel/{id}', [StaffArticleController::class, 'update'])->name('articles.update');
    Route::delete('/artikel/{id}', [StaffArticleController::class, 'destroy'])->name('articles.destroy');

    Route::get('/paket', [StaffPackageController::class, 'index'])->name('packages.index');
    Route::post('/paket', [StaffPackageController::class, 'store'])->name('packages.store');
    Route::put('/paket/{id}', [StaffPackageController::class, 'update'])->name('packages.update');
    Route::delete('/paket/{id}', [StaffPackageController::class, 'destroy'])->name('packages.destroy');

    Route::get('/perawatan', [StaffMaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/perawatan', [StaffMaintenanceController::class, 'store'])->name('maintenance.store');
    Route::patch('/perawatan/{id}', [StaffMaintenanceController::class, 'update'])->name('maintenance.update');

    Route::get('/pembayaran', [StaffPaymentController::class, 'index'])->name('payments.index');
    Route::get('/pembayaran/{code}/bukti', [StaffPaymentController::class, 'proof'])->name('payments.proof');
    Route::post('/pembayaran/{code}/verifikasi', [StaffPaymentController::class, 'approve'])->name('payments.approve');
    Route::get('/transaksi/{code}/invoice', [StaffInvoiceController::class, 'show'])->name('bookings.invoice');
    Route::post('/transaksi/{code}/verifikasi-identitas', [StaffBookingController::class, 'verifyIdentity'])->name('bookings.verify-identity');
    Route::get('/laporan/export', [StaffReportExportController::class, 'export'])->name('reports.export');
    Route::get('/laporan', [StaffReportController::class, 'index'])->name('reports.index');
});

/*
|--------------------------------------------------------------------------
| Admin Only Area (Role: ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
    Route::patch('/pengguna/{id}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::delete('/pengguna/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/log', [AdminLogController::class, 'index'])->name('logs.index');
});
