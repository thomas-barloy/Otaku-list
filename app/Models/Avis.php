<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Table pivot « avis » entre users et oeuvres, avec attributs supplémentaires.
 * Clé primaire composée : (oeuvre_id, user_id).
 */
class Avis extends Pivot
{
    use HasFactory;

    public const NOTE_MIN = 1;
    public const NOTE_MAX = 5;

    // Obligatoire : sinon Laravel devine « avi » (singulier de la classe pour un Pivot)
    protected $table = 'avis';

    public $incrementing = false;

    // Clés utilisées par Pivot pour retrouver la ligne lors d'un update()/delete()
    public $foreignKey = 'user_id';
    public $relatedKey = 'oeuvre_id';

    protected $fillable = ['oeuvre_id', 'user_id', 'titre', 'contenu', 'note'];

    protected function casts(): array
    {
        return [
            'note' => 'integer',
        ];
    }

    public function oeuvre(): BelongsTo
    {
        return $this->belongsTo(Oeuvre::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
