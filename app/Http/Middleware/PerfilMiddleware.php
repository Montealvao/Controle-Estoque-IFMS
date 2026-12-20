<?php

namespace App\Http\Middleware;

use App\Enums\EPapel;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PerfilMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $perfil): Response
    {
        if (auth()->user()?->papel?->nome !== EPapel::tryFrom($perfil)) {
            abort(403);
        }

        return $next($request);
    }
}
