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
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean', // Para asegurar que 'activo' se maneje como booleano
    ];

    public function grado()
    {
        return $this->belongsTo(Grado::class);
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    public function arma()
    {
        return $this->belongsTo(Armas::class);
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
}
