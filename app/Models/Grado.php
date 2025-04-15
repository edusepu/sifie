<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grado extends Model
{
    use HasFactory;
    protected $fillable = ['descripcion', 'abreviatura', 'escalafon', 'activo'];



    public function getEscalafonAttribute()
{
    $descripcion = '';
    if (isset($this->attributes['escalafon'])) {
        $escalafonValue = $this->attributes['escalafon'];
        if ($escalafonValue === 0) {
            $descripcion = '';
        } elseif ($escalafonValue === 1) {
            $descripcion = 'OFICIAL';
        } elseif ($escalafonValue === 2) {
            $descripcion = 'SUBOFICIAL';
        } elseif ($escalafonValue === 3) {
            $descripcion = 'SOLDADO VOLUNTARIO';
        }
    }
    return $descripcion;
}
}
