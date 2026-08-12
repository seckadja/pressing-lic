<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CommandeConfirmeeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Ticket $ticket)
    {
    }

    public function build()
    {
        return $this->subject('Confirmation de votre commande - Ticket ' . $this->ticket->numero)
            ->view('emails.commande_confirmee', ['ticket' => $this->ticket]);
    }
}
