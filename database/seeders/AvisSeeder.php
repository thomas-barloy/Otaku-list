<?php

namespace Database\Seeders;

use App\Models\Avis;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Seeder;

class AvisSeeder extends Seeder
{
    public function run(): void
    {
        $oeuvres = Oeuvre::pluck('id');

        foreach (User::all() as $user) {
            // Chaque utilisateur donne un avis sur 3 à 6 œuvres différentes (clé primaire composée)
            foreach ($oeuvres->random(min(fake()->numberBetween(3, 6), $oeuvres->count())) as $oeuvreId) {
                Avis::factory()->create([
                    'oeuvre_id' => $oeuvreId,
                    'user_id' => $user->id,
                ]);
            }
        }
    }
}
