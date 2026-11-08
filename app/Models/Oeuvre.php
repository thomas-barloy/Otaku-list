<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oeuvre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre_original',
        'titre_francais',
        'type',
        'genre',
        'auteur',
        'annee_parution',
        'statut',
        'studio_animation',
        'nombre_tomes',
        'nombre_episodes',
    ];

    protected function casts(): array
    {
        return [
            'annee_parution' => 'integer',
            'nombre_tomes' => 'integer',
            'nombre_episodes' => 'integer',
        ];
    }
}
