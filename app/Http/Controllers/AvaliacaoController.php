<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvaliacaoEditRequest;
use App\Http\Requests\StoreAvaliacaoExternaRequest;
use App\Http\Requests\StoreAvaliacaoRequest;
use App\Mail\ArtigoAprovadoMail;
use App\Mail\ArtigoRejeitadoMail;
use App\Mail\AvaliacaoAprovadaMail;
use App\Mail\AvaliacaoExternaConcluídaMail;
use App\Mail\AvaliacaoRevisaoMail;
use App\Models\Artigo;
use App\Models\Avaliacao;
use App\Models\AvaliacaoRevisorExterno;
use App\Models\Edicao;
use App\Models\User;
use App\Notifications\NovaNotificacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AvaliacaoController extends Controller
{
    private const NOTA_LIMIAR_REVISAO = 6;

    public function index()
    {
        $avaliacao = Avaliacao::with('artigo')
            ->current()
            ->where('veredito_revisor', 'aprovado')
            ->get();
        return view('painel.avaliacao.index', compact('avaliacao'));
    }

    public function store(StoreAvaliacaoRequest $request)
    {
        $dados = $this->prepararDadosAvaliacao($request->validated());

        $artigo = Artigo::findOrFail($dados['artigo_id']);
        $this->authorize('create', [Avaliacao::class, $artigo]);

        $avaliacao = DB::transaction(function () use ($dados) {
            // Desmarca avaliações anteriores deste artigo+revisor para que `current` aponte apenas à mais nova
            Avaliacao::where('artigo_id', $dados['artigo_id'])
                ->where('revisor_id', $dados['revisor_id'])
                ->update(['current' => false]);

            return Avaliacao::create($dados + ['current' => true]);
        });

        $this->atualizarStatusArtigo($dados['artigo_id'], $dados['veredito_revisor']);
        $this->notificarResponsavel($avaliacao);

        return redirect()->back()->with('success', $this->mensagemAvaliacao($dados['veredito_revisor']));
    }

    public function update(StoreAvaliacaoRequest $request, Avaliacao $avaliacao)
    {
        $this->authorize('update', $avaliacao);

        $dados = $this->prepararDadosAvaliacao($request->validated());

        DB::transaction(function () use ($avaliacao, $dados) {
            // Garante invariante: apenas a avaliação que está a ser editada fica current para este artigo+revisor
            Avaliacao::where('artigo_id', $dados['artigo_id'])
                ->where('revisor_id', $dados['revisor_id'])
                ->where('id', '!=', $avaliacao->id)
                ->update(['current' => false]);

            $avaliacao->update($dados + ['current' => true]);
        });

        $this->atualizarStatusArtigo($dados['artigo_id'], $dados['veredito_revisor']);
        $this->notificarResponsavel($avaliacao);

        return redirect()->back()->with('success', 'Actualização feita com sucesso.');
    }

    /**
     * Centraliza o cálculo da nota: ignora o input do utilizador e calcula a partir dos critérios.
     * Garante coerência entre veredito, nota_final e notificação.
     */
    private function prepararDadosAvaliacao(array $dados): array
    {
        $soma = $dados['criterio_originalidade']
              + $dados['criterio_relevancia']
              + $dados['criterio_clareza'];

        $dados['nota_final']       = $soma;
        $dados['veredito_revisor'] = $soma <= self::NOTA_LIMIAR_REVISAO ? 'revisão' : 'aprovado';

        return $dados;
    }

    private function mensagemAvaliacao(string $veredito): string
    {
        return $veredito === 'revisão'
            ? 'Submissão avaliada com sucesso, o artigo foi enviado para revisão.'
            : 'Submissão avaliada com sucesso, o artigo foi enviado para edição.';
    }

    protected function notificarResponsavel(Avaliacao $avaliacao): void
    {
        $artigo = $avaliacao->artigo;

        if ($avaliacao->veredito_revisor === 'revisão') {
            $autor = $artigo->autor;
            if ($autor) {
                Mail::to($autor->email)->queue(new AvaliacaoRevisaoMail($avaliacao, $artigo));
                $autor->notify(new NovaNotificacao(
                    'O seu artigo requer revisão',
                    "O artigo \"{$artigo->titulo}\" foi avaliado e requer revisão (nota: {$avaliacao->nota_final}/15). Por favor submeta uma versão actualizada.",
                    route('painel.painel_autor.minhas_submicoes')
                ));
            }

            // Notifica editor-chefe no sistema que o artigo foi enviado para revisão
            $this->notificarEditoresChefe(
                'Artigo enviado para revisão',
                "O artigo \"{$artigo->titulo}\" foi avaliado e requer revisão pelo autor (nota: {$avaliacao->nota_final}).",
                route('artigos.show', $artigo->id)
            );
            return;
        }

        $editor = $artigo->editor;
        if ($editor) {
            Mail::to($editor->email)->queue(new AvaliacaoAprovadaMail($avaliacao, $artigo));
        }

        // Notifica editor-chefe no sistema que a avaliação foi aprovada
        $this->notificarEditoresChefe(
            'Avaliação interna concluída',
            "O artigo \"{$artigo->titulo}\" foi avaliado com nota {$avaliacao->nota_final} e aprovado para edição.",
            route('artigos.show', $artigo->id)
        );
    }

    /**
     * Envia NovaNotificacao (database) a todos os editores-chefe.
     */
    private function notificarEditoresChefe(string $titulo, string $mensagem, string $link): void
    {
        User::where('tipo', 'editor_chefe')->get()
            ->each(fn ($u) => $u->notify(new NovaNotificacao($titulo, $mensagem, $link)));
    }

    protected function atualizarStatusArtigo($artigoId, $veredito): void
    {
        $artigo = Artigo::findOrFail($artigoId);
        $artigo->status = $veredito === 'revisão' ? 'revisão' : 'aprovado';
        $artigo->save();
    }

    public function listarPorStatus()
    {
        $aceitos    = Avaliacao::with('artigo')->current()->where('status', 'aceito')->get();
        $rejeitados = Avaliacao::with('artigo')->current()->where('status', 'rejeitado')->get();
        $revisao    = Avaliacao::with('artigo')->current()->where('status', 'revisao')->get();

        return view('painel.avaliacao.status', compact('aceitos', 'rejeitados', 'revisao'));
    }

    public function artigosAvaliadosPorEditor()
    {
        $avaliacoes = Avaliacao::with('artigo')
            ->current()
            ->where('avaliado_por', Auth::id())
            ->get();

        return view('painel.avaliacao.avaliacoes-editor', compact('avaliacoes'));
    }

    public function show($id)
    {
        $artigo = Artigo::with('autor')->findOrFail($id);
        return view('painel.avaliacao.show', compact('artigo'));
    }

    public function AvaliacaoRevisor($id)
    {
        $artigo = Artigo::with('autor')->findOrFail($id);
        $avaliacao = Avaliacao::current()->where('artigo_id', $id)->first();

        $convite = $artigo->revisores()
            ->wherePivot('revisor_id', Auth::id())
            ->first();

        return view('painel.avaliacao.avaliacao_revisor', compact('artigo', 'avaliacao', 'convite'));
    }

    public function AvaliacaoEdit(AvaliacaoEditRequest $request, $id)
    {
        try {
            $artigo = Artigo::findOrFail($request->artigo_id);
            $artigo->edicao_id  = $request->edicao_id;
            $artigo->introducao = $request->introducao;
            $artigo->status     = 'editado';

            if ($request->hasFile('artigo_revisado')) {
                $disco = config('submissoes.disco');
                if ($artigo->artigo_revisado) {
                    Storage::disk($disco)->delete($artigo->artigo_revisado);
                }
                $artigo->artigo_revisado = $request->file('artigo_revisado')
                    ->store(config('submissoes.pastas.revisado'), $disco);
            }

            $artigo->save();

            // Notifica editor-chefe que o artigo está editado e pronto para publicação
            $this->notificarEditoresChefe(
                'Artigo pronto para publicação',
                "O artigo \"{$artigo->titulo}\" foi editado e está aguardando publicação.",
                route('artigos.show', $artigo->id)
            );

            return redirect()->back()->with('success', 'Edição concluída com sucesso!');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Edição não encontrada.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ocorreu um erro ao tentar atualizar os dados do artigo.');
        }
    }

    public function AvaliacaoEditor($id)
    {
        $artigo = Artigo::with('avaliacoes')->findOrFail($id);
        $edicoes = Edicao::all();
        return view('painel.avaliacao.avaliacao_editor', compact('artigo', 'edicoes'));
    }

    public function AvaliacaoEditorChefe($id)
    {
        $artigo = Artigo::with('avaliacoes')->findOrFail($id);
        return view('painel.avaliacao.avaliacao_edtor_chefe', compact('artigo'));
    }

    /**
     * Decisão final do editor: Aceito ou Rejeitado.
     * Notifica o autor em ambos os casos.
     */
    public function finalizar(Request $request, $id)
    {
        $request->validate([
            'status'         => ['required', 'in:Aceito,Rejeitado'],
            'parecer_editor' => ['nullable', 'string', 'max:5000'],
        ]);

        $artigo = Artigo::with('coautores')->findOrFail($id);
        $this->authorize('finalizar', $artigo);

        $artigo->status         = $request->status;
        $artigo->parecer_editor = $request->parecer_editor;
        $artigo->save();

        $mailable = $request->status === 'Aceito'
            ? new ArtigoAprovadoMail($artigo)
            : new ArtigoRejeitadoMail($artigo);

        $emails = collect();
        if ($artigo->autor) {
            $emails->push($artigo->autor->email);
        }
        $emails = $emails
            ->merge($artigo->coautores()->pluck('email'))
            ->filter()->unique()->values();

        foreach ($emails as $email) {
            Mail::to($email)->queue($mailable);
        }

        // Notifica o autor via base de dados
        if ($artigo->autor) {
            $decisaoAutor = $request->status === 'Aceito' ? 'aceite' : 'rejeitado';
            $artigo->autor->notify(new NovaNotificacao(
                "Artigo {$decisaoAutor}",
                "O seu artigo \"{$artigo->titulo}\" foi {$decisaoAutor} pela equipa editorial.",
                route('painel.painel_autor.minhas_submicoes')
            ));
        }

        // Notifica editor-chefe sobre a decisão final do editor
        $decisao = $request->status === 'Aceito' ? 'aceite' : 'rejeitado';
        $this->notificarEditoresChefe(
            "Artigo {$decisao}",
            "O editor tomou decisão final sobre \"{$artigo->titulo}\": {$request->status}.",
            route('artigos.show', $artigo->id)
        );

        return redirect()->back()->with('success', 'Decisão registada. Autor e coautores notificados.');
    }

    public function Artigos_em_Avaliacao()
    {
        $avaliacao = Avaliacao::with('artigo')
            ->current()
            ->where('veredito_revisor', 'revisão')
            ->get();
        return view('painel.avaliacao.artigos_avaliacao', compact('avaliacao'));
    }

    public function AvaliacaoRevisorExterno($id)
    {
        $artigo = Artigo::with('autor')->findOrFail($id);
        $avaliacao = Avaliacao::current()->where('artigo_id', $id)->first();
        $avaliacaoRevisorExterno = AvaliacaoRevisorExterno::current()->where('artigo_id', $id)->first();

        return view('painel.avaliacao.avaliacao_revisorexterno', compact('artigo', 'avaliacao', 'avaliacaoRevisorExterno'));
    }

    public function FinalizarAvaliacaoRevisorExterno(StoreAvaliacaoExternaRequest $request, $id)
    {
        $dados = $request->validated();

        $soma = $dados['criterio_originalidade']
              + $dados['criterio_relevancia']
              + $dados['criterio_clareza'];

        $dados['nota_final'] = $soma;

        try {
            // Desmarca avaliações externas anteriores deste artigo para que `current` aponte só à mais nova
            AvaliacaoRevisorExterno::where('artigo_id', $dados['artigo_id'])
                ->update(['current' => false]);

            $avaliacaoExt = AvaliacaoRevisorExterno::create($dados + ['current' => true]);

            $artigo  = Artigo::find($dados['artigo_id']);
            $revisor = Auth::user();

            if ($artigo && $revisor) {
                // Notificação DB a todos os editores-chefe
                $this->notificarEditoresChefe(
                    'Avaliação externa concluída',
                    "O revisor externo {$revisor->name} concluiu a avaliação do artigo \"{$artigo->titulo}\" (nota: {$dados['nota_final']}/15).",
                    route('artigos.show', $artigo->id)
                );

                // Email a todos os editores-chefe
                $editoresChefe = User::where('tipo', 'editor_chefe')->get();
                foreach ($editoresChefe as $editorChefe) {
                    Mail::to($editorChefe->email)
                        ->queue(new AvaliacaoExternaConcluídaMail($artigo, $avaliacaoExt, $revisor));
                }
            }

            return redirect()->back()->with('success', 'Avaliação externa registada. Editor-chefe notificado.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ocorreu um erro ao registar a avaliação.');
        }
    }

    public function AvaliacaoRevisorEx(Request $request, $id)
    {
        $avaliacao_revisor = AvaliacaoRevisorExterno::current()->where('artigo_id', $id)->first();

        if (! $avaliacao_revisor) {
            return redirect()->back()->with('error', 'Ainda não existe avaliação do revisor externo para este artigo.');
        }

        return view('painel.avaliacao.show_avaliacao_ext', compact('avaliacao_revisor'));
    }
}
