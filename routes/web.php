<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\BusScheduleController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\WhatsappTemplateController;
use App\Http\Controllers\Admin\AdminUserController;


use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\BookingPublicController;



use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Customer (Pemesanan Langsung dengan Kode Booking)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/booking/car/{vehicle}', [BookingPublicController::class, 'createCar'])->name('booking.car');
Route::post('/booking/car/{vehicle}', [BookingPublicController::class, 'storeCar'])->middleware('throttle:10,1')->name('booking.car.store');
Route::get('/booking/bus/{busSchedule}', [BookingPublicController::class, 'createBus'])->name('booking.bus');
Route::post('/booking/bus/{busSchedule}', [BookingPublicController::class, 'storeBus'])->middleware('throttle:10,1')->name('booking.bus.store');
Route::get('/booking/checkout/{bookingCode}', [BookingPublicController::class, 'checkout'])->name('booking.checkout');
Route::post('/booking/checkout/{bookingCode}/manual', [BookingPublicController::class, 'uploadManualProof'])->middleware('throttle:10,1')->name('booking.checkout.manual');
Route::post('/booking/checkout/{bookingCode}/midtrans-token', [BookingPublicController::class, 'createMidtransToken'])->middleware('throttle:10,1')->name('booking.checkout.midtrans.token');
Route::post('/booking/checkout/{bookingCode}/midtrans-verify', [BookingPublicController::class, 'verifyMidtransStatus'])->middleware('throttle:15,1')->name('booking.checkout.midtrans.verify');
Route::get('/cek-pesanan', [BookingPublicController::class, 'track'])->middleware('throttle:20,1')->name('booking.track');



// Redirect rute /dashboard bawaan Breeze ke /admin/dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

// Grup Rute Khusus Admin (Wajib Login)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', ServiceCategoryController::class)->except(['show']);
    Route::resource('vehicles', VehicleController::class)->except(['show']);
    Route::resource('routes', RouteController::class)->except(['show']);
    Route::resource('bus-schedules', BusScheduleController::class)->except(['show']);
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::delete('/bookings-bulk-destroy', [BookingController::class, 'bulkDestroy'])->name('bookings.bulk-destroy');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
    Route::resource('whatsapp-templates', WhatsappTemplateController::class)->except(['show']);
    Route::resource('admins', AdminUserController::class)->except(['show']);
});





// Rute Profil Akun Admin bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';