<?php

namespace App\Http\Controllers;

use App\Models\Artigo;
use App\Models\Autor;
use App\Models\Avaliacao;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PainelAutorController extends Controller
{
    public function dashboard()
    {
        $autor = Auth::guard('autor')->user();

        if (! $autor) {
            return redirect()->route('site.entrar')->with('error', 'Sessão expirada.');
        }

        $total_artigos = Artigo::where('autor_id', $autor->id)->count();

        $artigos_revisao = Artigo::where('autor_id', $autor->id)
            ->where('status', 'revisão')
            ->count();

        $artigos_rejeitados = Artigo::where('autor_id', $autor->id)
            ->where('status', 'Rejeitado')
            ->count();

        $artigos_aprovado = Artigo::where('autor_id', $autor->id)
            ->whereIn('status', ['Aceito', 'Publicado'])
            ->count();

        return view('painel.painel_autor.dashboard', compact(
            'artigos_rejeitados',
            'artigos_revisao',
            'artigos_aprovado',
            'total_artigos'
        ));
    }

    public function index()
    {
        $autor = Auth::guard('autor')->user();

        if (! $autor) {
            return redirect()->route('site.entrar')->with('error', 'Sessão expirada. Faça login novamente.');
        }

        $artigos_autor = Artigo::where('autor_id', $autor->id)->get();
        return view('painel.painel_autor.minhas_submicoes', compact('artigos_autor'));
    }

    public function show($id)
    {
        $autor = Auth::guard('autor')->user();
        $artigo = Artigo::with(['autor', 'coautores' => fn ($q) => $q->orderBy('ordem')])->findOrFail($id);

        if ($artigo->autor_id !== $autor->id) {
            abort(403);
        }

        return view('painel.painel_autor.detalhes_submissao', compact('artigo'));
    }

    public function edit($id)
    {
        $autor = Autor::findOrFail($id);

        $totalArtigos    = Artigo::where('autor_id', $autor->id)->count();
        $totalPublicados = Artigo::where('autor_id', $autor->id)->where('status', 'Publicado')->count();
        $totalRevisao    = Artigo::where('autor_id', $autor->id)->where('status', 'revisão')->count();

        return view('painel.painel_autor.perfil', compact('autor', 'totalArtigos', 'totalPublicados', 'totalRevisao'));
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'nome'         => 'required|string|max:255',
                'email'        => 'required|email|unique:autors,email,' . $id,
                'password'     => 'nullable|string|min:6',
                'telefone'     => 'nullable|numeric',
                'instituicao'  => 'required|string|max:255',
                'pais'         => 'required|string|max:255',
                'cidade'       => 'required|string|max:255',
                'orcid'        => 'nullable|string|max:255',
                'curriculo'    => 'required|string',
                'area'         => 'required|string',
                'conflito'     => 'required|in:nenhum,sim',
                'foto_perfil'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $autor = Autor::findOrFail($id);

            if ($request->hasFile('foto_perfil')) {
                $validated['foto_perfil'] = $request->file('foto_perfil')->store('autores', 'public');
            }

            if (! empty($validated['password'])) {
                $validated['password'] = bcrypt($validated['password']);
            } else {
                unset($validated['password']);
            }

            $validated['conflito'] = $validated['conflito'] === 'sim';

            $autor->update($validated);

            return redirect()->back()->with('success', 'Dados do autor atualizados com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao atualizar autor.');
        }
    }

    public function destroy($id)
    {
        try {
            $artigo = Artigo::findOrFail($id);
            $this->authorize('delete', $artigo);
            $artigo->delete();
            return redirect()->back()->with('success', 'Artigo excluído com sucesso.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao excluir.');
        }
    }

    public function SubmissaoAprovadas()
    {
        $autor = Auth::guard('autor')->user();

        $artigos_aprovado = Artigo::where('autor_id', $autor->id)
            ->whereIn('status', ['Aceito', 'aprovado', 'Publicado'])
            ->get();

        return view('painel.painel_autor.submissao_aprovadas', compact('artigos_aprovado'));
    }

    public function SubmissaoRevisao()
    {
        $autor = Auth::guard('autor')->user();

        $artigos = Artigo::where('autor_id', $autor->id)
            ->where('status', 'revisão')
            ->get();

        return view('painel.painel_autor.submissao_revisao', compact('artigos'));
    }

    public function SubmissaoRejeitadas()
    {
        $autor = Auth::guard('autor')->user();

        $artigos_rejeitados = Artigo::where('autor_id', $autor->id)
            ->where('status', 'Rejeitado')
            ->get();

        return view('painel.painel_autor.submissao_rejeitados', compact('artigos_rejeitados'));
    }

    public function SubmissaoEditarArtigo($id)
    {
        $autor = Auth::guard('autor')->user();

        $artigo = Artigo::where('id', $id)
            ->where('autor_id', $autor->id)
            ->firstOrFail();

        $avaliacoes = Avaliacao::where('artigo_id', $id)->get();

        return view('painel.painel_autor.editar_submissao', compact('artigo', 'avaliacoes'));
    }

    /**
     * Resubmissão de artigo após pedido de revisão.
     * Marca a avaliação anterior como obsoleta (current=false) e devolve o artigo
     * ao estado 'submetido' para nova avaliação pelo mesmo revisor.
     */
    public function SubmissaoActualizar(Request $request, $id)
    {
        $disco     = config('submissoes.disco');
        $pastas    = config('submissoes.pastas');
        $limitesKb = config('submissoes.limites_kb');

        $request->validate([
            'titulo'        => 'required|string|max:200',
            'resumo'        => 'required|string|max:2000',
            'palavras'      => 'nullable|string|max:200',
            'area'          => 'required|string|max:100',
            'autor_nome'    => 'required|string|max:100',
            'autor_email'   => 'required|email|max:100',
            'manuscrito'    => 'nullable|file|mimes:pdf|mimetypes:application/pdf|max:' . $limitesKb['manuscrito'],
            'carta'         => 'nullable|file|mimes:pdf,doc,docx|max:' . $limitesKb['carta'],
            'outros'        => 'nullable|array|max:10',
            'outros.*'      => 'file|max:' . $limitesKb['outros'],
        ]);

        try {
            $autor = Auth::guard('autor')->user();
            $artigo = Artigo::where('autor_id', $autor->id)
                ->where('id', $id)
                ->firstOrFail();

            if ($artigo->status !== 'revisão') {
                return redirect()->back()->with('error', 'Este artigo não está em estado de revisão.');
            }

            $artigo->fill($request->only([
                'titulo', 'resumo', 'palavras', 'area',
                'autor_nome', 'autor_email',
            ]));

            if ($request->hasFile('manuscrito')) {
                if ($artigo->manuscrito) {
                    Storage::disk($disco)->delete($artigo->manuscrito);
                }
                $artigo->manuscrito = $request->file('manuscrito')->store($pastas['manuscrito'], $disco);
            }

            if ($request->hasFile('carta')) {
                if ($artigo->carta) {
                    Storage::disk($disco)->delete($artigo->carta);
                }
                $artigo->carta = $request->file('carta')->store($pastas['carta'], $disco);
            }

            if ($request->hasFile('outros')) {
                if (is_array($artigo->outros)) {
                    Storage::disk($disco)->delete($artigo->outros);
                }
                $caminhos = [];
                foreach ($request->file('outros') as $ficheiro) {
                    $caminhos[] = $ficheiro->store($pastas['outros'], $disco);
                }
                $artigo->outros = $caminhos;
            }

            // Invalida avaliações anteriores
            Avaliacao::where('artigo_id', $artigo->id)->update(['current' => false]);

            // Volta a submetido para nova avaliação pelo revisor
            $artigo->status = 'submetido';
            $artigo->save();

            return redirect()->back()
                ->with('success', 'Submissão atualizada. O revisor irá avaliar a nova versão.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Erro ao alterar submissão.');
        }
    }
}
