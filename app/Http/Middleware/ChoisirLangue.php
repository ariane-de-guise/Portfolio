<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class ChoisirLangue
{
    public const LANGUES = ['fr', 'en'];

    public const COOKIE = 'langue';

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $choix = $request->cookie(self::COOKIE);

        App::setLocale(
            is_string($choix) && in_array($choix, self::LANGUES, true)
                ? $choix
                : ($request->getPreferredLanguage(self::LANGUES) ?? self::LANGUES[0]),
        );

        $reponse = $next($request);
        $reponse->setVary(['Accept-Language', 'Cookie'], false);

        return $reponse;
    }
}
