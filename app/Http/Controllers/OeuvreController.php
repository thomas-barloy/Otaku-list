<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Oeuvre;
use Illuminate\View\View;

class OeuvreController extends Controller
{
   public function index(Request $request): View
   {
       $status = $request->query('status');
       $oeuvres = Oeuvre::query()->ofStatus($status)->orderBy('titre')->get();
       $statuses = Oeuvre::query()->distinct()->orderBy('status')->pluck('status');

       return view('oeuvres.index', [
           'oeuvres' => $oeuvres,
           'statuses' => $statuses,
           'statutSelectionne' => $status,
       ]);
   }
}
