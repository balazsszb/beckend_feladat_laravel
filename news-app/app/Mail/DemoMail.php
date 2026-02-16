<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DemoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;

    public function __construct($mailData)
    {
        $this->mailData = $mailData;
    }
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Teszt Levél a Laravelből', // Az email tárgya
        );
    }

    // A tartalom beállítása
    public function content(): Content
    {
        return new Content(
            view: 'emails.demo'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
