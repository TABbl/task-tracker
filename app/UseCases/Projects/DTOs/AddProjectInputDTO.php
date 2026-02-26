<?php

namespace App\UseCases\Projects\DTOs;

use App\Enums\Users\UserRoleEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class AddProjectInputDTO
{
    public function __construct(
        protected readonly string $name,
        protected readonly Collection $usersIdsAndRoles,

    ) {}
    public function getName(): string
    {
        return $this->name;
    }

    public function getUserIdsAndRoles(): Collection
    {
        return $this->usersIdsAndRoles;
    }


    public static function fromRequest(Request $request): AddProjectInputDTO
    {
        $data = $request->validated();
        $usersIdsAndRoles = collect($data['users']);
        return new AddProjectInputDTO($data['name'], $usersIdsAndRoles);
    }
}
