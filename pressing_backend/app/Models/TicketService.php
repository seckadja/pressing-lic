<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketService extends Model
{
    protected $table = 'ticket_service';

    protected $fillable = [
        'ticket_id',
        'service_id',
        'quantite',
        'prix_unitaire',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
