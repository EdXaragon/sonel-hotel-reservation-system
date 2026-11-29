<?php

use App\Http\Controllers\Staff\RoomCleaningController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\GuestDashboardController;
use App\Http\Controllers\GuestPaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\PaymentController as StaffPaymentController;
use App\Http\Controllers\Staff\ReservationController as StaffReservationController;
use App\Http\Controllers\Staff\ReservationStayController;
use App\Http\Controllers\Staff\WalkInReservationController;
use App\Http\Middleware\EnsureAccountIsActive;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/availability', [ReservationController::class, 'search'])
    ->name('reservations.search');

Route::middleware(['auth', EnsureAccountIsActive::class])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Dashboard redirect
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'guest' => redirect()->route('guest.dashboard'),
            'staff' => redirect()->route('staff.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => abort(403),
        };
    })->name('dashboard');

    // Guest dashboard
    Route::get('/guest/dashboard', [GuestDashboardController::class, 'index'])
        ->middleware('role:guest')
        ->name('guest.dashboard');

    // Guest operations
    Route::middleware('role:guest')->group(function () {

        Route::post('/reservations', [ReservationController::class, 'store'])
            ->name('reservations.store');

        Route::get('/reservations/{id}/confirmation', [ReservationController::class, 'confirmation'])
            ->name('reservations.confirmation');

        Route::post('/guest/reservations/{id}/cancellation', [ReservationController::class, 'requestCancellation'])
            ->name('guest.reservations.cancel');

        Route::post('/guest/billings/{billingId}/payments', [GuestPaymentController::class, 'store'])
            ->name('guest.payments.store');
    });

    // Staff dashboard
    Route::get('/staff/dashboard', [StaffDashboardController::class, 'index'])
        ->middleware('role:staff')
        ->name('staff.dashboard');

    // Admin dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->middleware('role:admin')->name('admin.dashboard');

    // Staff and Admin operations
    Route::middleware('role:staff,admin')->prefix('staff')->name('staff.')->group(function () {

        // Reservations
        Route::get('/reservations', [StaffReservationController::class, 'index'])
            ->name('reservations.index');

        // Walk-in Reservations
        Route::get('/reservations/walk-in/create', [WalkInReservationController::class, 'create'])
            ->name('reservations.walk-in.create');

        Route::post('/reservations/walk-in', [WalkInReservationController::class, 'store'])
            ->name('reservations.walk-in.store');

        // Dynamic Walk-in Room Availability
        Route::get('/reservations/available-rooms', [WalkInReservationController::class, 'availableRooms'])
            ->name('reservations.available-rooms');

        Route::post('/reservations/{id}/approve', [StaffReservationController::class, 'approve'])
            ->name('reservations.approve');

        Route::post('/reservations/{id}/reject', [StaffReservationController::class, 'reject'])
            ->name('reservations.reject');

        Route::post('/reservations/{id}/check-in', [ReservationStayController::class, 'checkIn'])
            ->name('reservations.check-in');

        Route::post('/reservations/{id}/check-out', [ReservationStayController::class, 'checkOut'])
            ->name('reservations.check-out');

        Route::post('/cancellations/{id}/review', [StaffReservationController::class, 'reviewCancellation'])
            ->name('cancellations.review');

        // Room Cleaning
        Route::get('/room-cleaning', [RoomCleaningController::class, 'index'])
            ->name('room-cleaning.index');

        Route::patch('/room-cleaning/{id}/available', [RoomCleaningController::class, 'markAvailable'])
            ->name('room-cleaning.available');

        // Payment management
        Route::get('/payments', [StaffPaymentController::class, 'index'])
            ->name('payments.index');

        Route::post('/payments/walk-in', [StaffPaymentController::class, 'recordWalkInPayment'])
            ->name('payments.walk-in.store');

        Route::post('/payments/{id}/verify', [StaffPaymentController::class, 'verify'])
            ->name('payments.verify');

        Route::post('/payments/{id}/reject', [StaffPaymentController::class, 'reject'])
            ->name('payments.reject');
    });

    // Admin operations
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

        // Room Management
        Route::resource('rooms', RoomController::class);

        // Staff Management
        Route::patch('/staff/{id}/status', [StaffController::class, 'status'])
            ->name('staff.status');

        Route::resource('staff', StaffController::class);

        // Reservation Monitoring - View Only
        Route::get('/reservations', [AdminReservationController::class, 'index'])
            ->name('reservations.index');

        Route::get('/reservations/{id}', [AdminReservationController::class, 'show'])
            ->name('reservations.show');

        // Audit Logs
        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');
    });
});

require __DIR__.'/auth.php';
