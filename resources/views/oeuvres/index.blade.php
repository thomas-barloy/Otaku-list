<x-layout.app title="Œuvres - Otaku List">
    <div class="page-header flex flex-wrap items-center justify-between gap-4">
        <h1>Liste des œuvres</h1>

        @can('create', \App\Models\Oeuvre::class)
            <a href="{{ route('oeuvres.create') }}" class="btn">
                <i class="fa-solid fa-plus"></i> Ajouter une œuvre
            </a>
        @endcan
    </div>

    <form method="GET" action="{{ route('oeuvres.index') }}" class="filter-bar mb-8 flex flex-wrap items-end gap-3">
        <div>
            <label for="status" class="mb-1.5 block">Statut</label>
            <select id="status" name="status" class="w-auto">
                <option value="">Tous les statuts</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($statutSelectionne === $status)>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn">
            Filtrer
        </button>
    </form>

    <x-oeuvre-grid :oeuvres="$oeuvres"/>
</x-layout.app>
