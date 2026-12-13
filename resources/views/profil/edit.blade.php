<x-layout.app title="Modifier mon profil - Otaku List">
    <div class="mx-auto max-w-2xl grid gap-8">
        <div class="auth-card">
            <h1>Modifier mon profil</h1>

            <form method="POST" action="{{ route('profil.update') }}">
                @csrf
                @method('PUT')
                <div class="grid gap-y-4">
                    <div>
                        <x-label class="mb-2" for="prenom" value="Prénom"/>
                        <x-input id="prenom" type="text" name="prenom" :value="old('prenom', $user->prenom)" required autocomplete="given-name"/>
                    </div>

                    <div>
                        <x-label class="mb-2" for="nom" value="Nom"/>
                        <x-input id="nom" type="text" name="nom" :value="old('nom', $user->nom)" required autocomplete="family-name"/>
                    </div>

                    <div>
                        <x-label class="mb-2" for="email" value="Adresse e-mail"/>
                        <x-input id="email" type="email" name="email" :value="old('email', $user->email)" required autocomplete="username"/>
                    </div>

                    <button type="submit" class="w-full">Enregistrer</button>
                </div>
            </form>
        </div>

        <div class="auth-card">
            <h2 class="text-xl font-bold mb-6">Changer de mot de passe</h2>

            <form method="POST" action="{{ route('profil.password') }}">
                @csrf
                @method('PUT')
                <div class="grid gap-y-4">
                    <div>
                        <x-label class="mb-2" for="current_password" value="Mot de passe actuel"/>
                        <x-input id="current_password" type="password" name="current_password" required autocomplete="current-password"/>
                    </div>

                    <div>
                        <x-label class="mb-2" for="password" value="Nouveau mot de passe"/>
                        <x-input id="password" type="password" name="password" required autocomplete="new-password"/>
                    </div>

                    <div>
                        <x-label class="mb-2" for="password_confirmation" value="Confirmation du nouveau mot de passe"/>
                        <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"/>
                    </div>

                    <button type="submit" class="w-full">Modifier le mot de passe</button>
                </div>
            </form>
        </div>

        <p><a href="{{ route('profil.show') }}" class="auth-link"><i class="fa-solid fa-arrow-left"></i> Retour au profil</a></p>
    </div>
</x-layout.app>
