<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Oeuvre extends Model
{
    use HasFactory;

    public const STATUTS = ['En cours', 'Terminé', 'À venir', 'En pause'];

    public const TYPES = ['Manga', 'Anime', 'Manga / Anime', 'Light Novel', 'Webtoon'];

    public const IMAGE_PAR_DEFAUT = 'images/default-oeuvre.svg';

    protected $fillable = [
        'titre_original',
        'titre_francais',
        'type',
        'genre',
        'auteur',
        'annee_parution',
        'statut',
        'studio_id',
        'nombre_tomes',
        'nombre_episodes',
        'description',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'annee_parution' => 'integer',
            'nombre_tomes' => 'integer',
            'nombre_episodes' => 'integer',
        ];
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    protected function titre(): Attribute
    {
        return Attribute::get(fn () => $this->titre_francais ?: $this->titre_original);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->image) {
                return asset(self::IMAGE_PAR_DEFAUT);
            }

            if (Str::startsWith($this->image, ['http://', 'https://'])) {
                return $this->image;
            }

            return asset('storage/'.$this->image);
        });
    }

    #[Scope]
    public function ofStatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $q, string $s) => $q->where('statut', $s));
    }
    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class);
    }

    /**
     * N-N : une œuvre a plusieurs genres (table pivot genre_oeuvre, sans modèle).
     */
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class)->orderBy('nom');
    }

    /**
     * Les avis déposés sur l'œuvre (lignes de la table pivot avis).
     */
    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class);
    }

    /**
     * N-N avec attributs : utilisateurs ayant donné un avis sur l'œuvre.
     */
    public function critiques(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'avis')
            ->using(Avis::class)
            ->withPivot(['titre', 'contenu', 'note'])
            ->withTimestamps();
    }

    /**
     * Les lectures de l'œuvre (lignes de la table pivot lectures).
     */
    public function lectures(): HasMany
    {
        return $this->hasMany(Lecture::class);
    }

    /**
     * N-N avec attributs : utilisateurs qui suivent l'œuvre.
     */
    public function lecteurs(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lectures')
            ->using(Lecture::class)
            ->withPivot(['statut', 'note_personnelle'])
            ->withTimestamps();
    }

    /**
     * Moyenne des notes des avis (null si aucun avis).
     */
    public function noteMoyenne(): ?float
    {
        $moyenne = $this->avis()->avg('note');

        return $moyenne === null ? null : round((float) $moyenne, 1);
    }
}
