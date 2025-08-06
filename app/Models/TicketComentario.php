<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketComentario extends Model
{
    use HasFactory;

    protected $table = 'tickets_comentarios';

    protected $fillable = [
        'ticket_id',
        'usuario_id',
        'comentario'
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function adjuntos()
    {
        return $this->hasMany(TicketComentarioAdjunto::class, 'ticket_comentario_id');
    }
}
