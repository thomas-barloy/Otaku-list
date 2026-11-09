<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OeuvreController;

Route::view('/', 'home')->name('home');

Route::view('/contact', 'contact')->name('contact');

Route::view('/presentation', 'presentation')->name('presentation');

Route::get('/oeuvres', [OeuvreController::class, 'index'])->name('oeuvres.index');
