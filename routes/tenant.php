<?php

use App\Core\Tenant\Middleware\IdentifyTenant;
use Illuminate\Support\Facades\Route;

// Tenant Routes - Accessed via subdomain (e.g., merdeka.platform.test)
Route::middleware(['tenant.identify', IdentifyTenant::class])->name('tenant.')->group(function () {

    Route::get('/', function () {
        return redirect()->route('tenant.login');
    });

    // Login for Tenant Users
    Route::get('/login', [\App\Core\Auth\Controllers\TenantAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [\App\Core\Auth\Controllers\TenantAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [\App\Core\Auth\Controllers\TenantAuthController::class, 'logout'])->name('logout');

    // Protected Routes (Must be logged in as Tenant User)
    Route::middleware(['auth:tenant', 'tenant.user'])->group(function () {
        Route::get('/dashboard', function () {
            $user = auth()->user();

            return 'Dashboard Desa: '.app('tenant')->nama_desa.'<br>User: '.$user->name.' ('.$user->role.')';
        })->name('dashboard'); // Overrides global dashboard name for tenant context
    });

});
