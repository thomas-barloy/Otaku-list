<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Oeuvre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EpisodeController extends Controller
{
    public function show(Oeuvre $oeuvre, Episode $episode): View
    {
        abort_unless($episode->oeuvre_id === $oeuvre->id, 404);
        $this->authorize('view', $episode);

        return view('episodes.show', compact('oeuvre', 'episode'));
    }

    public function create(Oeuvre $oeuvre): View
    {
        $this->authorize('create', Episode::class);

        $prochainNumero = ($oeuvre->episodes()->max('numero') ?? 0) + 1;

        return view('episodes.create', compact('oeuvre', 'prochainNumero'));
    }

    public function store(Request $request, Oeuvre $oeuvre): RedirectResponse
    {
        $this->authorize('create', Episode::class);

        $donnees = $this->valider($request, $oeuvre);
        $donnees['oeuvre_id'] = $oeuvre->id;
        $donnees['user_id'] = $request->user()->id;

        $episode = Episode::create($donnees);

        return redirect()
            ->route('oeuvres.show', $oeuvre)
            ->with('success', "L'épisode n°{$episode->numero} « {$episode->titre} » a été ajouté.");
    }

    public function edit(Oeuvre $oeuvre, Episode $episode): View
    {
        abort_unless($episode->oeuvre_id === $oeuvre->id, 404);
        $this->authorize('update', $episode);

        return view('episodes.edit', compact('oeuvre', 'episode'));
    }

    public function update(Request $request, Oeuvre $oeuvre, Episode $episode): RedirectResponse
    {
        abort_unless($episode->oeuvre_id === $oeuvre->id, 404);
        $this->authorize('update', $episode);

        $donnees = $this->valider($request, $oeuvre, $episode);

        $episode->update($donnees);

        return redirect()
            ->route('oeuvres.show', $oeuvre)
            ->with('success', "L'épisode n°{$episode->numero} « {$episode->titre} » a été mis à jour.");
    }

    public function destroy(Oeuvre $oeuvre, Episode $episode): RedirectResponse
    {
        abort_unless($episode->oeuvre_id === $oeuvre->id, 404);
        $this->authorize('delete', $episode);

        $numero = $episode->numero;
        $episode->delete();

        return redirect()
            ->route('oeuvres.show', $oeuvre)
            ->with('success', "L'épisode n°{$numero} a été supprimé.");
    }

    /**
     * @return array<string, mixed>
     */
    private function valider(Request $request, Oeuvre $oeuvre, ?Episode $episode = null): array
    {
        $regleUnicite = Rule::unique('episodes', 'numero')
            ->where(fn ($query) => $query->where('oeuvre_id', $oeuvre->id));

        if ($episode) {
            $regleUnicite->ignore($episode->id);
        }

        return $request->validate([
            'numero' => ['required', 'integer', 'min:1', $regleUnicite],
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'duree_minutes' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'date_diffusion' => ['nullable', 'date'],
        ], [
            'numero.unique' => 'Ce numéro d’épisode existe déjà pour cette œuvre.',
        ]);
    }
}
