<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NouvelleCommandeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Ticket $ticket)
    {
    }

    public function build()
    {
        return $this->subject('Nouvelle commande - Ticket ' . $this->ticket->numero)
            ->view('emails.nouvelle_commande', ['ticket' => $this->ticket]);
    }
}
