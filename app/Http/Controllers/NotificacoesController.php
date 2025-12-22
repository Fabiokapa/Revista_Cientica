<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificacoesController extends Controller
{

        public function marcarComoLida($id = null)
        {
            $user = Auth::user();
    
            if (!$user || !method_exists($user, 'notifications')) {
                abort(403);
            }
    
            // 🔹 Marcar TODAS
            if ($id === null) {
                $user->unreadNotifications->markAsRead();
                return back()->with('success', 'Todas as notificações foram marcadas como lidas.');
            }
    
            // 🔹 Marcar UMA
            $notification = $user->notifications()->findOrFail($id);
            $notification->markAsRead();
    
            return redirect()->to($notification->data['link'] ?? '/');
        }

    
    public function marcarTodasComoLidas()
    {
        $user = Auth::user();

        if (!$user || !method_exists($user, 'unreadNotifications')) {
            abort(403);
        }

        $user->unreadNotifications->markAsRead();

        return back()->with('success', 'Todas as notificações foram marcadas como lidas.');
    }
}
