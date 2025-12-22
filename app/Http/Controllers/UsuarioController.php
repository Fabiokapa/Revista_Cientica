<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Usuario;
use App\Models\Edicao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;


class UsuarioController extends Controller
{
    public function index()
    { 
        $usuarios = User::all();
        return view('painel.usuario.index', compact('usuarios'));
    }

    public function create()
    {
        //Busca o editor chefe
        $edicoes = Edicao::all();
        return view('painel.usuario.create', compact('edicoes'));
    }

    // Registro de usuário
    public function store(Request $request)
    {
        try {

            // Validação dos campos
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'tipo' => ['required', 'string', 'max:255'],
                'ativo' => ['required', 'numeric'],
                'especialidade' => ['required', 'string', 'max:255'],
                'universidade' => ['required', 'string', 'max:255'],
                'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'], // pode ser opcional
            ]);

            // Instância do usuário
            $user = new User();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->password = Hash::make($validated['password']);
            $user->tipo = $validated['tipo'];
            $user->ativo = $validated['ativo'];
            $user->especialidade = $validated['especialidade'];
            $user->universidade = $validated['universidade'];

            // Upload da imagem
            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('foto_perfil', 'public');
                $user->foto = $path; 
            }

            $user->save();

            return redirect()->route('painel.usuario.index')->with('success', 'Usuário criado com sucesso!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erro ao criar usuário: ' . $e->getMessage());
        }
    }

    // Mostrar detalhes do usuário
    public function show($id)
    {
        $usuario = Usuario::findOrFail($id);
        return view('painel.usuario.show', compact('usuario'));
    }

    // Editar usuário
    public function edit($id)
    {
        $usuario = Usuario::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    // Atualizar usuário
    public function update(Request $request, $id)
    {
        try {
            $usuario = User::findOrFail($id);

            $usuario->update([
                'name' => $request->name,
                'email' => $request->email,
                'tipo' => $request->tipo,
                'convidado' => $request->convidado,
                'ativo' => $request->ativo,
                'password' => $request->filled('password') ? Hash::make($request->password) : $usuario->password,
            ]);

            return redirect()->route('painel.usuario.index')->with('success', 'Usuário atualizado!');
        } catch (\Exception $e) {
            return back()->with('erro', 'Erro ao atualizar: ' . $e->getMessage());
        }
    }

    // Deletar usuário
    public function destroy($id)
    {
        try {
            $usuario = user::findOrFail($id);
            $usuario->delete();
            return redirect()->route('painel.usuario.index')->with('success', 'Usuário excluir com sucesso.');
        } catch (\Exception $e) {
            return back()->with('erro', 'Erro ao excluir: ' . $e->getMessage());
        }
    }
}
