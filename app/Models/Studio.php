<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Studio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'pays',
        'annee_creation',
    ];

    public function oeuvres(): HasMany
    {
        return $this->hasMany(Oeuvre::class);
    }
}
