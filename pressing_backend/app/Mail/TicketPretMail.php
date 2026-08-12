<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketPretMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Ticket $ticket, public string $pdfContent)
    {
    }

    public function build()
    {
        return $this->subject('Votre commande est prête - Ticket ' . $this->ticket->numero)
            ->view('emails.ticket_pret', ['ticket' => $this->ticket])
            ->attachData($this->pdfContent, 'recu-' . $this->ticket->numero . '.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}
