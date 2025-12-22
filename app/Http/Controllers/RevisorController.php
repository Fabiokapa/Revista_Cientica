<?php

namespace App\Http\Controllers;

use App\Models\Revisor;
use App\Models\User;
use App\Models\Artigo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class RevisorController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function dashboard(){
        if (!Auth::check() || Auth::user()->tipo !== 'revisor') {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $artigos = Artigo::where('revisor_id', $user->id)->get();

        return view('painel.painel_revisor.dashboard', compact('artigos'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $revisores = User::where('tipo', 'revisor')->get();
        return view('painel.revisores.index', compact('revisores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('painel.revisores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // Armazenar novo autor
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'especialidade' => 'nullable|string|max:255',
            //'afiliacao' => 'nullable|string|max:255',
        ]);

        try {

            // Verificar duplicidade (email)
            $existe = Revisor::where('email', $request->email)->exists();

            if ($existe) {
                return redirect()->back()->with('error', 'Já existe um autor com este e-mail.');
            }

            Revisor::create($request->only(['nome', 'email', 'especialidade']));

            return redirect()->route('revisores.index')->with('success', 'Revisor criado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao criar autor: ' . $e->getMessage());
            dd($e);
            return redirect()->back()->with('error', 'Erro ao criar autor. Tente novamente.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Revisor $revisor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Revisor $revisor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => "required|email|unique:revisores,email,{$id}",
            'especialidade' => 'required|string|max:255',
            'afiliacao' => 'nullable|string|max:255',
        ]);

        try {
            $revisor = Revisor::findOrFail($id);
            $revisor->update($request->all());
            return redirect()->back()->with('success', 'Revisor atualizado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar revisor: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erro ao atualizar. Tente novamente.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $revisor = Revisor::findOrFail($id);
            $revisor->delete();
            return redirect()->back()->with('success', 'Revisor deletado com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao deletar revisor: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erro ao deletar. Tente novamente.');
        }
    }
}
