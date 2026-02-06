<?php

use Illuminate\Support\Facades\Route;
use Modules\Desa\Http\Controllers\DesaController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('desas', DesaController::class)->names('desa');
});
