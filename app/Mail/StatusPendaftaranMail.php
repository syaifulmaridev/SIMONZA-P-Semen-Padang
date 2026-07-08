<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatusPendaftaranMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $setting;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $setting)
    {
        $this->user = $user;
        $this->setting = $setting;
    }

    /**
     * Email subject
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reminder Setoran Hafalan',
        );
    }

    /**
     * Email content
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.reminder-setoran',
        );
    }

    /**
     * Attachments
     */
    public function attachments(): array
    {
        return [];
    }
}