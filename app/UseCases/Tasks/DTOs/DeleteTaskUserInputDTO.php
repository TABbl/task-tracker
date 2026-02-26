<?php

namespace App\UseCases\Tasks\DTOs;

use Illuminate\Http\Request;

class DeleteTaskUserInputDTO
{
    public function __construct(protected int $userId)
    {
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        return new self($data['user_id']);
    }
}
