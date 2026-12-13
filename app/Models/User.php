<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'nom', 'prenom', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_USER = 'user';
    public const ROLE_CONTRIBUTEUR = 'contributeur';
    public const ROLE_ADMINISTRATEUR = 'administrateur';

    public const ROLES = [
        self::ROLE_USER,
        self::ROLE_CONTRIBUTEUR,
        self::ROLE_ADMINISTRATEUR,
    ];

    /** Rôle par défaut dès l'instanciation (cohérent avec la valeur par défaut de la base). */
    protected $attributes = [
        'role' => self::ROLE_USER,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Indique si l'utilisateur possède l'un des rôles donnés.
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Les avis rédigés par l'utilisateur.
     */
    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class);
    }

    /**
     * N-N avec attributs : œuvres sur lesquelles l'utilisateur a donné un avis.
     */
    public function oeuvresCritiquees(): BelongsToMany
    {
        return $this->belongsToMany(Oeuvre::class, 'avis')
            ->using(Avis::class)
            ->withPivot(['titre', 'contenu', 'note'])
            ->withTimestamps();
    }

    /**
     * Les lectures de l'utilisateur.
     */
    public function lectures(): HasMany
    {
        return $this->hasMany(Lecture::class);
    }

    /**
     * N-N avec attributs : œuvres suivies par l'utilisateur.
     */
    public function oeuvresSuivies(): BelongsToMany
    {
        return $this->belongsToMany(Oeuvre::class, 'lectures')
            ->using(Lecture::class)
            ->withPivot(['statut', 'note_personnelle'])
            ->withTimestamps();
    }
}
