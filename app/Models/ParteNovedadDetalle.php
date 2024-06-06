<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParteNovedadDetalle extends Model
{
    use HasFactory;
    protected $table = 'parte_novedades_detalle';
    public function departamento(){
        return $this->hasOne(Departamento::class, 'id', 'departamento_id');
    }
    public function parteNovedad(){
        return $this->hasOne(ParteNovedad::class, 'id', 'parte_novedad_id');
    }
    public function persona(){
        return $this->hasOne(Persona::class, 'id', 'persona_id');
    }
}
