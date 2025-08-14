<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;

    public function __construct($validated)
    {
         $this->details = $validated;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Contact Form Submission'
        );
    }

    public function content(): Content
    {
         return new Content(
            view: 'mail.mails',
            with: [
                'details' => $this->details
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
