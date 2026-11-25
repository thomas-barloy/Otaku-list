<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Episode extends Model
{
    use HasFactory;

    protected $fillable = [
        'oeuvre_id',
        'user_id',
        'numero',
        'titre',
        'description',
        'duree_minutes',
        'date_diffusion',
    ];

    protected function casts(): array
    {
        return [
            'numero' => 'integer',
            'duree_minutes' => 'integer',
            'date_diffusion' => 'date',
        ];
    }

    public function oeuvre(): BelongsTo
    {
        return $this->belongsTo(Oeuvre::class);
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
