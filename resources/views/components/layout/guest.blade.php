@props(['title' => 'Otaku List'])
@php
    use App\View\Components\Partials\Alert;

    // Messages de statut renvoyés par Fortify (clé "status").
    $fortifyStatuses = [
        'password-updated' => 'Votre mot de passe a été modifié.',
        'profile-information-updated' => 'Votre profil a été mis à jour.',
        'verification-link-sent' => 'Un nouveau lien de vérification vous a été envoyé par e-mail.',
    ];
@endphp
    <!DOCTYPE html>
<html lang="fr">
@include('head', ['title' => $title])
<body>
@include('header')
<main>
    {{-- Messages de la session (success, error, warning, info) --}}
    @foreach (array_keys(Alert::TYPES) as $type)
        @if (session($type))
            <div class="mx-auto max-w-8xl px-4 sm:px-6 lg:px-8 py-4">
                <x-partials.alert :type="$type" dismissible>
                    {{ session($type) }}
                </x-partials.alert>
            </div>
        @endif
    @endforeach

    @if (session('status'))
        <div class="mx-auto max-w-8xl px-4 sm:px-6 lg:px-8 py-4">
            <x-partials.alert type="success" dismissible>
                {{ $fortifyStatuses[session('status')] ?? session('status') }}
            </x-partials.alert>
        </div>
    @endif

    {{-- Erreurs de validation --}}
    @if ($errors->any())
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

    <div class="mx-auto max-w-md">
        {{ $slot }}
    </div>
</main>
@include('footer')
</body>
</html>

