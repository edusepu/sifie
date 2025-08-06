<?php

namespace App\Http\Controllers;

use App\Mail\TicketComentario as TicketComentarioMailable;
use App\Models\Ticket;
use App\Models\TicketComentario;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketComentarioController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate([
            'comentario' => 'required|string',
            'imagenes.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $comentario = new TicketComentario([
                'comentario' => $request->comentario,
                'usuario_id' => Auth::id(),
                'ticket_id' => $ticket->id
            ]);

            $comentario->save();

            // Guardar Adjuntos (si hay)
            if ($request->hasFile('imagenes')) {
                $rutaCarpetaEnDiscoPublico = 'comentarios/';
                foreach ($request->file('imagenes') as $archivo) {
                    $fileData = file_get_contents($archivo->getRealPath());
                    $extension = $archivo->getClientOriginalExtension();
                    if (!$extension) {
                        // Intenta adivinar la extensión si getClientOriginalExtension() falla
                        $extension = $archivo->guessExtension();
                    }
                    if (!$extension) {
                        $extension = 'bin'; // Fallback a una extensión genérica
                    }
                    $fileName = 'comentario_'. Str::uuid()->toString() . '.' . $extension;
                    $rutaCompletaDeAlmacenamiento = $rutaCarpetaEnDiscoPublico . $fileName;
                    Storage::disk('public')->put($rutaCompletaDeAlmacenamiento, $fileData);

                    $comentario->adjuntos()->create([
                        'archivo' => 'comentarios/'.$fileName,
                    ]);
                }
            }

            DB::commit();

            // Enviar notificaciones (fuera de la transacción)
            $rol = match($ticket->tipo) {
                1, "1" => 'Soporte Tickets',
                2, "2" => 'Mantenimiento Tickets',
                3, "3" => 'SIU Tickets',
                4, "4" => 'Planes y Programas Tickets',
                default => 'Soporte Tickets'
            };

            $usuariosSoporte = User::role($rol)->get();
            $usuarioActual = Auth::user();
            $mensaje = "Nuevo comentario en el ticket Nro: " . $ticket->id . " - " . $ticket->titulo;

            if ($usuarioActual->id === $ticket->usuario_id) {
                // El que comenta es el dueño: notificar a los usuarios de soporte
                foreach ($usuariosSoporte as $usuario) {
                    if ($usuario->mail != null) {
                        Mail::to($usuario->mail)->queue(new TicketComentarioMailable($ticket, $mensaje));
                    }
                }
            } else {
                // El que comenta NO es el dueño: notificar solo al dueño del ticket
                $duenio = User::find($ticket->usuario_id);
                if ($duenio && $duenio->mail != null) {
                    Mail::to($duenio->mail)->queue(new TicketComentarioMailable($ticket, $mensaje));
                }
            }

            return redirect()->back()->with('success', 'Comentario agregado correctamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors('Ocurrió un error al crear el comentario. Intente nuevamente.');
        }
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
