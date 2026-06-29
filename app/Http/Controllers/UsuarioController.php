<?php

namespace App\Http\Controllers;

use App\Mail\NovoUsuarioMail;
use App\Models\Edicao;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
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
            $user->comissao_internacional = $request->boolean('comissao_internacional');

            // Upload da imagem
            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('foto_perfil', 'public');
                $user->foto = $path;
            }

            $user->save();

            try {
                Mail::to($user->email)->queue(new NovoUsuarioMail($user, $validated['password']));
            } catch (\Exception $e) {
                Log::error('Erro ao enviar email de boas-vindas ao utilizador: ' . $e->getMessage());
            }

            return redirect()->route('painel.usuario.index')->with('success', 'Utilizador criado com sucesso!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erro ao criar utilizador: ' . $e->getMessage());
        }
    }

    // Mostrar detalhes do usuário
    public function show($id)
    {
        $usuario = User::findOrFail($id);
        return view('painel.usuario.show', compact('usuario'));
    }

    // Editar usuário
    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('painel.usuario.edit', compact('usuario'));
    }

    // Atualizar usuário
    public function update(Request $request, $id)
    {
        try {
            $usuario = User::findOrFail($id);

            $rules = [
                'name'          => ['required', 'string', 'max:255'],
                'email'         => ['required', 'email', 'max:255', "unique:users,email,{$id}"],
                'tipo'          => ['required', 'string', 'max:255'],
                'ativo'         => ['required', 'in:0,1'],
                'especialidade' => ['nullable', 'string', 'max:255'],
                'universidade'  => ['nullable', 'string', 'max:255'],
                'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ];

            if ($request->filled('password')) {
                $rules['password'] = ['required', 'confirmed', Rules\Password::defaults()];
            }

            $validated = $request->validate($rules);

            $dados = [
                'name'                   => $validated['name'],
                'email'                  => $validated['email'],
                'tipo'                   => $validated['tipo'],
                'ativo'                  => $validated['ativo'],
                'especialidade'          => $validated['especialidade'] ?? $usuario->especialidade,
                'universidade'           => $validated['universidade'] ?? $usuario->universidade,
                'comissao_internacional' => $request->boolean('comissao_internacional'),
            ];

            if ($request->filled('password')) {
                $dados['password'] = Hash::make($validated['password']);
            }

            if ($request->hasFile('foto')) {
                $dados['foto'] = $request->file('foto')->store('foto_perfil', 'public');
            }

            $usuario->update($dados);

            return redirect()->route('painel.usuario.index')->with('success', 'Utilizador atualizado com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput()->with('open_modal_id', $id);
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao atualizar: ' . $e->getMessage());
        }
    }

    // Deletar usuário
    public function destroy($id)
    {
        try {
            $usuario = User::findOrFail($id);
            $usuario->delete();
            return redirect()->route('painel.usuario.index')->with('success', 'Usuário excluir com sucesso.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao eliminar: ' . $e->getMessage());
        }
    }
}
