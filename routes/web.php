<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OeuvreController;
use App\Http\Controllers\ProfilController;

Route::view('/', 'home')->name('home');

Route::view('/contact', 'contact')->name('contact');

Route::view('/presentation', 'presentation')->name('presentation');

Route::get('/oeuvres', [OeuvreController::class, 'index'])->name('oeuvres.index');

Route::resource('/oeuvres', 'OeuvreController')->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);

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
