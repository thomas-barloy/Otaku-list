@props(['oeuvre'])

@auth
    <div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2']) }}>
        <a href="{{ route('oeuvres.edit', $oeuvre) }}" class="btn btn-secondary">
            <i class="fa-solid fa-pen-to-square"></i> Modifier
        </a>
    </div>
@endauth
