<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oficina extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion_corta',
        'interno',
        'email',
        'ubicacion',
        'departamento_id',
        'activo',
        'orden'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'orden' => 'integer'
    ];

    // Relación con departamento
    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    // Scope para oficinas activas
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    // Scope para búsquedas
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function ($q) use ($search) {
                $q->where('nombre', 'LIKE', "%{$search}%")
                  ->orWhere('descripcion_corta', 'LIKE', "%{$search}%")
                  ->orWhere('interno', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('ubicacion', 'LIKE', "%{$search}%")
                  ->orWhereHas('departamento', function ($q) use ($search) {
                      $q->where('descripcion', 'LIKE', "%{$search}%");
                  });
            });
        }
        return $query;
    }

    // Scope para filtrar por departamento
    public function scopeByDepartamento($query, $departamento_id)
    {
        if ($departamento_id) {
            return $query->where('departamento_id', $departamento_id);
        }
        return $query;
    }
}
