<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Oeuvre;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OeuvreController extends Controller
{

    private const STATUS_COOKIE_MINUTES = 60 * 24 * 30;
    public function index(Request $request): Response
    {
        $status = $request->has('status')
            ? ($request->query('status') ?: null)
            : ($request->cookie('status') ?: null);

        $oeuvres = Oeuvre::query()->ofStatus($status)->orderBy('titre')->get();
        $statuses = Oeuvre::query()->distinct()->orderBy('status')->pluck('status');

        return response()
            ->view('oeuvres.index', [
                'oeuvres' => $oeuvres,
                'statuses' => $statuses,
                'statutSelectionne' => $status,
            ])
            ->cookie('status', (string) $status, self::STATUS_COOKIE_MINUTES);
    }
}

