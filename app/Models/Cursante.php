<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cursante extends Model
{
    use HasFactory;
    protected $fillable = [
        'persona_id',
        'carrera_id',
        'anio',
        'estado',
        'activo',
    ];
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }
    public function carrera()
    {
        return $this->belongsTo(Carrera::class);
    }
}
