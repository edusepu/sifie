<?php

namespace App\Models\tarjetasIngreso;

use App\Models\Admin\Grado;
use App\Models\TarjetasEstado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudTarjeta extends Model
{
    use HasFactory;
    protected $table = "solicitud_tarjeta";
    protected $fillable = ['nombre', 'apellido', 'tipo_persona_id', 'grado_id', 'celular', 'email', 'dni','nro_solicitud','nro_ticket','nro_tarjeta','create_by', 'estado_id','activo'];

    public function grado(){
        return $this->hasOne(Grado::class, 'id', 'grado_id');
    }
    public function estado(){
        return $this->hasOne(TarjetasEstado::class, 'id', 'estado_id');
    }

    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = strtoupper($value);
    }

    public function setApellidoAttribute($value)
    {
        $this->attributes['apellido'] = strtoupper($value);
    }
}
