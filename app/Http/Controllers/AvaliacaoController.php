<?php

namespace App\Http\Controllers;

use App\Models\Artigo;
use App\Models\Avaliacao;
use App\Models\AvaliacaoRevisorExterno;
use App\Models\Edicao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AvaliacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $avaliacao = Avaliacao::where('veredito_revisor', 'aprovado')->get();
        return view('painel.avaliacao.index', compact('avaliacao'));
    }

    protected function validarDados(Request $request)
    {
        return $request->validate([
            'artigo_id'              => 'required|exists:artigos,id',
            'revisor_id'             => 'required|exists:users,id',
            'comentarios'            => 'nullable|string|max:2000',
            'criterio_originalidade' => 'required|integer|min:1|max:5',
            'criterio_relevancia'    => 'required|integer|min:1|max:5',
            'criterio_clareza'       => 'required|integer|min:1|max:5',
            'data_avaliacao'         => 'required|date',
            'nota_final' =>  'required|integer|max:15',
        ]);
    }

    public function store(Request $request)
    {
        $dados = $this->validarDados($request);

        // Calcula soma total
        $soma = $dados['criterio_originalidade'] + $dados['criterio_relevancia'] + $dados['criterio_clareza'];

        // Define decisão automaticamente
        $dados['veredito_revisor'] = $soma <= 6 ? 'revisão' : 'aprovado';

        $avaliacao = Avaliacao::create($dados);

        // Atualiza status do artigo com base no veredito
        $this->atualizarStatusArtigo(
            $dados['artigo_id'],
            $dados['veredito_revisor']
        );

        $this->notificarResponsavel($avaliacao);

        return redirect()->back()->with(
            'success',
            $soma <= 6
                ? 'Submissão avaliada com sucesso, o artigo foi enviado para revisão.'
                : 'Submissão avaliada com sucesso, o artigo foi enviado para edição.'
        );
    }


    public function update(Request $request, Avaliacao $avaliacao)
    {
        $dados = $this->validarDados($request);

        $soma = $dados['criterio_originalidade'] 
        + $dados['criterio_relevancia'] 
        + $dados['criterio_clareza'];

        $dados['veredito_revisor'] = $soma <= 6 ? 'revisão' : 'aprovado';

        $avaliacao->update($dados);

        $this->atualizarStatusArtigo($dados['artigo_id'], $dados['veredito_revisor']);
 
        // Notifica de acordo com a nota
        $this->notificarResponsavel($avaliacao);

        return redirect()->back()->with('success', 'Actualização feita com sucesso.');
    }

    protected function notificarResponsavel(Avaliacao $avaliacao)
    {
        $artigo = $avaliacao->artigo;

        if ($avaliacao->nota_final <= 6) {
                // Notificar AUTOR
                $autor = $artigo->autor;

                if ($autor) {
                    // Notificar AUTOR
                    Mail::to($autor->email)->send(new \App\Mail\AvaliacaoRevisaoMail($avaliacao, $artigo));
                }

            } else {
                // Notificar EDITOR
                $editor = $artigo->editor;

                if ($editor) {
                    Mail::to($editor->email)->send(new \App\Mail\AvaliacaoAprovadaMail($avaliacao, $artigo));
                }
            }
    }

    protected function atualizarStatusArtigo($artigoId, $veredito)
    {
        $artigo = Artigo::findOrFail($artigoId);

        if ($veredito === 'revisão') {
            $artigo->status = 'revisão';
        } else {
            $artigo->status = 'aprovado';
        }

        $artigo->save();
    }


    /**
     * Display the specified resource.
     */
    public function listarPorStatus()
    {
        $aceitos = Avaliacao::with('artigo')
            ->where('status', 'aceito')
            ->get();

        $rejeitados = Avaliacao::with('artigo')
            ->where('status', 'rejeitado')
            ->get();

        $revisao = Avaliacao::with('artigo')
            ->where('status', 'revisao')
            ->get();

        return view('painel.avaliacao.status', compact('aceitos', 'rejeitados', 'revisao'));
    }

    /**
     * Display the specified resource.
    */
    public function artigosAvaliadosPorEditor()
    {
        $editorId = Auth::id();

        // Artigos que possuem uma avaliação feita pelo editor logado
        $avaliacoes = Avaliacao::with('artigo') 
            ->where('avaliado_por', $editorId)
            ->get();

        return view('painel.avaliacao.avaliacoes-editor', compact('avaliacoes'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $artigo = Artigo::with('autor')->findOrFail($id);
        return view('painel.avaliacao.show', compact('artigo'));
    }

    /**
     * Display the specified resource.
     */
    public function AvaliacaoRevisor($id)
    {
        $artigo = Artigo::with('autor')->findOrFail($id);
        $avaliacao = Avaliacao::where('artigo_id', $id)->first();
        return view('painel.avaliacao.avaliacao_revisor', compact('artigo', 'avaliacao'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function AvaliacaoEdit(Request $request, $id)
    {
        $request->validate([
            'artigo_revisado' => 'nullable|file|mimes:pdf,doc,docx|max:5000', // até 5MB
            'edicao_id' => 'required|exists:edicoes,id',
            'introducao' => 'nullable|string',
            'artigo_id' => 'required|exists:artigos,id',
        ]);

        try {

            // Buscar e atualizar artigo
            $artigo = Artigo::findOrFail($request->artigo_id);
            $artigo->edicao_id = $request->edicao_id;
            $artigo->introducao = $request->introducao;
            $artigo->status = 'editado';

            // Se houver upload de arquivo, salva e atualiza no artigo
            if ($request->hasFile('artigo_revisado')) {
                $file = $request->file('artigo_revisado');
                $path = $file->store('artigos_revisados', 'public'); // salva em storage/app/public/artigos_revisados

                $artigo->artigo_revisado = $path; 
            }

            $artigo->save();

            return redirect()->back()->with('success', 'Edição concluidas com sucesso!');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Edição não encontrada.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ocorreu um erro ao tentar atualizar os dados da artigo.');
        }
    }

    /**
     * AvaliacaoEditor.
     */
    public function AvaliacaoEditor($id){
        $artigo = Artigo::with('avaliacoes')->findOrFail($id);
        $edicoes = Edicao::all();
        return view('painel.avaliacao.avaliacao_editor', compact('artigo', 'edicoes'));
    }

    /**
     * AvaliacaoEditorChefe.
     */
    public function AvaliacaoEditorChefe($id)
    {
        $artigo = Artigo::with('avaliacoes')->findOrFail($id);
        return view('painel.avaliacao.avaliacao_edtor_chefe', compact('artigo'));
    }

    public function finalizar(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Aceito,revisão,rejeitado',
        ]);

        try {
            // Atualiza o artigo
            $artigo = Artigo::findOrFail($id);

            $artigo->data_publicacao = now()->format('y-m-d');
            $artigo->status = $request->status;
            $artigo->save();
            return redirect()->back()->with('success', 'Avaliação finalizada com sucesso!');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Ocorreu um erro.');
        }
    }

     /**
     * Artigos_em_Avaliacao
     */
    public function Artigos_em_Avaliacao(){
        $avaliacao = Avaliacao::with('artigo')->where('veredito_revisor', 'revisão')->get();
        return view('painel.avaliacao.artigos_avaliacao', compact('avaliacao'));
    }

    /**
     * Controller Avaliação Revisor Externo 
     */
    public function AvaliacaoRevisorExterno($id){
        $artigo = Artigo::with('autor')->findOrFail($id);
        $avaliacao = Avaliacao::where('artigo_id', $id)->first();
        $avaliacaoRevisorExterno = AvaliacaoRevisorExterno::where('artigo_id', $id)->first();

        dd($avaliacaoRevisorExterno);

        return view('painel.avaliacao.avaliacao_revisorexterno', compact('artigo', 'avaliacao', 'avaliacaoRevisorExterno'));
    }

    public function FinalizarAvaliacaoRevisorExterno(Request $request, $id)
    {
        $request->validate([
            'artigo_id'              => 'required|exists:artigos,id',
            'revisor_externo_id'             => 'required|exists:users,id',
            'comentario'            => 'nullable|string|max:2000',
            'criterio_originalidade' => 'required|integer|min:1|max:5',
            'criterio_relevancia'    => 'required|integer|min:1|max:5',
            'criterio_clareza'       => 'required|integer|min:1|max:5',
            'data_avaliacao'         => 'required|date',
            'nota_final' =>  'required|integer|max:15',
        ]);

        try{

            $avaliacao = AvaliacaoRevisorExterno::create([
                'artigo_id' => $request->artigo_id,
                'revisor_externo_id' => $request->revisor_externo_id,
                'comentario' => $request->comentario,
                'criterio_originalidade' => $request->criterio_originalidade,
                'criterio_relevancia' => $request->criterio_relevancia,
                'criterio_clareza' => $request->criterio_clareza,
                'data_avaliacao' => $request->data_avaliacao,
                'nota_final' => $request->nota_final,
            ]);

            return redirect()->back()->with('success', 'Avaliação finalizada com sucesso!');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Ocorreu um erro.');
        }
    }

    // CONTROLLER DADOS DA AVALIACAO DO REVISOR EXTERNO
    public function AvaliacaoRevisorEx(Request $request, $id){
        $avaliacao_revisor = AvaliacaoRevisorExterno::where('artigo_id', $id)->first();
        return view('painel.avaliacao.show_avaliacao_ext', compact('avaliacao_revisor'));
    }

}
