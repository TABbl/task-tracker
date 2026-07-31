<?php

namespace App\UseCases\Boards;

use App\Models\Boards\BoardColumn;
use App\UseCases\Boards\DTOs\UpdateBoardColumnInputDTO;

class UpdateBoardColumnUseCase
{
    public function execute(BoardColumn $boardColumn, UpdateBoardColumnInputDTO $dto): BoardColumn
    {
        $boardColumn->title = $dto->getTitle();
        if (!is_null($dto->getOrder())) {
            $boardColumn->order = $dto->getOrder();
        }
        $boardColumn->save();
        return $boardColumn;
    }
}
