<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_peut_s_inscrire()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Jean Dupont',
            'email' => 'jean@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('user.role', User::ROLE_CLIENT);

        $this->assertDatabaseHas('users', [
            'email' => 'jean@example.com',
            'role' => User::ROLE_CLIENT,
        ]);
    }

    public function test_un_utilisateur_peut_se_connecter_avec_les_bons_identifiants()
    {
        User::factory()->create([
            'email' => 'jean@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'jean@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)->assertJsonStructure(['user', 'token']);
    }

    public function test_la_connexion_echoue_avec_un_mauvais_mot_de_passe()
    {
        User::factory()->create([
            'email' => 'jean@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'jean@example.com',
            'password' => 'mauvais-mot-de-passe',
        ]);

        $response->assertStatus(422);
    }

    public function test_un_utilisateur_non_connecte_ne_peut_pas_acceder_a_une_route_protegee()
    {
        $response = $this->getJson('/api/me');

        $response->assertStatus(401);
    }
}
