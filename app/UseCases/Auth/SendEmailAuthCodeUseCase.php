<?php

namespace App\UseCases\Auth;

use App\Mail\SendAuthCode;
use App\Services\Mail\MailService;
use App\UseCases\Auth\DTOs\SendEmailAuthCodeInputDTO;
use Illuminate\Support\Facades\DB;

class SendEmailAuthCodeUseCase
{
    public function __construct(private MailService $mailService)
    {
    }

    public function execute(SendEmailAuthCodeInputDTO $dto): void
    {
        $authCode = random_int(10000, 99999);
        $now = now();
        DB::table('auth_codes')->insert([
            'email' => $dto->getEmail(),
            'code' => $authCode,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $mail = new SendAuthCode($authCode);
        $this->mailService->sendMail($mail, $dto->getEmail());
    }
}
