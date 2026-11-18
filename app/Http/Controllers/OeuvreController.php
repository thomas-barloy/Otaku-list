<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Oeuvre;
use Illuminate\Http\Response;

class OeuvreController extends Controller
{
    private const STATUS_COOKIE_MINUTES = 60 * 24 * 30;

    public function index(Request $request): Response
    {
        // Récupération du statut sélectionné
        $status = $request->has('status')
            ? ($request->query('status') ?: null)
            : ($request->cookie('status') ?: null);

        // Récupération des œuvres avec filtrage par statut
        $oeuvres = Oeuvre::query()
            ->ofStatus($status)
            ->orderBy('titre_francais', 'asc')
            ->get();

        // Récupération des différents statuts disponibles
        $statuses = Oeuvre::query()
            ->whereNotNull('statut')
            ->distinct()
            ->orderBy('statut')
            ->pluck('statut');

        // Affichage de la vue et sauvegarde du filtre
        return response()
            ->view('oeuvres.index', [
                'oeuvres' => $oeuvres,
                'statuses' => $statuses,
                'statutSelectionne' => $status,
            ])
            ->cookie(
                'status',
                (string) $status,
                self::STATUS_COOKIE_MINUTES
            );
    }

    public function create(Request $request)
    {
        return view('oeuvres.create');
    }

    public function store(Request $request){
        // Validation des données
        $request->validate([
            'titre_original' => 'required|string|max:255',
            'titre_francais' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'annee_parution' => 'required|string|max:255',
            'statut' => 'required|string|max:255',
            'studio_animation' => 'required|string|max:255',
            'nombre_tomes' => 'required|string|max:255',
            'nombre_episodes' => 'required|string|max:255',
        ]);
        // Si la validation échoue, Laravel redirige automatiquement l'utilisateur vers le formulaire avec les erreurs.
        // Création d'une nouvelle œuvre
        $oeuvre = new Oeuvre();
        $oeuvre->titre_original = $request->input('titre_original');
        $oeuvre->titre_francais = $request->input('titre_francais');
        $oeuvre->type = $request->input('type');
        $oeuvre->genre = $request->input('genre');
        $oeuvre->auteur = $request->input('auteur');
        $oeuvre->annee_parution = $request->input('annee_parution');
        $oeuvre->statut = $request->input('statut');
        $oeuvre->studio_animation = $request->input('studio_animation');
        $oeuvre->nombre_tomes = $request->input('nombre_tomes');
        $oeuvre->nombre_episodes = $request->input('nombre_episodes');
        // autres champs à remplir
        $oeuvre->save();
        // Redirection avec un message de succès
        return redirect()->route('oeuvres.index')->with('success', 'Oeuvre créée avec succès.');
    }
}
