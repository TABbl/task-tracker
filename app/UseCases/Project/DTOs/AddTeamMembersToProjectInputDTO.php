<?php

namespace App\UseCases\Project\DTOs;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class AddTeamMembersToProjectInputDTO
{
    public function __construct(
        protected readonly int $project_id,
        protected readonly Collection $usersIds

    ) {}
    public function getUsersIds(): Collection
    {
        return $this->usersIds;
    }
    public function getProjectId(): int
    {
        return $this->project_id;
    }
    public static function fromRequest(Request $request): AddTeamMembersToProjectInputDTO
    {
        $data = $request->validated();
        $usersIds = collect($data['users'])->pluck('id');
        return new AddTeamMembersToProjectInputDTO($data['project_id'], $usersIds);
    }
}
