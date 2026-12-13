<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Oeuvre;
use App\Models\Studio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OeuvreController extends Controller
{
    private const STATUS_COOKIE_MINUTES = 60 * 24 * 30;

    public function index(Request $request): Response
    {
        // Récupération du statut sélectionné
        $status = $request->has('status')
            ? ($request->query('status') ?: null)
            : ($request->cookie('status') ?: null);

        // Récupération des œuvres avec filtrage par statut et studio
        $oeuvres = Oeuvre::query()
            ->with(['studio', 'genres'])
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
     * Affiche les détails d'une œuvre (404 automatique si elle n'existe pas).
     */
    public function show(Oeuvre $oeuvre): View
    {
        $this->authorize('view', $oeuvre);

        $oeuvre->load([
            'studio',
            'genres',
            'episodes' => fn ($query) => $query->orderBy('numero'),
        ]);

        $avis = AvisController::avisDeLOeuvre($oeuvre);

        return view('oeuvres.show', compact('oeuvre', 'avis'));
    }

    /**
     * Affiche le formulaire de création d'une œuvre.
     */
    public function create(): View
    {
        $this->authorize('create', Oeuvre::class);

        $studios = Studio::orderBy('nom')->get();
        $genres = Genre::orderBy('nom')->get();

        return view('oeuvres.create', compact('studios', 'genres'));
    }

    /**
     * Enregistre une nouvelle œuvre.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Oeuvre::class);

        $donnees = $this->valider($request);

        if ($image = $this->stockerImage($request)) {
            $donnees['image'] = $image;
        } elseif ($request->filled('image_url')) {
            $donnees['image'] = $request->string('image_url')->toString();
        }

        $oeuvre = Oeuvre::create($donnees);
        $oeuvre->genres()->sync($request->input('genres', []));

        return redirect()
            ->route('oeuvres.index')
            ->with('success', "L'œuvre « {$oeuvre->titre} » a été créée avec succès.");
    }

    /**
     * Affiche le formulaire de modification d'une œuvre.
     */
    public function edit(Oeuvre $oeuvre): View
    {
        $this->authorize('update', $oeuvre);

        $studios = Studio::orderBy('nom')->get();
        $genres = Genre::orderBy('nom')->get();
        $oeuvre->load('genres');

        return view('oeuvres.edit', compact('oeuvre', 'studios', 'genres'));
    }

    /**
     * Met à jour une œuvre.
     */
    public function update(Request $request, Oeuvre $oeuvre): RedirectResponse
    {
        $this->authorize('update', $oeuvre);

        $donnees = $this->valider($request);

        if ($image = $this->stockerImage($request)) {
            // Nouvelle image locale : on supprime l'ancienne si elle était locale
            $this->supprimerImage($oeuvre);
            $donnees['image'] = $image;
        } elseif ($request->filled('image_url')) {
            // URL externe saisie : si l'ancienne image était locale, on la nettoie
            $this->supprimerImage($oeuvre);
            $donnees['image'] = $request->string('image_url')->toString();
        }

        $oeuvre->update($donnees);
        $oeuvre->genres()->sync($request->input('genres', []));

        return redirect()
            ->route('oeuvres.index')
            ->with('success', "L'œuvre « {$oeuvre->titre} » a été mise à jour avec succès.");
    }

    /**
     * Supprime une œuvre (et son image si elle est stockée localement).
     */
    public function destroy(Oeuvre $oeuvre): RedirectResponse
    {
        $this->authorize('delete', $oeuvre);

        $titre = $oeuvre->titre;

        $this->supprimerImage($oeuvre);
        $oeuvre->delete();

        return redirect()
            ->route('oeuvres.index')
            ->with('success', "L'œuvre « {$titre} » a été supprimée avec succès.");
    }

    /**
     * Règles de validation communes à la création et à la modification.
     *
     * @return array<string, mixed>
     */
    private function valider(Request $request): array
    {
        $donnees = $request->validate([
            'titre_original' => ['required', 'string', 'max:255'],
            'titre_francais' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'genres' => ['nullable', 'array'],
            'genres.*' => ['integer', 'exists:genres,id'],
            'auteur' => ['nullable', 'string', 'max:255'],
            'annee_parution' => ['nullable', 'integer', 'between:1900,'.((int) date('Y') + 5)],
            'statut' => ['required', Rule::in(Oeuvre::STATUTS)],
            'studio_id' => ['nullable', 'integer', 'exists:studios,id'],
            'nombre_tomes' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'nombre_episodes' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_url' => ['nullable', 'url', 'max:2048'],
        ]);

        // Les genres passent par la table pivot (sync), pas par la table oeuvres
        unset($donnees['image'], $donnees['image_url'], $donnees['genres']);

        return $donnees;
    }

    /**
     * Stocke l'image envoyée (disque « public ») et renvoie son chemin, ou null s'il n'y en a pas.
     */
    private function stockerImage(Request $request): ?string
    {
        return $request->hasFile('image')
            ? $request->file('image')->store('oeuvres', 'public')
            : null;
    }

    /**
     * Supprime du disque l'image d'une œuvre uniquement si c'est un fichier local (pas une URL externe).
     */
    private function supprimerImage(Oeuvre $oeuvre): void
    {
        if ($oeuvre->image && ! Str::startsWith($oeuvre->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($oeuvre->image);
        }
    }
}
