<x-layout.guest title="Inscription - Otaku List">
    <div class="auth-card">
        <div class="text-center">
            <h1>Inscription</h1>
            <p class="auth-text">
                Déjà inscrit ?
                <a class="auth-link" href="{{ route('login') }}">Connectez-vous ici</a>
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="grid gap-y-4">
                <div>
                    <x-label class="mb-2" for="nom" value="Nom"/>
                    <x-input id="nom" type="text" name="nom" :value="old('nom')" required autofocus autocomplete="family-name"/>
                </div>

                <div>
                    <x-label class="mb-2" for="prenom" value="Prénom"/>
                    <x-input id="prenom" type="text" name="prenom" :value="old('prenom')" required autocomplete="given-name"/>
                </div>

                <div>
                    <x-label class="mb-2" for="email" value="Adresse e-mail"/>
                    <x-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"/>
                </div>

                <div>
                    <x-label class="mb-2" for="password" value="Mot de passe"/>
                    <x-input id="password" type="password" name="password" required autocomplete="new-password"/>
                </div>

                <div>
                    <x-label class="mb-2" for="password_confirmation" value="Confirmation du mot de passe"/>
                    <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"/>
                </div>

                <button type="submit" class="w-full">Valider</button>
            </div>
        </form>
    </div>
</x-layout.guest>
