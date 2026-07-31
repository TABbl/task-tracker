<?php

namespace App\UseCases\Tasks;

use App\Models\Boards\Board;
use App\Models\Tasks\Task;
use App\Models\Tasks\TaskPriority;
use App\UseCases\Tasks\DTOs\UpdateTaskPriorityInputDTO;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UpdateTaskPriorityUseCase
{
    public function execute(Board $board, Task $task, UpdateTaskPriorityInputDTO $dto): Task
    {
        if (!is_null($dto->getPriorityId()) && !$this->isHasPriorityById($board->project_id, $dto->getPriorityId())) {
            throw new NotFoundHttpException('task priority not found');
        }
        $task->task_priority_id = $dto->getPriorityId();
        $task->save();

        return $task;
    }

    private function isHasPriorityById(int $projectId, int $taskPriorityId): bool
    {
        return TaskPriority::where('id', $taskPriorityId)->where('project_id', $projectId)->exists();
    }
}
