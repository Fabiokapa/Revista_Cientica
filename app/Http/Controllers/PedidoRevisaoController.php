<?php

namespace App\Http\Controllers;
use App\Models\Avaliacao;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class PedidoRevisaoController extends Controller
{
    public function index(){
        $autor = Auth::guard('autor')->user();

        $artigos_revisao = Avaliacao::where('veredito_revisor', 'revisão')
            ->whereHas('artigo', function ($q) use ($autor) {
                $q->where('autor_id', $autor->id);
            })
            ->get();

        return view('painel.painel_autor.pedidos_revisao', compact('artigos_revisao'));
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
}
