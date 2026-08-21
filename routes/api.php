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
    // TODO: add rate limit
    Route::post('/send-email-code', [AuthController::class, 'sendAuthCodeToEmail']);
    Route::post('/authenticate', [AuthController::class, 'authenticateUser']);
    Route::post('/validate-token', [AuthController::class, 'validateToken']);
});

// Methods with authorization
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/teams', [TeamController::class, 'createTeam']);

    Route::prefix('/teams')->group(function () {
        Route::post('/accept-invite', [TeamController::class, 'acceptTeamInvitation']);
        Route::post('/{team}/invite-teammates', [TeamController::class, 'inviteTeammates'])
            ->middleware('team.role:ADMIN,MANAGER');

        Route::prefix('/{team}/users')->group(function () {
            Route::get('/', [TeamController::class, 'getTeamUsers'])
                ->middleware('team.role:ADMIN,MANAGER,MEMBER');
            Route::delete('/{user}', [TeamController::class, 'archivingTeamUser'])
                ->middleware('team.role:ADMIN,MANAGER');
            Route::patch('/{user}/role', [TeamController::class, 'updateTeamUserRole'])
                ->middleware('team.role:ADMIN');
        });
    });

    Route::prefix('/projects')->group(function () {
        Route::post('/{team}', [ProjectController::class, 'addProject'])->middleware('team.role:ADMIN,MANAGER');
        Route::get('/', [ProjectController::class, 'getProjects']);
        Route::post('/{project}/users', [ProjectController::class, 'addUsersToProject'])
            ->middleware('project.role:ADMIN,MANAGER');
        Route::get('/{project}/users', [ProjectController::class, 'getUsersByProject'])
            ->middleware('project.role:ADMIN,MANAGER,MEMBER');
        Route::patch('/{project}/users/roles', [ProjectController::class, 'updateProjectUsersRoles'])
            ->middleware('project.role:ADMIN,MANAGER');
        Route::patch('/{project}/users/{user}/role', [ProjectController::class, 'updateProjectUserRole'])
            ->middleware('project.role:ADMIN,MANAGER');

        Route::prefix('/{project}/boards')->group(function () {
            Route::get('/', [ProjectController::class, 'getBoardsWithTasks'])
                ->middleware('project.role:ADMIN,MANAGER,MEMBER');
            Route::put('/{board}', [BoardController::class, 'updateBoardTitle'])
                ->middleware('project.role:ADMIN,MANAGER');
            Route::delete('/{board}', [BoardController::class, 'deleteBoard'])
                ->middleware('project.role:ADMIN,MANAGER');
            Route::post('/{board}/columns', [BoardController::class, 'addColumnToBoard'])
                ->middleware('project.role:ADMIN,MANAGER');
            Route::delete('/columns/{boardColumn}', [BoardController::class, 'deleteBoardColumn'])
                ->middleware('project.role:ADMIN,MANAGER');
            Route::put('/columns/{boardColumn}', [BoardController::class, 'updateBoardColumn'])
                ->middleware('project.role:ADMIN,MANAGER');

            Route::prefix('{board}/tasks')->group(function () {
                Route::post('/', [TaskController::class, 'addTask'])
                    ->middleware('project.role:ADMIN,MANAGER,MEMBER');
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
