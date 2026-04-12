<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\Api\AuthController;
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('web.register');
Route::post('/register', [AuthController::class, 'webRegister'])->name('web.register.submit');

// routes/web.php
use App\Http\Controllers\GpsController;
Route::get('/gps', [GpsController::class, 'index'])->name('gps.index');
Route::post('/gps/simpan', [GpsController::class, 'store'])->name('gps.store');
Route::post('/gps/pagar', [GpsController::class, 'simpanPagar'])->name('gps.pagar');
Route::delete('/gps/pagar/hapus/{id}', [GpsController::class, 'hapusPagar']);
