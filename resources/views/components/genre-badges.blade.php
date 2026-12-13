@props(['genres'])

@if ($genres->isEmpty())
    <span class="text-sm text-[#a1a1b5]">Aucun genre renseigné</span>
@else
    <ul {{ $attributes->merge(['class' => 'flex flex-wrap gap-2']) }}>
        @foreach ($genres as $genre)
            <li class="rounded-full border border-purple-500/40 bg-purple-500/15 px-3 py-1 text-xs font-semibold text-purple-200">
                {{ $genre->nom }}
            </li>
        @endforeach
    </ul>
@endif
