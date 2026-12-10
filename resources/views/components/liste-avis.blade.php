@props([
    'avis',
    'oeuvre' => null,          // fourni sur la page d'une œuvre : permet d'ajouter un avis
    'titre' => 'Avis des lecteurs',
    'afficherOeuvre' => false, // true dans le profil : affiche l'œuvre concernée
])

@php
    $moyenne = $avis->isNotEmpty() ? round($avis->avg('note'), 1) : null;
@endphp

<section>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h2 class="flex items-center gap-3 text-xl font-bold">
            {{ $titre }} ({{ $avis->count() }})
            @if ($moyenne !== null && $oeuvre)
                <span class="flex items-center gap-2 text-sm font-normal">
                    <x-note-etoiles :note="$moyenne"/> {{ $moyenne }}/{{ \App\Models\Avis::NOTE_MAX }}
                </span>
            @endif
        </h2>

        @if ($oeuvre)
            @can('create', [\App\Models\Avis::class, $oeuvre])
                <button type="button" class="btn btn-sm" onclick="document.getElementById('avis-ajout').showModal()">
                    <i class="fa-solid fa-pen-to-square"></i> Donner mon avis
                </button>
            @endcan
        @endif
    </div>

    @if ($avis->isEmpty())
        <p class="text-sm text-[#a1a1b5]">Aucun avis pour le moment.</p>
    @else
        <div class="grid gap-3">
            @foreach ($avis as $unAvis)
                <x-avis-card :avis="$unAvis" :afficher-oeuvre="$afficherOeuvre"/>
            @endforeach
        </div>
    @endif

    @if ($oeuvre)
        @can('create', [\App\Models\Avis::class, $oeuvre])
            <x-modal id="avis-ajout" :title="'Mon avis sur '.$oeuvre->titre">
                <x-avis-form :action="route('oeuvres.avis.store', $oeuvre)" prefix="avis-ajout"/>
            </x-modal>
        @endcan
    @endif
</section>
