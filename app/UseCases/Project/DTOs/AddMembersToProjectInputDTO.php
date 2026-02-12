<?php

namespace App\UseCases\Project\DTOs;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class AddMembersToProjectInputDTO
{
    public function __construct(
        protected readonly array $usersIds
    ) {}

    public function getUsersIds(): array
    {
        return $this->usersIds;
    }

    public static function fromRequest(Request $request): AddMembersToProjectInputDTO
    {
        $data = $request->validated();
        $usersIds = array_column($data['users'],'id');
        return new AddMembersToProjectInputDTO($usersIds);
    }
}
