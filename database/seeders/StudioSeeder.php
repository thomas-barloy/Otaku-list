<?php

namespace Database\Seeders;

use App\Models\Studio;
use Illuminate\Database\Seeder;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        $studios = [
            ['nom' => 'MAPPA', 'pays' => 'Japon', 'annee_creation' => 2011],
            ['nom' => 'ufotable', 'pays' => 'Japon', 'annee_creation' => 2000],
            ['nom' => 'Wit Studio', 'pays' => 'Japon', 'annee_creation' => 2012],
            ['nom' => 'Kyoto Animation', 'pays' => 'Japon', 'annee_creation' => 1981],
            ['nom' => 'Bones', 'pays' => 'Japon', 'annee_creation' => 1998],
            ['nom' => 'Toei Animation', 'pays' => 'Japon', 'annee_creation' => 1948],
        ];

        foreach ($studios as $studio) {
            Studio::firstOrCreate(['nom' => $studio['nom']], $studio);
        }
    }
}
