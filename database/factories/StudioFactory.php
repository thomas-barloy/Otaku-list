<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Studio>
 */
class StudioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->unique()->company().' Animation',
            'pays' => fake()->randomElement(['Japon', 'France', 'Corée du Sud', 'États-Unis']),
            'annee_creation' => fake()->numberBetween(1975, 2022),
        ];
    }
}
