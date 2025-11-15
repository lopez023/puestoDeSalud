<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class productoVentas extends Model
{
    use HasFactory;

    protected $filable=[
        'idVenta','idProducto'
    ];

}
