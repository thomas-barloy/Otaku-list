@props(['oeuvre'])

@canany(['update', 'delete'], $oeuvre)
    <div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2']) }}
         x-data="{ showConfirm: false }">
        @can('update', $oeuvre)
            <a href="{{ route('oeuvres.edit', $oeuvre) }}" class="btn btn-secondary">
                <i class="fa-solid fa-pen-to-square"></i> Modifier
            </a>
        @endcan

        @can('delete', $oeuvre)
            <button type="button" x-show="! showConfirm" x-on:click="showConfirm = true" class="btn-danger">
                <i class="fa-solid fa-trash"></i> Supprimer
            </button>

            {{-- Écran de confirmation avant suppression --}}
            <div x-cloak x-show="showConfirm"
                 class="w-full rounded-xl border border-red-500/40 bg-red-950/40 p-3">
                <p class="text-sm">
                    Êtes-vous sûr de vouloir supprimer « {{ $oeuvre->titre }} » ? Cette action est irréversible.
                </p>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <button type="button" x-on:click="showConfirm = false" class="btn-secondary">Annuler</button>

                    <form method="POST" action="{{ route('oeuvres.destroy', $oeuvre) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Confirmer la suppression</button>
                    </form>
                </div>
            </div>
        @endcan
    </div>
@endcanany
