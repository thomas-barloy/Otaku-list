@props([
    'oeuvre' => null,
    'studios' => collect(),
    'genres' => collect(),
    'action',
    'method' => 'POST',
    'submit' => 'Enregistrer',
    'cancel',
])

<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-y-4">
        {{-- Titres --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-label class="mb-2" for="titre_francais" value="Titre français"/>
                <x-input id="titre_francais" type="text" name="titre_francais"
                         :value="old('titre_francais', $oeuvre?->titre_francais)" autofocus/>
            </div>

            <div>
                <x-label class="mb-2" for="titre_original" value="Titre original"/>
                <x-input id="titre_original" type="text" name="titre_original"
                         :value="old('titre_original', $oeuvre?->titre_original)" required/>
            </div>
        </div>

        {{-- Type & Statut --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-label class="mb-2" for="type" value="Type"/>
                <x-input id="type" type="text" name="type" list="types-oeuvre"
                         placeholder="Manga, Anime, Manga / Anime…"
                         :value="old('type', $oeuvre?->type)" required/>
                <datalist id="types-oeuvre">
                    @foreach (\App\Models\Oeuvre::TYPES as $typeSuggere)
                        <option value="{{ $typeSuggere }}"></option>
                    @endforeach
                </datalist>
            </div>

            <div>
                <x-label class="mb-2" for="statut" value="Statut"/>
                <select id="statut" name="statut" class="block w-full" required>
                    <option value="" disabled @selected(! old('statut', $oeuvre?->statut))>Sélectionnez un statut</option>
                    @foreach (\App\Models\Oeuvre::STATUTS as $statut)
                        <option value="{{ $statut }}" @selected(old('statut', $oeuvre?->statut) === $statut)>
                            {{ $statut }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Genres (relation N-N, sélection multiple) --}}
        @php
            $genresCoches = collect(old('genres', $oeuvre?->genres?->pluck('id')->all() ?? []))
                ->map(fn ($id) => (int) $id);
        @endphp
        <fieldset>
            <legend class="mb-2 block text-sm font-medium">Genres</legend>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                @foreach ($genres as $genre)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="genres[]" value="{{ $genre->id }}"
                            @checked($genresCoches->contains($genre->id))>
                        {{ $genre->nom }}
                    </label>
                @endforeach
            </div>
        </fieldset>

        {{-- Année de parution --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-label class="mb-2" for="annee_parution" value="Année de parution"/>
                <x-input id="annee_parution" type="number" name="annee_parution" min="1900"
                         max="{{ date('Y') + 5 }}"
                         :value="old('annee_parution', $oeuvre?->annee_parution)"/>
            </div>
        </div>

        {{-- Auteur & Studio --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-label class="mb-2" for="auteur" value="Auteur"/>
                <x-input id="auteur" type="text" name="auteur" :value="old('auteur', $oeuvre?->auteur)"/>
            </div>

            <div>
                <x-label class="mb-2" for="studio_id" value="Studio d'animation"/>
                <select id="studio_id" name="studio_id" class="block w-full">
                    <option value="">-- Aucun studio --</option>
                    @foreach ($studios as $studio)
                        <option value="{{ $studio->id }}"
                            @selected((string) old('studio_id', $oeuvre?->studio_id) === (string) $studio->id)>
                            {{ $studio->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Nombre de tomes & Nombre d'épisodes --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-label class="mb-2" for="nombre_tomes" value="Nombre de tomes"/>
                <x-input id="nombre_tomes" type="number" name="nombre_tomes" min="1"
                         :value="old('nombre_tomes', $oeuvre?->nombre_tomes)"/>
            </div>

            <div>
                <x-label class="mb-2" for="nombre_episodes" value="Nombre d'épisodes"/>
                <x-input id="nombre_episodes" type="number" name="nombre_episodes" min="1"
                         :value="old('nombre_episodes', $oeuvre?->nombre_episodes)"/>
            </div>
        </div>

        {{-- Description --}}
        <div>
            <x-label class="mb-2" for="description" value="Description"/>
            <textarea id="description" name="description" rows="5"
                      class="block w-full">{{ old('description', $oeuvre?->description) }}</textarea>
        </div>

        {{-- Image locale ou URL externe --}}
        <div>
            <x-label class="mb-2" for="image" value="Image locale (JPG, PNG ou WebP, 2 Mo max)"/>
            @if ($oeuvre?->image)
                <img src="{{ $oeuvre->image_url }}" alt="Image actuelle" class="mb-3 h-32 rounded-lg object-cover">
            @endif
            <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp" class="block w-full">
        </div>

        <div>
            <x-label class="mb-2" for="image_url" value="Ou URL externe du média"/>
            <x-input id="image_url" type="url" name="image_url" placeholder="https://..."
                     :value="old('image_url', $oeuvre && \Illuminate\Support\Str::startsWith($oeuvre->image ?? '', ['http://', 'https://']) ? $oeuvre->image : '')"/>
        </div>

        {{-- Boutons d'action --}}
        <div class="mt-2 flex items-center justify-end gap-3">
            <a href="{{ $cancel }}" class="btn btn-secondary">Annuler</a>
            <button type="submit">{{ $submit }}</button>
        </div>
    </div>
</form>
