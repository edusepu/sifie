<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuiaTelefonica extends Model
{
    use HasFactory;
    protected $table = 'guiatelefonica';
    protected $fillable = ['numero','grado_cat','apellido_nombre','cargo_puesto','id_departamento'];

    
    function descripcionDepartamento()
    {
        return $this->hasOne(Departamento::class, 'id','id_departamento');
    }
}

