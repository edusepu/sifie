<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParteNovedadesTarde extends Model
{
    use HasFactory;
    protected $table = 'parte_novedades_tarde';
   
  /*  public function detalle(){
        return $this->hasMany(ParteNovedadesTardeDetalle::class, 'parte_id', 'id');
    }*/

    public function detalle()
    {
        return $this->hasMany(ParteNovedadesTardeDetalle::class, 'parte_id', 'id')
        ->join('personas', 'parte_novedades_tarde_detalle.persona_id', '=', 'personas.id')
        ->select('parte_novedades_tarde_detalle.*', 'personas.grado_id', 'personas.nombre', 'personas.apellido') // Selecciona explícitamente los campos
        ->orderByRaw('personas.grado_id IS NULL, personas.grado_id ASC');


              /*      ->join('personas', 'parte_novedades_tarde_detalle.persona_id', '=', 'personas.id')
                    ->orderByRaw('personas.grado_id IS NULL, personas.grado_id ASC');*/

               //     ->orderBy('personas.grado_id');
    }

}
