<?php

namespace App\Http\Controllers;

use App\Models\Artigo;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\EditorAtribuido;
use App\Mail\NotificacaoRevisorMail;
use App\Mail\NotificacaoEditorChefeMail;
use App\Mail\NotificacaoEditorMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Exception;


class ArtigoController extends Controller
{

    // Controller listar todos os artigos
    public function index()
    {
        $artigos = Artigo::with('revisor', 'avaliacoes', 'editor')->get();
        $revisores = User::where('tipo', 'revisor')->get();
        $revisoresExterno = User::where('tipo', 'revisor_externo')->get();
        $editores = User::where('tipo', 'editor')->get();
        return view('painel.artigos.index', compact('artigos', 'revisores', 'editores', 'revisoresExterno'));
    }

    // Controller criar um novo artigo
    public function store(Request $request)
    {
        
        $request->validate([
            'titulo'         => 'required|string|max:200',
            'resumo'         => 'required|string|max:2000',
            'area'           => 'required|string|max:100',
            'autor_nome'     => 'required|string|max:100',
            'autor_email'    => 'required|email|max:100',
            'coautores'      => 'nullable|string|max:1000',
            'manuscrito'     => 'required|file|mimes:pdf|max:20000',
            'carta'          => 'nullable|file|mimes:pdf,docx|max:5000',
            'outros'         => 'nullable',
            'originalidade'  => 'required|accepted',
            'introducao'    => 'nullable|string',
        ]);

        try {
            $autor = Auth::guard('autor')->user();

            // Upload dos arquivos
            $manuscritoPath = $request->file('manuscrito')->store('submissoes/manuscritos', 'public');
            $cartaPath = $request->hasFile('carta') ? $request->file('carta')->store('submissoes/cartas', 'public') : null;

            // Upload dos outros arquivos
            $outrosPaths = [];
            if ($request->hasFile('outros')) {
                foreach ($request->file('outros') as $arquivo) {
                    $outrosPaths[] = $arquivo->store('submissoes/outros', 'public');
                }
            }

            // Inicialização das variáveis
            $edicao_id = null;
            $revisor_id = null;

            // Criação do artigo
            $artigo = Artigo::create([
                'titulo'       => $request->titulo,
                'resumo'       => $request->resumo,
                'area'         => $request->area,
                'autor_nome'   => $request->autor_nome,
                'autor_email'  => $request->autor_email,
                'coautores'    => $request->coautores,
                'manuscrito'   => $manuscritoPath,
                'carta'        => $cartaPath,
                'outros'       => json_encode($outrosPaths),
                'originalidade' => true,
                'data_submissao' => now(),
                'autor_id'      => $autor->id,
                'status'        => $request->status ?? 'submetido',
                'edicao_id'     => $edicao_id,
                'revisor_id'    => $revisor_id,
                'introducao'    => $request->introducao,
            ]);

            // Envio de e-mail para confirmação não está a funcionar
           //Mail::to($artigo->autor_email)->queue(new ArtigoSubmetido($artigo));

            // Notificação email para editor_chefe
            $editores_chefe = User::where('tipo', 'editor_chefe')->get();
            foreach ($editores_chefe as $editor) {
                Mail::to($editor->email)->send(new NotificacaoEditorChefeMail($artigo));
            }

            // Notificação para admin
            $admins = User::where('tipo', 'editor_chefe')->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\NovaSubmissao($artigo));
            }

