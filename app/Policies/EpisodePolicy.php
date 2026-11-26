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
        return in_array($user->role, ['contributeur', 'admin'], true);
    }

    public function update(User $user, Episode $episode): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'contributeur' && $episode->user_id === $user->id;
    }

    public function delete(User $user, Episode $episode): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'contributeur' && $episode->user_id === $user->id;
    }
}
