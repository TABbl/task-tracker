<?php

namespace App\UseCases\Boards;

use App\Models\Boards\BoardColumn;

class DeleteBoardColumnUseCase
{
    public function execute(BoardColumn $boardColumn): ?bool
    {
        return $boardColumn->delete();
    }
}
