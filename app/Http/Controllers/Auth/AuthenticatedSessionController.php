<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */

    public function store(LoginRequest $request): RedirectResponse
    {

        $request->authenticate();
        $request->session()->regenerate();

        return redirect()->intended(route('painel.admin.dashboard'));
    }

    protected function handleUnknownUserType($user): RedirectResponse
    {
        // Log para monitorar tipos de usuário desconhecidos
        Log::warning('Tipo de usuário desconhecido', [
            'user_id' => $user->id,
            'tipo' => $user->tipo
        ]);

        // Redireciona para uma rota segura com mensagem
        return redirect()->route('home')->with('error', 'Seu perfil não tem um redirecionamento configurado');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('login');
    }
}
