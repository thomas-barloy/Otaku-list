<x-layout.guest title="Nouveau mot de passe - Otaku List">
    <div class="auth-card">
        <div class="text-center">
            <h1>Nouveau mot de passe</h1>
            <p class="auth-text">Choisissez un nouveau mot de passe pour votre compte.</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="grid gap-y-4">
                <div>
                    <x-label class="mb-2" for="email" value="Adresse e-mail"/>
                    <x-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username"/>
                </div>

                <div>
                    <x-label class="mb-2" for="password" value="Nouveau mot de passe"/>
                    <x-input id="password" type="password" name="password" required autocomplete="new-password"/>
                </div>

                <div>
                    <x-label class="mb-2" for="password_confirmation" value="Confirmation du mot de passe"/>
                    <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"/>
                </div>

                <button type="submit" class="w-full">Modifier le mot de passe</button>
            </div>
        </form>
    </div>
</x-layout.guest>
