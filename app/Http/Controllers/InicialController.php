<?php

namespace App\Http\Controllers;

use App\Models\Edicao;
use App\Models\Indexador;
use App\Models\Revista;
use App\Models\Artigo;
use App\Models\MetricaDiaria;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;


class InicialController extends Controller
{
    public function index()
    {
        // Buscar a revista
        $revsita = Revista::all();

        // Buscar todas as edições
        $edicoes = Edicao::all();

        // Edição atual baseada no maior volume e maior número
        $edicaoAtual = Edicao::orderByDesc('volume_numero')->orderByDesc('numero')->first();

        // Buscar os artigos da edição atual (aceites ou publicados)
        $artigos = [];
        if ($edicaoAtual) {
            $artigos = Artigo::where('edicao_id', $edicaoAtual->id)
                ->whereIn('status', ['Aceito', 'Publicado'])
                ->with('autor')
                ->get();
        }

        // Artigos publicados/aceitos disponíveis no site (base para destaques)
        $publicados = Artigo::with('autor')
            ->whereIn('status', ['Aceito', 'Publicado']);

        // Recomendado: último publicado (mais recente por data_publicacao, fallback created_at)
        $recomendado = (clone $publicados)
            ->orderByDesc('data_publicacao')
            ->orderByDesc('created_at')
            ->first();

        // Mais lidos: top 2 por nº de acessos (excluindo o recomendado para não repetir)
        $maisLidos = (clone $publicados)
            ->when($recomendado, fn ($q) => $q->where('id', '!=', $recomendado->id))
            ->orderByDesc('acessos')
            ->orderByDesc('created_at')
            ->take(2)
            ->get();

        // Busca todos os indexadores
        $indexadores = Indexador::all();

        return view('site.index', compact('edicaoAtual', 'revsita', 'artigos', 'edicoes', 'indexadores', 'recomendado', 'maisLidos'));
    }

    public function edicoes()
    {
        // Buscar todas as edições já com os artigos
        $edicoes = Edicao::with('artigos')->get();

        // Destaques globais (mesma lógica da home)
        $publicados = Artigo::with('autor')
            ->whereIn('status', ['Aceito', 'Publicado']);

        $recomendado = (clone $publicados)
            ->orderByDesc('data_publicacao')
            ->orderByDesc('created_at')
            ->first();

        $maisLidos = (clone $publicados)
            ->when($recomendado, fn ($q) => $q->where('id', '!=', $recomendado->id))
            ->orderByDesc('acessos')
            ->orderByDesc('created_at')
            ->take(2)
            ->get();

        return view('site.edicoes', compact('edicoes', 'recomendado', 'maisLidos'));
    }

    public function indexacao_metricas()
    {
        $indexadores = Indexador::all();

        // Totais agregados (ao vivo)
        $totalAcessos     = (int) Artigo::sum('acessos');
        $totalDownloads   = (int) Artigo::sum('downloads');
        $totalCitacoes    = (int) Artigo::sum('citacoes');
        $artigosPublicados = Artigo::whereIn('status', ['Aceito', 'Publicado'])->count();

        // Fator de impacto: citações dos últimos 2 anos / artigos publicados nos últimos 2 anos.
        // Se não houver artigos no período, evita divisão por zero.
        $doisAnosAtras = Carbon::now()->subYears(2)->startOfDay();
        $citacoes2Anos = (int) Artigo::where('updated_at', '>=', $doisAnosAtras)->sum('citacoes');
        $artigos2Anos  = Artigo::whereIn('status', ['Aceito', 'Publicado'])
            ->where('data_publicacao', '>=', $doisAnosAtras)
            ->count();
        $fatorImpacto = $artigos2Anos > 0
            ? round($citacoes2Anos / $artigos2Anos, 2)
            : 0.0;

        // Evolução: snapshots dos últimos 30 dias para o gráfico
        $evolucao = MetricaDiaria::orderBy('data')
            ->where('data', '>=', Carbon::now()->subDays(30)->startOfDay())
            ->get();

        $grafico = [
            'labels'    => $evolucao->pluck('data')->map(fn ($d) => $d->format('d/m'))->values(),
            'acessos'   => $evolucao->pluck('total_acessos')->values(),
            'downloads' => $evolucao->pluck('total_downloads')->values(),
        ];

        return view('site.indexacacao_metricas', compact(
            'indexadores',
            'totalAcessos',
            'totalDownloads',
            'totalCitacoes',
            'artigosPublicados',
            'fatorImpacto',
            'grafico'
        ));
    }

