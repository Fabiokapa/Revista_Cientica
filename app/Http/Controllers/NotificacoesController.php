<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificacoesController extends Controller
{
    /**
     * Devolve o utilizador autenticado, independentemente do guard activo.
     */
    private function usuarioAtual()
    {
        if (Auth::guard('autor')->check()) {
            return Auth::guard('autor')->user();
        }

        return Auth::guard('web')->user();
    }

    /**
     * Marca uma notificação específica como lida e redireciona para o link.
     */
    public function marcarComoLida($id)
    {
        $user = $this->usuarioAtual();

        if (! $user || ! method_exists($user, 'notifications')) {
            abort(403);
        }

        $notification = $user->notifications()->findOrFail($id);
        $notification->markAsRead();

        $link = $notification->data['link'] ?? null;

        if ($link) {
            return redirect()->to($link);
        }

        return back()->with('success', 'Notificação marcada como lida.');
    }

    /**
     * Marca todas as notificações não lidas como lidas.
     */
    public function marcarTodasComoLidas()
    {
        $user = $this->usuarioAtual();

        if (! $user || ! method_exists($user, 'unreadNotifications')) {
            abort(403);
        }

        $user->unreadNotifications->markAsRead();

        return back()->with('success', 'Todas as notificações foram marcadas como lidas.');
    }

    /**
     * Página completa de notificações do autor.
     */
    public function todasDoAutor()
    {
        $autor = Auth::guard('autor')->user();

        if (! $autor) {
            abort(403);
        }

        $notificacoes = $autor->notifications()->latest()->paginate(20);

        return view('painel.painel_autor.notificacoes', compact('notificacoes'));
    }
}
