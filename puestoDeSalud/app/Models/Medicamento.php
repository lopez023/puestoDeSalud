<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    use HasFactory;

    protected $fillable=[
        'nombre','descripcion','stockActual','stockMinimo',
        'unidadDeMedida'
    ];

    public function medicamento()
    {
        return $this->hasmany(ActualizacionMedicamento::class,'id_medicamento');
    }

    public function citas()
    {
        return $this->belongsToMany(Cita::class, 'citas_medicamentos', 'id_medicamento', 'id_cita');
    }

}
