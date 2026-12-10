@props([
    'avis',
    'afficherOeuvre' => false,
])

@php
    $idModal = "avis-{$avis->oeuvre_id}-{$avis->user_id}";
@endphp

<article class="rounded-lg border border-gray-700/40 p-4">
    <header class="flex flex-wrap items-center justify-between gap-2">
        <div class="min-w-0">
            <h3 class="font-semibold">{{ $avis->titre }}</h3>
            <p class="text-xs text-[#a1a1b5]">
                @if ($afficherOeuvre)
                    sur <a href="{{ route('oeuvres.show', $avis->oeuvre) }}" class="underline">{{ $avis->oeuvre->titre }}</a>
                @else
                    par {{ $avis->user->prenom ?: $avis->user->name }}
                @endif
                · publié le {{ $avis->created_at?->translatedFormat('j F Y') }}
                @if ($avis->updated_at && $avis->created_at && $avis->updated_at->gt($avis->created_at))
                    (modifié)
                @endif
            </p>
        </div>
        <x-note-etoiles :note="$avis->note"/>
    </header>

    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#d4d4e0]">{{ $avis->contenu }}</p>

    @canany(['update', 'delete'], $avis)
        <div class="mt-3 flex justify-end gap-2">
            @can('update', $avis)
                <button type="button" class="btn btn-sm btn-secondary"
                        onclick="document.getElementById('{{ $idModal }}-edit').showModal()">
                    <i class="fa-solid fa-pen"></i> Modifier
                </button>
            @endcan
            @can('delete', $avis)
                <button type="button" class="btn btn-sm btn-danger"
                        onclick="document.getElementById('{{ $idModal }}-delete').showModal()">
                    <i class="fa-solid fa-trash"></i> Supprimer
                </button>
            @endcan
        </div>
    @endcanany
</article>

@can('update', $avis)
    <x-modal :id="$idModal.'-edit'" title="Modifier l’avis">
        <x-avis-form :action="route('oeuvres.avis.update', [$avis->oeuvre_id, $avis->user_id])"
                     method="PUT" :avis="$avis" :prefix="$idModal" submit="Enregistrer"/>
    </x-modal>
@endcan

@can('delete', $avis)
    <x-modal :id="$idModal.'-delete'" title="Confirmer la suppression">
        <p class="mb-6">Supprimer l’avis « {{ $avis->titre }} » ? Cette action est définitive.</p>
        <form method="POST" action="{{ route('oeuvres.avis.destroy', [$avis->oeuvre_id, $avis->user_id]) }}"
              class="flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" class="btn btn-secondary" onclick="this.closest('dialog').close()">Annuler</button>
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
    </x-modal>
@endcan
