@props([
    'lectures',
    'oeuvresDisponibles', // œuvres pas encore suivies : alimentent le formulaire d'ajout
    'titre' => 'Mes lectures',
])

<section>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-xl font-bold">{{ $titre }} ({{ $lectures->count() }})</h2>

        @can('create', \App\Models\Lecture::class)
            @if ($oeuvresDisponibles->isNotEmpty())
                <button type="button" class="btn btn-sm" onclick="document.getElementById('lecture-ajout').showModal()">
                    <i class="fa-solid fa-plus"></i> Ajouter une lecture
                </button>
            @endif
        @endcan
    </div>

    @if ($lectures->isEmpty())
        <p class="text-sm text-[#a1a1b5]">Vous ne suivez encore aucune œuvre.</p>
    @else
        <div class="grid gap-3">
            @foreach ($lectures as $lecture)
                <x-lecture-card :lecture="$lecture"/>
            @endforeach
        </div>
    @endif

    @can('create', \App\Models\Lecture::class)
        @if ($oeuvresDisponibles->isNotEmpty())
            <x-modal id="lecture-ajout" title="Ajouter une lecture">
                <form method="POST" action="{{ route('lectures.store') }}" class="grid gap-4">
                    @csrf
                    <div>
                        <x-label class="mb-2" for="lecture-ajout-oeuvre" value="Œuvre"/>
                        <select id="lecture-ajout-oeuvre" name="oeuvre_id" class="block w-full" required>
                            @foreach ($oeuvresDisponibles as $oeuvre)
                                <option value="{{ $oeuvre->id }}" @selected((int) old('oeuvre_id') === $oeuvre->id)>
                                    {{ $oeuvre->titre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <x-lecture-form prefix="lecture-ajout"/>

                    <div class="flex justify-end">
                        <button type="submit" class="btn">Ajouter</button>
                    </div>
                </form>
            </x-modal>
        @endif
    @endcan
</section>
