<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SecurityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('mahasiswa.index');
})->name('mahasiswa.index');

Route::get('/sql-injection-demo', function () {
    return view('mahasiswa.sql_injection_demo');
})->name('sql-injection.demo');

Route::get('/keamanan', [SecurityController::class, 'securityLab'])->name('security.lab');
Route::post('/keamanan/xss-csrf', [SecurityController::class, 'testXssAndCsrf'])->name('security.xss-csrf');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [SecurityController::class, 'dashboard'])->name('dashboard');

    Route::middleware('role:admin')->group(function (): void {
        Route::get('/admin', [SecurityController::class, 'adminPanel'])->name('admin.panel');
        Route::patch('/admin/users/{user}/role', [SecurityController::class, 'updateUserRole'])->name('admin.users.role');
    });
});
