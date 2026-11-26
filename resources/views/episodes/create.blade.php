<x-layout.app :title="'Ajouter un épisode - '.$oeuvre->titre">
    <div class="mx-auto max-w-2xl py-6">
        <div class="auth-card">
            <h1>Ajouter un épisode</h1>
            <p class="auth-text">{{ $oeuvre->titre }}</p>

            <x-episode-form
                :oeuvre="$oeuvre"
                :prochain-numero="$prochainNumero ?? 1"
                :action="route('oeuvres.episodes.store', $oeuvre)"
                submit="Ajouter l'épisode"
                :cancel="route('oeuvres.show', $oeuvre)"/>
        </div>
    </div>
</x-layout.app>
