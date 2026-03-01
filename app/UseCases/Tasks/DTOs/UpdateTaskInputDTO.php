<?php

namespace App\UseCases\Tasks\DTOs;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class UpdateTaskInputDTO
{
    public function __construct(protected Collection $taskUpdateData)
    {
    }

    public function getTaskUpdateData(): Collection
    {
        return $this->taskUpdateData;
    }

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        if (empty(array_keys($data))) {
            throw ValidationException::withMessages(['message' => 'invalid empty request data']);
        }
        return new self(collect($data));
    }
}
