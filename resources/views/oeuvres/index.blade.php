blade
@extends('layouts.app')

@section('title', 'Œuvres - Otaku List')

@section('content')
    <h1>Liste des œuvres</h1>
    <x-oeuvre-grid :oeuvres="$oeuvres" />
@endsection
