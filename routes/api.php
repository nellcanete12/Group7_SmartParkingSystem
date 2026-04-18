<?php

use App\Http\Controllers\ArduinoController;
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

// Arduino API Routes (Protected by Device Token Middleware)
Route::middleware('device_token')->group(function () {
    Route::post('/arduino/sensor-data', [ArduinoController::class, 'updateSensorData']);
    Route::get('/arduino/status', [ArduinoController::class, 'getStatus']);
});
