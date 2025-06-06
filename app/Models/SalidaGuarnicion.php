<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalidaGuarnicion extends Model
{
    use HasFactory;
    protected $table = 'salida_guarnicion';

    protected $fillable = [
        'persona_id',
        'curso',
        'lugar',
        'telefono',
        'motivo',
        'fecha_desde',
        'fecha_hasta',
        'estado',
        'persona_autoriza',
        'observaciones'
    ];

    protected $casts = [
        'fecha_desde' => 'datetime',
        'fecha_hasta' => 'datetime',
    ];

    // Relaciones
    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }
    public function cursante(): BelongsTo
    {
        return $this->belongsTo(Cursante::class, 'persona_id');
    }

   /*  public function motivo(): BelongsTo
    {
        return $this->belongsTo(Motivo::class, 'motivo_id');
    } */

    public function personaAutoriza(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'persona_autoriza');
    }

    // Accessors y Mutators
    public function getEstadoTextoAttribute(): string
    {
        return match($this->estado) {
            1 => 'Pendiente',
            2 => 'Aprobado',
            3 => 'Rechazado',
            4 => 'Finalizado',
            default => 'Desconocido'
        };
    }
    public function getMotivoTextoAttribute(): string
    {
        return match($this->motivo) {
            1 => 'Motivo 1',
            2 => 'Motivo 2',
            3 => 'Motivo 3',
            4 => 'Motivo 4',
            5 => 'Motivo 5',
            default => 'Desconocido'
        };
    }
    public function getCursoTextoAttribute(): string
    {
        return match($this->curso) {
            1 => 'Primer Año',
            2 => 'Segundo Año',
            3 => 'Tercer Año',
            4 => 'Cuarto Año',
            5 => 'Quinto Año',
            default => 'Desconocido'
        };
    }

    // Scopes
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopePorPersona($query, $personaId)
    {
        return $query->where('persona_id', $personaId);
    }

    public function scopeEntreFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha_desde', [$fechaInicio, $fechaFin]);
    }

    // Métodos auxiliares
    public function esPendiente(): bool
    {
        return $this->estado === 1;
    }

    public function esAprobado(): bool
    {
        return $this->estado === 2;
    }

    public function esRechazado(): bool
    {
        return $this->estado === 3;
    }

    public function esFinalizado(): bool
    {
        return $this->estado === 4;
    }
}
