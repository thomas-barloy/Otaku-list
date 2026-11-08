<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['titre','type','annee','status','nb_episodes_tomes','studio','image','synopsis','note'])]
class Oeuvre extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['note' => 'float'];
    }
}
