<x-layout.app title="Ajouter une œuvre - Otaku List">
    <div class="mx-auto max-w-2xl py-6">
        <div class="auth-card">
            <h1>Ajouter une œuvre</h1>
            <p class="auth-text">Renseignez les informations de l'œuvre à ajouter au catalogue.</p>

            <x-oeuvre-form
                :studios="$studios"
                :action="route('oeuvres.store')"
                submit="Ajouter l'œuvre"
                :cancel="route('oeuvres.index')"/>
        </div>
    </div>
</x-layout.app>
