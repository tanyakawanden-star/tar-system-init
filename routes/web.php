<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TravelRequestController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (manual, tanpa Auth::routes())
|--------------------------------------------------------------------------
*/

// Hanya tamu (belum login) yang boleh akses login page
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Logout (harus POST, dipanggil dari form di navbar)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (harus login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Travel Requests
    Route::get('/travel-requests', [TravelRequestController::class, 'index'])
        ->name('travel-requests.index');

	Route::resource('travel-requests', \App\Http\Controllers\TravelRequestController::class);

	Route::get('travel-requests/{travel_request}/reimbursement', [\App\Http\Controllers\TravelRequestController::class, 'reimbursementForm'])
    	->name('travel-requests.reimbursement');

	Route::post('travel-requests/{travel_request}/reimbursement', [\App\Http\Controllers\TravelRequestController::class, 'reimbursementStore'])
    	->name('travel-requests.reimbursement.store');


    Route::get('/travel-requests/create', [TravelRequestController::class, 'create'])
        ->name('travel-requests.create');

    Route::post('/travel-requests', [TravelRequestController::class, 'store'])
        ->name('travel-requests.store');

    // (Opsional) detail & update nanti bisa ditambah:
    // Route::get('/travel-requests/{travel_request}', [TravelRequestController::class, 'show'])
    //     ->name('travel-requests.show');
    // Route::get('/travel-requests/{travel_request}/edit', [TravelRequestController::class, 'edit'])
    //     ->name('travel-requests.edit');
    // Route::put('/travel-requests/{travel_request}', [TravelRequestController::class, 'update'])
    //     ->name('travel-requests.update');
});
