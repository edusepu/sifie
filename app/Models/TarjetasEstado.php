<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TarjetasEstado extends Model
{
    use HasFactory;
    protected $fillable = ['descripcion', 'activo', 'color'];
}
