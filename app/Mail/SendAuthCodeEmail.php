<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendAuthCodeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(protected int $authCode) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Код авторизации',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.send_auth_code',
            with: ['authCode' => $this->authCode]
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
