<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Ticket extends Model
{
    use HasFactory, LogsActivity;

  //  protected $connection = 'tickets';
  public function getActivitylogOptions(): LogOptions
    {
        $user = Auth::user();
        return LogOptions::defaults()
            ->logOnly(['id', 'estado_id']);
    }
}
