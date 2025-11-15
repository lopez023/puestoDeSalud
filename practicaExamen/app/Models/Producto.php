<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class producto extends Model
{
    use HasFactory;

    protected $fillable=[
        'nombre','precio','descripcion','stock'
    ];

    public function venta(){
        return $this->belongsToMany(ventas::class,'producto_ventas','idProducto','idVenta');
    }
}
