<?php

namespace App\UseCases\Tasks;

use App\Models\Boards\Board;
use App\Models\Boards\BoardColumn;
use App\Models\Tasks\Task;
use App\UseCases\Tasks\DTOs\UpdateTaskColumnInputDTO;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UpdateTaskColumnUseCase
{
    public function execute(Board $board, Task $task, UpdateTaskColumnInputDTO $dto): Task
    {
        if (!is_null($dto->getColumnId()) && !$this->isHasColumnById($board->id, $dto->getColumnId())) {
            throw new NotFoundHttpException('board column not found');
        }
        $task->board_column_id = $dto->getColumnId();
        $task->save();
        return $task;
    }

    // TODO: extract to repository soon
    private function isHasColumnById(int $boardId, int $boardColumnId): bool
    {
        return BoardColumn::where('id', $boardColumnId)->where('board_id', $boardId)->exists();
    }
}
