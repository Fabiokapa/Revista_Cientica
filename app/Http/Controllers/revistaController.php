<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Revista;

class revistaController extends Controller
{
    public function index() {
        $revista = Revista::get();
        return view('painel.revista.index', compact('revista'));
    }

    public function create()
    {
        $revista = new Revista(); // Objeto vazio para o formulário
        return view('painel.revista.form', compact('revista'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'issn' => 'required|string|max:20',
            'area' => 'required|string|max:255',
            'pais' => 'required|string|max:100',
            'periodicidade' => 'required|string|max:100',
            'email_contato' => 'required|email|max:255',
        ]);

        // Verificar se já existe ISSN igual
        if (Revista::where('issn', $validated['issn'])->exists()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['issn' => 'Já existe uma revista cadastrada com este ISSN.']);
        }

        Revista::create($validated);
        return redirect()->back()->with('success', 'Revista cadastrada com sucesso!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'issn' => 'required|string|max:20',
            'area' => 'required|string|max:255',
            'pais' => 'required|string|max:100',
            'periodicidade' => 'required|string|max:100',
            'email_contato' => 'required|email|max:255',
        ]);

        $revista = Revista::findOrFail($id);
        $revista->update($validated);

        return redirect()->back()->with('success', 'Revista atualizada com sucesso!');
    }
}
