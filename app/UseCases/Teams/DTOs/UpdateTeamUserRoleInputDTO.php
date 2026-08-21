<?php

namespace App\UseCases\Teams\DTOs;

use App\Enums\Teams\TeamUserRoleEnum;
use Illuminate\Http\Request;

class UpdateTeamUserRoleInputDTO
{
    public function __construct(protected readonly int $role) {}

    public function getRole(): int
    {
        return $this->role;
    }

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        return new self(TeamUserRoleEnum::fromName($data['role'])->value);
    }
}
