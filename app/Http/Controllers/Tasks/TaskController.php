<?php

namespace App\Http\Controllers\Tasks;

use App\Http\Requests\Tasks\AddTaskToBoardRequest;
use App\Http\Requests\Tasks\AddTaskUserRequest;
use App\Http\Requests\Tasks\DeleteTaskUserRequest;
use App\Http\Requests\Tasks\UpdateTaskColumnRequest;
use App\Http\Requests\Tasks\UpdateTaskPriorityRequest;
use App\Http\Requests\Tasks\UpdateTaskRequest;
use App\Http\Requests\Tasks\UpdateTaskUserRoleRequest;
use App\Models\Boards\Board;
use App\Models\Tasks\Task;
use App\Models\User;
use App\UseCases\Tasks\AddTaskToBoardUseCase;
use App\UseCases\Tasks\AddTaskUserUseCase;
use App\UseCases\Tasks\DeleteTaskUseCase;
use App\UseCases\Tasks\DeleteTaskUserUseCase;
use App\UseCases\Tasks\DTOs\AddTaskToBoardInputDTO;
use App\UseCases\Tasks\DTOs\AddTaskUserInputDTO;
use App\UseCases\Tasks\DTOs\DeleteTaskUserInputDTO;
use App\UseCases\Tasks\DTOs\UpdateTaskColumnInputDTO;
use App\UseCases\Tasks\DTOs\UpdateTaskInputDTO;
use App\UseCases\Tasks\DTOs\UpdateTaskPriorityInputDTO;
use App\UseCases\Tasks\DTOs\UpdateTaskUserRoleDTO;
use App\UseCases\Tasks\UpdateTaskColumnUseCase;
use App\UseCases\Tasks\UpdateTaskPriorityUseCase;
use App\UseCases\Tasks\UpdateTaskUseCase;
use App\UseCases\Tasks\UpdateTaskUserRoleUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class TaskController extends Controller
{
    public function addTask(Board $board, AddTaskToBoardRequest $request, AddTaskToBoardUseCase $useCase): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if ($user->team_id !== $board->project()->first()->team_id || (!$user->isAdmin() && !$user->isManager())) {
            throw new AccessDeniedHttpException();
        }
        $addTaskDTO = AddTaskToBoardInputDTO::fromRequest($request);
        $task = $useCase->execute($user, $board, $addTaskDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $task->toArray(),
        ]);
    }

    public function updateTask(
        Board $board,
        Task $task,
        UpdateTaskRequest $request,
        UpdateTaskUseCase $useCase
    ): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if ($user->team_id !== $board->project()->first()->team_id) {
            throw new AccessDeniedHttpException();
        }
        $updateTaskDTO = UpdateTaskInputDTO::fromRequest($request);
        $task = $useCase->execute($task, $updateTaskDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $task->toArray(),
        ]);
    }

    public function deleteTask(Board $board, Task $task, Request $request, DeleteTaskUseCase $useCase): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        //TODO: extract to repository
        if (!$user->projectUsers()->where('project_id', $board->project_id)->exists()) {
            throw new AccessDeniedHttpException();
        }
        $useCase->execute($task);
        return new JsonResponse(['success' => true], 204); //TODO: find out which and when status code should we use
    }

    public function updateTaskPriority(
        Board $board,
        Task $task,
        UpdateTaskPriorityRequest $request,
        UpdateTaskPriorityUseCase $useCase
    ): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        //TODO: extract to repository
        if (!$user->projectUsers()->where('project_id', $board->project_id)->exists()) {
            throw new AccessDeniedHttpException();
        }
        $updateTaskPriorityDTO = UpdateTaskPriorityInputDTO::fromRequest($request);
        $task = $useCase->execute($board, $task, $updateTaskPriorityDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $task->toArray(),
        ]);
    }

    public function updateTaskColumn(
        Board $board,
        Task $task,
        UpdateTaskColumnRequest $request,
        UpdateTaskColumnUseCase $useCase
    ): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        //TODO: extract to repository
        if (!$user->projectUsers()->where('project_id', $board->project_id)->exists()) {
            throw new AccessDeniedHttpException();
        }
        $updateTaskColumnDTO = UpdateTaskColumnInputDTO::fromRequest($request);
        $task = $useCase->execute($board, $task, $updateTaskColumnDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $task->toArray(),
        ]);
    }

    public function addTaskUser(
        Board $board,
        Task $task,
        AddTaskUserRequest $request,
        AddTaskUserUseCase $useCase
    )
    {
        /** @var User $user */
        $user = $request->user();
        //TODO: extract to repository
        if (!$user->projectUsers()->where('project_id', $board->project_id)->exists()) {
            throw new AccessDeniedHttpException();
        }
        $addTaskUserDTO = AddTaskUserInputDTO::fromRequest($request);
        $task = $useCase->execute($board, $task, $addTaskUserDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $task->toArray(),
        ]);
    }

    public function deleteTaskUser(
        Board $board,
        Task $task,
        DeleteTaskUserRequest $request,
        DeleteTaskUserUseCase $useCase
    ): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        //TODO: extract to repository
        if (!$user->projectUsers()->where('project_id', $board->project_id)->exists()) {
            throw new AccessDeniedHttpException();
        }
        $deleteTaskUserDTO = DeleteTaskUserInputDTO::fromRequest($request);
        $useCase->execute($task, $deleteTaskUserDTO);
        return new JsonResponse(['success' => true], 204); //TODO: find out which and when status code should we use
    }

    public function updateTaskUserRole(
        Board $board,
        Task $task,
        UpdateTaskUserRoleRequest $request,
        UpdateTaskUserRoleUseCase $useCase
    ): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        //TODO: extract to repository
        if (!$user->projectUsers()->where('project_id', $board->project_id)->exists()) {
            throw new AccessDeniedHttpException();
        }
        $updateTaskUserRoleDTO = UpdateTaskUserRoleDTO::fromRequest($request);
        $useCase->execute($task, $updateTaskUserRoleDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $task->toArray(),
        ]);
    }
}
