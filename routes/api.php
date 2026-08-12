<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Boards\BoardController;
use App\Http\Controllers\Projects\ProjectController;
use App\Http\Controllers\Registrations\RegistrationController;
use App\Http\Controllers\Tasks\TaskController;
use App\Http\Controllers\Teams\TeamController;
use App\Http\Controllers\User\UserController;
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

// Methods without authorization
Route::post('/registration', [RegistrationController::class, 'register']);

Route::prefix('/auth')->group(function () {
    Route::post('/send-email-code', [AuthController::class, 'sendAuthCodeToEmail']);
    Route::post('/authenticate', [AuthController::class, 'authenticateUser']);
    Route::post('/validate-token', [AuthController::class, 'validateToken']);
});

// Methods with authorization
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/teams', [TeamController::class, 'createTeam']);

    Route::prefix('/teams')->group(function () {
        Route::post('/accept-invite', [TeamController::class, 'acceptTeamInvitation']);
        Route::post('/{team}/invite-teammates', [TeamController::class, 'inviteTeammates']);
    });

    Route::prefix('/projects')->group(function () {
        Route::post('/', [ProjectController::class, 'addProject'])
            ->middleware('role:ADMIN,MANAGER');
        Route::get('/', [ProjectController::class, 'getProjects']);
        Route::post('/{project}/members', [ProjectController::class, 'addMembersToProject'])
            ->middleware('role:ADMIN,MANAGER');
        Route::get('/{project}/members', [ProjectController::class, 'getMembers']);

        Route::prefix('/{project}/boards')->group(function () {
            Route::get('/', [ProjectController::class, 'getBoardsWithTasks']);
            Route::put('/{board}', [BoardController::class, 'updateBoardTitle']);
            Route::delete('/{board}', [BoardController::class, 'deleteBoard']);
            Route::post('/{board}/columns', [BoardController::class, 'addColumnToBoard']);
            Route::delete('/{board}/columns/{boardColumn}', [BoardController::class, 'deleteBoardColumn']);
            Route::put('/{board}/columns/{boardColumn}', [BoardController::class, 'updateBoardColumn']);

            Route::prefix('{board}/tasks')->group(function () {
                Route::post('/', [TaskController::class, 'addTask']);
                Route::patch('/{task}', [TaskController::class, 'updateTask']);
                Route::delete('/{task}', [TaskController::class, 'deleteTask']);
                Route::post('/{task}/priority', [TaskController::class, 'updateTaskPriority']);
                Route::post('/{task}/column', [TaskController::class, 'updateTaskColumn']);
                Route::prefix('/{task}/users')->group(function () {
                    Route::post('/', [TaskController::class, 'addTaskUser']);
                    Route::delete('/{user}', [TaskController::class, 'deleteTaskUser']);
                    Route::patch('/{user}/role', [TaskController::class, 'updateTaskUserRole']);
                });
            });
        });
    });

    Route::prefix('/user/profile')->group(function () {
        Route::put('/avatar', [UserController::class, 'updateUserAvatar']);
        Route::delete('/avatar', [UserController::class, 'deleteUserAvatar']);
    });
});
