@props([
    'episode',
    'oeuvre' => null,
])

@php
    $oeuvre = $oeuvre ?? $episode->oeuvre;
@endphp

<div class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-gray-700/40 p-4">
    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center gap-2 text-xs text-[#a1a1b5]">
            <span class="font-semibold text-indigo-400">Ép. {{ $episode->numero }}</span>
            @if ($episode->duree_minutes)
                <span>• {{ $episode->duree_minutes }} min</span>
            @endif
            @if ($episode->date_diffusion)
                <span>• {{ $episode->date_diffusion->format('d/m/Y') }}</span>
            @endif
        </div>

        <a href="{{ route('oeuvres.episodes.show', [$oeuvre, $episode]) }}"
           class="mt-1 block truncate font-medium hover:underline">
            {{ $episode->titre }}
        </a>

        @if ($episode->description)
            <p class="mt-1 line-clamp-2 text-sm text-[#a1a1b5]">
                {{ $episode->description }}
            </p>
        @endif
    </div>

    <div class="flex shrink-0 items-center gap-2">
        @can('update', $episode)
            <a href="{{ route('oeuvres.episodes.edit', [$oeuvre, $episode]) }}" class="btn btn-sm btn-secondary">
                Modifier
            </a>
        @endcan

        @can('delete', $episode)
            <form method="POST" action="{{ route('oeuvres.episodes.destroy', [$oeuvre, $episode]) }}"
                  onsubmit="return confirm('Supprimer l\'épisode n°{{ $episode->numero }} ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
            </form>
        @endcan
    </div>
</div>
