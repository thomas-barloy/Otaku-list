<?php

namespace Database\Factories;

use App\Models\Oeuvre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Oeuvre>
 */
class OeuvreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => fake()->sentence(3),
            'type' => fake()->randomElement(['anime', 'manga']),
            'annee' => fake()->numberBetween(1990, 2026),
            'status' => fake()->randomElement(['en_cours', 'termine', 'a_venir']),
            'nb_episodes_tomes' => fake()->optional()->numberBetween(1, 500),
            'studio' => fake()->company(),
            'image' => null,
            'synopsis' => fake()->paragraph(),
            'note' => fake()->randomFloat(2, 0, 5),
        ];
    }
}
