<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Comptes de test : [prénom, nom, e-mail, rôle].
     */
    private const COMPTES = [
        ['User', 'Test', 'test@example.com', User::ROLE_USER],
        ['Contributeur', 'Test', 'contributeur@example.com', User::ROLE_CONTRIBUTEUR],
        ['Admin', 'Test', 'admin@example.com', User::ROLE_ADMINISTRATEUR],
    ];

    public function run(): void
    {
        foreach (self::COMPTES as [$prenom, $nom, $email, $role]) {
            // forceFill : le rôle n'est volontairement pas assignable en masse
            User::query()->firstOrNew(['email' => $email])->forceFill([
                'name' => "{$prenom} {$nom}",
                'nom' => $nom,
                'prenom' => $prenom,
                'role' => $role,
                'password' => 'password', // haché automatiquement par le cast « hashed »
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
