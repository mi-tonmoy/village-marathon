<?php

namespace App\Mail;

use App\Models\Registration;
use App\Services\SettingService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BibIssuedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Registration $registration) {}

    public function envelope(): Envelope
    {
        $eventName = app(SettingService::class)->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');

        return new Envelope(
            subject: 'আপনার BIB নম্বর — '.$eventName,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.bib-issued',
            with: [
                'registration' => $this->registration,
                'settings' => app(SettingService::class),
            ],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
