<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postulante extends Model
{
    protected $table = 'postulantes';

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'mensaje',
        'cv'
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
