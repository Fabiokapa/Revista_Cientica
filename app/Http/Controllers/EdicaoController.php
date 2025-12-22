<?php

namespace App\Http\Controllers;

use App\Models\Edicao;
use App\Models\Revista;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class EdicaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $edicoes = Edicao::all();
        return view('painel.edicoes.index', compact('edicoes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('painel.edicoes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'volume' => 'required|string|max:255',
            'volume_numero' => 'required|string|max:255',
            'numero' => 'required|string|max:255',
            'ano' => 'required|digits:4|integer|min:1900',
            'mes' => 'required|string|max:20',
            'destaque' => 'required|string|max:255',
            'data_publicacao' => 'required|date',
            'banner_edicao' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $revista_id = Revista::first()->id;

        try {

            // Verifica se já existe uma edição com os mesmos dados
            $existe = Edicao::where('volume_numero', $request->volume_numero)
                ->where('numero', $request->numero)
                ->where('ano', $request->ano)
                ->exists();

            if ($existe) {
                return redirect()->back()->with('error', 'Já existe uma edição com esse volume, número e ano para esta revista.');
            }

            // Upload da imagem
            $bannerPath = $request->file('banner_edicao')->store('banners', 'public');

            Edicao::create([
                'revista_id' => $revista_id,
                'volume' => $request->volume,
                'volume_numero' => $request->volume_numero,
                'numero' => $request->numero,
                'ano' => $request->ano,
                'destaque' => $request->destaque,
                'mes' => $request->mes,
                'data_publicacao' => $request->data_publicacao,
                'banner_edicao' => $bannerPath,
            ]);

            return redirect()->back()->with('success', 'Edição cadastrada com sucesso!');
        } catch (\Exception $e) {;
            return redirect()->back()->with('error', 'Erro ao cadastrar a edição. Tente novamente.');
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(Edicao $id)
    {
        $edicao = Edicao::findOrFail($id->id);
        return view('painel.edicoes.show', compact('edicao'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Edicao $edicao)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'volume' => 'required|string|max:255',
            'volume_numero' => 'nullable|string|max:255',
            'numero' => 'required|string|max:255',
            'ano' => 'required|numeric',
            'mes' => 'required|string|max:20',
            'destaque' => 'required|string',
            'data_publicacao' => 'required|date',
            'banner_edicao' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            $edicao = Edicao::findOrFail($id);

            // Se o usuário enviou um novo banner
            if ($request->hasFile('banner_edicao')) {
                // Apagar o antigo (se existir)
                if ($edicao->banner_edicao && Storage::disk('public')->exists($edicao->banner_edicao)) {
                    Storage::disk('public')->delete($edicao->banner_edicao);
                }

                $file = $request->file('banner_edicao');
                $fileName = time() . '_' . $file->getClientOriginalName();

                // Caminho completo que será salvo no banco
                $filePath = 'banners/' . $fileName;

                // Salvar no storage/app/public/banners
                Storage::disk('public')->putFileAs('banners', $file, $fileName);
            } else {
                $filePath = $edicao->banner_edicao; // mantém o antigo
            }

            $edicao->update([
                'volume' => $request->volume,
                'volume_numero' => $request->volume_numero,
                'numero' => $request->numero,
                'ano' => $request->ano,
                'mes' => $request->mes,
                'destaque' => $request->destaque,
                'data_publicacao' => $request->data_publicacao,
                'banner_edicao' => $filePath,
            ]);

            return redirect()->back()->with('success', 'Edição atualizada com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao atualizar edição: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $edicao = Edicao::findOrFail($id);
            $edicao->delete();

            return redirect()->back()->with('success', 'Edição excluída com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao excluir edição.');
        }
    }
}
