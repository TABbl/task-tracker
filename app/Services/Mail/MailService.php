<?php

namespace App\Services\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;

class MailService
{
    // TODO: use a different solution instead of Mailable for more flexibility and testability
    public function sendMail(Mailable $mail, string $email): void
    {
        Mail::to($email)->send($mail);
    }
}
