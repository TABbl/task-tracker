<?php

namespace App\UseCases\Auth\DTOs;

use Illuminate\Http\Request;

class SendEmailAuthCodeInputDTO
{
    public function __construct(protected string $email)
    {
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public static function fromRequest(Request $request): SendEmailAuthCodeInputDTO
    {
        $data = $request->validated();
        return new SendEmailAuthCodeInputDTO($data['email']);
    }
}