            return redirect()->back()->with('success', 'Submissão enviada com sucesso!');
        } catch (Exception $e) {
            /* Retorno com mensagem de erro */
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erro ao cadastrar artigo: ' . $e->getMessage());

            /* Log de erro  */
            Log::error('Erro ao cadastrar autor', [
                'exception' => $e,
                'request' => $request->except(['password']),
                'user_ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
        }
    }

    // Controller listar todos os artigos
    public function show($id)
    {
            // seleciona o artigo
            $artigo = Artigo::with('autor')->find($id);

            // verifica se o artigo foi encontrado
            if (!$artigo) {
                return redirect()
                    ->route('site.index');
            }

            // seleciona o revisor_externo
            $id_revisor_externo = $artigo->revisor_externo_id;

            // seleciona o id do revisor
            $id_revisor = $artigo->revisor_id;

            // seleciona o id do editor
            $id_editor = $artigo->editor_id;

            $revisor_externo = User::where('id', $id_revisor_externo)->first();
            $editor_cientifico = User::where('id', $id_editor)->first();
            $revisor_cientifico = User::where('id', $id_revisor)->first();


        return view('painel.artigos.show', compact('artigo', 'editor_cientifico', 'revisor_cientifico', 'revisor_externo'));
    }

    // Controller para atualizar o status do artigo
    public function update(Request $request, $id)
    {

        try {
            $artigo = Artigo::findOrFail($id);

            $artigo->update($request->only(['status']));

            return redirect()->route('artigos.index')->with('sucesso', 'Artigo atualizado com sucesso!');
        } catch (\Exception $e) {
            return back()->with('erro', 'Erro ao atualizar: ' . $e->getMessage());
        }
    }

    // Controller para excluir o artigo
    public function destroy($id)
    {
        try {
            $artigo = Artigo::findOrFail($id);
            $artigo->delete();
            return redirect()->back()->with('success', 'Artigo excluído.');
        } catch (\Exception $e) {
            return back()->with('erro', 'Erro ao excluir: ' . $e->getMessage());
        }
    }

    // Controller para atribuir o revisor externo
    public function atribuirRevisorExterno(Request $request, $id){

        try {
            $request->validate([
                'revisor_externo_id' => 'nullable|exists:users,id',
            ]);

            $artigo = Artigo::findOrFail($id);

            // Verifica se já tem revisor atribuído
            if (is_null($artigo->revisor_externo_id)) {
                return redirect()->back()->with('error', 'Este artigo não foi revisado, deve passar pela revisão primeiro!');
            }

            // Se o usuário escolher "indefinido" ou deixar vazio, remove o revisoreditorexterno
            $artigo->revisor_externo_id = $request->revisor_externo_id ?: null;
            $artigo->save();


            if ($request->revisor_externo_id) {
                return redirect()->back()->with('success', 'Revisor Externo atribuído com sucesso.');
            } else {
                return redirect()->back()->with('success', 'Revisor Externo removido com sucesso.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ocorreu um erro ao atribuir o revisor: ' . $e->getMessage());
        }
    }

    // Controller atribuir revisor
    public function atribuirRevisor(Request $request, $id)
    {
        try {
            $request->validate([
                'revisor_id' => 'nullable|exists:users,id',
            ]);

            $artigo = Artigo::findOrFail($id);

            // Se o usuário escolher "indefinido" ou deixar vazio, remove o revisor
            $artigo->revisor_id = $request->revisor_id ?: null;;
            $artigo->save();

            // Enviar e-mail somente se tiver revisor
            if ($artigo->revisor) {
                Mail::to($artigo->revisor->email)->send(new NotificacaoRevisorMail($artigo));

                // Notificação via sistema Laravel
                $artigo->revisor->notify(new \App\Notifications\RevisorAtribuido($artigo));
            }

            if ($request->revisor_id) {
                return redirect()->back()->with('success', 'Revisor atribuído com sucesso.');
            } else {
                return redirect()->back()->with('success', 'Revisor removido com sucesso.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ocorreu um erro ao atribuir o revisor: ' . $e->getMessage());
        }
    }

    // Controller atribuir editor
    public function atribuirEditor(Request $request, $id)
    {
        try {
            $request->validate([
                'editor_id' => 'nullable|exists:users,id',
            ]);

            $artigo = Artigo::findOrFail($id);

            // Verifica se já tem revisor atribuído
            if (is_null($artigo->revisor_id)) {
                return redirect()->back()->with('error', 'Este artigo não foi revisado, deve passar pela revisão primeiro!');
            }

            // Se o usuário escolher "indefinido", remove o editor
            $artigo->editor_id = $request->editor_id ?: null;
            $artigo->save();

            // Enviar e-mail se tiver editor
            if ($artigo->editor) {
                // Enviar e-mail formal
                Mail::to($artigo->editor->email)->send(new NotificacaoEditorMail($artigo));

                // Enviar notificação interna (database + email)
                $artigo->editor->notify(new EditorAtribuido($artigo));
            }

            return redirect()->back()->with('success', 'Editor atualizado com sucesso.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao atribuir editor: ' . $e->getMessage());
        }
    }
    
}


