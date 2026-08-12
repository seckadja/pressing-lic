<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TicketStatutRequest;
use App\Http\Requests\TicketStoreRequest;
use App\Http\services\TicketWorkflowService;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected $service;

    public function __construct(TicketWorkflowService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->listerTout());
    }

    public function mesCommandes(Request $request)
    {
        return response()->json($this->service->listerParClient($request->user()));
    }

    public function show(Ticket $ticket)
    {
        return response()->json($this->service->trouver($ticket->id));
    }

    public function store(TicketStoreRequest $request)
    {
        $ticket = $this->service->creerTicket($request->user(), $request->validated('services'));
        return response()->json($ticket, 201);
    }

    public function changerStatut(TicketStatutRequest $request, Ticket $ticket)
    {
        $ticket = $this->service->changerStatut($ticket, $request->validated('statut'));
        return response()->json($ticket);
    }

    public function annuler(Ticket $ticket)
    {
        $ticket = $this->service->annuler($ticket);
        return response()->json($ticket);
    }
}
