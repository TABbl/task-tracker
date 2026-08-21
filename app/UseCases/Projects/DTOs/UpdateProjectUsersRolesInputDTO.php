<?php

namespace App\UseCases\Projects\DTOs;

use App\Enums\Projects\ProjectUserRoleEnum;
use Illuminate\Http\Request;

class UpdateProjectUsersRolesInputDTO
{
    public function __construct(protected readonly array $rolesByUserIds) {}

    public function getRolesByUserIds(): array
    {
        return $this->rolesByUserIds;
    }

    public static function fromRequest(Request $request): UpdateProjectUsersRolesInputDTO
    {
        $data = $request->validated();
        $rolesByUserIds = [];
        foreach ($data['users'] as $userIdAndRole) {
            $rolesByUserIds[$userIdAndRole['id']] = ProjectUserRoleEnum::fromName($userIdAndRole['role'])->value;
        }
        return new self($rolesByUserIds);
    }
}
