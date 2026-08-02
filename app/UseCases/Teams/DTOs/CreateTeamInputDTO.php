<?php

namespace App\UseCases\Teams\DTOs;

use Illuminate\Http\Request;

class CreateTeamInputDTO
{
    public function __construct(protected readonly string $teamName) {}

    public function getTeamName(): string
    {
        return $this->teamName;
    }

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        return new self($data['team_name']);
    }
}
