@props(['oeuvre'])

<article class="group flex flex-col overflow-hidden p-0 hover:-translate-y-0.5 hover:border-violet-500/40 hover:shadow-[0_12px_32px_rgba(0,0,0,0.35)]">

    <a href="{{ route('oeuvres.show', $oeuvre) }}" class="block overflow-hidden border-b border-white/5">
        <img src="{{ $oeuvre->image_url }}"
             alt="{{ $oeuvre->titre }}"
             loading="lazy"
             class="h-52 w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
    </a>

    <div class="flex flex-1 flex-col p-5">
        <h2 class="text-lg font-semibold">
            <a href="{{ route('oeuvres.show', $oeuvre) }}" class="hover:text-violet-300">
                {{ $oeuvre->titre }}
            </a>
        </h2>

        <p class="text-xs font-medium uppercase tracking-wide text-[#6b6b7e]">
            {{ ucfirst($oeuvre->type ?? '') }}
            ·
            {{ $oeuvre->annee_parution ?? 'Année inconnue' }}
            ·
            {{ $oeuvre->studio_animation ?? 'Studio inconnu' }}
        </p>

        <x-genre-badges :genres="$oeuvre->genres" class="my-3"/>

        <div class="space-y-0.5">
            <p class="text-sm">
                Auteur : {{ $oeuvre->auteur ?? 'Non renseigné' }}
            </p>

            <p class="text-sm">
                Statut : {{ str_replace('_', ' ', $oeuvre->statut ?? 'Non renseigné') }}
            </p>

            @if ($oeuvre->nombre_tomes)
                <p class="text-sm">
                    Nombre de tomes : {{ $oeuvre->nombre_tomes }}
                </p>
            @endif

            @if ($oeuvre->nombre_episodes)
                <p class="text-sm">
                    Nombre d'épisodes : {{ $oeuvre->nombre_episodes }}
                </p>
            @endif
        </div>

        <x-oeuvre-actions :oeuvre="$oeuvre" class="mt-auto pt-4"/>
    </div>

</article>
