@props([
    'oeuvre',
    'episodes' => null,
])

@php
    $listeEpisodes = ($episodes ?? $oeuvre->episodes)->sortBy('numero');
@endphp

<div>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-xl font-bold">Épisodes ({{ $listeEpisodes->count() }})</h2>

        @can('create', \App\Models\Episode::class)
            <a href="{{ route('oeuvres.episodes.create', $oeuvre) }}" class="btn btn-sm">
                <i class="fa-solid fa-plus"></i> Ajouter un épisode
            </a>
        @endcan
    </div>

    @if ($listeEpisodes->isEmpty())
        <p class="text-sm text-[#a1a1b5]">Aucun épisode enregistré pour cette œuvre pour le moment.</p>
    @else
        <div class="grid gap-3">
            @foreach ($listeEpisodes as $episode)
                <x-episode-card :episode="$episode" :oeuvre="$oeuvre"/>
            @endforeach
        </div>
    @endif
</div>
