<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Indexador;

class IndexadorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $indexadores = Indexador::all();
        return view('painel.indexadores.index', compact('indexadores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('painel.indexadores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $indexador = Indexador::create([
                'nome' => $request->nome,
            ]);

            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logos', 'public');
                $indexador->logo = $logoPath;
                $indexador->save();
            }

            return redirect()->route('painel.indexadores.index')->with('success', 'Indexador registado com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao criar indexador: ' . $e->getMessage());
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $indexador = Indexador::findOrFail($id);

            $indexador->nome = $request->nome;

            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logos', 'public');
                $indexador->logo = $logoPath;
            }

            $indexador->save();

            return redirect()->route('painel.indexadores.index')->with('success', 'Indexador actualizado com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao atualizar indexador: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $indexador = Indexador::findOrFail($id);

            $indexador->delete();

            return redirect()->route('painel.indexadores.index')->with('success', 'Indexador removido com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao remover indexador: ' . $e->getMessage());
        }
    }
}
