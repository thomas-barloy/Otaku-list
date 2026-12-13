<?php

namespace App\Policies;

use App\Models\Avis;
use App\Models\Oeuvre;
use App\Models\User;

class AvisPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Avis $avis): bool
    {
        return true;
    }

    /**
     * Tout utilisateur authentifié peut donner un avis, une seule fois par œuvre
     * (la clé primaire de la table avis est (oeuvre_id, user_id)).
     */
    public function create(User $user, Oeuvre $oeuvre): bool
    {
        return ! Avis::where('oeuvre_id', $oeuvre->id)->where('user_id', $user->id)->exists();
    }

    public function update(User $user, Avis $avis): bool
    {
        return $this->estProprietaireOuAdmin($user, $avis);
    }

    public function delete(User $user, Avis $avis): bool
    {
        return $this->estProprietaireOuAdmin($user, $avis);
    }

    private function estProprietaireOuAdmin(User $user, Avis $avis): bool
    {
        return $user->hasRole(User::ROLE_ADMINISTRATEUR) || $avis->user_id === $user->id;
    }
}
