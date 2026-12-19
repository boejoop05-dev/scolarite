<?php

namespace App\Mail;

use App\Models\Absence;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AbsenceEleve extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Absence $absence)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->absence->type === 'retard' ? 'Retard de votre enfant' : 'Absence de votre enfant',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.absence');
    }
}
