<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;
    protected $fillable = ['descripcion', 'activo', 'novedades', 'guia', 'abreviatura'];

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }
}