    public function downloadArtigo($id): BinaryFileResponse|\Illuminate\Http\RedirectResponse
    {
        $artigo = Artigo::whereIn('status', ['Aceito', 'Publicado'])->findOrFail($id);

        $caminho = $artigo->artigo_revisado ?: $artigo->manuscrito;

        if (! $caminho || ! Storage::disk('public')->exists($caminho)) {
            return redirect()->back()->with('error', 'O ficheiro deste artigo não está disponível para download.');
        }

        $artigo->increment('downloads');

        $nomeFicheiro = \Illuminate\Support\Str::slug($artigo->titulo) . '.pdf';

        return response()->download(Storage::disk('public')->path($caminho), $nomeFicheiro);
    }

    public function edicao($id)
    {
        // Buscar a edição com seus artigos
        $edicao = Edicao::with('artigos')->findOrFail($id);
        return view('site.edicao', compact('edicao'));
    }

    public function editorial($id)
    {
        // Buscar a edição
        $edicao = Edicao::findOrFail($id);

        // Busca o editor_chefe
        $editor_chefe = User::where('tipo', 'editor_chefe')->first();
        return view('site.editorial', compact('edicao', 'editor_chefe'));
    }

    public function equipa_editoral()
    {
        $editor_chefe = User::where('tipo', 'editor_chefe')->get();

        // Comissão Científica Nacional — exclui editor_chefe, equipa_tecnica e membros da comissão internacional
        $usuarios = User::whereNotIn('tipo', ['equipa_tecnica', 'editor_chefe'])
            ->where('comissao_internacional', false)
            ->get();

        $tecnica = User::where('tipo', 'equipa_tecnica')->get();

        $editores = User::where('tipo', 'editor')->get();

        $comissao_internacional = User::where('comissao_internacional', true)->get();

        return view('site.sobre_equipa_editoral', compact(
            'editor_chefe',
            'editores',
            'usuarios',
            'tecnica',
            'comissao_internacional',
        ));
    }

    public function sobre()
    {
        $revista = Revista::first();
        return view('site.sobre_revista', compact('revista'));
    }

    public function normas_autores()
    {
        return view('site.normas_autores');
    }

    public function politica_acesso()
    {
        return view('site.politica_acesso_aberto_direito');
    }

    public function contacto()
    {
        return view('site.contacto');
    }

    public function entrar()
    {
        return view('site.entrar');
    }

    // Buscar o artigo especifico
    public function artigo($id)
    {
        $artigo = Artigo::with('edicao', 'autor')->findOrFail($id);
        $coautores = $artigo->coautores()->get();
        $artigo->increment('acessos');
        return view('site.artigo', compact('artigo', 'coautores'));
    }

    // 
    public function buscar()
    {
        return view('site.buscar');
    }

    public function buscar_artigo(Request $request)
    {
        $query = Artigo::with('edicao')->whereIn('status', ['Aceito', 'Publicado']);

        if ($request->filled('titulo')) {
            $query->where('titulo', 'like', '%' . $request->titulo . '%');
        }

        if ($request->filled('autor')) {
            $query->where('autor', 'like', '%' . $request->autor . '%');
        }

        if ($request->filled('ano')) {
            $query->whereHas('edicao', function ($q) use ($request) {
                $q->where('ano', $request->ano);
            });
        }

        if ($request->filled('volume')) {
            $query->whereHas('edicao', function ($q) use ($request) {
                $q->where('volume', $request->volume);
            });
        }

        $artigos = $query->paginate(2);

        return view('site.buscar', compact('artigos'));
    }

}
