<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Registration\RegistrationController;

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

// Methods without authorization
Route::prefix('/auth')->group(function () {
    Route::post('/send-email-code', [AuthController::class, 'sendAuthCodeToEmail']);
    Route::post('/authenticate', [AuthController::class, 'authenticateUser']);
});

// Methods with authorization
Route::prefix('/registration')->middleware('auth:sanctum')->group(function () {
    Route::prefix('/team')->group(function () {
        Route::post('/', [RegistrationController::class, 'registerTeamAndAdmin']);
        Route::post('/register-teammates', [RegistrationController::class, 'registerTeammates']);
    });
});
