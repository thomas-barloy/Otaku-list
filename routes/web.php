<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OeuvreController;

Route::view('/', 'home');

Route::view('/contact', 'contact');

Route::view('/presentation', 'presentation');

Route::get('/oeuvres', [OeuvreController::class, 'index'])->name('oeuvres.index');
