<?php

namespace App\Http\Controllers\Autor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('autor')->attempt($credentials + ['ativo' => 1], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('painel.painel_autor.dashboard'));
        }

        // Distinguir "conta inactiva" de "credenciais inválidas" sem permitir
        // enumeração de e-mails (só revela o estado se a password também bate).
        $autor = \App\Models\Autor::where('email', $credentials['email'])->first();
        if ($autor && ! $autor->ativo && Hash::check($credentials['password'], $autor->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'A sua conta está em avaliação. Aguarde o e-mail de confirmação.']);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => trans('auth.failed')]);
    }

    public function logout(Request $request)
    {
        Auth::guard('autor')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('site.entrar');
    }
}
