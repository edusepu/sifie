<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParteDetallesCursantes extends Model
{
    use HasFactory;
    public function cursante()
    {
        return $this->belongsTo(Cursante::class);
    }   
}
