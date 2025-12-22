<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TipoRevisor
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar se o usuário é revisor
        if (Auth::check() && Auth::user()->tipo === 'revisor') {
            return $next($request);
        }

        abort(403, 'Acesso restrito a revisores');
    }
}
