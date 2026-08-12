<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'libelle',
        'description',
        'prix_unitaire',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
        'prix_unitaire' => 'decimal:2',
    ];

    public function ticketLignes()
    {
        return $this->hasMany(TicketService::class);
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopeFiltreLibelle($query, ?string $libelle)
    {
        if (!$libelle) {
            return $query;
        }
        return $query->where('libelle', 'like', '%' . $libelle . '%');
    }
}
