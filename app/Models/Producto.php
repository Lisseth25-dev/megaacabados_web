<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'categoria_id',
        'sucursal_id',
        'imagen'
    ];
 // Relación con categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
// Relación con suscursal 
    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }
}
