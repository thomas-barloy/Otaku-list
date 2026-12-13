<?php

namespace Database\Seeders;

use App\Models\Episode;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Seeder;

class EpisodeSeeder extends Seeder
{
    public function run(): void
    {
        $oeuvres = Oeuvre::all();
        $contributeurId = User::where('role', User::ROLE_CONTRIBUTEUR)->value('id')
            ?? User::inRandomOrder()->value('id');

        foreach ($oeuvres as $oeuvre) {
            if (! $oeuvre->nombre_episodes || $oeuvre->nombre_episodes < 1) {
                continue;
            }

            $nbEpisodes = $oeuvre->nombre_episodes;

            for ($numero = 1; $numero <= $nbEpisodes; $numero++) {
                Episode::firstOrCreate(
                    [
                        'oeuvre_id' => $oeuvre->id,
                        'numero' => $numero,
                    ],
                    [
                        'user_id' => $contributeurId,
                        'titre' => "Épisode {$numero}",
                        'description' => "Résumé de l'épisode {$numero} de {$oeuvre->titre}.",
                        'duree_minutes' => 24,
                        'date_diffusion' => now()->subWeeks($nbEpisodes - $numero)->toDateString(),
                    ]
                );
            }
        }
    }
}
