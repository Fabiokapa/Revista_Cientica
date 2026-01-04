<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artigo;
use App\Models\Autor;
use App\Models\Avaliacao;
use Illuminate\Support\Facades\Auth;

use Exception;

class PainelAutorController extends Controller
{

    /**
     * Display a listing of the resource indexação Admin.
     */

    public function dashboard()
    {
        $autor = Auth::guard('autor')->user();

        $total_artigos = Artigo::where('autor_id', $autor->id)->count();

        $artigos_revisao = Artigo::where('status', 'revisão')
            ->where('autor_id', $autor->id)->count();

        $artigos_rejeitados = Artigo::where('status', 'rejeitado')
            ->where('autor_id', $autor->id)->count();

        $artigos_aprovado = Artigo::where('status', 'aceito')
            ->where('autor_id', $autor->id)->count();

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

        if (!$autor) {
            return redirect()->route('site.entrar')->with('error', 'Sessão expirada. Faça login novamente.');
        }

        $artigos_autor = Artigo::where('autor_id', auth()->user()->id)->get();
        return view('painel.painel_autor.minhas_submicoes', compact('artigos_autor'));
    }

    /**
     * Display a listing of the resource indexação Admin.
     */
    public function show($id)
    {
        $artigo = Artigo::with('autor')->findOrFail($id);
        return view('painel.painel_autor.detalhes_submissao', compact('artigo'));
    }

    /**
     * Mostrar formulário de edição de um artigo.
     */
    public function edit($id)
    {
        $autor = Autor::with('artigos')->findOrFail($id);
        return view('painel.painel_autor.perfil', compact('autor'));
    }

    /**
     * Update the specified resource in storage.
     */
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
                'ativo'        => 'required|in:0,1',
                'foto_perfil'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            $autor = Autor::findOrFail($id);

            // Se tiver foto nova, salva
            if ($request->hasFile('foto_perfil')) {
                $path = $request->file('foto_perfil')->store('autores', 'public');
                $validated['foto_perfil'] = $path;
            }

            // Se senha vier preenchida, criptografa
            if (!empty($validated['password'])) {
                $validated['password'] = bcrypt($validated['password']);
            } else {
                unset($validated['password']);
            }

            $autor->update($validated);

            return redirect()->back()->with('success', 'Dados do autor atualizados com sucesso!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao atualizar autor: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $autor = Artigo::findOrFail($id);
            $autor->delete();
            return redirect()->back()->with('success', 'Artigo excluído com sucesso.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao excluir: ' . $e->getMessage());
        }
    }

    public function SubmissaoAprovadas()
    {
        $autor = Auth::guard('autor')->user();

        $artigos_aprovado = Avaliacao::where('veredito_revisor', 'aprovado')
            ->whereHas('artigo', function ($q) use ($autor) {
                $q->where('autor_id', $autor->id);
            })
            ->get();

        return view('painel.painel_autor.submissao_aprovadas', compact('artigos_aprovado'));
    }

    public function SubmissaoRevisao()
    {
        $autor = Auth::guard('autor')->user();

        $artigos = Artigo::where('status', 'revisão')
            ->where('autor_id', $autor->id)->get();

        return view('painel.painel_autor.submissao_revisao', compact('artigos'));
    }

    public function SubmissaoRejeitadas()
    {
        $autor = Auth::guard('autor')->user();

        $artigos_rejeitados = Avaliacao::where('veredito_revisor', 'rejeitado')
            ->whereHas('artigo', function ($q) use ($autor) {
                $q->where('autor_id', $autor->id);
            })
            ->get();

        return view('painel.painel_autor.submissao_rejeitados', compact('artigos_rejeitados'));
    }

    public function SubmissaoEditarArtigo($id)
    {
        $autor = Auth::guard('autor')->user();

        // Busca o artigo do autor
        $artigo = Artigo::where('id', $id)
            ->where('autor_id', $autor->id)
            ->firstOrFail();

        // Busca todas as avaliações desse artigo
        $avaliacoes = Avaliacao::where('artigo_id', $id)->get();

        return view('painel.painel_autor.editar_submissao', compact('artigo', 'avaliacoes'));
    }

    public function SubmissaoActualizar(Request $request, $id)
    {
        // Validação dos campos
        $request->validate([
            'titulo'        => 'required|string|max:200',
            'resumo'        => 'required|string|max:2000',
            'palavras'      => 'required|string|max:200',
            'area'          => 'required|string|max:100',
            'autor_nome'    => 'required|string|max:100',
            'autor_email'   => 'required|email|max:100',
            'coautores'     => 'nullable|string',
            'manuscrito'    => 'nullable|mimes:pdf|max:2048',
            'carta'         => 'nullable|mimes:pdf,doc,docx|max:2048',
            'outros.*'      => 'nullable|file|max:5120',
            'originalidade' => 'required|in:1',
            'comentarios'   => 'nullable|string|max:2000', // novo comentário obrigatório

            // Validação revisor
            'revisor_id'    => 'required|exists:users,id',
        ]);

        try {
            // Busca o artigo do autor logado
            $autor = Auth::guard('autor')->user();
            $artigo = Artigo::where('autor_id', $autor->id)
                ->where('id', $id)
                ->firstOrFail();

            // Atualiza os campos do artigo
            $artigo->titulo      = $request->titulo;
            $artigo->resumo      = $request->resumo;
            $artigo->palavras    = $request->palavras;
            $artigo->area        = $request->area;
            $artigo->autor_nome  = $request->autor_nome;
            $artigo->autor_email = $request->autor_email;
            $artigo->coautores   = $request->coautores;
            $artigo->status = 'revisado';

            // Upload do manuscrito
            if ($request->hasFile('manuscrito')) {
                $manuscritoNome = time() . '_manuscrito.' . $request->manuscrito->getClientOriginalExtension();
                $request->manuscrito->storeAs('manuscritos', $manuscritoNome, 'public');
                $artigo->manuscrito = $manuscritoNome;
            }

            // Upload da carta
            if ($request->hasFile('carta')) {
                $cartaNome = time() . '_carta.' . $request->carta->getClientOriginalExtension();
                $request->carta->storeAs('cartas', $cartaNome, 'public');
                $artigo->carta = $cartaNome;
            }

            // Upload de outros arquivos
            if ($request->hasFile('outros')) {
                $outrosNomes = [];
                foreach ($request->file('outros') as $file) {
                    $nomeArquivo = time() . '_outro_' . $file->getClientOriginalName();
                    $file->storeAs('outros', $nomeArquivo, 'public');
                    $outrosNomes[] = $nomeArquivo;
                }
                $artigo->outros = json_encode($outrosNomes);
            }

            // Salva as alterações do artigo
            $artigo->save();

            // Criar um novo registro na tabela avaliacoes
            Avaliacao::create([
                'artigo_id'      => $artigo->id,
                'revisor_id'     => $request->revisor_id, // veio do form hidden
                'comentarios'    => $request->comentarios,
                'data_avaliacao' => now(),
            ]);

            return redirect()->back()
                ->with('success', 'Submissão e revisão registradas com sucesso!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Erro ao alterar submissão: ' . $e->getMessage());
        }
    }

}
