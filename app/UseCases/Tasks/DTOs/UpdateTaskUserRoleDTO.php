<?php

namespace App\UseCases\Tasks\DTOs;

use App\Enums\Tasks\TaskUserRoleEnum;
use Illuminate\Http\Request;

class UpdateTaskUserRoleDTO
{
    public function __construct(protected int $userId, protected int $role)
    {
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getRole(): int
    {
        return $this->role;
    }

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        return new self($data['user_id'], TaskUserRoleEnum::getValueByName($data['role']));
    }
}
