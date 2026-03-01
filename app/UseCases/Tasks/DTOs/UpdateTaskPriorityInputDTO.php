<?php

namespace App\UseCases\Tasks\DTOs;

use Illuminate\Http\Request;

class UpdateTaskPriorityInputDTO
{
    public function __construct(protected ?int $priorityId)
    {
    }

    public function getPriorityId(): ?int
    {
        return $this->priorityId;
    }

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        return new self($data['task_priority_id']);
    }
}
