<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketComentario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketComentarioController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate([
            'comentario' => 'required|string'
        ]);

        $comentario = new TicketComentario([
            'comentario' => $request->comentario,
            'usuario_id' => Auth::id(),
            'ticket_id' => $ticket->id
        ]);

        $comentario->save();

        return redirect()->back()->with('success', 'Comentario agregado correctamente');
    }

    public function destroy(TicketComentario $comentario)
    {
        if ($comentario->usuario_id !== Auth::id()) {
            return redirect()->back()->with('error', 'No tienes permiso para eliminar este comentario');
        }

        $comentario->delete();
        return redirect()->back()->with('success', 'Comentario eliminado correctamente');
    }
}
