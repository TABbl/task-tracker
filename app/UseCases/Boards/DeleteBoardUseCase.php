<?php

namespace App\UseCases\Boards;

use App\Models\Boards\Board;

class DeleteBoardUseCase
{
    public function execute(Board $board): void
    {
        $board->delete();
    }
}
