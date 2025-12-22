<?php

namespace App\Http\Controllers;

use App\Models\Avaliacao;
use App\Models\Artigo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Log;

class SubmissaoController extends Controller
{
    public function create()
    {
        return view('painel.painel_autor.submissao');
    }

    public function edit($id)
    {
        $artigo = Artigo::with('autor')->findOrFail($id);
        return view('painel.painel_autor.editar_sub', compact('artigo'));
    }

    public function update(Request $request, $id)
    {

        try {
            // Validação
            $validated = $request->validate([
                'titulo' => 'required|string|max:200',
                'resumo' => 'required|string|max:2000',
                'palavras' => 'required|string|max:200',
                'area' => 'required|string|max:100',
                'autor_nome' => 'required|string|max:100',
                'autor_email' => 'required|email|max:100',
                'coautores' => 'nullable|string|max:2000',
                'manuscrito' => 'nullable|file|mimes:pdf|max:5120', // 5MB
                'carta' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'outros.*' => 'nullable|file|max:10240', // até 10MB cada
                'originalidade' => 'required|boolean',
            ]);

            // Buscar artigo
            $artigo = Artigo::findOrFail($id);

            // Atualizar dados
            $artigo->titulo = $validated['titulo'];
            $artigo->resumo = $validated['resumo'];
            $artigo->palavras = $validated['palavras'];
            $artigo->area = $validated['area'];
            $artigo->autor_nome = $validated['autor_nome'];
            $artigo->autor_email = $validated['autor_email'];
            $artigo->coautores = $validated['coautores'] ?? null;
            $artigo->originalidade = $validated['originalidade'];

            // Upload de arquivos
            if ($request->hasFile('manuscrito')) {
                $artigo->manuscrito = $request->file('manuscrito')->store('artigos/manuscritos', 'public');
            }

            if ($request->hasFile('carta')) {
                $artigo->carta = $request->file('carta')->store('artigos/cartas', 'public');
            }

            if ($request->hasFile('outros')) {
                $outrosPaths = [];
                foreach ($request->file('outros') as $arquivo) {
                    $outrosPaths[] = $arquivo->store('artigos/outros', 'public');
                }
                $artigo->outros = json_encode($outrosPaths);
            }

            $artigo->save();

            return redirect()->route('painel.painel_autor.minhas_submicoes')->with('success', 'Artigo atualizado com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', 'Ocorreu um erro ao atualizar o artigo. Tente novamente.')
                ->withInput();
        }
    }

    /**
     * Remover um artigo do banco.
     */
    public function destroy($id)
    {
        try {
            $artigo = Artigo::findOrFail($id);
            $artigo->delete();

            return redirect()
                ->back()
                ->with('success', 'Artigo excluído com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao excluir artigo: ' . $e->getMessage());
            return redirect()
                ->route('painel.painel_autor.minhas_submicoes')
                ->with('error', 'Não foi possível excluir o artigo.');
        }
    }
}
