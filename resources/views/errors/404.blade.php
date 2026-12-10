@extends('layouts.app')

@section('title', 'Page introuvable - Otaku List')

@section('content')
    <section class="error-page">
        <p class="error-kanji" aria-hidden="true">迷子</p>
        <p class="error-code">404</p>

        {{-- Étape 1 : on fait croire qu'on cherche la page --}}
        <div id="rick-loading">
            <h1>Recherche de la page perdue…</h1>
            <p class="error-text">Nos meilleurs ninjas fouillent le serveur, ne bougez pas.</p>
            <div class="rick-progress"><span></span></div>
        </div>

        {{-- Étape 2 : le piège --}}
        <div id="rick-reveal" hidden>
            <h1>On a retrouvé votre page !</h1>
            <p class="error-text">Ah non.</p>

            <div class="rick-frame">
                <img src="{{ asset('images/rickroll.gif') }}" alt="Rick Astley qui danse : vous venez de vous faire rickroll">
            </div>

            <p class="rick-escape">
                <a href="{{ route('home') }}">Bon d'accord, ramenez-moi à l'accueil</a>
            </p>
        </div>
    </section>

    <script>
        setTimeout(() => {
            document.getElementById('rick-loading').hidden = true;
            document.getElementById('rick-reveal').hidden = false;
        }, 2200);
    </script>
@endsection
