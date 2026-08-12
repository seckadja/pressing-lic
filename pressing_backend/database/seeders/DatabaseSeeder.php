<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'gestionnaire@pressing-lic.test'],
            [
                'name' => 'Gestionnaire LIC',
                'password' => Hash::make('password'),
                'role' => User::ROLE_GESTIONNAIRE,
            ]
        );

        User::firstOrCreate(
            ['email' => 'client@pressing-lic.test'],
            [
                'name' => 'Client Test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CLIENT,
            ]
        );

        $services = [
            ['libelle' => 'Lavage (kg)', 'prix_unitaire' => 1000, 'description' => 'Lavage au kilo'],
            ['libelle' => 'Repassage (pièce)', 'prix_unitaire' => 500, 'description' => 'Repassage à la pièce'],
            ['libelle' => 'Nettoyage à sec (pièce)', 'prix_unitaire' => 2500, 'description' => 'Nettoyage à sec délicat'],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['libelle' => $service['libelle']], $service + ['actif' => true]);
        }
    }
}
