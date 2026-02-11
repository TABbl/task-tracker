<?php

namespace App\Jobs;

use App\Mail\SendAuthCodeEmail;
use App\Services\Mail\MailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class SendAuthCodeToEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 115;

    public function __construct(private string $email) {}

    public function handle(): void
    {
        $mailService = app(MailService::class);
        $authCode = random_int(10000, 99999);
        $now = now();
        DB::table('auth_codes')->insert([
            'email' => $this->email,
            'code' => $authCode,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $mail = new SendAuthCodeEmail($authCode);
        $mailService->sendMail($mail, $this->email);
    }
}
