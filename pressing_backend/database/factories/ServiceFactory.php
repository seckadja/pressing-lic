<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition()
    {
        return [
            'libelle' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
            'prix_unitaire' => fake()->randomFloat(2, 100, 5000),
            'actif' => true,
        ];
    }
}
