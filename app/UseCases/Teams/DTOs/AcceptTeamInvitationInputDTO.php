<?php

namespace App\UseCases\Teams\DTOs;

use Illuminate\Http\Request;

class AcceptTeamInvitationInputDTO
{
    public function __construct(protected readonly string $token) {}

    public function getToken(): string
    {
        return $this->token;
    }

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        return new self($data['token']);
    }
}
