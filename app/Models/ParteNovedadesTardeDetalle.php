<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParteNovedadesTardeDetalle extends Model
{
    use HasFactory;
    protected $table = 'parte_novedades_tarde_detalle';
    protected $fillable = [
        'persona_id',
        'presente',
        'novedad',
        'causa',
        'fecha',
        'departamento_id',
        'created_at',
        'updated_at',
        'create_by',
        'parte_id'
    ];
    public function persona(){
        return $this->hasOne(Persona::class, 'id', 'persona_id');
    }
    
    public function departamento(){
        return $this->hasOne(Departamento::class, 'id', 'departamento_id');
    }
}
