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
    return response()->json([
        ['id_sapi' => 'Sapi A', 'lat' => -6.5674, 'lng' => 107.7584, 'status' => 'Aman'],
        ['id_sapi' => 'Sapi B', 'lat' => -6.5700, 'lng' => 107.7600, 'status' => 'Luar Pagar'],
    ]);
});

use App\Http\Controllers\AIPredictController;

Route::get('/predict', [AIPredictController::class, 'predict']);
Route::post('/update-sapi', [App\Http\Controllers\Api\SapiController::class, 'store']);
Route::get('/sapi-history', [App\Http\Controllers\Api\SapiController::class, 'history']);
