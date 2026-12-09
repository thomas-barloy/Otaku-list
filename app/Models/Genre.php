<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Genre extends Model
{
    use HasFactory;

    protected $fillable = ['nom'];

    /**
     * Un genre est associé à plusieurs œuvres (table pivot genre_oeuvre).
     */
    public function oeuvres(): BelongsToMany
    {
        return $this->belongsToMany(Oeuvre::class);
    }
}
