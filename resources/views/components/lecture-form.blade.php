@props([
    'lecture' => null,
    'prefix' => 'lecture',
])

<div>
    <x-label class="mb-2" for="{{ $prefix }}-statut" value="Statut"/>
    <select id="{{ $prefix }}-statut" name="statut" class="block w-full" required>
        @foreach (\App\Models\Lecture::STATUTS as $valeur => $libelle)
            <option value="{{ $valeur }}" @selected(($lecture?->statut ?? \App\Models\Lecture::STATUT_EN_COURS) === $valeur)>
                {{ $libelle }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <x-label class="mb-2" for="{{ $prefix }}-note" value="Note personnelle"/>
    <textarea id="{{ $prefix }}-note" name="note_personnelle" rows="3" maxlength="1000"
              class="block w-full" placeholder="Où en êtes-vous ?">{{ $lecture?->note_personnelle }}</textarea>
</div>
