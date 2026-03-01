<?php

namespace App\UseCases\Registrations\DTOs;

use App\Models\Teams\Team;
use App\Models\User;

class TeamAndAdminDTO
{
    public function __construct(protected Team $team, protected User $user)
    {
    }

    public function getTeam(): Team
    {
        return $this->team;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function toArray(): array
    {
        return array_merge($this->team->toArray(), $this->user->toArray());
    }
}
