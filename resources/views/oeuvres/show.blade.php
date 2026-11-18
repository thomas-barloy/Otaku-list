@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <!-- Affichage de l'image ou d'une image par défaut -->
                    @if(!empty($oeuvre->image))
                        <img src="{{ asset('storage/' . $oeuvre->image) }}" class="card-img-top" alt="{{ $oeuvre->title }}" style="max-height: 400px; object-fit: cover;">
                    @else
                        <img src="{{ asset('images/default-oeuvre.png') }}" class="card-img-top" alt="Image par défaut" style="max-height: 400px; object-fit: cover;">
                    @endif

                    <div class="card-body">
                        <h1 class="card-title h3 mb-3">{{ $oeuvre->title }}</h1>

                        <p class="card-text">
                            <strong>Description :</strong><br>
                            {{ $oeuvre->description ?? 'Aucune description disponible.' }}
                        </p>

                        <!-- Ajoutez d'autres champs selon votre structure de base de données (genre, auteur, année, etc.) -->

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('oeuvres.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour à la liste
                            </a>

                            <div class="btn-group">
                                @can('update', $oeuvre)
                                    <a href="{{ route('oeuvres.edit', $oeuvre->id) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                @endcan

                                @can('delete', $oeuvre)
                                    <form action="{{ route('oeuvres.destroy', $oeuvre->id) }}" method="POST" class="ms-2" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette œuvre ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
