<?php

namespace Database\Seeders;

use App\Models\Lecture;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Seeder;

class LectureSeeder extends Seeder
{
    public function run(): void
    {
        $oeuvres = Oeuvre::pluck('id');

        foreach (User::all() as $user) {
            // Chaque utilisateur suit 2 à 5 œuvres
            foreach ($oeuvres->random(min(fake()->numberBetween(2, 5), $oeuvres->count())) as $oeuvreId) {
                Lecture::factory()->create([
                    'oeuvre_id' => $oeuvreId,
                    'user_id' => $user->id,
                ]);
            }
        }
    }
}
