<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InviteTeammateEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        protected string $token,
        protected string $teamName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Приглашение в команду «{$this->teamName}»",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invite_teammate',
            with: [
                'inviteUrl' => url("/register/invite?token={$this->token}"),
                'teamName' => $this->teamName,
            ]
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
