<x-layout.app :title="'Épisode '.$episode->numero.' - '.$oeuvre->titre">
    <div class="mx-auto max-w-3xl py-6">
        <div class="auth-card">
            <x-episode :episode="$episode" :oeuvre="$oeuvre"/>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('oeuvres.show', $oeuvre) }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Retour à l'œuvre
                </a>

                <div class="flex items-center gap-2">
                    @can('update', $episode)
                        <a href="{{ route('oeuvres.episodes.edit', [$oeuvre, $episode]) }}" class="btn">
                            Modifier
                        </a>
                    @endcan

                    @can('delete', $episode)
                        <form method="POST" action="{{ route('oeuvres.episodes.destroy', [$oeuvre, $episode]) }}"
                              onsubmit="return confirm('Supprimer cet épisode ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-layout.app>
