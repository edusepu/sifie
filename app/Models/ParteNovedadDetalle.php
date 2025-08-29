<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParteNovedadDetalle extends Model
{
    use HasFactory;

    protected $table = 'parte_novedades_detalle';

    /**
     * Constantes para el campo presente
     */
    const PRESENTE_TARDE = 0;
    const PRESENTE_PRESENTE = 1;
    const PRESENTE_AUSENTE = 2;

    /**
     * Los atributos que son asignables masivamente.
     */
    protected $fillable = [
        'fecha',
        'parte_novedades_id',
        'departamento_id',
        'persona_id',
        'escalafon',
        'novedad',
        'presente',
        'turno_tarde',
        'create_by',
        'update_by'
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     */
    protected $casts = [
        'fecha' => 'datetime',
        'presente' => 'integer', // 0, 1, 2 - no es boolean
        'turno_tarde' => 'boolean',
        'escalafon' => 'integer',
        'create_by' => 'integer',
        'update_by' => 'integer',
        'departamento_id' => 'integer',
        'persona_id' => 'integer',
    ];
    public function departamento(){
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function parteNovedad(){
        return $this->belongsTo(ParteNovedad::class, 'parte_novedades_id');
    }

    public function persona(){
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    /**
     * Métodos helper para el campo presente
     */
    public function isPresente()
    {
        return $this->presente === self::PRESENTE_PRESENTE;
    }

    public function isAusente()
    {
        return $this->presente === self::PRESENTE_AUSENTE;
    }

    public function isTarde()
    {
        return $this->presente === self::PRESENTE_TARDE;
    }

    /**
     * Obtener el texto descriptivo del estado presente
     */
    public function getPresenteTextAttribute()
    {
        return match($this->presente) {
            self::PRESENTE_TARDE => 'Turno Tarde',
            self::PRESENTE_PRESENTE => 'Presente',
            self::PRESENTE_AUSENTE => 'Ausente',
            default => 'Desconocido'
        };
    }
}
