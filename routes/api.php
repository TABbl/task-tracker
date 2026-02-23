<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Registration\RegistrationController;
use App\Http\Controllers\Project\ProjectController;
use App\Http\Controllers\User\UserController;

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
Route::prefix('/team')->middleware('auth:sanctum')->group(function(){
    Route::prefix('/projects')->group(function(){
        Route::post('/',[ProjectController::class,'addProject'])
        ->middleware('role:ADMIN,MANAGER');
        Route::get('/',[ProjectController::class,'getProjects']);
        Route::post('/{project}/members',[ProjectController::class,'addMembersToProject'])
        ->middleware('role:ADMIN,MANAGER');
        Route::get('/{project}/members',[ProjectController::class,'getMembers']);
        Route::get('/{project}/boards',[ProjectController::class,'getBoards']);
    });
});
Route::prefix('/user/profile')->middleware('auth:sanctum')->group(function(){
    Route::put('/avatar',[UserController::class,'updateUserAvatar']);
    Route::delete('/avatar',[UserController::class,'deleteUserAvatar']);
});


