<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TicketFactory extends Factory
{
    public function definition()
    {
        return [
            'numero' => 'TCK-' . strtoupper(Str::random(8)),
            'user_id' => User::factory(),
            'statut' => Ticket::STATUT_RECU,
        ];
    }
}
