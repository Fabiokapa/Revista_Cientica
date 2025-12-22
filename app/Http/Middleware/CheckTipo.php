<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckTipo
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$tiposPermitidos): Response
    {
        $user = Auth::user();

        // Verifica se o usuário está autenticado
        if (!$user) {
            abort(403, 'Usuário não autenticado.');
        }

        // Verifica se o tipo do usuário está nos permitidos
        if (!in_array($user->tipo, $tiposPermitidos)) {
            return redirect()->back()->with('error', 'AVISO, Não pode acessar a está página, porfavor contacte o administrador!');
        }

        return $next($request);
    }
}
