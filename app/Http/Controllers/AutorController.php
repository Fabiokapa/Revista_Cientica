<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Mail\UsuarioAtivadoMail;
use App\Mail\UsuarioDesativadoMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Notifications\NovoAutorRegistrado;


class AutorController extends Controller
{

    /**
     * Display a listing of the resource indexação Admin.
     */
    public function index_admin()
    {
        $autor = Autor::all();
        return view('painel.autor.index', compact('autor'));
    }


    /**
     * Show the form for creating a new resource Admin.
     */
    public function create_admin()
    {
        return view('painel.autor.create');
    }


    /**
     * Display the specified resource Admin.
     */
    public function show_admin($id)
    {
        $autor = Autor::findOrFail($id);
        return view('painel.autor.show', compact('autor'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('site.autor');
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome'         => 'required|string|max:255',
            'email'        => 'required|email|unique:autors,email',
            'password'        => 'required|string|min:6',
            'telefone'     => 'nullable|numeric',
            'instituicao'  => 'required|string|max:255',
            'pais'         => 'required|string|max:255',
            'cidade'       => 'required|string|max:255',
            'orcid'        => 'nullable|string|max:255',
            'curriculo'    => 'nullable|string|max:255',
            'area'         => 'required|string',
            'conflito' => 'required|in:nenhum,sim',
        ]);

        try {

            // Criar autor
            $autor = Autor::create([
                'artigo_id'   => $request->artigo_id,
                'nome'        => $request->nome,
                'email'       => $request->email,
                'password'       => Hash::make($request->password),
                'telefone'    => $request->telefone,
                'instituicao' => $request->instituicao,
                'pais'        => $request->pais,
                'cidade'      => $request->cidade,
                'orcid'       => $request->orcid,
                'curriculo'   => $request->curriculo,
                'area'        => $request->area,
                'conflito'    => $request->conflito,
            ]);

            // Buscar admin (exemplo: role = admin)
            $admin = User::where('tipo', 'editor_chefe')->first();

            // Enviar notificação
            $admin->notify(new NovoAutorRegistrado($autor));

            return redirect()->route('site.entrar')->with('success', 'Registro realizado com sucesso, o seu perfil passará por uma avaliação. dentro de 24 horas você receberá um e-mail de confirmação.');
        } catch (Exception $e) {

            /* Log de erro */
            Log::error('Erro ao cadastrar autor', [
                'exception' => $e,
                'request' => $request->except(['password']),
                'user_ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);

            /* Retorno com mensagem de erro */
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocorreu um erro ao salvar os dados. Verifique os campos e tente novamente.');
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Autor $autor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Autor $autor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nome'         => 'required|string|max:255',
            'email'        => 'required|email|unique:autors,email,' . $id,
            'password'     => 'nullable|string|min:6',
            'telefone'     => 'nullable|numeric',
            'instituicao'  => 'required|string|max:255',
            'pais'         => 'required|string|max:255',
            'cidade'       => 'required|string|max:255',
            'orcid'        => 'nullable|string|max:255',
            'curriculo'    => 'nullable|string',
            'area'         => 'required|string',
            'conflito'     => 'required|in:nenhum,sim',
            'ativo'        => 'required|in:0,1',
            'foto_perfil'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $autor = Autor::findOrFail($id);

            $ativoAntigo = $autor->ativo;

            // Upload da imagem apenas se foi enviada
            if ($request->hasFile('foto_perfil')) {
                $bannerPath = $request->file('foto_perfil')->store('foto_perfil', 'public');
            } else {
                $bannerPath = $autor->foto_perfil;
            }

            $autor->update([
                'artigo_id'   => $request->artigo_id,
                'nome'        => $request->nome,
                'email'       => $request->email,
                'telefone'    => $request->telefone,
                'instituicao' => $request->instituicao,
                'pais'        => $request->pais,
                'cidade'      => $request->cidade,
                'orcid'       => $request->orcid,
                'curriculo'   => $request->curriculo,
                'area'        => $request->area,
                'conflito'    => $request->conflito,
                'ativo'       => $request->ativo,
                'password'    => $request->filled('password')
                    ? Hash::make($request->password)
                    : $autor->password,
                'foto_perfil' => $bannerPath,
            ]);

            // Só envia o e-mail se o valor de 'ativo' mudou
            if ($ativoAntigo != $request->ativo) {
                if ($request->ativo == '1') {
                    Mail::to($autor->email)->send(new UsuarioAtivadoMail($autor));
                } else {
                    Mail::to($autor->email)->send(new UsuarioDesativadoMail($autor));
                }
            }

            /* Retorno com mensagem de sucesso */
            return redirect()->back()->with('success', 'Perfil atualizado com sucesso!');


        } catch (\Exception $e) {
            /* Retorno com mensagem de erro */
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocorreu um erro ao salvar os dados. Verifique os campos e tente novamente.');

            /* Log de erro  */
            Log::error('Erro ao cadastrar autor', [
                'exception' => $e,
                'request' => $request->except(['password']),
                'user_ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
        }
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $autor = Autor::findOrFail($id);

            $autor->delete();

            return redirect()->back()->with('success', 'Autor removido com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao remover autor: ' . $e->getMessage());
        }
    }
}
