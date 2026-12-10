@extends('layouts.app')

@section('title', 'Page de contact')

@section('content')
    <div class="page-intro">
        <h1>Contactez nous</h1>
        <p>voila euh hésitez pas a nous contactader merci de votre lecture</p>
    </div>
    <div class="my-6 max-w-3xl space-y-4">
        <!-- Message de Succès -->
        <x-partials.alert type="success" title="Opération réussie !" dismissible>
            Votre message a bien été envoyé.
        </x-partials.alert>

        <!-- Message d'Erreur -->
        <x-partials.alert type="error" title="Erreur réseau" dismissible>
            Impossible de joindre le serveur. Veuillez réessayer.
        </x-partials.alert>

        <!-- Message d'Avertissement -->
        <x-partials.alert type="warning" title="Attention" dismissible>
            Votre session expire bientôt.
        </x-partials.alert>

        <!-- Message d'Information -->
        <x-partials.alert type="info" title="Information" dismissible>
            Notre équipe vous répondra sous 24h.
        </x-partials.alert>
    </div>
@endsection
