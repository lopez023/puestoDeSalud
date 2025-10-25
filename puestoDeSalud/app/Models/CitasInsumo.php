<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CitasInsumo extends Model
{
    use HasFactory;

    protected $fillable=[
        'id_insumo','id_citas'
    ];
}
