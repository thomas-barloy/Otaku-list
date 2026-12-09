<?php

namespace App\Policies;

use App\Models\Lecture;
use App\Models\User;

/**
 * Une lecture n'est visible et modifiable que par son propriétaire (ou un administrateur).
 */
class LecturePolicy
{
    public function viewAny(User $user): bool
    {
        return true; // chacun ne voit que ses propres lectures (filtrées dans le contrôleur)
    }

    public function view(User $user, Lecture $lecture): bool
    {
        return $this->estProprietaireOuAdmin($user, $lecture);
    }

    public function create(User $user): bool
    {
        return true; // tout utilisateur authentifié
    }

    public function update(User $user, Lecture $lecture): bool
    {
        return $this->estProprietaireOuAdmin($user, $lecture);
    }

    public function delete(User $user, Lecture $lecture): bool
    {
        return $this->estProprietaireOuAdmin($user, $lecture);
    }

    private function estProprietaireOuAdmin(User $user, Lecture $lecture): bool
    {
        return $user->hasRole(User::ROLE_ADMINISTRATEUR) || $lecture->user_id === $user->id;
    }
}
