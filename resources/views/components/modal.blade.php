@props([
    'id',
    'title' => null,
])

<dialog id="{{ $id }}"
    {{ $attributes->merge(['class' => 'm-auto w-full max-w-lg rounded-xl border border-gray-700/40 bg-[#151522] p-6 text-left text-white backdrop:bg-black/70']) }}>
    <div class="mb-4 flex items-center justify-between gap-4">
        @if ($title)
            <h2 class="text-lg font-bold">{{ $title }}</h2>
        @endif
        <form method="dialog">
            <button type="submit" class="btn btn-sm btn-secondary" aria-label="Fermer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </form>
    </div>

    {{ $slot }}
</dialog>
