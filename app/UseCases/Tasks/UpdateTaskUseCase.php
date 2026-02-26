<?php

namespace App\UseCases\Tasks;

use App\Enums\Tasks\TaskUserRoleEnum;
use App\Models\Boards\Board;
use App\Models\Boards\BoardColumn;
use App\Models\Projects\ProjectUser;
use App\Models\Tasks\Task;
use App\Models\Tasks\TaskPriority;
use App\Models\Tasks\TaskUser;
use App\UseCases\Tasks\DTOs\UpdateTaskInputDTO;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UpdateTaskUseCase
{
    public function execute(Task $task, UpdateTaskInputDTO $dto): Task
    {
        $updateData = $dto->getTaskUpdateData();
        foreach ($updateData as $field => $value) {
            $task->$field = $value; //or use $task->fill($updateData->except(['board_column_id', 'task_priority_id', 'executor_user_id', 'member_user_id']))
        }
        $task->save();
        return $task;
    }

    //TODO: extract to repository soon
    private function isHasColumnById(int $boardId, int $boardColumnId): bool
    {
        return BoardColumn::where('id', $boardColumnId)->where('board_id', $boardId)->exists();
    }

    private function isHasPriorityById(int $projectId, int $taskPriorityId): bool
    {
        return TaskPriority::where('id', $taskPriorityId)->where('project_id', $projectId)->exists();
    }

    private function isHasTaskMemberById(int $taskId, int $userId): bool
    {
        return TaskUser::where('task_id', $taskId)->where('user_id', $userId)->exists();
    }

    private function isHasMemberById(int $projectId, int $userId): bool
    {
        return ProjectUser::where('project_id', $projectId)->where('user_id', $userId)->exists();
    }
}
