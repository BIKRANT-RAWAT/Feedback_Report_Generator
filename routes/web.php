
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\EmployeeAuthController;
use App\Http\Controllers\EmployeeController;

// Main landing page
Route::get('/', function () {
    return view('home');
})->name('home');

// Employee authentication routes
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

// Temporary admin login page
// Actual authentication will be implemented in Step 4.
Route::get('/admin/login', function () {
    return view('auth.admin-login');
})->name('admin.login');

// Employee protected routes
Route::middleware(['auth', 'employee'])->group(function () {

    Route::get('/employee/dashboard', [EmployeeController::class, 'index'])
        ->name('employee.dashboard');

});

// Logout
Route::post('/logout', [EmployeeAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
