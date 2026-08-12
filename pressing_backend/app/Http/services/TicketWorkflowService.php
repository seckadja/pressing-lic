<?php

namespace App\Http\services;

use App\Mail\CommandeConfirmeeMail;
use App\Mail\NouvelleCommandeMail;
use App\Mail\TicketPretMail;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TicketWorkflowService
{
    public function listerParClient(User $client)
    {
        return Ticket::with(['ticketLignes.service'])
            ->where('user_id', $client->id)
            ->latest()
            ->paginate(10);
    }

    public function listerTout()
    {
        return Ticket::with(['ticketLignes.service', 'client'])
            ->latest()
            ->paginate(10);
    }

    public function trouver(int $id): Ticket
    {
        return Ticket::with(['ticketLignes.service', 'client'])->findOrFail($id);
    }

    public function creerTicket(User $client, array $lignesDemandees): Ticket
    {
        return DB::transaction(function () use ($client, $lignesDemandees) {
            $ticket = Ticket::create([
                'numero' => 'TCK-' . strtoupper(Str::random(8)),
                'user_id' => $client->id,
                'statut' => Ticket::STATUT_RECU,
            ]);

            foreach ($lignesDemandees as $ligne) {
                $service = Service::actif()->findOrFail($ligne['service_id']);

                $ticket->ticketLignes()->create([
                    'service_id' => $service->id,
                    'quantite' => $ligne['quantite'],
                    'prix_unitaire' => $service->prix_unitaire,
                ]);
            }

            $ticket->load('ticketLignes.service', 'client');

            Mail::to($client->email)->send(new CommandeConfirmeeMail($ticket));
            $this->notifierGestionnaires($ticket);

            return $ticket;
        });
    }

    public function changerStatut(Ticket $ticket, string $nouveauStatut): Ticket
    {
        if (!$ticket->peutTransitionnerVers($nouveauStatut)) {
            throw ValidationException::withMessages([
                'statut' => "Transition de '{$ticket->statut}' vers '{$nouveauStatut}' non autorisée.",
            ]);
        }

        $ticket->update(['statut' => $nouveauStatut]);

        if ($nouveauStatut === Ticket::STATUT_PRET) {
            $this->envoyerRecuPdf($ticket);
        }

        return $ticket;
    }

    public function annuler(Ticket $ticket): Ticket
    {
        if (!in_array($ticket->statut, [Ticket::STATUT_RECU, Ticket::STATUT_EN_TRAITEMENT])) {
            throw ValidationException::withMessages([
                'statut' => "Ce ticket ne peut plus être annulé (déjà prêt ou récupéré).",
            ]);
        }

        $ticket->update(['statut' => Ticket::STATUT_ANNULE]);

        return $ticket;
    }

    private function envoyerRecuPdf(Ticket $ticket): void
    {
        $pdf = Pdf::loadView('pdf.recu', ['ticket' => $ticket]);
        Mail::to($ticket->client->email)->send(new TicketPretMail($ticket, $pdf->output()));
    }

    private function notifierGestionnaires(Ticket $ticket): void
    {
        $gestionnaires = User::where('role', User::ROLE_GESTIONNAIRE)->pluck('email');
        if ($gestionnaires->isNotEmpty()) {
            Mail::to($gestionnaires->toArray())->send(new NouvelleCommandeMail($ticket));
        }
    }
}
