<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    /**
     * Avis déposés sur une œuvre, du plus récent au plus ancien.
     */
    public static function avisDeLOeuvre(Oeuvre $oeuvre): Collection
    {
        return $oeuvre->avis()->with('user')->latest()->get();
    }

    /**
     * Avis rédigés par un utilisateur, du plus récent au plus ancien.
     */
    public static function avisDeLUtilisateur(User $user): Collection
    {
        return $user->avis()->with('oeuvre')->latest()->get();
    }

    public function store(Request $request, Oeuvre $oeuvre): RedirectResponse
    {
        $this->authorize('create', [Avis::class, $oeuvre]);

        $donnees = $request->validate($this->regles());

        Avis::create([
            ...$donnees,
            'oeuvre_id' => $oeuvre->id,
            'user_id' => $request->user()->id,
        ]);

        return redirect()
            ->to(route('oeuvres.show', $oeuvre).'#avis')
            ->with('success', 'Merci ! Votre avis a été publié.');
    }

    public function update(Request $request, Oeuvre $oeuvre, User $user): RedirectResponse
    {
        $avis = $this->trouver($oeuvre, $user);
        $this->authorize('update', $avis);

        $avis->update($request->validate($this->regles()));

        return back()->with('success', 'L’avis a été modifié.');
    }

    public function destroy(Oeuvre $oeuvre, User $user): RedirectResponse
    {
        $avis = $this->trouver($oeuvre, $user);
        $this->authorize('delete', $avis);

        $avis->delete();

        return back()->with('success', 'L’avis a été supprimé.');
    }

    /**
     * Retrouve l'avis par sa clé primaire composée (404 s'il n'existe pas).
     */
    private function trouver(Oeuvre $oeuvre, User $user): Avis
    {
        return Avis::query()
            ->where('oeuvre_id', $oeuvre->id)
            ->where('user_id', $user->id)
            ->firstOrFail();
    }

    /**
     * @return array<string, mixed>
     */
    private function regles(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'contenu' => ['required', 'string', 'max:5000'],
            'note' => ['required', 'integer', 'between:'.Avis::NOTE_MIN.','.Avis::NOTE_MAX],
        ];
    }
}
