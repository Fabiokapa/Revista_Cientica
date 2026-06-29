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
        $autor = Autor::with(['artigos' => fn ($q) => $q->orderByDesc('created_at')])->findOrFail($id);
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
            'nome'        => 'required|string|max:255',
            'email'       => 'required|email|unique:autors,email',
            'password'    => 'required|string|min:6',
            'telefone'    => 'nullable|numeric',
            'instituicao' => 'required|string|max:255',
            'pais'        => 'required|string|max:255',
            'cidade'      => 'required|string|max:255',
            'orcid'       => 'nullable|string|max:255',
            'curriculo'   => 'nullable|string|max:255',
            'area'        => 'required|string',
            'conflito'    => 'required|in:nenhum,sim',
        ]);

        // Gravar o autor — se falhar, mostrar erro e não continuar
        try {
            $autor = Autor::create([
                'nome'        => $request->nome,
                'email'       => $request->email,
                'password'    => Hash::make($request->password),
                'telefone'    => $request->telefone,
                'instituicao' => $request->instituicao,
                'pais'        => $request->pais,
                'cidade'      => $request->cidade,
                'orcid'       => $request->orcid,
                'curriculo'   => $request->curriculo,
                'area'        => $request->area,
                'conflito'    => $request->conflito,
            ]);
        } catch (Exception $e) {
            Log::error('Erro ao cadastrar autor', [
                'exception' => $e->getMessage(),
                'request'   => $request->except(['password']),
                'user_ip'   => $request->ip(),
                'url'       => $request->fullUrl(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocorreu um erro ao salvar os dados. Verifique os campos e tente novamente.');
        }

        // Notificação separada — falha aqui não deve bloquear nem mostrar erro ao autor
        try {
            User::where('tipo', 'editor_chefe')->get()
                ->each(fn ($admin) => $admin->notify(new NovoAutorRegistrado($autor)));
        } catch (Exception $e) {
            Log::error('Falha ao notificar editores-chefe sobre novo autor', [
                'autor_id'  => $autor->id,
                'exception' => $e->getMessage(),
            ]);
        }

        return redirect()->route('site.entrar')
            ->with('success', 'Registo realizado com sucesso! O seu perfil passará por uma avaliação. Receberá um e-mail de confirmação em até 24 horas.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nome'        => 'required|string|max:255',
            'email'       => 'required|email|unique:autors,email,' . $id,
            'password'    => 'nullable|string|min:6',
            'telefone'    => 'nullable|numeric',
            'instituicao' => 'required|string|max:255',
            'pais'        => 'required|string|max:255',
            'cidade'      => 'required|string|max:255',
            'orcid'       => 'nullable|string|max:255',
            'curriculo'   => 'nullable|string',
            'area'        => 'required|string',
            'conflito'    => 'required|in:nenhum,sim',
            'ativo'       => 'required|in:0,1',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $autor = Autor::findOrFail($id);

            $ativoAntigo = $autor->ativo;

            if ($request->hasFile('foto_perfil')) {
                $bannerPath = $request->file('foto_perfil')->store('foto_perfil', 'public');
            } else {
                $bannerPath = $autor->foto_perfil;
            }

            $autor->update([
                'nome'        => $request->nome,
                'email'       => $request->email,
                'telefone'    => $request->telefone,
                'instituicao' => $request->instituicao,
                'pais'        => $request->pais,
                'cidade'      => $request->cidade,
                'orcid'       => $request->orcid,
                'curriculo'   => $request->curriculo,
                'area'        => $request->area,
                'conflito'    => $request->conflito === 'sim',
                'ativo'       => $request->ativo,
                'password'    => $request->filled('password')
                    ? Hash::make($request->password)
                    : $autor->password,
                'foto_perfil' => $bannerPath,
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar autor', [
                'exception' => $e->getMessage(),
                'request'   => $request->except(['password']),
                'user_ip'   => $request->ip(),
                'url'       => $request->fullUrl(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Ocorreu um erro ao salvar os dados. Verifique os campos e tente novamente.');
        }

        // Email de activação/desactivação fora do try — falha no email não afecta o update
        if ($ativoAntigo != $request->ativo) {
            try {
                if ($request->ativo == '1') {
                    Mail::to($autor->email)->queue(new UsuarioAtivadoMail($autor));
                } else {
                    Mail::to($autor->email)->queue(new UsuarioDesativadoMail($autor));
                }
            } catch (\Exception $e) {
                Log::error('Falha ao enviar email de activação do autor', [
                    'autor_id'  => $autor->id,
                    'exception' => $e->getMessage(),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Perfil atualizado com sucesso!');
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
