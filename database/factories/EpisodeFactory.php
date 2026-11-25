<?php

namespace Database\Factories;

use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Episode>
 */
class EpisodeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'oeuvre_id' => Oeuvre::factory(),
            'user_id' => User::inRandomOrder()->value('id'),
            'numero' => fake()->numberBetween(1, 500),
            'titre' => 'Épisode : '.fake()->sentence(3),
            'description' => fake()->optional()->paragraph(),
            'duree_minutes' => fake()->numberBetween(20, 48),
            'date_diffusion' => fake()->optional()->date(),
        ];
    }
}
