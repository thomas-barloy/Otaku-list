<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}
