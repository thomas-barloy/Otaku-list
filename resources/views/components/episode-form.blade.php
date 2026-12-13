@props([
    'oeuvre',
    'episode' => null,
    'prochainNumero' => 1,
    'action',
    'method' => 'POST',
    'submit' => 'Enregistrer',
    'cancel',
])

<form method="POST" action="{{ $action }}">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-y-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-label class="mb-2" for="numero" value="Numéro d'épisode"/>
                <x-input id="numero" type="number" name="numero" min="1"
                         :value="old('numero', $episode?->numero ?? $prochainNumero)" required autofocus/>
                @error('numero')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <x-label class="mb-2" for="duree_minutes" value="Durée (en minutes)"/>
                <x-input id="duree_minutes" type="number" name="duree_minutes" min="1"
                         :value="old('duree_minutes', $episode?->duree_minutes)"/>
                @error('duree_minutes')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <x-label class="mb-2" for="titre" value="Titre de l'épisode"/>
            <x-input id="titre" type="text" name="titre"
                     :value="old('titre', $episode?->titre)" required/>
            @error('titre')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <x-label class="mb-2" for="date_diffusion" value="Date de diffusion"/>
            <x-input id="date_diffusion" type="date" name="date_diffusion"
                     :value="old('date_diffusion', $episode?->date_diffusion?->format('Y-m-d'))"/>
            @error('date_diffusion')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <x-label class="mb-2" for="description" value="Synopsis / Description"/>
            <textarea id="description" name="description" rows="4"
                      class="block w-full">{{ old('description', $episode?->description) }}</textarea>
            @error('description')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-2 flex items-center justify-end gap-3">
            <a href="{{ $cancel }}" class="btn btn-secondary">Annuler</a>
            <button type="submit">{{ $submit }}</button>
        </div>
    </div>
</form>
