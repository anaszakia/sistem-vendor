<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApplyController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;


// hanya bisa diakses tamu (belum login)
Route::middleware('guest')->group(function () {
    // Form login
    Route::get('/login', [LoginController::class, 'showLoginForm'])
         ->name('login');

    // Proses login
    Route::post('/login', [LoginController::class, 'login'])
         ->middleware('log.sensitive')
         ->name('login.submit');

    // Form register
    Route::get('/register', [LoginController::class, 'showRegisterForm'])
         ->name('register');

    // Proses register
    Route::post('/register', [LoginController::class, 'register'])
         ->middleware('log.sensitive')
         ->name('register.submit');
});

// Logout (method POST demi keamanan; pakai @csrf di form logout)
Route::post('/logout', [LoginController::class, 'logout'])
     ->middleware(['auth', 'log.sensitive'])
     ->name('logout');



// Profile routes untuk admin & user, tetap pakai log.sensitive
Route::middleware(['auth', 'log.sensitive'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// auth admin
Route::middleware(['auth', 'role:admin', 'log.sensitive'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        Route::resource('users', UserController::class);
        Route::resource('vendors', VendorController::class);
        Route::resource('projects', ProjectController::class);
        Route::resource('kriterias', KriteriaController::class);
        // Audit Log routes
        Route::get('/audit', [AuditLogController::class, 'index'])->name('audit.index');
        Route::get('/audit/{auditLog}', [AuditLogController::class, 'show'])->name('audit.show');
        Route::post('/audit/export', [AuditLogController::class, 'export'])->name('audit.export');
        // Tambahkan resource lain untuk admin jika diperlukan

        Route::get('/projects/{project}/applies', [ProjectController::class, 'showApplies'])->name('projects.applies');
        Route::post('/projects/{project}/recalculate', [ProjectController::class, 'recalculateRanking'])->name('projects.recalculate');
        
        // Apply management
        Route::get('/applies/{apply}', [ApplyController::class, 'adminShow'])->name('applies.show');
        Route::patch('/applies/{apply}/status', [ApplyController::class, 'updateStatus'])->name('applies.update-status');
    });

// auth user
Route::middleware(['auth', 'role:user', 'log.sensitive'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard');
        Route::resource('vendor', VendorController::class); 
        Route::resource('projects', ProjectController::class)->only('index');
        // Tambahkan resource lain untuk user jika diperlukan

       Route::get('/projects', [ProjectController::class, 'userIndex'])->name('projects.index');
       Route::get('/projects/{project}/apply', [ApplyController::class, 'show'])->name('projects.apply');
       Route::post('/projects/{project}/apply', [ApplyController::class, 'store'])->name('projects.apply.store');
    });

Route::redirect('/', '/login');
