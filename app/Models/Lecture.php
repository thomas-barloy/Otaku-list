<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Table pivot « lectures » entre users et oeuvres, avec attributs supplémentaires.
 * Clé primaire composée : (oeuvre_id, user_id).
 */
class Lecture extends Pivot
{
    use HasFactory;

    public const STATUT_EN_COURS = 'en_cours';
    public const STATUT_TERMINE = 'termine';
    public const STATUT_A_VOIR = 'a_voir';

    /** Valeur en base => libellé affiché */
    public const STATUTS = [
        self::STATUT_EN_COURS => 'En cours',
        self::STATUT_TERMINE => 'Terminé',
        self::STATUT_A_VOIR => 'À voir',
    ];

    // Obligatoire : sinon Laravel cherche la table « lecture » (singulier pour un Pivot)
    protected $table = 'lectures';

    public $incrementing = false;

    // Clés utilisées par Pivot pour retrouver la ligne lors d'un update()/delete()
    public $foreignKey = 'user_id';
    public $relatedKey = 'oeuvre_id';

    protected $fillable = ['oeuvre_id', 'user_id', 'statut', 'note_personnelle'];

    public function oeuvre(): BelongsTo
    {
        return $this->belongsTo(Oeuvre::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function libelleStatut(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }
}
