<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_voit_uniquement_les_services_actifs()
    {
        $client = User::factory()->create();
        Service::factory()->create(['actif' => true]);
        Service::factory()->create(['actif' => false]);

        $response = $this->actingAs($client, 'sanctum')->getJson('/api/services');

        $response->assertStatus(200)->assertJsonCount(1);
    }

    public function test_un_gestionnaire_voit_tous_les_services()
    {
        $gestionnaire = User::factory()->gestionnaire()->create();
        Service::factory()->create(['actif' => true]);
        Service::factory()->create(['actif' => false]);

        $response = $this->actingAs($gestionnaire, 'sanctum')->getJson('/api/services');

        $response->assertStatus(200)->assertJsonCount(2);
    }

    public function test_un_client_ne_peut_pas_creer_un_service()
    {
        $client = User::factory()->create();

        $response = $this->actingAs($client, 'sanctum')->postJson('/api/services', [
            'libelle' => 'Nouveau service',
            'prix_unitaire' => 1000,
        ]);

        $response->assertStatus(403);
    }

    public function test_un_gestionnaire_peut_creer_un_service()
    {
        $gestionnaire = User::factory()->gestionnaire()->create();

        $response = $this->actingAs($gestionnaire, 'sanctum')->postJson('/api/services', [
            'libelle' => 'Nouveau service',
            'prix_unitaire' => 1000,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('services', ['libelle' => 'Nouveau service']);
    }

    public function test_un_gestionnaire_peut_archiver_un_service()
    {
        $gestionnaire = User::factory()->gestionnaire()->create();
        $service = Service::factory()->create(['actif' => true]);

        $response = $this->actingAs($gestionnaire, 'sanctum')
            ->patchJson("/api/services/{$service->id}/archiver");

        $response->assertStatus(200)->assertJsonPath('actif', false);
    }
}
