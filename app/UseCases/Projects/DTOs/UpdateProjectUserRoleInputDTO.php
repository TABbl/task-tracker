<?php

namespace App\UseCases\Projects\DTOs;

use App\Enums\Projects\ProjectUserRoleEnum;
use Illuminate\Http\Request;

class UpdateProjectUserRoleInputDTO
{
    public function __construct(protected readonly int $role) {}

    public function getRole(): int
    {
        return $this->role;
    }

    public static function fromRequest(Request $request): UpdateProjectUserRoleInputDTO
    {
        $data = $request->validated();
        return new self(ProjectUserRoleEnum::fromName($data['role'])->value);
    }
}
