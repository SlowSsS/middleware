<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (acceso libre)
|--------------------------------------------------------------------------
*/
Route::view('/', 'home')->name('home');
Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');

Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Rutas Privadas (protegidas por middlewares)
|--------------------------------------------------------------------------
*/
Route::middleware(['check.auth'])->group(function () {
    // Habitación del cliente: solo requiere autenticación
    Route::view('/panel', 'panel-usuario')->name('panel');

    // Casino: requiere autenticación + ser mayor de edad (18+)
    Route::middleware(['check.age'])->group(function () {
        Route::view('/casino', 'casino')->name('casino');
    });

    // Oficina de dirección: requiere autenticación + ser administrador
    Route::middleware(['check.admin'])->group(function () {
        Route::view('/admin', 'panel-admin')->name('admin');
    });
});
