<?php

namespace App\UseCases\Boards;

use App\Models\Boards\Board;
use App\UseCases\Boards\DTOs\UpdateBoardTitleInputDTO;

class UpdateBoardTitleUseCase
{
    public function execute(Board $board, UpdateBoardTitleInputDTO $dto): Board
    {
        $board->title = $dto->getTitle();
        $board->save();

        return $board;
    }
}
