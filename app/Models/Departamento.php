<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;
    protected $fillable = ['descripcion', 'activo', 'novedades', 'guia', 'abreviatura', 'parent_id'];
    protected $table = 'departamentos';

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }

    public function oficinas()
    {
        return $this->hasMany(Oficina::class);
    }

    public function parent()
    {
        return $this->belongsTo(Departamento::class, 'parent_id');
    }

    // Relación con los subdepartamentos
    public function children()
    {
        return $this->hasMany(Departamento::class, 'parent_id');
    }

    // Obtener todos los subdepartamentos recursivamente
    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }

    // Verificar si es un departamento raíz
    public function isRoot()
    {
        return $this->parent_id === null;
    }

    // Verificar si tiene subdepartamentos
    public function hasChildren()
    {
        return $this->children()->exists();
    }

    // Obtener la jerarquía completa hacia arriba
    public function getAncestors()
    {
        $ancestors = collect();
        $current = $this->parent;

        while ($current) {
            $ancestors->prepend($current);
            $current = $current->parent;
        }

        return $ancestors;
    }

    // Scope para obtener solo departamentos principales
    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    // Obtener el nombre completo con jerarquía
    public function getFullNameAttribute()
    {
        $ancestors = $this->getAncestors();
        $names = $ancestors->pluck('descripcion')->toArray();
        $names[] = $this->descripcion;

        return implode(' > ', $names);
    }
    // En el modelo Departamento
    public static function getHierarchicalForSelect()
    {
        $departamentos = self::where('activo', 1)->with('children')->get();

        $formatted = [];

        // Obtener solo departamentos principales
        $principales = $departamentos->filter(function ($dept) {
            return $dept->parent_id === null;
        })->sortBy('descripcion');

        foreach ($principales as $principal) {
            // Agregar departamento principal
            $formatted[$principal->id] = $principal->descripcion;

            // Agregar sus subdepartamentos
            $principal->children->sortBy('descripcion')->each(function ($child) use (&$formatted) {
                if ($child->activo == 1) {
                    $formatted[$child->id] = '--> ' . $child->descripcion;
                }
            });
        }

        return $formatted;
    }
}
