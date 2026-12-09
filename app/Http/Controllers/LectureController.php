<?php

namespace App\Http\Controllers;

use App\Models\Lecture;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LectureController extends Controller
{
    /**
     * Lectures d'un utilisateur, avec leur œuvre (en cours, puis à voir, puis terminées).
     */
    public static function lecturesDe(User $user): Collection
    {
        return $user->lectures()
            ->with('oeuvre')
            ->get()
            ->sortBy(fn (Lecture $lecture) => array_search($lecture->statut, array_keys(Lecture::STATUTS)))
            ->values();
    }

    /**
     * Œuvres que l'utilisateur ne suit pas encore (pour le formulaire d'ajout).
     */
    public static function oeuvresDisponiblesPour(User $user): Collection
    {
        return Oeuvre::query()
            ->whereNotIn('id', $user->lectures()->select('oeuvre_id'))
            ->orderBy('titre_francais')
            ->get();
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Lecture::class);

        $user = $request->user();

        $donnees = $request->validate([
            'oeuvre_id' => [
                'required',
                'integer',
                'exists:oeuvres,id',
                Rule::unique('lectures', 'oeuvre_id')->where('user_id', $user->id),
            ],
            ...$this->regles(),
        ], [
            'oeuvre_id.unique' => 'Cette œuvre fait déjà partie de vos lectures.',
        ]);

        $lecture = Lecture::create([...$donnees, 'user_id' => $user->id]);

        return redirect()
            ->route('profil.show')
            ->with('success', "« {$lecture->oeuvre->titre} » a été ajoutée à vos lectures.");
    }

    public function update(Request $request, User $user, Oeuvre $oeuvre): RedirectResponse
    {
        $lecture = $this->trouver($user, $oeuvre);
        $this->authorize('update', $lecture);

        $lecture->update($request->validate($this->regles()));

        return redirect()
            ->route('profil.show')
            ->with('success', "Votre lecture de « {$oeuvre->titre} » a été mise à jour.");
    }

    public function destroy(User $user, Oeuvre $oeuvre): RedirectResponse
    {
        $lecture = $this->trouver($user, $oeuvre);
        $this->authorize('delete', $lecture);

        $lecture->delete();

        return redirect()
            ->route('profil.show')
            ->with('success', "« {$oeuvre->titre} » a été retirée de vos lectures.");
    }

    /**
     * Retrouve la lecture par sa clé primaire composée (404 si elle n'existe pas).
     */
    private function trouver(User $user, Oeuvre $oeuvre): Lecture
    {
        return Lecture::query()
            ->where('user_id', $user->id)
            ->where('oeuvre_id', $oeuvre->id)
            ->firstOrFail();
    }

    /**
     * @return array<string, mixed>
     */
    private function regles(): array
    {
        return [
            'statut' => ['required', Rule::in(array_keys(Lecture::STATUTS))],
            'note_personnelle' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
