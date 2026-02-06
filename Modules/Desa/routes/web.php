<?php

use Illuminate\Support\Facades\Route;
use Modules\Desa\Http\Controllers\LembagaDesaController;
use Modules\Desa\Http\Controllers\PerangkatDesaController;
use Modules\Desa\Http\Controllers\WilayahDusunController;
use Modules\Desa\Http\Controllers\WilayahRTController;
use Modules\Desa\Http\Controllers\WilayahRWController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Routes accessible via tenant subdomain
Route::middleware(['tenant.identify', 'auth:tenant', 'tenant.user'])->prefix('desa')->name('desa.')->group(function () {

    // Master Wilayah
    Route::resource('wilayah/dusun', WilayahDusunController::class, ['as' => 'wilayah']);
    Route::resource('wilayah/rw', WilayahRWController::class, ['as' => 'wilayah']);
    Route::resource('wilayah/rt', WilayahRTController::class, ['as' => 'wilayah']);

    // Master Perangkat Desa
    Route::resource('perangkat', PerangkatDesaController::class);

    // Master Lembaga Desa
    Route::resource('lembaga', LembagaDesaController::class);

});
