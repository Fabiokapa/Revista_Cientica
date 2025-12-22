<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Artigo;
use App\Models\User;
use App\Models\Autor;
use App\Models\Revisor;
use App\Models\Edicao;
use Illuminate\Support\Facades\DB;

class PainelController extends Controller
{
    public function dashboard(){

        $total_artigo   = Artigo::count();
        $total_autor    = Autor::count();
        $total_revisor  = User::where('tipo', 'revisor')->count();
        $total_editor   = User::where('tipo', 'editor')->count();
        $total_edicao   = Edicao::count();

        $anoAtual = Carbon::now()->year;

        // Função genérica corrigida
        $dadosPorMes = function ($modelClass) use ($anoAtual) {
            return $modelClass::select(DB::raw('MONTH(created_at) as mes'), DB::raw('COUNT(*) as total'))
                ->whereYear('created_at', $anoAtual)
                ->groupBy(DB::raw('MONTH(created_at)'))
                ->pluck('total', 'mes')
                ->toArray();
        };

        // Coletar dados mensais de cada tabela
        $artigosMensais   = $dadosPorMes(Artigo::class);
        $autoresMensais   = $dadosPorMes(Autor::class);
        $revisoresMensais = $dadosPorMes(Revisor::class);
        $edicoesMensais   = $dadosPorMes(Edicao::class);

        // Preencher todos os 12 meses
        $formatarMeses = function ($dados) {
            return array_map(fn($mes) => $dados[$mes] ?? 0, range(1, 12));
        };

        return view('painel.admin.dashboard', [
            'total_artigo'   => $total_artigo,
            'total_autor'    => $total_autor,
            'total_revisor'  => $total_revisor,
            'total_editor'   => $total_editor,
            'dadosArtigos'   => $formatarMeses($artigosMensais),
            'dadosAutores'   => $formatarMeses($autoresMensais),
            'dadosRevisores' => $formatarMeses($revisoresMensais),
            'dadosEdicoes'   => $formatarMeses($edicoesMensais),
        ]);

    }
    
}
