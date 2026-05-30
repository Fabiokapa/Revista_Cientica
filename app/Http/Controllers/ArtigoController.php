<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArtigoRequest;
use App\Http\Requests\UpdateArtigoStatusRequest;
use App\Mail\ArtigoPublicadoMail;
use App\Mail\NotificacaoEditorMail;
use App\Mail\NotificacaoRevisorMail;
use App\Models\Artigo;
use App\Models\User;
use App\Notifications\EditorAtribuido;
use App\Services\SubmissaoService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ArtigoController extends Controller
{
    public function index()
    {
        $artigos = Artigo::with([
            'avaliacoes',
            'editor',
            'autor',
            'revisores',
            'coautores',
        ])->get();

        $revisores = User::where('tipo', 'revisor')->get();
        $revisoresExterno = User::where('tipo', 'revisor_externo')->get();
        $editores = User::where('tipo', 'editor')->get();

        return view('painel.artigos.index', compact('artigos', 'revisores', 'editores', 'revisoresExterno'));
    }

    public function store(StoreArtigoRequest $request, SubmissaoService $submissaoService)
    {
        try {
            $autor = Auth::guard('autor')->user();

            $submissaoService->processar(
                $request->validated(),
                $autor,
                [
                    'manuscrito' => $request->file('manuscrito'),
                    'carta'      => $request->file('carta'),
                    'outros'     => $request->file('outros', []),
                ]
            );

            return redirect()->back()->with('success', 'Submissão enviada com sucesso!');
        } catch (Exception $e) {
            Log::error('Erro ao cadastrar artigo', [
                'exception' => $e->getMessage(),
                'user_ip'   => $request->ip(),
                'url'       => $request->fullUrl(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erro ao cadastrar artigo. Tente novamente.');
        }
    }

    public function show($id)
    {
        $artigo = Artigo::with([
            'autor',
            'editor',
            'coautores',
            'revisoresInternos',
            'revisoresExternos',
        ])->find($id);

        if (! $artigo) {
            return redirect()->route('site.index');
        }

        return view('painel.artigos.show', [
            'artigo'             => $artigo,
            'editor_cientifico'  => $artigo->editor,
            'revisores_internos' => $artigo->revisoresInternos,
            'revisores_externos' => $artigo->revisoresExternos,
        ]);
    }

    public function update(UpdateArtigoStatusRequest $request, $id)
    {
        try {
            $artigo = Artigo::findOrFail($id);
            $this->authorize('update', $artigo);

            $artigo->update($request->validated());

            return redirect()->route('artigos.index')->with('sucesso', 'Artigo atualizado com sucesso!');
        } catch (\Exception $e) {
            return back()->with('erro', 'Erro ao atualizar: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $artigo = Artigo::findOrFail($id);
            $this->authorize('delete', $artigo);

            $artigo->delete();
            return redirect()->back()->with('success', 'Artigo excluído.');
        } catch (\Exception $e) {
            return back()->with('erro', 'Erro ao excluir: ' . $e->getMessage());
        }
    }

    public function atualizarCitacoes(Request $request, $id)
    {
        $request->validate([
            'citacoes' => ['required', 'integer', 'min:0', 'max:1000000'],
        ]);

        if (Auth::user()?->tipo !== 'editor_chefe') {
            abort(403);
        }

        $artigo = Artigo::findOrFail($id);
        $artigo->update(['citacoes' => $request->integer('citacoes')]);

        return redirect()->back()->with('success', 'Número de citações actualizado.');
    }

    public function atribuirRevisor(Request $request, $id)
    {
        return $this->atribuirRevisorComTipo($request, $id, 'interno');
    }

    public function atribuirRevisorExterno(Request $request, $id)
    {
        return $this->atribuirRevisorComTipo($request, $id, 'externo');
    }

    /**
     * Atribuição de revisor (interno ou externo) via pivot artigo_revisor.
     * Suporta múltiplos revisores por artigo.
     */
    private function atribuirRevisorComTipo(Request $request, $id, string $tipo)
    {
        $campo = $tipo === 'interno' ? 'revisor_id' : 'revisor_externo_id';

        try {
            $request->validate([
                $campo => ['nullable', 'exists:users,id'],
            ]);

            $artigo = Artigo::findOrFail($id);
            $this->authorize('atribuirRevisor', $artigo);

            $revisorId = $request->input($campo);

            if (! $revisorId) {
                return redirect()->back()->with('error', 'Indique um revisor válido.');
            }

            $this->verificarConflito($artigo, $revisorId);

            $artigo->revisores()->syncWithoutDetaching([
                $revisorId => [
                    'tipo'            => $tipo,
                    'data_atribuicao' => now(),
                ],
            ]);

            $revisor = User::find($revisorId);
            if ($revisor) {
                Mail::to($revisor->email)->queue(new NotificacaoRevisorMail($artigo));
                $revisor->notify(new \App\Notifications\RevisorAtribuido($artigo));
            }

            $rotulo = $tipo === 'interno' ? 'Revisor' : 'Revisor externo';
            return redirect()->back()->with('success', "{$rotulo} atribuído com sucesso.");
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ocorreu um erro ao atribuir o revisor.');
        }
    }

    /**
     * Revisor declara que aceita ou recusa a revisão e se tem conflito.
     */
    public function responderConvite(Request $request, $artigoId)
    {
        $request->validate([
            'aceitou_revisao'         => ['required', 'boolean'],
            'declarou_sem_conflito'   => ['required', 'boolean'],
        ]);

        $artigo = Artigo::findOrFail($artigoId);
        $userId = Auth::id();

        $atribuicao = $artigo->revisores()->wherePivot('revisor_id', $userId)->first();
        if (! $atribuicao) {
            return redirect()->back()->with('error', 'Não tem convite pendente para este artigo.');
        }

        $artigo->revisores()->updateExistingPivot($userId, [
            'aceitou_revisao'       => $request->boolean('aceitou_revisao'),
            'declarou_sem_conflito' => $request->boolean('declarou_sem_conflito'),
            'data_resposta'         => now(),
        ]);

        return redirect()->back()->with('success', 'Resposta registada.');
    }

    /**
     * Editor só pode ser atribuído quando todas as avaliações exigidas estiverem concluídas.
     */
    public function atribuirEditor(Request $request, $id)
    {
        try {
            $request->validate([
                'editor_id' => ['nullable', 'exists:users,id'],
            ]);

            $artigo = Artigo::with(['avaliacoes', 'avaliacaoRevisorExterno', 'revisoresInternos', 'revisoresExternos'])->findOrFail($id);
            $this->authorize('atribuirEditor', $artigo);

            if ($problema = $this->validarGateRevisao($artigo)) {
                return redirect()->back()->with('error', $problema);
            }

            $artigo->editor_id = $request->editor_id ?: null;
            $artigo->save();

            if ($artigo->editor) {
                Mail::to($artigo->editor->email)->queue(new NotificacaoEditorMail($artigo));
                $artigo->editor->notify(new EditorAtribuido($artigo));
            }

            return redirect()->back()->with('success', 'Editor atualizado com sucesso.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao atribuir editor.');
        }
    }

    /**
     * Editor-chefe publica o artigo. Define data_publicacao, notifica autor e coautores.
     */
    public function publicar($id)
    {
        $artigo = Artigo::with('autor', 'edicao', 'coautores')->findOrFail($id);
        $this->authorize('atribuirEditor', $artigo);

        if ($artigo->status !== 'editado') {
            return redirect()->back()->with('error', 'O artigo precisa estar editado e atribuído a uma edição antes de ser publicado.');
        }

        if (! $artigo->edicao_id) {
            return redirect()->back()->with('error', 'O artigo precisa estar atribuído a uma edição.');
        }

        $artigo->status          = 'Publicado';
        $artigo->data_publicacao = now();
        $artigo->save();

        $emails = collect();
        if ($artigo->autor) {
            $emails->push($artigo->autor->email);
        }
        $emails = $emails
            ->merge($artigo->coautores->pluck('email'))
            ->filter()
            ->unique()
            ->values();

        foreach ($emails as $email) {
            Mail::to($email)->queue(new ArtigoPublicadoMail($artigo));
        }

        return redirect()->back()->with('success', 'Artigo publicado. Autor e coautores notificados.');
    }

    /**
     * Verifica se o revisor partilha instituição com o autor (potencial conflito de interesses).
     */
    private function verificarConflito(Artigo $artigo, $revisorId): void
    {
        if (! $revisorId) {
            return;
        }

        $revisor = User::find($revisorId);
        $autor   = $artigo->autor;

        if ($revisor && $autor && $revisor->universidade
            && strcasecmp(trim($revisor->universidade), trim($autor->instituicao ?? '')) === 0) {
            Log::warning('Possível conflito de interesses na atribuição de revisor', [
                'artigo_id'   => $artigo->id,
                'revisor_id'  => $revisorId,
                'autor_id'    => $autor->id,
                'instituicao' => $revisor->universidade,
            ]);
            session()->flash('warning', 'Atenção: o revisor partilha instituição com o autor. Verifique conflito de interesses.');
        }
    }

    /**
     * Confirma que ambas as avaliações (interna e externa) estão concluídas.
     * Devolve mensagem de erro se o gate não estiver satisfeito; null caso contrário.
     */
    private function validarGateRevisao(Artigo $artigo): ?string
    {
        if ($artigo->revisoresInternos->isEmpty()) {
            return 'Atribua pelo menos um revisor interno antes de avançar.';
        }

        if ($artigo->revisoresExternos->isEmpty()) {
            return 'A revisão externa é obrigatória. Atribua pelo menos um revisor externo.';
        }

        $avaliacaoInterna = $artigo->avaliacoes->firstWhere('current', true);
        if (! $avaliacaoInterna) {
            return 'O revisor interno ainda não submeteu a avaliação.';
        }

        if ($avaliacaoInterna->veredito_revisor === 'revisão') {
            return 'O revisor interno pediu revisão. Aguarde a resubmissão e nova avaliação.';
        }

        if (! $artigo->avaliacaoRevisorExterno) {
            return 'O revisor externo ainda não submeteu a avaliação.';
        }

        return null;
    }
}
