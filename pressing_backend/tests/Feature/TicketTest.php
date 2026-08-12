<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_peut_deposer_une_commande()
    {
        $client = User::factory()->create();
        $service = Service::factory()->create(['prix_unitaire' => 1000, 'actif' => true]);

        $response = $this->actingAs($client, 'sanctum')->postJson('/api/tickets', [
            'services' => [
                ['service_id' => $service->id, 'quantite' => 3],
            ],
        ]);

        $response->assertStatus(201)->assertJsonPath('statut', Ticket::STATUT_RECU);
        $this->assertDatabaseHas('ticket_service', [
            'service_id' => $service->id,
            'quantite' => 3,
            'prix_unitaire' => 1000,
        ]);
    }

    public function test_on_ne_peut_pas_deposer_une_commande_sans_service()
    {
        $client = User::factory()->create();

        $response = $this->actingAs($client, 'sanctum')->postJson('/api/tickets', [
            'services' => [],
        ]);

        $response->assertStatus(422);
    }

    public function test_un_gestionnaire_peut_faire_avancer_le_statut_d_un_ticket()
    {
        $gestionnaire = User::factory()->gestionnaire()->create();
        $client = User::factory()->create();
        $ticket = Ticket::factory()->create([
            'user_id' => $client->id,
            'statut' => Ticket::STATUT_RECU,
        ]);

        $response = $this->actingAs($gestionnaire, 'sanctum')
            ->patchJson("/api/tickets/{$ticket->id}/statut", ['statut' => Ticket::STATUT_EN_TRAITEMENT]);

        $response->assertStatus(200)->assertJsonPath('statut', Ticket::STATUT_EN_TRAITEMENT);
    }

    public function test_on_ne_peut_pas_sauter_directement_de_recu_a_recupere()
    {
        $gestionnaire = User::factory()->gestionnaire()->create();
        $client = User::factory()->create();
        $ticket = Ticket::factory()->create([
            'user_id' => $client->id,
            'statut' => Ticket::STATUT_RECU,
        ]);

        $response = $this->actingAs($gestionnaire, 'sanctum')
            ->patchJson("/api/tickets/{$ticket->id}/statut", ['statut' => Ticket::STATUT_RECUPERE]);

        $response->assertStatus(422);
    }

    public function test_un_client_ne_peut_pas_changer_le_statut_d_un_ticket()
    {
        $client = User::factory()->create();
        $ticket = Ticket::factory()->create([
            'user_id' => $client->id,
            'statut' => Ticket::STATUT_RECU,
        ]);

        $response = $this->actingAs($client, 'sanctum')
            ->patchJson("/api/tickets/{$ticket->id}/statut", ['statut' => Ticket::STATUT_EN_TRAITEMENT]);

        $response->assertStatus(403);
    }

    public function test_un_ticket_recu_peut_etre_annule()
    {
        $gestionnaire = User::factory()->gestionnaire()->create();
        $client = User::factory()->create();
        $ticket = Ticket::factory()->create([
            'user_id' => $client->id,
            'statut' => Ticket::STATUT_RECU,
        ]);

        $response = $this->actingAs($gestionnaire, 'sanctum')
            ->patchJson("/api/tickets/{$ticket->id}/annuler");

        $response->assertStatus(200)->assertJsonPath('statut', Ticket::STATUT_ANNULE);
    }

    public function test_un_ticket_pret_ne_peut_plus_etre_annule()
    {
        $gestionnaire = User::factory()->gestionnaire()->create();
        $client = User::factory()->create();
        $ticket = Ticket::factory()->create([
            'user_id' => $client->id,
            'statut' => Ticket::STATUT_PRET,
        ]);

        $response = $this->actingAs($gestionnaire, 'sanctum')
            ->patchJson("/api/tickets/{$ticket->id}/annuler");

        $response->assertStatus(422);
    }
}
