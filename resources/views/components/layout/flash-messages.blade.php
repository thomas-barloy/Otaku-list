@php use App\View\Components\Partials\Alert; @endphp
@foreach (array_keys(Alert::TYPES) as $type)
    @if (session($type))
        <div class="mx-auto max-w-8xl px-4 sm:px-6 lg:px-8 py-4">
            <x-partials.alert :type="$type" dismissible>
                {{ session($type) }}
            </x-partials.alert>
        </div>
    @endif
@endforeach
