<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

use App\Http\Controllers\Api\AuthController;
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/sapi-locations', function () {
    // 1. Ambil 1 baris lokasi paling gres (terbaru) dari Database Bapak
    $sapi1 = \App\Models\LokasiSapi1::latest('created_at')->first();

    $data = [];
    if ($sapi1) {
        // 2. Lempar ke HP Flutter sesuai cetakan yang Bapak harapkan
        $data[] = [
            'id_sapi' => '1',
            'lat' => $sapi1->latitude,
            'lng' => $sapi1->longitude,
            'status' => $sapi1->kmph > 1.0 ? 'Bergerak Aktif' : 'Aman (Diam)'
        ];
    }

    return response()->json($data);
});


use App\Http\Controllers\AIPredictController;

Route::get('/predict', [AIPredictController::class, 'predict']);
Route::post('/update-sapi', [App\Http\Controllers\Api\SapiController::class, 'store']);
Route::get('/sapi-history', [App\Http\Controllers\Api\SapiController::class, 'history']);

// routes/api.php

use App\Http\Controllers\LokasiSapi1Controller;

Route::prefix('lokasi-sapi-1')->group(function () {
    Route::get('/', [LokasiSapi1Controller::class, 'index']);
    Route::get('/latest', [LokasiSapi1Controller::class, 'latest']);
    Route::post('/', [LokasiSapi1Controller::class, 'store']);
    Route::get('/{lokasiSapi1}', [LokasiSapi1Controller::class, 'show']);
    Route::delete('/{lokasiSapi1}', [LokasiSapi1Controller::class, 'destroy']);
});