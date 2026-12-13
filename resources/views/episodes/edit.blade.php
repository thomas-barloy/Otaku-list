<x-layout.app :title="'Modifier l\'épisode '.$episode->numero.' - '.$oeuvre->titre">
    <div class="mx-auto max-w-2xl py-6">
        <div class="auth-card">
            <h1>Modifier l'épisode n°{{ $episode->numero }}</h1>
            <p class="auth-text">{{ $oeuvre->titre }}</p>

            <x-episode-form
                :oeuvre="$oeuvre"
                :episode="$episode"
                :action="route('oeuvres.episodes.update', [$oeuvre, $episode])"
                method="PUT"
                submit="Mettre à jour"
                :cancel="route('oeuvres.show', $oeuvre)"/>
        </div>
    </div>
</x-layout.app>
