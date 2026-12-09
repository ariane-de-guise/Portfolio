<?php

namespace App\Http\Controllers;

use App\Http\Middleware\ChoisirLangue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LangueController extends Controller
{
    public function __invoke(Request $request, string $langue): RedirectResponse
    {
        $precedente = url()->previous(route('accueil'));
        $retour = parse_url($precedente, PHP_URL_HOST) === $request->getHost() ? $precedente : route('accueil');

        return redirect()->to($retour)->withCookie(cookie()->forever(ChoisirLangue::COOKIE, $langue));
    }
}
