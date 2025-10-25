<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;


    protected $fillable = [
        'fecha',
        'hora',
        'motivo',
        'id_paciente',
        'estado'
    ];


    public function insumo()
    {
        return $this->belongsToMany(Insumo::class,'citas_insumos','id_cita','id_insumo');
    }


    public function medicamento()
    {
        return $this->belongsToMany(Medicamento::class, 'citas_medicamentos', 'id_cita', 'id_insumo');
    }

    public function empleado()
    {
        return $this->belongsToMany(Empleado::class,'cita_empleados','id_citas','id_empleado');
    }

    public function paciente(){
        return $this->belongsTo(Paciente::class,'id_paciente');
    }
}
