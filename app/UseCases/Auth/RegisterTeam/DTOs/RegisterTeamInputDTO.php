<?php

namespace App\UseCases\Auth\RegisterTeam\DTOs;

class RegisterTeamInputDTO
{
    public function __construct(
        protected readonly string $teamName
    ) {}
    
    public function getTeamName(): string
    {
        return $this->teamName;
    }
}
