<?php

namespace App\Models\tarjetasIngreso;

use App\Models\Grado;
use App\Models\TarjetasEstado;
use App\Models\TipoPersona;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class SolicitudTarjeta extends Model
{
    use HasFactory, LogsActivity;

    protected $table = "solicitud_tarjeta";
    protected $fillable = ['nombre', 'apellido', 'tipo_persona_id', 'grado_id', 'celular', 'email', 'dni','nro_solicitud','nro_ticket','nro_tarjeta','create_by', 'estado_id','activo'];

    public function grado(){
        return $this->hasOne(Grado::class, 'id', 'grado_id');
    }
    public function estado(){
        return $this->hasOne(TarjetasEstado::class, 'id', 'estado_id');
    }

    public function tipoPersona(){
        return $this->hasOne(TipoPersona::class, 'id', 'tipo_persona_id');
    }

    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = strtoupper($value);
    }

    public function setApellidoAttribute($value)
    {
        $this->attributes['apellido'] = strtoupper($value);
    }

    public function getActivitylogOptions(): LogOptions
    {
        $user = Auth::user();
        return LogOptions::defaults()
            ->logOnly(['id', 'estado_id']);
    }
}
