<?php

namespace App\Http\Controllers;

use App\Models\Artigo;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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
            // Buscar artigo + autorizar antes de qualquer validação ou upload
            $artigo = Artigo::findOrFail($id);
            $this->authorize('update', $artigo);

            $disco       = config('submissoes.disco');
            $pastas      = config('submissoes.pastas');
            $limitesKb   = config('submissoes.limites_kb');

            // Validação
            $validated = $request->validate([
                'titulo'        => 'required|string|max:200',
                'resumo'        => 'required|string|max:2000',
                'area'          => 'required|string|max:100',
                'autor_nome'    => 'required|string|max:100',
                'autor_email'   => 'required|email|max:100',
                'coautores'     => 'nullable|string|max:2000',
                'manuscrito'    => 'nullable|file|mimes:pdf|max:' . $limitesKb['manuscrito'],
                'carta'         => 'nullable|file|mimes:pdf,doc,docx|max:' . $limitesKb['carta'],
                'outros'        => 'nullable|array|max:10',
                'outros.*'      => 'file|max:' . $limitesKb['outros'],
                'originalidade' => 'required|boolean',
            ]);

            // Atualizar dados
            $artigo->titulo        = $validated['titulo'];
            $artigo->resumo        = $validated['resumo'];
            $artigo->area          = $validated['area'];
            $artigo->autor_nome    = $validated['autor_nome'];
            $artigo->autor_email   = $validated['autor_email'];
            $artigo->coautores     = $validated['coautores'] ?? null;
            $artigo->originalidade = $validated['originalidade'];

            // Upload de manuscrito: substitui — apaga o anterior do disco
            if ($request->hasFile('manuscrito')) {
                if ($artigo->manuscrito) {
                    Storage::disk($disco)->delete($artigo->manuscrito);
                }
                $artigo->manuscrito = $request->file('manuscrito')->store($pastas['manuscrito'], $disco);
            }

            // Upload de carta: substitui — apaga a anterior
            if ($request->hasFile('carta')) {
                if ($artigo->carta) {
                    Storage::disk($disco)->delete($artigo->carta);
                }
                $artigo->carta = $request->file('carta')->store($pastas['carta'], $disco);
            }

            // Upload de outros: substitui — apaga todos os anteriores
            if ($request->hasFile('outros')) {
                if (is_array($artigo->outros)) {
                    Storage::disk($disco)->delete($artigo->outros);
                }
                $outrosPaths = [];
                foreach ($request->file('outros') as $arquivo) {
                    $outrosPaths[] = $arquivo->store($pastas['outros'], $disco);
                }
                $artigo->outros = $outrosPaths; // cast 'array' no model trata do JSON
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
