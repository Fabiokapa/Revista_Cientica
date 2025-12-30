<?php

namespace App\Http\Controllers;

use App\Models\Contato;
use Illuminate\Http\Request;

class ContatoController extends Controller
{
    /**
     * Exibir todos os contatos.
     */
    public function index()
    {
        $contatos = Contato::latest()->paginate(10);
        return view('contatos.index', compact('contatos'));
    }

    /**
     * Salvar um novo contato.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'mensagem' => 'required|string',
        ]);

        try {

            Contato::create($request->all());
            return redirect()->back()->with('success', 'Mensagem enviada com sucesso, em breve entraremos em contato!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao enviar mensagem: ' . $e->getMessage());
        }
    }
}
