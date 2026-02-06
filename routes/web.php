<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('dashboard');
// });
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Central Domain Routes (e.g. app.domain.com) need to be separated later.
// For now, we mix them but adding Tenant Routes below.
Route::prefix('admin')->group(function () {
    Route::get('/login', [\App\Core\Auth\Controllers\PlatformAuthController::class, 'showLoginForm'])->name('platform.login');
    Route::post('/login', [\App\Core\Auth\Controllers\PlatformAuthController::class, 'login'])->name('platform.login.post');
    Route::post('/logout', [\App\Core\Auth\Controllers\PlatformAuthController::class, 'logout'])->name('platform.logout');

    Route::middleware(['auth:platform'])->get('/dashboard', function () {
        return 'Platform Dashboard (Super Admin)';
    })->name('platform.dashboard');
});

Route::domain('{tenant}.opensid.test')->group(function () {
    require __DIR__.'/tenant.php';
});

// Note: Replace 'localhost' with config('app.url') logic for production.
