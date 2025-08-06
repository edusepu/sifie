<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketComentarioAdjunto extends Model
{
    use HasFactory;

    protected $table = 'tickets_comentarios_adjuntos';
    protected $fillable = ['archivo', 'ticket_comentario_id'];

    public function comentario()
    {
        return $this->belongsTo(TicketComentario::class, 'ticket_comentario_id');
    }
}
