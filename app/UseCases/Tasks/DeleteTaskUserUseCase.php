<?php

namespace App\UseCases\Tasks;

use App\Models\Tasks\Task;
use App\Models\Tasks\TaskUser;
use App\UseCases\Tasks\DTOs\DeleteTaskUserInputDTO;

class DeleteTaskUserUseCase
{
    public function execute(Task $task, DeleteTaskUserInputDTO $dto): void
    {
        TaskUser::where('task_id', $task->id)->where('user_id', $dto->getUserId())->delete();
    }
}
