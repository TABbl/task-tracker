<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Registration\RegistrationController;
use App\Http\Controllers\Project\ProjectController;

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
    Route::post('/send-email-code', [AuthController::class, 'sendEmailAuthCode']);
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
    Route::prefix(' /{team_id}/projects')->group(function(){
        Route::post('/',[ProjectController::class,'addProject'])->middleware('admin_or_manager');
        Route::get('/',[ProjectController::class,'getProjects']);
        Route::post('/{project_id}/members',[ProjectController::class,'addTeamMembersToProject'])->middleware('admin_or_manager');
        Route::get('/{project_id}/members',[ProjectController::class,'getMembers']);
        Route::get('/{project_id}/boards',[ProjectController::class,'getBoards']);
    });
    

});
