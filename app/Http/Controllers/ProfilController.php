<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /**
     * Affiche le profil de l'utilisateur connecté.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        return view('profil.show', [
            'user' => $user,
            'lectures' => LectureController::lecturesDe($user),
            'oeuvresDisponibles' => LectureController::oeuvresDisponiblesPour($user),
            'avis' => AvisController::avisDeLUtilisateur($user),
        ]);
    }

    /**
     * Affiche le formulaire de modification du profil.
     */
    public function edit(Request $request): View
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    /**
     * Modifie le nom, le prénom et l'adresse e-mail.
     */
    public function update(Request $request, UpdateUserProfileInformation $updater): RedirectResponse
    {
        $updater->update($request->user(), $request->only(['nom', 'prenom', 'email']));

        return redirect()
            ->route('profil.show')
            ->with('success', 'Votre profil a été mis à jour avec succès.');
    }

    /**
     * Modifie le mot de passe.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', Password::default(), 'confirmed'],
        ], [
            'current_password.required' => 'Veuillez indiquer votre mot de passe actuel.',
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.required' => 'Veuillez indiquer un nouveau mot de passe.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ], [
            'current_password' => 'mot de passe actuel',
            'password' => 'nouveau mot de passe',
        ]);

        $request->user()->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        return redirect()
            ->route('profil.show')
            ->with('success', 'Votre mot de passe a été modifié avec succès.');
    }
}
