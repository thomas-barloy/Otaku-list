@props([
    'episode',
    'oeuvre' => null,
])

@php
    $oeuvre = $oeuvre ?? $episode->oeuvre;
@endphp

<div>
    <div class="mb-2 flex flex-wrap items-center gap-2 text-sm text-[#a1a1b5]">
        @if ($oeuvre)
            <span>{{ $oeuvre->titre }}</span>
            <span>•</span>
        @endif
        <span>Épisode n°{{ $episode->numero }}</span>
        @if ($episode->duree_minutes)
            <span>•</span>
            <span>{{ $episode->duree_minutes }} min</span>
        @endif
        @if ($episode->date_diffusion)
            <span>•</span>
            <span>Diffusé le {{ $episode->date_diffusion->format('d/m/Y') }}</span>
        @endif
    </div>

    <h1 class="mb-4 text-2xl font-bold">{{ $episode->titre }}</h1>

    <div class="mt-4">
        <h2 class="mb-2 text-lg font-semibold">Synopsis</h2>
        <p class="whitespace-pre-line leading-relaxed text-[#a1a1b5]">
            {{ $episode->description ?? 'Aucun synopsis disponible pour cet épisode.' }}
        </p>
    </div>
</div>
