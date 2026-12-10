<x-layout.app :title="$oeuvre->titre.' - Otaku List'">
    @php
        $details = array_filter([
            'Titre original' => $oeuvre->titre_original,
            'Type' => $oeuvre->type,
            'Auteur' => $oeuvre->auteur,
            'Année de parution' => $oeuvre->annee_parution,
            'Statut' => $oeuvre->statut ? str_replace('_', ' ', $oeuvre->statut) : null,
            'Nombre de tomes' => $oeuvre->nombre_tomes,
            "Nombre d'épisodes" => $oeuvre->nombre_episodes,
        ], fn ($valeur) => filled($valeur));

        $estUrlExterne = filled($oeuvre->image) && \Illuminate\Support\Str::startsWith($oeuvre->image, ['http://', 'https://']);
    @endphp

    <div class="mx-auto max-w-4xl py-6">
        <div class="auth-card">
            <div class="grid gap-8 md:grid-cols-[2fr_3fr]">
                {{-- Média de l'œuvre (fichier local, URL externe ou image par défaut) --}}
                <div>
                    <img src="{{ $oeuvre->image_url }}"
                         alt="{{ $oeuvre->titre }}"
                         class="max-h-96 w-full rounded-xl object-cover">

                    @if ($estUrlExterne)
                        <p class="mt-2 truncate text-xs text-[#a1a1b5]">
                            Source externe : <a href="{{ $oeuvre->image }}" target="_blank" rel="noopener" class="underline">{{ $oeuvre->image }}</a>
                        </p>
                    @endif
                </div>

                <div>
                    <h1>{{ $oeuvre->titre }}</h1>

                    <dl class="grid gap-y-3">
                        @foreach ($details as $libelle => $valeur)
                            <div>
                                <dt class="profil-label">{{ $libelle }}</dt>
                                <dd>{{ $valeur }}</dd>
                            </div>
                        @endforeach
                    </dl>

                    <div class="mt-4">
                        <span class="profil-label mb-2 block">Genres</span>
                        <x-genre-badges :genres="$oeuvre->genres"/>
                    </div>

                    <div class="mt-4">
                        <span class="profil-label mb-2 block">Studio</span>
                        <x-studio :studio="$oeuvre->studio"/>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <h2 class="mb-2 text-xl font-bold">Description</h2>
                <p class="whitespace-pre-line leading-relaxed text-[#a1a1b5]">
                    {{ $oeuvre->description ?? 'Aucune description disponible.' }}
                </p>
            </div>

            <div class="mt-8">
                <x-episode-list :oeuvre="$oeuvre" :episodes="$oeuvre->episodes"/>
            </div>

            <div class="mt-8" id="avis">
                <x-liste-avis :avis="$avis" :oeuvre="$oeuvre"/>
            </div>

            <div class="mt-8 flex flex-wrap items-start justify-between gap-4">
                <a href="{{ route('oeuvres.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Retour à la liste
                </a>

                <x-oeuvre-actions :oeuvre="$oeuvre"/>
            </div>
        </div>
    </div>
</x-layout.app>
