<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Si l'utilisateur n'est pas connecté ou n'a pas le bon rôle : accès refusé (erreur 403)
        if (! $request->user() || ! $request->user()->hasRole(...$roles)) {
            abort(403, 'Accès refusé : vous n\'avez pas le droit d\'ouvrir cette page.');
        }

        return $next($request);
    }
}
