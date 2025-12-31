<?php

namespace App\Http\Controllers;

use App\Models\Edicao;
use App\Models\Indexador;
use App\Models\Revista;
use App\Models\Artigo;
use App\Models\User;
use Illuminate\Http\Request;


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

        // Buscar os artigos da edição atual com status aprovado
        $artigos = [];
        if ($edicaoAtual) {
            $artigos = Artigo::where('edicao_id', $edicaoAtual->id)
                ->where('status', 'Aceito')
                ->with('Autor')
                ->get();
        }

        // Busca todos os indexadores
        $indexadores = Indexador::all();

        return view('site.index', compact('edicaoAtual', 'revsita', 'artigos', 'edicoes', 'indexadores'));
    }

    public function edicoes()
    {
        // Buscar todas as edições já com os artigos
        $edicoes = Edicao::with('artigos')->get();
        return view('site.edicoes', compact('edicoes'));
    }

    public function indexacao_metricas()
    {
        // Busca todos os indexadores
        $indexadores = Indexador::all();
        return view('site.indexacacao_metricas', compact('indexadores'));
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
        $edicao = Edicao::all()->findOrFail($id);

        // Busca o editor_chefe
        $editor_chefe = User::where('tipo', 'editor_chefe')->first();
        return view('site.editorial', compact('edicao', 'editor_chefe'));
    }

    public function equipa_editoral()
    {
        //Busca os usuarios
        $usuarios = User::where('tipo', '!=', 'equipa_tecnica')->get();

        //Busca o editor chefe
        $editor_chefe = User::where('tipo', 'editor_chefe')->get();

        //Busca os da equipa tecnica
        $tecnica = User::where('tipo', 'equipa_tecnica')->get();

        //Busca todos os editores
        $editores = User::where('tipo', 'editor')->get();

        // Busca todos os revisores
        $revisor = User::where('tipo', 'revisor')->get();

        // Busca todos os revisores ad hoc
        //$revisores_ad_hoc = User::where('convidado', '1')->get();

        return view('site.sobre_equipa_editoral', compact('editor_chefe', 'editores', 'usuarios', 'tecnica'));
    }

    public function sobre()
    {
        return view('site.sobre_revista');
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
        $artigo = Artigo::with('edicao')->findOrFail($id);
        return view('site.artigo', compact('artigo'));
    }

    // 
    public function buscar()
    {
        return view('site.buscar');
    }

    public function buscar_artigo(Request $request)
    {
        $query = Artigo::with('edicao')->where('status', 'aceito');

        if ($request->filled('titulo')) {
            $query->where('titulo', 'like', '%' . $request->titulo . '%');
        }

        if ($request->filled('autor')) {
            $query->where('autor', 'like', '%' . $request->autor . '%');
        }

        if ($request->filled('palavra')) {
            $query->where('palavras', 'like', '%' . $request->palavras . '%');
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
