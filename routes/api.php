<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Team\TeamController;
use Illuminate\Http\Request;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::prefix('/auth')->group(function () {
    Route::post('/register-team', [AuthController::class, 'registerTeam']);
});

Route::post('/add-teammates', [TeamController::class, 'addTeammates']);
Route::prefix('/registration')->group(function () {
    Route::post('/team/register-teammates', [RegistrationController::class, 'registerTeammates']);
});
