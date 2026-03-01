<?php

namespace App\UseCases\Tasks\DTOs;

use Illuminate\Http\Request;

class UpdateTaskColumnInputDTO
{
    public function __construct(protected int $columnId)
    {
    }

    public function getColumnId(): int
    {
        return $this->columnId;
    }

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        return new self($data['board_column_id']);
    }
}
