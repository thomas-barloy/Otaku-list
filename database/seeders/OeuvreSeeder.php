<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Oeuvre;
use Illuminate\Support\Facades\File;

class OeuvreSeeder extends Seeder
{
    public function run(): void
    {
        $json = File::get(database_path('seeders/data/oeuvres.json'));
        $data = json_decode($json, true);

        foreach ($data as $oeuvre) {
            // Transforme les tableaux (ex: genre) en texte séparé par des virgules
            foreach ($oeuvre as $key => $value) {
                if (is_array($value)) {
                    $oeuvre[$key] = implode(', ', $value);
                }
            }
            Oeuvre::create($oeuvre);
        }
    }
}
