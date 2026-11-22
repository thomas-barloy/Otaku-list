@props(['oeuvre'])

<article class="rounded-lg border bg-white p-4 shadow-sm">

    <a href="{{ route('oeuvres.show', $oeuvre) }}" class="block">
        <img src="{{ $oeuvre->image_url }}"
             alt="{{ $oeuvre->titre }}"
             loading="lazy"
             class="mb-4 h-48 w-full rounded-xl object-cover">
    </a>

    <h2 class="text-lg font-semibold">
        <a href="{{ route('oeuvres.show', $oeuvre) }}" class="hover:text-pink-400">
            {{ $oeuvre->titre }}
        </a>
    </h2>

    <p class="text-sm text-gray-500">
        {{ ucfirst($oeuvre->type ?? '') }}
        ·
        {{ $oeuvre->annee_parution ?? 'Année inconnue' }}
        ·
        {{ $oeuvre->studio_animation ?? 'Studio inconnu' }}
    </p>

    <p class="text-sm">
        Genre : {{ $oeuvre->genre ?? 'Non renseigné' }}
    </p>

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

    <x-oeuvre-actions :oeuvre="$oeuvre" class="mt-4"/>

</article>
