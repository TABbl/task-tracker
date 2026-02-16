<?php

namespace App\UseCases\Auth\DTOs;

use Illuminate\Http\Request;

class SendAuthCodeToEmailInputDTO
{
    public function __construct(protected string $email)
    {
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public static function fromRequest(Request $request): SendAuthCodeToEmailInputDTO
    {
        $data = $request->validated();
        return new SendAuthCodeToEmailInputDTO($data['email']);
    }
}
