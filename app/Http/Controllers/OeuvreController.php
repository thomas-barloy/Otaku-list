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

    /**
     * Affiche les détails d'une œuvre spécifique.
     */
    public function show($id)
    {
        // Récupère l'œuvre ou génère une erreur 404 si elle n'est pas trouvée
        $oeuvre = Oeuvre::findOrFail($id);

        // Retourne la vue en lui passant l'œuvre
        return view('oeuvres.show', compact('oeuvre'));
    }
}
