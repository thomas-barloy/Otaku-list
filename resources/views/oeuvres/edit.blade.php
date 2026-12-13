<x-layout.app :title="'Modifier '.$oeuvre->titre.' - Otaku List'">
    <div class="mx-auto max-w-2xl py-6">
        <div class="auth-card">
            <h1>Modifier l'œuvre</h1>
            <p class="auth-text">{{ $oeuvre->titre }}</p>

            <x-oeuvre-form
                :oeuvre="$oeuvre"
                :studios="$studios"
                :genres="$genres"
                :action="route('oeuvres.update', $oeuvre)"
                method="PUT"
                submit="Mettre à jour"
                :cancel="route('oeuvres.show', $oeuvre)"/>
        </div>
    </div>
</x-layout.app>
