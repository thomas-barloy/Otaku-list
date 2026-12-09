<?php

namespace Database\Factories;

use App\Models\Lecture;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lecture>
 */
class LectureFactory extends Factory
{
    private const NOTES = [
        'Reprendre au prochain tome.',
        'Arrêté à la fin de l’arc principal.',
        'Conseillé par un ami, à commencer.',
        'À regarder en VOSTFR.',
        'Relire les premiers chapitres avant de continuer.',
    ];

    public function definition(): array
    {
        return [
            'oeuvre_id' => Oeuvre::factory(),
            'user_id' => User::factory(),
            'statut' => fake()->randomElement(array_keys(Lecture::STATUTS)),
            'note_personnelle' => fake()->optional(0.7)->randomElement(self::NOTES),
        ];
    }
}
