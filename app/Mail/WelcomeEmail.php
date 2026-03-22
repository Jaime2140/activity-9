<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user; // Add this line

    public function __construct($user)
    {
        $this->user = $user; // Add this line
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Welcome to Activity 9!');
    }

    public function content(): Content
    {
        // Update this to point to our new view
        return new Content(view: 'emails.welcome');
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
