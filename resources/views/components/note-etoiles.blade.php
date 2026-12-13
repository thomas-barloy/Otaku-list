@props(['note'])

<span {{ $attributes->merge(['class' => 'inline-flex text-amber-400']) }} title="{{ $note }}/{{ \App\Models\Avis::NOTE_MAX }}">
    @for ($i = 1; $i <= \App\Models\Avis::NOTE_MAX; $i++)
        <i class="{{ $i <= round($note) ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
    @endfor
</span>
