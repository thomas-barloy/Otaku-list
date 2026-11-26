<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OeuvreController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\EpisodeController;

Route::view('/', 'home')->name('home');

Route::view('/contact', 'contact')->name('contact');

Route::view('/presentation', 'presentation')->name('presentation');

Route::get('/oeuvres', [OeuvreController::class, 'index'])->name('oeuvres.index');

Route::resource('oeuvres', OeuvreController::class)
    ->only(['show', 'create', 'store', 'edit', 'update'])
    ->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

Route::resource('oeuvres', OeuvreController::class)
    ->except('index')
    ->middleware('auth');

// Routes publiques de consultation d'un épisode (optionnel si affiché sur l'œuvre)
Route::get('/oeuvres/{oeuvre}/episodes/{episode}', [EpisodeController::class, 'show'])
    ->name('oeuvres.episodes.show');

// Routes protégées (authentification requise + vérification via EpisodePolicy)
Route::middleware('auth')->group(function () {
    Route::get('/oeuvres/{oeuvre}/episodes/create', [EpisodeController::class, 'create'])
        ->name('oeuvres.episodes.create');
    Route::post('/oeuvres/{oeuvre}/episodes', [EpisodeController::class, 'store'])
        ->name('oeuvres.episodes.store');
    Route::get('/oeuvres/{oeuvre}/episodes/{episode}/edit', [EpisodeController::class, 'edit'])
        ->name('oeuvres.episodes.edit');
    Route::put('/oeuvres/{oeuvre}/episodes/{episode}', [EpisodeController::class, 'update'])
        ->name('oeuvres.episodes.update');
    Route::delete('/oeuvres/{oeuvre}/episodes/{episode}', [EpisodeController::class, 'destroy'])
        ->name('oeuvres.episodes.destroy');
});
