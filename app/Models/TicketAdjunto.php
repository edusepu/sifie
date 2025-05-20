<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketAdjunto extends Model
{
    use HasFactory;
    protected $table = 'tickets_adjuntos'; 
    protected $fillable = ['archivo', 'ticket_id'];
}
