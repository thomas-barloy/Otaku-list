{{-- Formulaire de création / modification d'un avis --}}
@props([
    'action',
    'method' => 'POST',
    'avis' => null,
    'prefix' => 'avis',
    'submit' => 'Publier',
])

<form method="POST" action="{{ $action }}" class="grid gap-4">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div>
        <x-label class="mb-2" for="{{ $prefix }}-titre" value="Titre"/>
        <x-input id="{{ $prefix }}-titre" type="text" name="titre" maxlength="255" required
                 :value="$avis?->titre"/>
    </div>

    <div>
        <x-label class="mb-2" for="{{ $prefix }}-note" value="Note"/>
        <select id="{{ $prefix }}-note" name="note" class="block w-full" required>
            @for ($n = \App\Models\Avis::NOTE_MAX; $n >= \App\Models\Avis::NOTE_MIN; $n--)
                <option value="{{ $n }}" @selected(($avis?->note ?? \App\Models\Avis::NOTE_MAX) === $n)>
                    {{ str_repeat('★', $n) }}{{ str_repeat('☆', \App\Models\Avis::NOTE_MAX - $n) }} ({{ $n }}/{{ \App\Models\Avis::NOTE_MAX }})
                </option>
            @endfor
        </select>
    </div>

    <div>
        <x-label class="mb-2" for="{{ $prefix }}-contenu" value="Commentaire"/>
        <textarea id="{{ $prefix }}-contenu" name="contenu" rows="5" maxlength="5000" required
                  class="block w-full">{{ $avis?->contenu }}</textarea>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="btn">{{ $submit }}</button>
    </div>
</form>
