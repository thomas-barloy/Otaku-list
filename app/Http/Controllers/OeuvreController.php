<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Oeuvre;
use Illuminate\View\View;

class OeuvreController extends Controller
{
    public function index(): View
    {
        return view('oeuvres.index', ['oeuvres' => Oeuvre::all()]);
    }
}
