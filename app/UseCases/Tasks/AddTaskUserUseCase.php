<?php

namespace App\UseCases\Tasks;

use App\Enums\Tasks\TaskUserRoleEnum;
use App\Models\Boards\Board;
use App\Models\Tasks\Task;
use App\Models\Tasks\TaskUser;
use App\UseCases\Tasks\DTOs\AddTaskUserInputDTO;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AddTaskUserUseCase
{
    public function execute(Board $board, Task $task, AddTaskUserInputDTO $dto): Task
    {
        if ($task->taskUsers()->where('user_id', $dto->getUserId())->exists()) {
            return $task;
        }
        if (!$board->project->projectUsers()->where('user_id', $dto->getUserId())->exists()) {
            throw new NotFoundHttpException('user not found');
        }
        TaskUser::create(['task_id' => $task->id, 'user_id' => $dto->getUserId(), 'role' => TaskUserRoleEnum::MEMBER->value]);

        return $task;
    }
}
