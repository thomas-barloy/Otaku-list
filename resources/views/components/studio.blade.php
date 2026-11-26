@props([
    'studio' => null,
])

@if ($studio)
    <div class="rounded-lg border border-gray-700/40 p-4">
        <div class="font-semibold">{{ $studio->nom }}</div>
        <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-[#a1a1b5]">
            @if ($studio->pays)
                <span>Pays : {{ $studio->pays }}</span>
            @endif
            @if ($studio->annee_creation)
                <span>Création : {{ $studio->annee_creation }}</span>
            @endif
        </div>
    </div>
@else
    <p class="text-sm text-[#a1a1b5]">Aucun studio renseigné.</p>
@endif
