<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SchoolSubmissionController as AdminSchoolSubmissionController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ETicketController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolSubmissionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Publik (pengunjung, belum login)
|--------------------------------------------------------------------------
*/
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/products/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// Webhook Midtrans: tanpa login, dikecualikan dari CSRF (lihat bootstrap/app.php)
Route::post('/midtrans/notification', [MidtransNotificationController::class, 'handle'])->name('midtrans.notification');

/*
|--------------------------------------------------------------------------
| Setelah login: arahkan sesuai peran
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', fn (Request $request) => $request->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
    : redirect()->route('orders.index')
)->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Pelanggan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    // Tiket umum
    Route::get('/checkout/{product}', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

    // Paket sekolah (menunggu persetujuan admin)
    Route::get('/school-submissions/create/{product}', [SchoolSubmissionController::class, 'create'])->name('school-submissions.create');
    Route::post('/school-submissions', [SchoolSubmissionController::class, 'store'])->name('school-submissions.store');

    // Riwayat dan detail pesanan (otorisasi lewat OrderPolicy)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Pembayaran Midtrans Sandbox
    Route::post('/orders/{order}/pay', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/orders/{order}/pay/status', [PaymentController::class, 'check'])->name('payments.check');

    // E-ticket
    Route::get('/orders/{order}/ticket', [ETicketController::class, 'show'])->name('tickets.show');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD tiket umum dan paket sekolah
    Route::resource('products', AdminProductController::class)->except('show');

    // Pengajuan sekolah
    Route::get('/school-submissions', [AdminSchoolSubmissionController::class, 'index'])->name('school-submissions.index');
    Route::get('/school-submissions/{submission}', [AdminSchoolSubmissionController::class, 'show'])->name('school-submissions.show');
    Route::patch('/school-submissions/{submission}/approve', [AdminSchoolSubmissionController::class, 'approve'])->name('school-submissions.approve');
    Route::patch('/school-submissions/{submission}/reject', [AdminSchoolSubmissionController::class, 'reject'])->name('school-submissions.reject');

    // Pantau pesanan dan status pembayaran
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
});

require __DIR__ . '/auth.php'; // dibuat oleh Laravel Breeze (register, login, logout)

