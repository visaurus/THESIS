<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordRequestVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $requestUrl)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Continue your password reset request');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.password-request-verification');
    }
}
