<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Ticket extends Model
{
    use HasFactory, LogsActivity;

  //  protected $connection = 'tickets';
  public function getActivitylogOptions(): LogOptions
    {
        $user = Auth::user();

        return LogOptions::defaults()
            ->logOnly(['id', 'estado']);
    }
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }
    public function comentarios()
    {
        return $this->hasMany(TicketComentario::class);
    }

    public function adjuntos()
    {
        return $this->hasMany(TicketAdjunto::class);
    }

    public function getTipoNombreAttribute()
    {
        switch ($this->tipo) {
            case 1:
                return 'Informática';
            case 2:
                return 'Mantenimiento';
            case 3:
                return 'SIU';
            case 4:
                return 'Planes y Programas';
            default:
                return 'Desconocido';
        }
    }
    public function getEstadoNombreAttribute()
    {
        switch ($this->estado) {
            case 1:
                return 'Abierto';
            case 2:
                return 'En Proceso';
            case 3:
                return 'Resuelto';
            case 4:
                return 'Cerrado';
            default:
                return 'Desconocido';
        }
    }
    public function getPrioridadNombreAttribute()
    {
        switch ($this->prioridad) {
            case 1:
                return 'Baja';
            case 2:
                return 'Media';
            case 3:
                return 'Alta';
            default:
                return 'Desconocido';
        }
    }

}
