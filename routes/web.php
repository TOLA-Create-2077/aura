<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\MeetingEventController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminReservationController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminVenueController;
use App\Http\Controllers\Admin\AdminMeetingEventController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\AdminDashboardController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Public Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () { return view('home'); });
Route::get('/about', function () { return view('about'); });
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/events', function () { return view('events'); });

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/venues', [VenueController::class, 'index'])->name('venues');
Route::get('/meetings-events', [MeetingEventController::class, 'index'])->name('meetings.index');

Route::get('/team', function () { return view('team'); })->name('team');
Route::get('/careers', function () { return view('careers'); })->name('careers');

// 🟢 Reservation Routes
Route::get('/reservation', [ReservationController::class, 'index'])->name('reservation');
Route::post('/reservation', [ReservationController::class, 'store'])->name('reservation.store');

// 🟢 Check Reservation Status (POST only)
Route::post('/reservation/check', [ReservationController::class, 'checkStatus'])->name('reservation.check.submit');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');


/*
|--------------------------------------------------------------------------
| 🟢 Token-Based Routes (From Email - No Login Required)
|--------------------------------------------------------------------------
*/

Route::get('/admin/reservations/{id}/confirm-token/{token}', 
    [AdminReservationController::class, 'confirmByToken']
)->name('reservations.confirm.token');

Route::get('/admin/reservations/{id}/cancel-token/{token}', 
    [AdminReservationController::class, 'cancelByToken']
)->name('reservations.cancel.token');


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Protected)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('profile');

    Route::put('/profile/update', function (Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profile updated successfully!');
    })->name('profile.update');

    Route::put('/profile/password', function (Request $request) {
        $request->validate([
            'current_password' => ['required', function ($attribute, $value, $fail) {
                if (!Hash::check($value, auth()->user()->password)) {
                    $fail('The provided current password does not match your password.');
                }
            }],
            'password' => 'required|string|min:6|confirmed',
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully!');
    })->name('profile.password');

    Route::resource('categories', AdminCategoryController::class)->except(['create', 'edit']);
    Route::resource('products', AdminProductController::class)->except(['create', 'edit']);
    Route::resource('venues', AdminVenueController::class)->except(['create', 'edit']);
    Route::resource('meetings', AdminMeetingEventController::class)->except(['create', 'edit']);

    // 🟢 Admin Reservations Routes
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations/{id}/confirm', [AdminReservationController::class, 'confirm'])->name('reservations.confirm');
    Route::post('/reservations/{id}/cancel', [AdminReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::get('/reservations/export-excel', [AdminReservationController::class, 'exportExcel'])->name('reservations.export.excel');
    Route::get('/reservations/export-pdf', [AdminReservationController::class, 'exportPdf'])->name('reservations.export.pdf');
    
    Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');

    Route::fallback(function () {
        return response()->view('errors.404', [], 404);
    });
});