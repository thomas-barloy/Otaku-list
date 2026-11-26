<?php

namespace App\Policies;

use App\Models\Episode;
use App\Models\User;

class EpisodePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Episode $episode): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(User::ROLE_CONTRIBUTEUR, User::ROLE_ADMINISTRATEUR);
    }

    public function update(User $user, Episode $episode): bool
    {
        if ($user->hasRole(User::ROLE_ADMINISTRATEUR)) {
            return true;
        }

        return $user->hasRole(User::ROLE_CONTRIBUTEUR) && $episode->user_id === $user->id;
    }

    public function delete(User $user, Episode $episode): bool
    {
        if ($user->hasRole(User::ROLE_ADMINISTRATEUR)) {
            return true;
        }

        return $user->hasRole(User::ROLE_CONTRIBUTEUR) && $episode->user_id === $user->id;
    }
}
