<x-layout.app title="Œuvres - Otaku List">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <h1>Liste des œuvres</h1>

        @can('create', \App\Models\Oeuvre::class)
            <a href="{{ route('oeuvres.create') }}" class="btn">
                <i class="fa-solid fa-plus"></i> Ajouter une œuvre
            </a>
        @endcan
    </div>

    <form method="GET" action="{{ route('oeuvres.index') }}" class="mb-6 flex flex-wrap items-end gap-3">
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Statut</label>
            <select id="status" name="status" class="mt-1 rounded-md border-gray-300 text-sm shadow-sm">
                <option value="">Tous les statuts</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($statutSelectionne === $status)>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit"
                class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-500">
            Filtrer
        </button>
    </form>

    <x-oeuvre-grid :oeuvres="$oeuvres"/>
</x-layout.app>
