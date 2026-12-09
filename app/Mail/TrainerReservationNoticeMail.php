<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TrainerReservationNoticeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation)
    {
        $this->reservation->loadMissing('trainer');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '【Fit Match】新しいセッション予約が入りました',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trainer_reservation_notice',
        );
    }
}
