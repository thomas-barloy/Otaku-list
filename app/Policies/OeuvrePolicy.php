<?php

namespace App\Policies;

use App\Models\Oeuvre;
use App\Models\User;

class OeuvrePolicy
{
    /**
     * Tout le monde, y compris les anonymes, peut voir la liste.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Tout utilisateur authentifié peut voir le détail d'une œuvre
     * (un anonyme est refusé automatiquement : le paramètre $user n'est pas nullable).
     */
    public function view(User $user, Oeuvre $oeuvre): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $this->peutGerer($user);
    }

    public function update(User $user, Oeuvre $oeuvre): bool
    {
        return $this->peutGerer($user);
    }

    public function delete(User $user, Oeuvre $oeuvre): bool
    {
        return $this->peutGerer($user);
    }

    /**
     * Seuls les contributeurs et les administrateurs gèrent les œuvres.
     */
    private function peutGerer(User $user): bool
    {
        return $user->hasRole(User::ROLE_CONTRIBUTEUR, User::ROLE_ADMINISTRATEUR);
    }
}
