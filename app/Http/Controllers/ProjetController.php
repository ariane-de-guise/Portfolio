<?php

namespace App\Http\Controllers;

use App\Support\Catalogue;
use Illuminate\Contracts\View\View;

class ProjetController extends Controller
{
    public function __invoke(Catalogue $catalogue, string $slug): View
    {
        $projet = $catalogue->trouver($slug);

        abort_if($projet === null, 404);

        return view('projets.show', ['projet' => $projet]);
    }
}
