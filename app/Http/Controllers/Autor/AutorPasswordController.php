<?php

namespace App\Http\Controllers\Autor;

use App\Http\Controllers\Controller;
use App\Models\Autor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AutorPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.autor-forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::broker('autores')->sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withInput()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.autor-reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'                 => ['required'],
            'email'                 => ['required', 'email'],
            'password'              => ['required', 'min:6', 'confirmed'],
        ]);

        $status = Password::broker('autores')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Autor $autor, string $password) {
                $autor->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($autor));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('site.entrar')->with('success', 'Senha redefinida com sucesso. Já pode iniciar sessão.')
            : back()->withInput()->withErrors(['email' => __($status)]);
    }
}
