<?php

namespace App\Providers;

use App\Models\Oeuvre;
use App\Models\User;
use App\Policies\OeuvrePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Droits sur les œuvres
        Gate::policy(Oeuvre::class, OeuvrePolicy::class);

        // Seuls les administrateurs gèrent les utilisateurs et les permissions
        Gate::define('manage-users', fn (User $user): bool => $user->hasRole(User::ROLE_ADMINISTRATEUR));
    }
}
