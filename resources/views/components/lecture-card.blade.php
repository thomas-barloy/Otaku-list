@props(['lecture'])

@php
    $oeuvre = $lecture->oeuvre;
    $idModal = "lecture-{$lecture->user_id}-{$lecture->oeuvre_id}";
    $couleurs = [
        \App\Models\Lecture::STATUT_EN_COURS => 'bg-blue-500/20 text-blue-200 border-blue-500/40',
        \App\Models\Lecture::STATUT_TERMINE => 'bg-green-500/20 text-green-200 border-green-500/40',
        \App\Models\Lecture::STATUT_A_VOIR => 'bg-amber-500/20 text-amber-200 border-amber-500/40',
    ];
@endphp

<article class="flex gap-4 rounded-lg border border-gray-700/40 p-4">
    <img src="{{ $oeuvre->image_url }}" alt="{{ $oeuvre->titre }}" loading="lazy"
         class="h-24 w-16 shrink-0 rounded-md object-cover">

    <div class="flex min-w-0 flex-1 flex-col">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('oeuvres.show', $oeuvre) }}" class="truncate font-semibold hover:underline">
                {{ $oeuvre->titre }}
            </a>
            <span class="rounded-full border px-2 py-0.5 text-xs font-semibold {{ $couleurs[$lecture->statut] ?? '' }}">
                {{ $lecture->libelleStatut() }}
            </span>
        </div>

        <p class="mt-1 line-clamp-3 text-sm text-[#a1a1b5]">
            {{ $lecture->note_personnelle ?: 'Aucune note personnelle.' }}
        </p>

        <div class="mt-auto flex gap-2 pt-3">
            @can('update', $lecture)
                <button type="button" class="btn btn-sm btn-secondary"
                        onclick="document.getElementById('{{ $idModal }}-edit').showModal()">
                    <i class="fa-solid fa-pen"></i> Modifier
                </button>
            @endcan
            @can('delete', $lecture)
                <button type="button" class="btn btn-sm btn-danger"
                        onclick="document.getElementById('{{ $idModal }}-delete').showModal()">
                    <i class="fa-solid fa-trash"></i> Supprimer
                </button>
            @endcan
        </div>
    </div>
</article>

@can('update', $lecture)
    <x-modal :id="$idModal.'-edit'" :title="'Modifier ma lecture : '.$oeuvre->titre">
        <form method="POST" action="{{ route('lectures.update', [$lecture->user_id, $lecture->oeuvre_id]) }}" class="grid gap-4">
            @csrf
            @method('PUT')
            <x-lecture-form :lecture="$lecture" :prefix="$idModal"/>
            <div class="flex justify-end">
                <button type="submit" class="btn">Enregistrer</button>
            </div>
        </form>
    </x-modal>
@endcan

@can('delete', $lecture)
    <x-modal :id="$idModal.'-delete'" title="Confirmer la suppression">
        <p class="mb-6">Retirer « {{ $oeuvre->titre }} » de vos lectures ?</p>
        <form method="POST" action="{{ route('lectures.destroy', [$lecture->user_id, $lecture->oeuvre_id]) }}"
              class="flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" class="btn btn-secondary" onclick="this.closest('dialog').close()">Annuler</button>
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
    </x-modal>
@endcan
