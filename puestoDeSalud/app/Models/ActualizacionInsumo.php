<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActualizacionInsumo extends Model
{
    use HasFactory;

        protected $fillable=[
        'id_insumo','fecha','cantidadAgregado'
        ];

    public function insumo()
    {
        return $this->belongsTo(Insumo::class,'id_insumo');
    }



}
