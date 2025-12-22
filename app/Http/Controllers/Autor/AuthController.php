<?php

namespace App\Http\Controllers\Autor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('autor.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Primeiro, buscar o usuário pelo email no guard "User"
        $user = \App\Models\Autor::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Usuário não encontrado, verifique suas credenciais!']);
        }

        // Verificar se está ativo
        if (!$user->ativo) { // supondo que a coluna seja "ativo" (boolean ou int)
            return back()->withErrors(['email' => 'Sua conta está em avaliação, aguarde o email de confirmação!']);
        }

        if (Auth::guard('autor')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('painel.painel_autor.dashboard');
        }

        return back()->withErrors(['email' => 'Credenciais inválidas']);
    }

    public function logout(Request $request)
    {

        Auth::guard('autor')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('site.entrar');
    }
}
