<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    const STATUT_RECU = 'recu';
    const STATUT_EN_TRAITEMENT = 'en_traitement';
    const STATUT_PRET = 'pret';
    const STATUT_RECUPERE = 'recupere';
    const STATUT_ANNULE = 'annule';

    const STATUTS = [
        self::STATUT_RECU,
        self::STATUT_EN_TRAITEMENT,
        self::STATUT_PRET,
        self::STATUT_RECUPERE,
        self::STATUT_ANNULE,
    ];

    const TRANSITIONS = [
        self::STATUT_RECU => [self::STATUT_EN_TRAITEMENT, self::STATUT_ANNULE],
        self::STATUT_EN_TRAITEMENT => [self::STATUT_PRET, self::STATUT_ANNULE],
        self::STATUT_PRET => [self::STATUT_RECUPERE],
        self::STATUT_RECUPERE => [],
        self::STATUT_ANNULE => [],
    ];

    protected $fillable = [
        'numero',
        'user_id',
        'statut',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ticketLignes()
    {
        return $this->hasMany(TicketService::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'ticket_service')
            ->withPivot(['quantite', 'prix_unitaire'])
            ->withTimestamps();
    }

   
    public function montantTotal(): float
    {
        return $this->ticketLignes->sum(fn ($ligne) => $ligne->quantite * $ligne->prix_unitaire);
    }

    public function peutTransitionnerVers(string $nouveauStatut): bool
    {
        return in_array($nouveauStatut, self::TRANSITIONS[$this->statut] ?? []);
    }
}
