<!-- resources/views/components/partials/alert.blade.php -->
<div {{ $attributes->merge(['class' => "rounded-lg border p-4 {$type} {$containerClasses}"]) }}
     @if($dismissible) x-data="{ show: true }" x-show="show" x-transition @endif>
    <div class="flex">
        <div class="flex-shrink-0">
            <!-- Icône SVG -->
            <svg class="h-5 w-5 {{ $iconClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                {!! $svgPath !!}
            </svg>
        </div>
        <div class="ml-3 flex-1">
            @if($title)
                <h3 class="text-sm font-medium {{ $titleClasses }}">
                    {{ $title }}
                </h3>
            @endif
            <div class="@if($title) mt-2 @endif text-sm">
                {{ $slot }}
            </div>
        </div>
        @if($dismissible)
            <div class="ml-auto pl-3">
                <div class="-mx-1.5 -my-1.5">
                    <button @click="show = false"
                            type="button"
                            class="inline-flex rounded-md p-1.5 {{ $iconClasses }} hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-600 focus:ring-offset-2 focus:ring-offset-gray-50">
                        <span class="sr-only">Fermer</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                  d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>
