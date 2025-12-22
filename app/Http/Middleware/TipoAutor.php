<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TipoAutor
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar se o usuário é autor
        if (Auth::check() && Auth::user()->tipo === 'autor') {
            return $next($request);
        }

        abort(403, 'Acesso permitido apenas para autores');
    }
}
