<?php

namespace App\Services;

use App\Mail\ArtigoSubmetido;
use App\Mail\NotificacaoEditorChefeMail;
use App\Models\Artigo;
use App\Models\Autor;
use App\Models\User;
use App\Notifications\NovaSubmissao;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SubmissaoService
{
    public function processar(array $dadosValidados, Autor $autor, array $ficheiros): Artigo
    {
        $manuscritoPath = $this->guardarFicheiro($ficheiros['manuscrito'] ?? null, config('submissoes.pastas.manuscrito'));
        $cartaPath      = $this->guardarFicheiro($ficheiros['carta'] ?? null, config('submissoes.pastas.carta'));
        $outrosPaths    = $this->guardarOutros($ficheiros['outros'] ?? []);

        $artigo = DB::transaction(function () use ($dadosValidados, $autor, $manuscritoPath, $cartaPath, $outrosPaths) {
            $artigo = Artigo::create([
                'titulo'         => $dadosValidados['titulo'],
                'resumo'         => $dadosValidados['resumo'],
                'area'           => $dadosValidados['area'],
                'autor_nome'     => $dadosValidados['autor_nome'],
                'autor_email'    => $dadosValidados['autor_email'],
                'manuscrito'     => $manuscritoPath,
                'carta'          => $cartaPath,
                'outros'         => $outrosPaths,
                'originalidade'  => (bool) ($dadosValidados['originalidade'] ?? false),
                'data_submissao' => now(),
                'autor_id'       => $autor->id,
                'status'         => 'submetido',
                'palavras'       => $dadosValidados['palavras'] ?? null,
                'keywords'       => $dadosValidados['keywords'] ?? null,
                'introducao'     => $dadosValidados['introducao'] ?? null,
            ]);

            $this->persistirCoautores($artigo, $dadosValidados['coautores'] ?? []);

            return $artigo;
        });

        // Notificações fora da transação — falha no envio não deve reverter o artigo
        $this->notificarEditoresChefe($artigo);
        $this->notificarAutor($artigo, $autor);

        return $artigo;
    }

    protected function persistirCoautores(Artigo $artigo, array $coautores): void
    {
        foreach ($coautores as $i => $dados) {
            $artigo->coautores()->create([
                'nome'                 => $dados['nome'],
                'email'                => $dados['email'],
                'orcid'                => $dados['orcid'] ?? null,
                'instituicao'          => $dados['instituicao'] ?? null,
                'ordem'                => $i + 1,
                'autor_correspondente' => (bool) ($dados['autor_correspondente'] ?? false),
            ]);
        }
    }

    protected function guardarFicheiro(?UploadedFile $ficheiro, string $pasta): ?string
    {
        return $ficheiro ? $ficheiro->store($pasta, config('submissoes.disco')) : null;
    }

    protected function guardarOutros(array $ficheiros): array
    {
        $caminhos = [];
        foreach ($ficheiros as $ficheiro) {
            if ($ficheiro instanceof UploadedFile) {
                $caminhos[] = $ficheiro->store(config('submissoes.pastas.outros'), config('submissoes.disco'));
            }
        }
        return $caminhos;
    }

    protected function notificarEditoresChefe(Artigo $artigo): void
    {
        $editoresChefe = User::where('tipo', 'editor_chefe')->get();

        foreach ($editoresChefe as $editor) {
            Mail::to($editor->email)->queue(new NotificacaoEditorChefeMail($artigo));
            $editor->notify(new NovaSubmissao($artigo));
        }
    }

    protected function notificarAutor(Artigo $artigo, Autor $autor): void
    {
        Mail::to($autor->email)->queue(new ArtigoSubmetido($artigo));
    }
}
