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
            'titre_original' => ucfirst(fake()->words(3, true)),
            'titre_francais' => ucfirst(fake()->words(3, true)),
            'type' => fake()->randomElement(Oeuvre::TYPES),
            'genre' => implode(', ', fake()->randomElements(
                ['Action', 'Aventure', 'Comédie', 'Drame', 'Fantasy', 'Science-fiction', 'Romance', 'Mystère'],
                2
            )),
            'auteur' => fake()->name(),
            'annee_parution' => fake()->numberBetween(1980, 2026),
            'statut' => fake()->randomElement(Oeuvre::STATUTS),
            'studio_animation' => fake()->company(),
            'nombre_tomes' => fake()->optional()->numberBetween(1, 120),
            'nombre_episodes' => fake()->optional()->numberBetween(1, 500),
            'description' => fake()->paragraph(),
            'image' => null,
        ];
    }
}
