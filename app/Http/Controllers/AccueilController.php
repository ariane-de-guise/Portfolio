<?php

namespace App\Http\Controllers;

use App\Support\Catalogue;
use Illuminate\Contracts\View\View;

class AccueilController extends Controller
{
    public function __invoke(Catalogue $catalogue): View
    {
        return view('accueil', ['projets' => $catalogue->tous()]);
    }
}
