<?php

use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\SqlInjectionDemoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('mahasiswa', MahasiswaController::class);

Route::prefix('sql-injection')->group(function () {
    Route::get('/vulnerable', [SqlInjectionDemoController::class, 'searchVulnerable'])->name('api.sqli.vulnerable');
    Route::get('/safe', [SqlInjectionDemoController::class, 'searchSafe'])->name('api.sqli.safe');
});
