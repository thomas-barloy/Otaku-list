<x-layout.app title="Mon profil - Otaku List">
    <div class="mx-auto max-w-2xl">
        <div class="auth-card">
            <h1>Mon profil</h1>

            <dl class="grid gap-y-4">
                <div>
                    <dt class="profil-label">Prénom</dt>
                    <dd>{{ $user->prenom ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="profil-label">Nom</dt>
                    <dd>{{ $user->nom ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="profil-label">Adresse e-mail</dt>
                    <dd>{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="profil-label">Membre depuis</dt>
                    <dd>{{ $user->created_at?->translatedFormat('j F Y') }}</dd>
                </div>
            </dl>

            <div class="mt-8">
                <a href="{{ route('profil.edit') }}" class="auth-link">
                    <i class="fa-solid fa-pen-to-square"></i> Modifier mon profil
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto mt-8 max-w-4xl">
        <div class="auth-card">
            <x-liste-lectures :lectures="$lectures" :oeuvres-disponibles="$oeuvresDisponibles"/>
        </div>
    </div>

    <div class="mx-auto mt-8 max-w-4xl">
        <div class="auth-card">
            <x-liste-avis :avis="$avis" titre="Mes avis" afficher-oeuvre/>
        </div>
    </div>
</x-layout.app>
