<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;
    protected $fillable = [
        'titulo',
        'codigo',
        'tipo_carrera',
        'estado',
    ];

    protected $casts = [
        'activo' => 'boolean', // Para asegurar que 'activo' se maneje como booleano
    ];

}
