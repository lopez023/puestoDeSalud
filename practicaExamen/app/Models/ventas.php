<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ventas extends Model
{
    use HasFactory;

    public function cliente(){
        return $this->belonsTo(clientes::class,'idCliente');
    }

    public function producto(){
        return $this->belongsToMany(producto::class,'producto_ventas','idProducto','idVenta');
    }

}
