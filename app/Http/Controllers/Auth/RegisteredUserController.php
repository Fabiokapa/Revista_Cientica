<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'tipo' => ['required', 'string', 'max:255'],
            'convidado' => ['required', 'numeric'],
            'ativo' => ['required', 'numeric'],
            'especialidade' => ['required', 'string', 'max:255'],
            'universidade' => ['required', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'tipo' => $request->tipo,
            'convidado' => $request->convidado,
            'ativo' => $request->ativo,
            'especialidade' => $request->especialidade,
            'universidade' => $request->universidade,
        ]);

        $papel = $request->tipo ?? 'autor'; // se não enviado, assume 'autor'

        $user->assignRole($papel);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('painel.admin.dashboard', absolute: false));
    }
}
