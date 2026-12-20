
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\EmployeeAuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AdminController;

// Main landing page
Route::get('/', function () {
    return view('home');
})->name('home');

// Employee authentication
Route::middleware('guest')->group(function () {

    Route::get('/signup', [EmployeeAuthController::class, 'showSignup'])
        ->name('register');

    Route::post('/signup', [EmployeeAuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [EmployeeAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [EmployeeAuthController::class, 'login'])
        ->name('login.store');

});

// Admin authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.store');

// Employee protected routes
Route::middleware(['auth', 'employee'])->group(function () {

    Route::get('/employee/dashboard', [EmployeeController::class, 'index'])
        ->name('employee.dashboard');

});

// Admin protected routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

});

// Logout for both employee and admin
Route::post('/logout', [EmployeeAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
