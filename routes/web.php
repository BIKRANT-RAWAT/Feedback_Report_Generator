
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\EmployeeAuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\ProgramController;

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

    Route::get('/employee/dashboard', [ProgramController::class, 'index'])
        ->name('employee.dashboard');

    Route::get('/employee/programs/{program}/feedback',
        [FeedbackController::class, 'show'])
        ->name('employee.programs.feedback');

    Route::post('/employee/programs/{program}/feedback',
        [FeedbackController::class, 'store'])
        ->name('employee.programs.feedback.store');

});

// Admin protected routes
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/programs/create', [ProgramController::class, 'create'])
            ->name('programs.create');

        Route::post('/programs', [ProgramController::class, 'store'])
            ->name('programs.store');

        Route::get('/programs/{program}', [ProgramController::class, 'showAdmin'])
            ->name('programs.show');

        // Generate AI feedback report
        Route::post(
         '/programs/{program}/reports',
            [ReportController::class, 'generate']
        )->name('programs.reports.generate');

        // Display generated report
        Route::get(
            '/reports/{report}',
            [ReportController::class, 'show']
        )->name('reports.show');

        // Download PDF report
        Route::get(
            '/reports/{report}/download',
            [ReportController::class, 'download']
        )->name('reports.download');

    });



// Logout for both employee and admin
Route::post('/logout', [EmployeeAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
