<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'dni',
        'email',
        'interno',
        'grado_id',
        'departamento_id',
        'cargo',
        'arma',
        'antiguedad',
        'activo',
        'guia_telefonica',
    ];

    protected $casts = [
        'activo' => 'boolean', // Para asegurar que 'activo' se maneje como booleano
        'guia_telefonica' => 'boolean', // Para asegurar que 'guia_telefonica' se maneje como booleano
    ];

    public function grado()
    {
        return $this->belongsTo(Grado::class);
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    public function tipoArma()
    {
        return $this->belongsTo(Armas::class, 'arma');
    }
    public function getFullNameAttribute()
    {
       // dump("hola");
       // dd($this);
        $grado = $this->grado ? $this->grado->abreviatura : '';
        return "{$grado} {$this->nombre} {$this->apellido} ";
    }
    public function cursante()
    {
        return $this->hasOne(Cursante::class);
    }

     // Scope para búsquedas en la guía telefónica
     public function scopeSearch($query, $search)
     {
         if ($search) {
             return $query->where(function ($q) use ($search) {
                 $q->where('personas.nombre', 'LIKE', "%{$search}%")
                   ->orWhere('personas.apellido', 'LIKE', "%{$search}%")
                   ->orWhere('personas.cargo', 'LIKE', "%{$search}%")
                   ->orWhere('personas.email', 'LIKE', "%{$search}%")
                   ->orWhere('personas.interno', 'LIKE', "%{$search}%")
                   ->orWhere('personas.dni', 'LIKE', "%{$search}%")
                   ->orWhereHas('grado', function ($q) use ($search) {
                       $q->where('descripcion', 'LIKE', "%{$search}%");
                   })
                   ->orWhereHas('departamento', function ($q) use ($search) {
                       $q->where('descripcion', 'LIKE', "%{$search}%")
                         ->where('guia', true);
                   });
             });
         }
         return $query;
     }

     // Scope para filtrar por departamento
     public function scopeByDepartamento($query, $departamento_id)
     {
         if ($departamento_id) {
             return $query->where('personas.departamento_id', $departamento_id)
                         ->whereHas('departamento', function($q) {
                             $q->where('guia', true);
                         });
         }
         return $query;
     }

     // Scope para personas activas
     public function scopeActivas($query)
     {
         return $query->where('personas.activo', true);
     }

     // Scope para personas que aparecen en la guía telefónica
     public function scopeEnGuiaTelefonica($query)
     {
         return $query->where('personas.guia_telefonica', true);
     }

     // Scope para personas de departamentos que aparecen en la guía
     public function scopeDeDepartamentosEnGuia($query)
     {
         return $query->whereHas('departamento', function($q) {
             $q->where('guia', true);
         });
     }

     // Accessor para nombre completo
     public function getNombreCompletoAttribute()
     {
         return $this->nombre . ' ' . $this->apellido;
     }

     // Accessor para nombre con grado
     public function getNombreConGradoAttribute()
     {
         $grado = $this->grado ? $this->grado->nombre . ' ' : '';
         return $grado . $this->nombre_completo;
     }

         // Accessor para teléfono formateado (si tienes un formato específico)
    public function getTelefonoFormateadoAttribute()
    {
        return $this->interno ? 'Interno: ' . $this->interno : null;
    }

    // Métodos para oficinas
    public function isOficina()
    {
        return $this->tipo_entidad === 'oficina';
    }

    public function isPersona()
    {
        return $this->tipo_entidad === 'persona';
    }

    // Accessor para nombre de oficina
    public function getNombreOficinaAttribute()
    {
        if ($this->isOficina()) {
            return $this->nombre;
        }
        return null;
    }

    // Accessor para nombre completo de persona
    public function getNombreCompletoPersonaAttribute()
    {
        if ($this->isPersona()) {
            return $this->nombre . ' ' . $this->apellido;
        }
        return null;
    }

    // Método helper para timestamp seguro
    public function getUpdatedAtFormattedAttribute()
    {
        if ($this->updated_at) {
            return $this->updated_at->format('d/m/Y H:i');
        }
        return 'N/A';
    }
}
