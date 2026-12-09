<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ProjetController extends Controller
{
    public function __invoke(string $slug): View
    {
        $projet = collect(config()->array('projets'))->firstWhere('slug', $slug);

        abort_unless(is_array($projet), 404);

        return view('projets.show', ['projet' => $projet]);
    }
}
