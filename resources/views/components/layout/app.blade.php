
<x-layout.app>
    <!-- Contenu de la page -->
    @if(($errors->any()))
        <div class="mx-auto max-w-8xl px-4 sm:px-6 lg:px-8 py-4">
            <x-partials.alert type="error" title="Il y a eu des erreurs lors de la soumission du formulaire." dismissible>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-partials.alert>
        </div>
    @endif
    <!-- Contenu de la page -->
</x-layout.app>
