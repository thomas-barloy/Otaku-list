<?php

namespace Database\Seeders;

use App\Models\Oeuvre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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

            $oeuvre['image'] = $this->copierImage($oeuvre['image'] ?? null);

            Oeuvre::create($oeuvre);
        }
    }

    /**
     * Copie l'affiche fournie avec le seeder sur le disque public (dossier « oeuvres »,
     * comme les images envoyées par le formulaire) et renvoie son chemin.
     */
    private function copierImage(?string $fichier): ?string
    {
        if (! $fichier) {
            return null;
        }

        $source = database_path('seeders/data/images/'.$fichier);

        if (! File::exists($source)) {
            return null;
        }

        $chemin = 'oeuvres/'.$fichier;
        Storage::disk('public')->put($chemin, File::get($source));

        return $chemin;
    }
}
