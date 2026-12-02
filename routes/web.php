<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\KosProfileController as AdminKosProfileController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Penyewa\BookingController as PenyewaBookingController;
use App\Http\Controllers\Penyewa\ComplaintController as PenyewaComplaintController;
use App\Http\Controllers\Penyewa\PaymentController as PenyewaPaymentController;
use App\Http\Controllers\Penyewa\RentalController as PenyewaRentalController;
use App\Http\Controllers\Penyewa\ReviewController as PenyewaReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicKosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes (DestiKost single-kos catalog & room registration)
Route::get('/', [PublicKosController::class, 'index'])->name('home');
Route::get('/kamar/{room}', [PublicKosController::class, 'showRoom'])->name('kamar.show');

// Role-aware dashboard redirect
Route::get('/dashboard', function (Request $request) {
    return $request->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('penyewa.rentals.index');
})->middleware('auth')->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes (Pengelola DestiKost)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil-kos', [AdminKosProfileController::class, 'edit'])->name('kos-profile.edit');
        Route::put('/profil-kos', [AdminKosProfileController::class, 'update'])->name('kos-profile.update');

        Route::resource('rooms', AdminRoomController::class)->except(['show']);

        Route::get('/facilities', [AdminFacilityController::class, 'index'])->name('facilities.index');
        Route::post('/facilities', [AdminFacilityController::class, 'store'])->name('facilities.store');
        Route::delete('/facilities/{facility}', [AdminFacilityController::class, 'destroy'])->name('facilities.destroy');

        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::patch('/bookings/{application}/approve', [AdminBookingController::class, 'approve'])->name('bookings.approve');
        Route::patch('/bookings/{application}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
        Route::patch('/bookings/{application}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');

        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::patch('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');

        Route::get('/rentals', [AdminRentalController::class, 'index'])->name('rentals.index');
        Route::patch('/rentals/{rental}/complete', [AdminRentalController::class, 'complete'])->name('rentals.complete');

        Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::patch('/complaints/{complaint}', [AdminComplaintController::class, 'update'])->name('complaints.update');

        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    });

// Penyewa / User routes (Pendaftaran kamar & Sewa Saya)
Route::prefix('penyewa')
    ->name('penyewa.')
    ->middleware(['auth', 'role:penyewa'])
    ->group(function () {
        Route::get('/sewa-saya', [PenyewaRentalController::class, 'index'])->name('rentals.index');
        Route::get('/invoice/{payment}', [PenyewaRentalController::class, 'invoice'])->name('invoice.show');

        Route::get('/booking/{room}', [PenyewaBookingController::class, 'create'])->name('bookings.create');
        Route::post('/booking', [PenyewaBookingController::class, 'store'])->name('bookings.store');
        Route::patch('/booking/{application}/cancel', [PenyewaBookingController::class, 'cancel'])->name('bookings.cancel');

        Route::get('/pembayaran/{payment}', [PenyewaPaymentController::class, 'create'])->name('payments.create');
        Route::post('/pembayaran/{payment}', [PenyewaPaymentController::class, 'store'])->name('payments.store');

        Route::post('/rentals/{rental}/review', [PenyewaReviewController::class, 'store'])->name('reviews.store');
        Route::post('/rentals/{rental}/complaint', [PenyewaComplaintController::class, 'store'])->name('complaints.store');
    });

require __DIR__.'/auth.php';
