<?php

use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\OeuvreController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AvisController;

Route::view('/', 'home')->name('home');
Route::view('/contact', 'contact')->name('contact');
Route::view('/presentation', 'presentation')->name('presentation');

Route::get('/oeuvres', [OeuvreController::class, 'index'])->name('oeuvres.index');

Route::middleware('auth')->group(function () {
    Route::resource('oeuvres', OeuvreController::class)->except('index');

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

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

    // Lectures (table pivot users <-> oeuvres, clé composée)
    Route::post('/lectures', [LectureController::class, 'store'])->name('lectures.store');
    Route::put('/lectures/{user}/{oeuvre}', [LectureController::class, 'update'])->name('lectures.update');
    Route::delete('/lectures/{user}/{oeuvre}', [LectureController::class, 'destroy'])->name('lectures.destroy');

    Route::post('/oeuvres/{oeuvre}/avis', [AvisController::class, 'store'])->name('oeuvres.avis.store');
    Route::put('/oeuvres/{oeuvre}/avis/{user}', [AvisController::class, 'update'])->name('oeuvres.avis.update');
    Route::delete('/oeuvres/{oeuvre}/avis/{user}', [AvisController::class, 'destroy'])->name('oeuvres.avis.destroy');
});

Route::get('/oeuvres/{oeuvre}/episodes/{episode}', [EpisodeController::class, 'show'])
    ->name('oeuvres.episodes.show');
