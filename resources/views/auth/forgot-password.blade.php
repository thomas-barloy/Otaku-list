<x-layout.guest title="Mot de passe oublié - Otaku List">
    <div class="auth-card">
        <div class="text-center">
            <h1>Mot de passe oublié</h1>
            <p class="auth-text">
                Indiquez votre adresse e-mail : nous vous enverrons un lien pour choisir un nouveau mot de passe.
            </p>
        </div>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="grid gap-y-4">
                <div>
                    <x-label class="mb-2" for="email" value="Adresse e-mail"/>
                    <x-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"/>
                </div>

                <button type="submit" class="w-full">Envoyer le lien de réinitialisation</button>

                <p class="text-center">
                    <a class="auth-link text-sm" href="{{ route('login') }}">Retour à la connexion</a>
                </p>
            </div>
        </form>
    </div>
</x-layout.guest>
