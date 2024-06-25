<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParteNovedadesCursantes extends Model
{
    use HasFactory;
    public function responsable(){
        return $this->hasOne(User::class, 'id', 'confirmado_por');
    }
}
