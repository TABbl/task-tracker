<?php

namespace App\Jobs;

use App\Mail\InviteTeammateEmail;
use App\Services\Mail\MailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendTeamInvitationEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    public $timeout = 115;

    public function __construct(private string $email, private string $token, private string $teamName) {}

    public function handle(): void
    {
        $mail = new InviteTeammateEmail($this->token, $this->teamName);
        app(MailService::class)->sendMail($mail, $this->email);
    }
}
