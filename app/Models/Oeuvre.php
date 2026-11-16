<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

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

    #[Scope]
    public function ofStatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $q, string $s) => $q->where('status', $s));
    }
}
