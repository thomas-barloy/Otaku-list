<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /** Table statique : genres prédéfinis. */
    public const GENRES = [
        'Action', 'Arts martiaux', 'Aventure', 'Comédie', 'Dark Fantasy', 'Drame',
        'Espace', 'Espionnage', 'Fantasy', 'Gore', 'Historique', 'Horreur', 'Mecha',
        'Mystère', 'Neo-noir', 'Parodie', 'Psychologique', 'Romance', 'Science-fiction',
        'Scolaire', 'Seinen', 'Shōjo', 'Shōnen', 'Sport', 'Steampunk', 'Stratégie',
        'Super-héros', 'Surnaturel', 'Thriller', 'Thriller policier', 'Thriller psychologique',
        'Tranche de vie', 'Voyage temporel',
    ];

    public function run(): void
    {
        foreach (self::GENRES as $nom) {
            Genre::firstOrCreate(['nom' => $nom]);
        }
    }
}
