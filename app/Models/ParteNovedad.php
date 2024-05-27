<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParteNovedad extends Model
{
    use HasFactory;
    protected $table = 'parte_novedades';

    public function departamento(){
        return $this->hasOne(Departamento::class, 'id', 'departamento_id');
    }
    public function responsable(){
        return $this->hasOne(User::class, 'id', 'confirmado_por');
    }
}
