<?php

namespace App\UseCases\Boards;

use App\Models\Boards\Board;
use App\Models\Boards\BoardColumn;
use App\UseCases\Boards\DTOs\AddColumnToBoardInputDTO;

class AddColumnToBoardUseCase
{
    public function execute(Board $board, AddColumnToBoardInputDTO $dto): BoardColumn
    {
        return BoardColumn::create(['board_id' => $board->id, 'title' => $dto->getTitle(), 'order' => $dto->getOrder()]);
    }
}
