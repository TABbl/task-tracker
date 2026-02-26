<?php

namespace App\UseCases\Tasks;

use App\Models\Tasks\Task;
use App\UseCases\Tasks\DTOs\UpdateTaskUserRoleDTO;

class UpdateTaskUserRoleUseCase
{
    public function execute(Task $task, UpdateTaskUserRoleDTO $dto): void
    {
        $task->taskUsers()->where('user_id', $dto->getUserId())->update(['role' => $dto->getRole()]);
    }
}
