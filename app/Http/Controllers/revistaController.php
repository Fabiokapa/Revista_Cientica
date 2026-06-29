<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Revista;

class revistaController extends Controller
{
    public function index()
    {
        $revista = Revista::first();
        return view('painel.revista.index', compact('revista'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome'           => 'required|string|max:255',
            'issn'           => 'nullable|string|max:20',
            'area'           => 'required|string|max:255',
            'pais'           => 'required|string|max:100',
            'periodicidade'  => 'required|string|max:100',
            'email_contato'  => 'required|email|max:255',
        ]);

        $revista = Revista::first();

        // Verificar ISSN duplicado apenas se mudou e não é nulo
        if (
            $validated['issn'] &&
            Revista::where('issn', $validated['issn'])
                ->when($revista, fn ($q) => $q->where('id', '!=', $revista->id))
                ->exists()
        ) {
            return back()->withInput()
                ->withErrors(['issn' => 'Já existe uma revista com este ISSN.']);
        }

        if ($revista) {
            $revista->update($validated);
            $mensagem = 'Configuração actualizada com sucesso!';
        } else {
            Revista::create($validated);
            $mensagem = 'Revista configurada com sucesso!';
        }

        return redirect()->route('painel.revista.index')->with('success', $mensagem);
    }
}
