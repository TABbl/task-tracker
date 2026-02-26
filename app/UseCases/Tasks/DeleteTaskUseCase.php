<?php

namespace App\UseCases\Tasks;

use App\Models\Tasks\Task;

class DeleteTaskUseCase
{
    public function execute(Task $task): ?bool
    {
        return $task->delete();
    }
}
