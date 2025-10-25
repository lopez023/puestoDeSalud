<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Insumo extends Model
{
    use HasFactory;

    protected $fillable=[
        'nombre','descripcion','stockActual','stockMinimo',
        'unidadDeMedida'
    ];

    public function actualizaciones()
    {
        return $this->hasmany(ActualizacionInsumo::class,'id_insumo');
    }


    public function cita()
    {
        return $this->belongsToMany(Cita::class,'citas_insumos','id_insumo','id_cita');
    }
}
