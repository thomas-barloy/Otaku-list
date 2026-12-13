<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Oeuvre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GenreOeuvreSeeder extends Seeder
{
    /** Variantes présentes dans oeuvres.json => genre de référence */
    private const ALIAS = [
        'Supernaturel' => 'Surnaturel',
    ];

    /**
     * Associe chaque œuvre à ses genres à partir de l'ancienne colonne texte « genre »
     * (ex. « Action, Dark Fantasy, Mystère »). Sans correspondance : 1 à 3 genres au hasard.
     */
    public function run(): void
    {
        $genres = Genre::pluck('id', 'nom');

        foreach (Oeuvre::all() as $oeuvre) {
            $ids = Str::of((string) $oeuvre->genre)
                ->explode(',')
                ->map(fn ($nom) => trim($nom))
                ->map(fn ($nom) => self::ALIAS[$nom] ?? $nom)
                ->map(fn ($nom) => $genres[$nom] ?? null)
                ->filter()
                ->unique()
                ->values();

            if ($ids->isEmpty()) {
                $ids = $genres->random(min(3, $genres->count()))->values();
            }

            $oeuvre->genres()->sync($ids);
        }
    }
}
