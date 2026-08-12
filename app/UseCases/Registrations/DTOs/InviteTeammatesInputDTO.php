<?php

namespace App\UseCases\Registrations\DTOs;

use Illuminate\Http\Request;

class InviteTeammatesInputDTO
{
    public function __construct(
        protected readonly array $emails,
    ) {}

    public function getEmails(): array
    {
        return $this->emails;
    }

    public static function fromRequest(Request $request): InviteTeammatesInputDTO
    {
        $data = $request->validated();
        return new InviteTeammatesInputDTO($data['emails']);
    }
}
